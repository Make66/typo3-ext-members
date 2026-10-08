# EXT:members - Architecture

Filterable frontend directory of `fe_users` records ("Members" / "Hochschullehre")
with a list plugin and a separate detail plugin. Built for the taketools-com
multi-tenant instance (~60 independent TYPO3 sites sharing one `fe_users` table),
starting with the `hochschullehre` tenant. Modeled after `EXT:coaches`' JSON
data-island + vanilla-JS filtering technique, without a femanager dependency.

## Why `Member` extends `AbstractEntity`, not `FrontendUser`

Extbase's own `TYPO3\CMS\Extbase\Domain\Model\FrontendUser` was deprecated in
TYPO3 11.4 and removed in 12.0. `Classes/Domain/Model/Member.php` extends
`\TYPO3\CMS\Extbase\DomainObject\AbstractEntity` directly instead, re-declaring
only the `fe_users` properties this extension actually uses. Persistence mapping
to the `fe_users` table happens via `Configuration/Extbase/Persistence/Classes.php`
(`'tableName' => 'fe_users'`), with explicit `fieldName` entries for every custom
`tx_members_*` column - the four core columns used (`username`, `first_name`,
`last_name`, `email`) need no explicit mapping since Extbase's default
camelCase-to-snake_case convention already matches them.

## Multi-tenant data isolation

`fe_users` is one shared table across every tenant site on this instance. There
is no other built-in isolation between tenants for that table. `MemberRepository`
therefore:
- disables `respectStoragePage` in `initializeObject()` (fe_users typically lives
  in a sysfolder outside the site's own page tree, so the default Extbase
  storage-page restriction wouldn't help anyway), and
- exposes `findAllInStorage(array $storagePids)`, which applies an **explicit**
  `pid IN ($storagePids)` constraint instead - and **fails closed** (matches
  `pid = -1`, i.e. nothing) when no PID is `> 0`, rather than falling back
  to an unfiltered query. This matters because the plugin's TypoScript now
  auto-loads instance-wide via `ext_localconf.php` (see the "TYPO3 v12
  fallback" note below) and the CType is globally selectable - any tenant can
  insert the "Members: List" plugin without configuring
  `members.feUsersStoragePid`, and must get an empty list, not every other
  tenant's members.

`MemberController::indexAction()` always calls `findAllInStorage()` - never a
bare `findAll()` - with the List plugin's "Record Storage Page" (`tt_content.pages`,
expanded by `recursive`) if the editor set one, else the current site's
`members.feUsersStoragePid` setting.
Skipping this would leak every tenant's members into every other tenant's list.

## Three category taxonomies

Unlike `EXT:coaches` (one `user_categories` field), members has three
independent taxonomies, each its own native TCA `type => 'category'` field on
`fe_users`:

| Field | Taxonomy |
|---|---|
| `tx_members_degree_program` | "Studiengang" |
| `tx_members_areas_of_teaching` | "Lehrgebiete" |
| `tx_members_expertise` | "Expertise" |

Each uses TYPO3's native category-to-record MM relation (`sys_category_record_mm`,
keyed by `tablenames='fe_users'` + the field name) - no manual MM table or
`sys_category.php` override needed, same mechanism `EXT:coaches` relies on.

## The BE category-tree root: per-site via core's `###SITE:...###` placeholder

`treeConfig.startingPoints` (which sys_category subtree the BE editor's tree
picker shows) is set in `Configuration/TCA/Overrides/fe_users.php`, but TCA is
built once per instance, not per request/site - so it can't contain a literal
per-site uid directly.

