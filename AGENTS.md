# AGENTS.md

Instructions for AI coding agents (Claude Code, Codex, Cursor, etc.) working in this repository.
**This file is the single source of truth.** `CLAUDE.md` only imports it, so edit this file and never fork guidance into `CLAUDE.md`.

Deeper reference (read when the task touches that area):

| Doc | Read it when |
|---|---|
| [docs/com_elgergon/architecture.md](docs/com_elgergon/architecture.md) | Adding or changing a view, controller, model, layout, AJAX/JSON endpoint, or a save flow |
| [docs/com_elgergon/domain.md](docs/com_elgergon/domain.md) | Working on projects, steps, proposals, contracts, implementation, after-sales, notifications, documents, roles |
| [docs/com_elgergon/database.md](docs/com_elgergon/database.md) | Writing queries, adding columns or tables, working with JTable classes |

---

## 1. What this repository is

- A **Joomla 3.10.12** site (`administrator/manifests/files/joomla.xml`) for Krimatoglou. It runs **ergon**, a Greek-language project-management / CRM application for a building-works company (thermal insulation, waterproofing, gutters, floors, lamps, power and gas contracts, and so on).
- The custom code is one component: **`com_elgergon`**, written by e-logism (2013 onwards). Almost everything else is stock Joomla core.
- **What git tracks** (check with `git ls-files`): only
  - `components/com_elgergon/` (site part, about 1,180 files): the application
  - `administrator/components/com_elgergon/` (admin part): JTable classes, JForm XML, custom form fields, config, and thermal data `.ini` files
  - `templates/sj_joomla3/{css,js,html,elements}`: the site template's CSS, JS and HTML overrides
- **Not in git and possibly missing from your checkout:** `media/` (so `media/com_elgergon/{js,css,proposalstemplates}` is absent: site JS, CSS and the `.odt`/`.xlsx` document templates), `images/` (uploads and generated files under `images/elgergon/`), `configuration.php`, `plugins/`, `modules/`, `cache/`, `tmp/`. Don't assume a referenced asset exists locally, and don't create placeholders for missing ones.
- The UI language is **Greek** (`el-GR`). Language strings are in `components/com_elgergon/language/el-GR/el-GR.com_elgergon.ini` and `administrator/components/com_elgergon/language/`. Code comments and identifiers are in English, sometimes Greeklish (for example `tziros` = turnover, `koufomata` = window frames, `vatodoma` = walkable roof).
- Timezone is forced to `Europe/Athens` in the entry point.

## 2. Environment and verification

- There is **no build step, no Composer and no test suite** for the component. Third-party libraries are vendored in `components/com_elgergon/libraries/` (TinyButStrong + OpenTBS, FPDF/FPDI/tFPDF, Spout).
- The local CLI is PHP 8.3, but Joomla 3.10 officially supports PHP only up to 8.0, so production may run an older PHP. **Write code that is compatible with PHP 7.4 to 8.x**: no `match`, enums, readonly properties, or named-argument-only APIs. Avoid deprecated dynamic properties on new classes.
- No database server is reachable from this checkout, and there is no schema dump. The DB prefix in `configuration.php` is `haedf_`; code always uses `#__`. Derive the schema from the JTable classes and queries (see `database.md`).
- **Minimum verification for every PHP change:**
  ```bash
  php -l path/to/changed_file.php          # ignore the "module already loaded" warnings
  git diff --stat                          # confirm only intended files changed
  ```
  For XML forms: `xmllint --noout administrator/components/com_elgergon/models/forms/<name>.xml`.
  You cannot run the app end-to-end here. Say so in your report rather than claiming a change was "tested".
- Never print or commit secrets from `configuration.php`.

## 3. Architecture in one screen

The component does **not** use Joomla's usual MVC (`JControllerLegacy`, `task=`). It has its own small framework built on the **legacy Joomla Platform classes** `JControllerBase`, `JModelDatabase` and `JViewHtml`. Full details are in `architecture.md`.

```
index.php?option=com_elgergon&view=X | &controller=Y [&model=Z&layout=L&format=F&id=..&idProject=..]
        │
components/com_elgergon/elgergon.php      (entry point)
        │  Utils::getBasicStateData()  → sanitized $basicData (view, controller, model, layout, format, id, idProject, idProjectState, idStep, ...)
        │
        ├─ no controller param → libraries/joomla/controllers/itemcontrollerview.php  (class ItemControllerView)
        │        loads models/{model}.php            class ElgergonModel{Model}
        │        loads views/{view}/view.{format}.php class elgergonView{view}
        │        model->setState(basicData); view->render() → layouts/{layout}.php   ($this = the view)
        │
        └─ controller=Y → controllers/Y.php           class ElgergonController{Y}
                 usually extends ItemControllerSave (POST, CSRF token, field whitelist) → models/Y.php does the writes
                 then redirects back to a view
```

