# EXT:members - Tenant Onboarding

Steps to bring a new tenant site (e.g. `hochschullehre`) onto the Members
directory. See `Architecture.md` for the reasoning behind each mechanism.

## 1. Install the extension

```
composer update taketool/members
```
(Already added to the root `composer.json` `require` block, resolved via the
`./packages/*` path repository, same as `taketool/sitepackage`.)

## 2. Apply the database schema

TYPO3 Backend → Admin Tools → Maintenance → "Analyze Database Structure" →
apply the new `fe_users.tx_members_*` columns.

## 3. Configure the global BE category-tree roots (once per instance)

Backend → Admin Tools → Settings → Extension Configuration → `members` →
set `categoryParentDegreeProgram`, `categoryParentAreasOfTeaching`,
`categoryParentExpertise` to the sys_category uids that should act as BE
tree-picker roots for the three taxonomy fields in the fe_users edit form.

This is a single global value for the whole instance - see the "Known
limitation" note in `Architecture.md` if more than one tenant will use this
extension concurrently with different category subtrees.

## 4. Opt the tenant site into the Members Site Set

Add to `config/sites/hochschullehre/config.yaml`:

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

Without this, the plugin's Fluid template paths won't resolve (they come from
the Set's `setup.typoscript`) and every `members.*` setting read by the
controller falls back to `0`/empty.

## 5. Create the page structure

- A sysfolder to hold `fe_users` records for this tenant (note its uid for step 4).
- A sysfolder to hold this tenant's `sys_category` records, with three top-level
  categories acting as the parents for "Studiengang" / "Lehrgebiete" / "Expertise"
  (note their uids for step 4; also feed the "Studiengang"/"Lehrgebiete"/"Expertise"
  parent uids into step 3 if this is the only tenant using the extension).
- A list page.
- A separate detail page (its uid goes into `members.detailPid`).

## 6. Insert the plugins

- On the list page: insert the **"Members: List"** plugin (`CType members_list`).
  Optionally enable "Show gender filter" in its FlexForm (hidden by default).
- On the detail page: insert the **"Members: Detail"** plugin (`CType members_detail`).
  This is required even though editors never navigate to it directly - Extbase
  needs a plugin instance on that page to bootstrap the `show` action.

## 7. Verify

- Edit an `fe_users` record stored in the configured sysfolder: the
  "Hochschullehre" tab shows all new fields in two compact palettes; the
  "Kategorien" tab shows the three compact category trees, scoped to the
  uids set in step 3; `company`/`name`/`country` are hidden.
- Load the list page: member cards render, name search and all three category
  filters work and AND-combine, the gender filter is absent unless enabled.
- Click a card: lands on the detail page with all fields, categories, and
  links (LinkedIn, Profile, Teaching Project Link) rendered correctly.
- Confirm no `fe_users` records from other tenants' sysfolders appear in the list.