Core solves exactly this: `AbstractItemProvider::parseStartingPointsFromSiteConfiguration()`
(used by the `TcaCategory` FormDataProvider, see
`vendor/typo3/cms-backend/Classes/Form/FormDataProvider/AbstractItemProvider.php`)
recognizes a `###SITE:<dot.path>###` placeholder in `startingPoints`, resolves
the `Site` for the record being edited via `SiteResolving` (`SiteFinder::getSiteByPageId()`
on the record's pid), and substitutes the value at `$site->getConfiguration()[<dot.path>]`
- per request, per record, no custom PHP needed. The three category fields use:

```php
'startingPoints' => '###SITE:settings.members.degreeProgramParent###',
```

(and `...areasOfTeachingParent###` / `...expertiseParent###`), the exact same
`settings.members.*` values from the site's `config.yaml` that
`MemberController` already reads for the frontend filters (see Site Settings
below) - one value, one source of truth, both BE tree root and FE filtering
stay in sync automatically. If a site has no `degreeProgramParent` configured,
the placeholder resolves to an empty string and TYPO3 falls back to
`startingPoints = [0]` (the whole tree, unrestricted) - a safe, permissive
default, not a lockout.

## Site Settings (`Configuration/Sets/Members/`)

A TYPO3 v12/13 Site Set, namespace `members.*`:

| Setting | Purpose |
|---|---|
| `members.feUsersStoragePid` | sysfolder holding this site's `fe_users` records - passed to `findAllInStorage()` |
| `members.sysCategoryStoragePid` | sysfolder holding this site's `sys_category` records (documentation/onboarding value; editors create new categories here - not enforced by any query) |
| `members.detailPid` | page uid carrying the "MemberDetail" plugin; `MemberController::indexAction()` uses it as `UriBuilder::setTargetPageUid()` for every `showUrl` |
| `members.degreeProgramParent` / `members.areasOfTeachingParent` / `members.expertiseParent` | parent `sys_category` uid per taxonomy, consumed at runtime to group each of the three frontend filter dropdowns by child category |

Read in `MemberController::initializeAction()` via
`$request->getAttribute('site')->getConfiguration()['settings']['members']`.
A site only sees these settings once its `config/sites/<site>/config.yaml`
declares `dependencies: [taketool/members]` - see `Setup.md`.

`Configuration/Sets/Members/setup.typoscript` sets the Extbase view paths
(`plugin.tx_members.view.templateRootPaths`/`layoutRootPaths`) - this file is
auto-loaded for any site declaring the `taketool/members` Set dependency,
exactly like `constants.typoscript`/`setup.typoscript` in any other Site Set.

### TYPO3 v12 fallback (no Site Sets)

Site Sets are TYPO3 v13-only; `Configuration/Sets/Members/` (including
`settings.definitions.yaml`) is silently ignored by a v12 core. For v12,
`Configuration/TypoScript/constants.typoscript` re-declares the same six
`members.*` values, and `setup.typoscript` maps them onto
`plugin.tx_members.settings.*` (in addition to `@import`-ing the Set's
view-path setup, which works regardless of TYPO3 version since `@import` is
just a file include).

Both files are loaded instance-wide via `ext_localconf.php`
(`ExtensionManagementUtility::addTypoScriptConstants()`/`addTypoScriptSetup()`)
rather than as a selectable classic static template - no per-site "Include
static (from extensions)" step needed on v12. A tenant overrides the `= 0`
defaults simply by declaring the same constants again (`members.feUsersStoragePid
= 5`, ...) in its own root template's constants field; TypoScript constants
are last-write-wins across the include chain, and the extension's
`addTypoScriptConstants()` call runs before any site's own root template.

`MemberController::setting()` reads `plugin.tx_members.settings`
(Extbase/TypoScript, v12) first and falls back to the Site Set's
`siteSettings` (v13), so the two mechanisms don't conflict - whichever one a
given site actually has wired up wins.

## `Configuration/page.tsconfig` - global, not Set-scoped

Hides the fe_users core fields `company`, `name`, `country` in the BE edit form
(they're not used by this directory). This file lives at the extension's
top-level `Configuration/page.tsconfig` - TYPO3 core auto-loads that exact path
for **every active package**, unconditionally (see
`vendor/typo3/cms-core/Classes/TypoScript/IncludeTree/TsConfigTreeBuilder.php`,
`getPagesTsConfigTree()`). Unlike `setup.typoscript`/`constants.typoscript`,
page.tsconfig placed inside a Site Set's own folder is **not** auto-loaded by
Site Set dependency resolution - this is a separate, package-wide mechanism.
Consequence: the three hidden fields disappear from the fe_users form
instance-wide, on every tenant, the moment `taketool/members` is installed -
not just on tenants using the Set. Accepted as harmless since it's a purely
cosmetic decluttering with no functional effect elsewhere.

`gender` and `date_of_birth` were requested to be hidden too, but neither is a
native `fe_users` column (verified against `vendor/typo3/cms-frontend/Configuration/TCA/fe_users.php`
and every installed extension's `fe_users.php` TCA override - none add them).
Since a gender **filter** is required, this extension adds its own
`tx_members_gender` select field instead - it stays **visible** in the new
"Hochschullehre" tab, it's the data source for the filter.

## Two plugins, one controller, JSON-island + vanilla-JS filtering

`MemberController` has two actions (`index`, `show`), registered as **two**
separate Extbase plugins (`ExtensionUtility::configurePlugin()` called twice in
`ext_localconf.php`) so editors can place list and detail on different pages -
diverging from `EXT:coaches`, which bundles both actions into one plugin using
a same-page route enhancer. The "MemberDetail" plugin content element must
physically exist on the page configured as `members.detailPid`, or Extbase has
nothing to bootstrap the `show` action from there.

`indexAction()` builds one flat array per member (all custom fields + three
separate id arrays, one per taxonomy) plus three separate "grouped by parent
category title" maps (mirroring `EXT:coaches`' `catsTotal`/`userCategories()`
technique, tripled). Everything is `json_encode()`d and embedded as four
`<script type="application/json">` data islands in `Index.html`. The
`#members-list` container is left empty server-side.

`Resources/Public/JavaScript/membersController.js` (plain IIFE, no build step -
this project has no Node/Vite tooling anywhere) reads the four JSON islands,
renders member cards client-side via template-literal `innerHTML`, builds three
Bootstrap dropdowns grouped by parent category title (same "grouped dropdown"
technique as coaches, tripled), and filters by toggling a `data-hidden`
attribute (`[data-hidden] { display: none; }` in `members.css`) - AND-combining
name substring match + up to three category `Array.includes()` checks + an
optional exact gender match. Filter state persists to `localStorage`
(`members.filter`, versioned).

## Gender filter: FlexForm-configurable, hidden by default

The List plugin's FlexForm (`Configuration/FlexForm/MemberList.xml`) exposes a
single `settings.showGenderFilter` checkbox, default `0`. `Index.html` only
renders the gender-filter markup when it's enabled; `membersController.js` reads
the resulting `data-show-gender-filter` attribute and no-ops the gender check
entirely when disabled.

## Layouts: `default` (Hochschullehre) and `academy`

Both plugins carry a `settings.layout` FlexForm select (`MemberList.xml`, and
`MemberDetail.xml` for the Detail plugin, which had no FlexForm before):

- `default` - the original Hochschullehre directory, unchanged. An existing
  plugin instance without the field set behaves exactly as before.
- `academy` - an academy/fellows directory (first used for the `iaoed` tenant,
  International Academy of Education). The list hides the three taxonomy
  dropdowns, sorts by last name and renders cards as "position, institution".
  The detail view renders `Partials/Show/Academy.html`: photo, status badge,
  email/profile links and the "Academy profile" fields.

`Show.html` only dispatches to `Partials/Show/Default.html` (the former
template body, moved verbatim) or `Partials/Show/Academy.html`.

"Academy profile" `fe_users` fields (own BE tab): `tx_members_status`
(`fellow`/`lifetime`/`deceased`), `tx_members_bio`, `tx_members_honors`,
`tx_members_publications`, `tx_members_contact` (RTE), `tx_members_education`
(plain text). Only `status` goes into the list's JSON data island - the long
RTE fields are detail-view only, to keep the island small (69 fellows with
publication lists would otherwise ship several hundred KB to every list view).