Key conventions (follow them exactly; they are resolved by **string concatenation of file and class names**):

- The file name is the lower-cased class suffix. PHP class names are case-insensitive, so `ElgergonModelCustomerEdit` lives in `models/customeredit.php`.
- **View `foo`** = `views/foo/view.html.php` (class `elgergonViewfoo`) + model `models/foo.php` (class `ElgergonModelFoo`) + layout `layouts/foo.php`. The layout defaults to the view name.
- **Edit and save naming chain:** `foo` (read-only) → `fooedit` (form) → controller `fooeditsave` + model `fooeditsave` (write). After saving, `ItemControllerSave::setRedirect()` strips `editsave` and redirects to view `foo&id=...`. On error it strips only `save` and goes back to `fooedit`.
- **Reads** happen in the model's `getState()`, which loads data and puts `data`, `forms` and other keys into the `JRegistry` state. The view reads `$this->state` and `$this->data`. **Writes** happen in the save model's `setState()`.
- **Delete:** a `foodelete` view (`ItemViewDelete`) shows the confirmation. The actual delete is usually a `foodelete` controller extending `ItemControllerSave` (whitelisting only `id`) with an overridden `setRedirect()`, plus a `foodelete` model that does the delete.
- **Polymorphism by file name:** many places pick a specialised file if it exists, otherwise a default. Examples: `models/savestepstate{idStep}.php`, `models/makefilespt{idProjectType}.php`, `models/filemakeft{idFileType}.php`, `models/notifier{idType}.php`, `models/transform{action}.php`, `libraries/joomla/notifications/notificatorimmediatelyst{idStep}.php`. To change behaviour for one step or project type, add or modify the numbered file. Don't add `if` branches to the generic one.
- JTable classes are in `administrator/components/com_elgergon/models/tables/`. **Two class prefixes coexist:** older classes are `Table{Name}` (load with `JTable::getInstance('customers', 'Table')`), newer ones are `JTable{Name}` (load with `JTable::getInstance('proposal')`, where the default prefix is `JTable`). Check the class name in the file before calling `getInstance`. `ModelSave` tries `Table` first, then the default. Technician-data tables extend `JTableDataTechnician`, and some extend `JTableELG` (`elg.php`). JForm XML is in `administrator/components/com_elgergon/models/forms/`. Custom field types are in `.../models/fields/`. All three paths are registered in `elgergon.php`.
- **AJAX:** `controller=ajaxproxy&view=V&format=ajax|json&data[k]=v` renders any view with `data[]` as model state. `controller=jsonproxy&model=M&data[...]` returns `JResponseJson(model->getState())`. JS in `media/com_elgergon/js/` (not in git) calls these.
- Helpers: `Utils` (`utils.php`: constants, hypsometry ↔ form mapping, next-implementation-step table), `CommonUtils` (`libraries/joomla/commonutils.php`: request sanitising, input normalisation, dates, pagination, zip), `DataUtils` (`models/datautils.php`: about 90 static domain helpers such as project head, null objects, step navigation, role checks, file paths and proposal data). **Check these three before writing a new helper.**

## 4. Recipes

**Add a read-only page `widget`:**
1. `models/widget.php`: `class ElgergonModelWidget extends JModelDatabase { function getState() { $state = parent::getState(); /* query; */ $state->set('data', $obj); return $state; } }`
2. `views/widget/view.html.php`: `require` the right base from `libraries/joomla/views/` (`itemview.php`, `itemvieweditable.php`, `itemviewforms.php` or `itemviewformssubmitable.php`), then `class elgergonViewwidget extends ItemView { function render() { /* prepare $this->... */ return parent::render(); } }`.
3. `layouts/widget.php`: plain PHP and HTML. Wrap it in `<div class="elg">`. Use `JText::_('COM_ELGERGON_...')` for every visible string and add the key to the el-GR `.ini`.
4. Link: `index.php?option=com_elgergon&view=widget&id=..&Itemid=..&lang=el` (views build these from `$this->commonUrl`).

