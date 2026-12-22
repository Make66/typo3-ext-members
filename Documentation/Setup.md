# EXT:members - Tenant Onboarding

Steps to bring a new tenant site (e.g. `<tenant>`) onto the Members
directory. See `Architecture.md` for the reasoning behind each mechanism.

**TYPO3 version note:** step 3's `settings:` YAML block works identically on
TYPO3 v12 and v13 - it's plain Site Configuration (`SiteSettings`), not a v13
Site Set feature (the `dependencies: [taketool/members]` line *is* v13-only;
harmless but ignored on v12). Use it on every tenant regardless of version:
besides the six `members.*` values `MemberController` reads, it's also what
drives the BE category tree-picker's mount point per taxonomy (step 5/6 -
see "The BE category-tree root" in `Architecture.md`), which only reads site
configuration, not TypoScript. A TYPO3 v12 site can additionally override any
of the six values via classic TypoScript constants
(`Configuration/TypoScript/constants.typoscript`, auto-loaded instance-wide -
see `Architecture.md`), but that only affects frontend rendering, not the BE
tree-picker mount point.

## 1. Install the extension

```
composer update taketool/members
```
(Already added to the root `composer.json` `require` block, resolved via the
`./packages/*` path repository, same as `taketool/sitepackage`.)

## 2. Apply the database schema

TYPO3 Backend → Admin Tools → Maintenance → "Analyze Database Structure" →
apply the new `fe_users.tx_members_*` columns.

## 3. Configure the tenant site's settings

Add to `config/sites/<tenant>/config.yaml`:

```yaml
dependencies:
  - taketool/members
settings:
  members:
    feUsersStoragePid: <uid of the fe_users sysfolder>
    sysCategoryStoragePid: <uid of the sys_category sysfolder>
    detailPid: <uid of the page carrying the "MemberDetail" plugin>
    degreeProgramParent: <sys_category uid - "Studiengang" parent>
    areasOfTeachingParent: <sys_category uid - "Lehrgebiete" parent>
    expertiseParent: <sys_category uid - "Expertise" parent>
```

Without this, every `members.*` setting read by the controller and the BE
category tree-picker falls back to `0`/empty/unrestricted - the Fluid
template paths themselves resolve regardless (they're auto-loaded
instance-wide, see `Architecture.md`), but the plugin would render an empty
list and the BE category fields would show the whole (unscoped) tree.

## 4. Create the page structure

- A sysfolder to hold `fe_users` records for this tenant (note its uid for step 3).
- A sysfolder to hold this tenant's `sys_category` records, with three top-level
  categories acting as the parents for "Studiengang" / "Lehrgebiete" / "Expertise"
  (note their uids for step 3 - `degreeProgramParent`/`areasOfTeachingParent`/
  `expertiseParent` scope both the frontend filter dropdowns *and* the BE
  category tree-picker's mount point to this tenant's subtree).
- A list page.
- A separate detail page (its uid goes into `members.detailPid`).

## 5. Insert the plugins

- On the list page: insert the **"Members: List"** plugin (`CType members_list`).
  Optionally enable "Show gender filter" in its FlexForm (hidden by default).
- On the detail page: insert the **"Members: Detail"** plugin (`CType members_detail`).
  This is required even though editors never navigate to it directly - Extbase
  needs a plugin instance on that page to bootstrap the `show` action.

## 6. Verify

- Edit an `fe_users` record stored in the configured sysfolder: the
  "Higher Education Teaching" (German: "Lehre an Hochschulen") tab shows all new fields in two compact palettes; the
  "Kategorien" tab shows the three compact category trees, scoped to the
  uids set in step 3; `company`/`name`/`country` are hidden.
- Load the list page: member cards render, name search and all three category
  filters work and AND-combine, the gender filter is absent unless enabled.
- Click a card: lands on the detail page with all fields, categories, and
  links (LinkedIn, Profile, Teaching Project Link) rendered correctly.
- Confirm no `fe_users` records from other tenants' sysfolders appear in the list.
