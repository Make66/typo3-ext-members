# typo3-ext-members

Filterable frontend directory of members (`fe_users`) with separate list and detail plugins, built for multi-tenant TYPO3 instances where many sites share one `fe_users` table.

## User story

**As a** visitor of a member network's website,
**I want to** browse all members on one page, search them by name and narrow the list down by categories such as degree program, area of teaching or expertise,
**so that** I can quickly find the right people to contact and open a detail page with their full profile.

**As an** editor of that website,
**I want to** maintain member profiles as ordinary frontend user records in the TYPO3 backend, assign them to categories from my site's own category tree and place the list and detail views on any pages I like,
**so that** the directory stays up to date without developer involvement and never shows members of other sites on the same installation.

### Acceptance criteria

- The list page shows a card per member of the current site, with photo, name and key facts.
- Visitors can filter by name (substring) and by up to three category taxonomies; all active filters are AND-combined. An optional gender filter can be enabled per plugin.
- The last filter selection is remembered in the browser.
- Clicking a card opens the detail page with all profile fields, categories and links.
- Two layouts are available per plugin: `default` (profile directory with taxonomy filters) and `academy` (fellows directory sorted by last name, with status badge, bio, honors, publications etc.).
- A site without configured storage folder shows an empty list – never members of other sites.
- In the backend, each category field only offers the category subtree configured for the record's site.

## Technical summary

| Aspect | Implementation |
|---|---|
| Compatibility | TYPO3 12.4 / 13.4 / 14.3, PHP 8.1+ |
| Package | `taketool/members`, extension key `members` |
| Domain model | `Member` extends `AbstractEntity` (Extbase's `FrontendUser` was removed in v12), mapped to `fe_users` via `Configuration/Extbase/Persistence/Classes.php` |
| Data | Custom `tx_members_*` columns on `fe_users` (`ext_tables.sql`); three native `type => 'category'` fields (`degree_program`, `areas_of_teaching`, `expertise`) using `sys_category_record_mm` |
| Plugins | Two CType content elements, one controller: `members_list` (`MemberController::index`) and `members_detail` (`MemberController::show`), each with a FlexForm (`settings.layout`, list: also detail page and gender filter) |
| Tenant isolation | `MemberRepository::findAllInStorage()` ignores the Extbase storage page and applies an explicit `pid IN (...)` constraint – from the plugin's "Record Storage Page" (+ recursive) or the site setting `members.feUsersStoragePid`. Fails closed (`pid = -1`) when nothing is configured |
| Configuration | Site Set `taketool/members` (`Configuration/Sets/Members/`) with typed settings `members.feUsersStoragePid`, `sysCategoryStoragePid`, `detailPid`, `degreeProgramParent`, `areasOfTeachingParent`, `expertiseParent`. On v12, the same values come from TypoScript constants auto-loaded in `ext_localconf.php`; TypoScript settings take precedence over site settings |
| Backend category trees | `treeConfig.startingPoints` uses core's `###SITE:settings.members.*Parent###` placeholder, so the tree root is resolved per site from the same settings that drive the frontend filters |
| Frontend rendering | `indexAction()` emits members and grouped category options as four `<script type="application/json">` data islands; `Resources/Public/JavaScript/membersController.js` (vanilla JS, no build step) renders cards, builds Bootstrap dropdowns and filters client-side via a `data-hidden` attribute. Filter state is stored in `localStorage` |
| Images | First `image` reference processed to 240×240 (cropped) via `ImageService` |
| Templates | `Templates/Member/Index.html`, `Show.html` dispatching to `Partials/Show/Default.html` or `Partials/Show/Academy.html`; paths overridable via `plugin.tx_members.view.*` |
| Backend form | New `fe_users` tabs for profile, academy fields and categories; `Configuration/page.tsconfig` hides unused core fields (`company`, `name`, `country`) instance-wide |

See `Documentation/Architecture.md` for design decisions and `Documentation/Setup.md` for onboarding a new site.