**Add an edit form plus save for `widget`:**
1. `administrator/.../models/forms/widget.xml` (JForm) and, if new, `administrator/.../models/tables/widgets.php` (`class JTableWidgets extends JTable`, constructor `parent::__construct('#__elg_ergon_widgets', 'id', $db)`). You must create the DB table yourself or ask the user to: there are no install or migration SQL files. Provide the `CREATE TABLE` / `ALTER TABLE` statement in your report.
2. `models/widgetedit.php`: `getState()` loads the JTable, builds `$form['widget'] = JForm::getInstance('widget', Utils::getDefaultFormPath().'/widget.xml')`, binds it, then `$state->set('forms', $form)`.
3. `views/widgetedit/view.html.php` extends `ItemViewFormsSubmitable`. The form action is generated as `&controller=widgeteditsave`.
4. `layouts/widgetedit.php`: `<form method="post" action="<?php echo $this->formsActions['widget'] ?>">`, `echo JHtml::_('form.token');`, and the `getInput()` / `getLabel()` calls, then `require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'` with `$htmlIndex = 0`.
5. `controllers/widgeteditsave.php` extends `ItemControllerSave`. Before calling `parent::__construct()`, set `$this->submitedValues = ['field' => [FILTER, default, [normRules], 'tableName'], ...]`. **Only whitelisted fields are read.** The 4th element must equal the JTable name so `ModelSave` can auto-bind it.
6. `models/widgeteditsave.php` extends `ModelSave`: `setState()` calls `parent::setState($state)` (which binds `$this->tables['widgets']`), then `->store()`. On failure: `$state->set('errors', $table->getErrors())`. On success: `$state->set('id', $table->id)`.

**Change behaviour of one project step:** edit `models/savestepstate{N}.php` (save) and/or `libraries/joomla/notifications/notificatorimmediatelyst{N}.php` (e-mails). See `domain.md`.

## 5. Rules and gotchas

- **Match the surrounding style.** Legacy aliases (`JFactory`, `JTable`, `JText`, `JHtml`, `JRoute`) dominate, with occasional namespaced `use Joomla\CMS\...`. Keep `defined('_JEXEC') or die;` at the top of every PHP file. Keep the e-logism docblock header style. Don't modernise, rename or reformat code you weren't asked to touch: the file-name ↔ class-name coupling makes renames break things.
- **SQL:** existing code often concatenates values (`->where('id=' . $id)`). In new or modified code, cast ints with `(int)` and use `$db->quote()` / `$db->quoteName()` for strings. Never interpolate raw request strings.
- **Input:** read request data through `$this->input` with a filter (`getInt`, `getWord`, `getString`, ...) or through the `submitedValues` whitelist. `ItemControllerSave` checks the CSRF token only when at least one whitelisted value is present, so every POST form must include `JHtml::_('form.token')`.
- **Authorisation:** `elgergon.php` performs no access check. Visibility relies on Joomla menu and site access, plus **hard-coded Joomla user-group IDs** in layouts and `DataUtils` (for example `in_array(13, $groups)`). The group map is in `domain.md`. Reuse `DataUtils::isSalesMan()`, `isSalesManSuperVisor()`, `isLampManager()` and similar where possible, and never loosen an existing group check without being asked.
- **Magic numbers are domain IDs** from lookup tables (project types, step IDs, step states, hypsometry types, notification types). Look for an existing usage before inventing one, and add a short comment naming the meaning when you introduce one.
- **Session state:** list filters persist in the session under `com_elgergon.{model}` (`CommonUtils::syncValueWithSession`). The user ID and groups are cached in user state (`com_elgergon.user_id`, `com_elgergon.user_groups`), so group changes need a fresh login.
- **File storage:** uploads and generated documents go under `JPATH_SITE/images/elgergon/...`. Use `DataUtils::getDirectory2Save()`, `getFileBaseDirectory()` and `getFileBaseUrl()`. Don't hard-code new paths.
- **Duplicate and legacy files exist:** `notificatorImmediately.php` vs `notificatorimmediately.php` (case-only difference), `modesave2.php` vs `modelsave2.php`, `*_.php` and `*_1.php` backups, the empty `findbyphone.php`, and the empty `queries.php`. Before editing, grep for which one is actually `require`d.
- The hard-coded notification link prefix in `Notificator` points to an old host and to `option=com_elg_ergon`. This is a known quirk: don't "fix" it silently, flag it.
- **Don't touch Joomla core** (`libraries/`, `administrator/components/com_*` other than `com_elgergon`, `includes/`, and so on) unless explicitly asked. It isn't tracked in git, and updates overwrite it.
- The `administrator/components/com_elgergon/manifest.xml` is outdated (version 1.1.3, and its media destination is `com_ergon`). Don't rely on it to understand what is installed.
- Commit only when asked. Don't commit `configuration.php`, `images/`, `media/` or logs.
