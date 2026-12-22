# com_elgergon architecture

Read [AGENTS.md](../../AGENTS.md) first. This document is the detailed reference for how a request moves through the component. All paths are relative to `components/com_elgergon/` unless they start with `administrator/`.

## Directory map

| Path | Contents |
|---|---|
| `elgergon.php` | Entry point / front controller |
| `utils.php` | `class Utils`: component constants (`COMPONENT_NAME='elgergon'`, `VIEW_TO_REPLACE_WITH_DEFAULT='projects'`, `PROJECTS_MENU_ID=113`, `PAYMENTS_MENU_ID=121`), `getBasicStateData()`, hypsometry-type ↔ form-field mapping, `getNextImplementationStep()` |
| `libraries/joomla/` | e-logism's mini framework: base controllers, views, models, HTML snippets, notifications, `commonutils.php` |
| `libraries/php/` | `phputils.php`, a second `e-logism/views` base set (used by `ViewJSONData`), and vendored **Spout** (xlsx read/write) |
| `libraries/tbs/` | TinyButStrong + OpenTBS plugins (`.odt` / `.xlsx` template merge) |
| `libraries/fpdf`, `fpdi`, `tfpdf` | PDF libraries |
| `controllers/` (~126) | One class per action, `ElgergonController{Name}` |
| `models/` (~290) | One class per view or action, `ElgergonModel{Name}`. Also domain helpers: `datautils.php`, `savestepstate*.php`, `transform*.php`, `notifier*.php`, `makefiles*.php`, `filemake*.php` |
| `views/{name}/view.{format}.php` (~180 views) | `elgergonView{name}`. Formats seen: `html` (most), `json`, `ajax`, `modal`, `download`, `file`, `odt` |
| `views/{name}/tmpl/{name}.xml` | Menu-item metadata only (lets admins create menu items for that view) |
| `views/viewscommons.php` | Shared JS snippets |
| `layouts/` (~256) | Templates rendered by views (`$this` = the view). Also `*_tmpl.html` files for TBS e-mail and HTML templates, and `part*.php` partials included by other layouts |
| `common/html/` | Shared HTML includes |
| `language/el-GR/` | Site language strings |
| `importcalls.php` | Standalone call-import model (reads `images/elgergon/uploaded/calldata/`) |
| `administrator/components/com_elgergon/models/tables/` | JTable classes (`Table{Name}`); `elg.php` defines `JTableELG` (adds `insertWithPrimaryKey()`) |
| `administrator/.../models/forms/` | JForm XML definitions (`customer.xml`, `project.xml`, `data*.xml`, `aftersales*.xml`, `filters.xml`, ...) |
| `administrator/.../models/fields/` | Custom JForm field types: `sqlfiltered`, `sqlcheckboxes`, `sqlcheckboxesgrouped`, `sqlusers`, `sqlpartners`, `sqlprojectproposal`, `calendarwithtime` |
| `administrator/.../thermaldata/*.ini`, `thermal.ini` | Thermal-insulation calculation data per system/type |
| `administrator/.../config.xml` | Component params (`listLimit`, `defaultLang`, permissions) |

## Request lifecycle

1. **`elgergon.php`**
   - On first hit, caches the user ID and groups in user state (`com_elgergon.user_id`, `com_elgergon.user_groups`).
   - Registers `CommonUtils` and `Utils` with `JLoader`, and adds the include paths for JTable, JForm fields and JForm forms from the admin folder.
   - `Utils::getBasicStateData($input)` → `CommonUtils::getBasicStateData()` builds the sanitised **`$basicData`** array and stores it back in `$input` under `basicData`:
     - `option`, `view` (default `projects`), `controller` (default `itemcontrollerview`), `model` (default = view when there is no controller, otherwise = controller), `layout` (default = view), `format` (default `html`), `Itemid`, `id`
     - plus `idCustomer`, `idProject`, `idProjectState`, `lang` (default `el`), `typeview`, `idStep`, `reset`, `idImplementation`, `edit`
   - Sets the timezone to `Europe/Athens`.
   - If `controller == 'itemcontrollerview'`, it requires `libraries/joomla/controllers/itemcontrollerview.php`. Otherwise it requires `controllers/{controller}.php` and instantiates `ElgergonController{controller}`.
   - Calls `$controller->execute(); $controller->redirect();`

2. **`ItemController`** (base of most controllers; extends `JControllerBase`)
   - Reads `basicData` from input and builds `$this->commonUrl = index.php?option=..&Itemid=..&lang=..`.
   - Requires `models/{basicData['model']}.php` and instantiates `ElgergonModel{model}`.
   - `execute()` calls `$this->model->setState(new JRegistry($this->basicData))`.
   - `redirect()` redirects if `$this->redirectUrl` was set.

3. **`ItemControllerView`** (the default when there is no `controller` param)
   - Requires `views/{view}/view.{format}.php`. The layout search path is `layouts/`.
   - `execute()` adds `media/com_elgergon/css/site.stylesheet.css`, sets the model state, creates `elgergonView{view}($model, $paths)`, sets the layout and **echoes `render()`**.

4. **Model (read side)**: `class ElgergonModelX extends JModelDatabase`. Work happens in **`getState()`**: call `parent::getState()`, read IDs from it, load JTables and queries, build JForms, then `$state->set('data'|'forms'|..., ...)`, and return `$state`.

5. **View**: the base `View` (`libraries/joomla/views/view.php`, extends `JViewHTML`) sets `$this->state = $model->getState()` (which is where the model's query runs), `$this->data = $state->get('data')`, `$this->basicData` and `$this->commonUrl`. It also loads MooTools/Bootstrap and `media/com_elgergon/js/site.js`. Subclasses override `render()` to add scripts and styles and prepare properties, then `return parent::render()`. This includes `layouts/{layout}.php`.

### View base-class hierarchy

```
JViewHTML
└─ View                         libraries/joomla/views/view.php
   ├─ ItemView                  itemview.php        (redirectOnNoId)
   │  ├─ ItemViewList           itemviewlist.php    (empty stub)
   │  ├─ ItemViewDelete         itemviewdelete.php  ($deleteMessage)
   │  └─ ItemViewActionable     itemviewactionable.php  (+ IActionable: buttons/links arrays)
   │     ├─ ItemViewEditable    itemvieweditable.php    (button 0 = "Edit" → view={view}edit)
   │     └─ ItemViewForms       itemviewforms.php       ($this->forms from state; formsActions[key] = &controller={view}save)
   │        └─ ItemViewFormsSubmitable  itemviewformssubmitable.php (button 0 = Submit, link 0 = Cancel → view without "edit")
   └─ ViewJSONData              viewjsondata.php    (layout 'jsondataoutput')
JViewBase  ← used directly by json/download views that just echo output
```

Actionable views keep parallel arrays indexed by a "slot" key (`0`, `1`, `'calls'`, ...): `buttonsTexts`, `buttonsTypes`, `buttonsActions`, `linksUrls`, `linksTexts`, `linksClasses` and `colspans`. A layout renders one slot with:

```php
<?php $htmlIndex = 0; require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'; ?>
```

(`tfooteractionbuttons.php` is the same thing inside a `<tfoot>`.) To hide the default return link, views `unset($this->linksUrls[0])`.

## Write side: `ItemControllerSave` + `ModelSave`

```php
class ElgergonControllerFooEditSave extends ItemControllerSave {
    public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            // request key => [JInput filter, default, normalisation rules, target JTable name]
            'id'        => array('INT',    0,  array(),                              'foos'),
            'surname'   => array('STRING', '', array('nogreekaccent','upper','trim'), 'foos'),
            'isActive'  => array('BOOLEAN',0,  array(),                              'foos'),
        );
        parent::__construct($input, $app);
    }
}
```

- `setSubmitedValues('formData')` reads **only** the whitelisted keys. On the first non-null value it runs `JSession::checkToken($method)`. It normalises with `CommonUtils::normData()`: rules are `upper`, `lower`, `trim`, `nowhitespace`, `nospaces`, `numeric` and `nogreekaccent` (unknown rules such as `singlespaces` are silently ignored). A missing `BOOLEAN` becomes `0`. Each value is synced with the session (`CommonUtils::syncValueWithSession`), and the result is grouped as `formData[tableName][key]`.
- `ModelSave::setState()` creates `JTable::getInstance($tableName, 'Table')` for each group whose file exists in `administrator/.../models/tables/{tableName}.php`, binds the data into `$this->tables[$tableName]`, and keeps the raw array in `$this->data`. **Your save model then performs the `store()`** and sets `errors` or `id` on the state.
- `ItemControllerSave::setRedirect()`: on errors it queues them and goes to `view={controller minus "save"}`. On success it shows `COM_ELG_SUBMIT_SUCCESS` and goes to `view={controller minus "editsave"}&id={state id}`. Override `setRedirect()` for other targets, which is common for project sub-items that redirect to `view=project&id={idProject}#projectSteps`.
- `ModelSave2` is a variant that only uses `JTable::getInstance($tableName)`. `modesave2.php` is a typo duplicate.

## Other controller types

| Base | Use |
|---|---|
| `ItemControllerDelete` (extends `ItemControllerView`) | Renders a delete view; adds `basicData['delPrev']` |
| `JoomlaDownload` (abstract, `JControllerBase`) | Streams a file through `views/download/view.download.php`; controllers call `exit()` after `render()` (`downloadcontract`, `downloadproposal`, `downloadprotocol`) |
| `ElgergonControllerAjaxProxy` | `controller=ajaxproxy&view=V[&model=M]&format=ajax&data[..]=..`: builds a `JRegistry` from `data[]`, calls `model->setState()`, and echoes `view->render()` |
| `ElgergonControllerJSONProxy` | `controller=jsonproxy&model=M&data[..]=..`: `echo new JResponseJson($model->getState())` |
| Plain `JControllerBase` controllers | Imports and exports (`import`, `importcalls`, `importmaterials`, `importstepphotos`, `importthermalphotos`, `exportinstallments`, `exportlampsresponse`), file generation (`makefiles`, `filemake`, `proposalmakefile`, `contractmakefile`, `protocolmakefile`), and maintenance (`fiximages`) |

Proxy endpoints instantiate models chosen by request parameters (`getWord`-filtered and `file_exists`-checked). Treat any new model reachable through them as a public endpoint: validate its state inputs.

## Dispatch-by-file-name extension points

| Resolver | File pattern | Fallback |
|---|---|---|
| `ModelSaveStep::saveStep($idStep, ...)` | `models/savestepstate{idStep}.php` → `SaveStepState{id}::saveStep()` (implements `ISaveStep`) | none (it fatals), so the file must exist |
| `NotificatorImmediatelyFactory::getNotificator($idProjectProjectState)` | `libraries/joomla/notifications/notificatorimmediatelyst{idProjectStep}.php` | `notificatorimmediatelyimplementation.php` if the step's `idStepType == 2`, otherwise `notificatorimmediately.php` |
| `ElgNotifier::notify()` (`models/notifier.php`) | `models/notifier{idType}.php` | `notifier16.php` |
| `Transformer::transform($table, $action)` | `models/transform{action}.php` (`cancel`, `suspend`, `reset`) | returns `false` |
| `models/makefiles.php` | `models/makefilespt{idProjectType}.php` | generic code |
| `controllers/filemake.php` | `models/filemakeft{idFileType}.php` | `models/filemake.php` |
| Per-type model variants | `proposalcost16.php`, `proposaldiscountedit16.php` / `17.php`, `dbfilespt16.php` / `17.php` | base model |

## Document generation

- **TinyButStrong / OpenTBS** merges `.odt` and `.xlsx` templates in `media/com_elgergon/proposalstemplates/` (not in git): proposals, contracts, warranties (`thermoprosopis_warranty.odt`, `lamp_guarantee.odt`), delivery protocols (`protocol_of_complete.odt`), refund letters, `energytemplate.xlsx`, and others. TBS is also used to render HTML e-mail templates (`layouts/notificationmail_tmpl*.html`) and some layouts.
- Generated files are stored under `images/elgergon/{files,contracts,docs,...}/`. Build paths with `DataUtils::getDirectory2Save($type, $idProject)`, `getFileBaseDirectory()`, `getFileBaseUrl()` and `makePath()`. The DB stores paths relative to `JPATH_SITE`.
- Spout (`libraries/php/spout`) reads and writes xlsx for imports and exports.

## Front-end

- The JS and CSS live in `media/com_elgergon/` (not in git): `site.js`, jQuery plugins (validationEngine with Greek locale, jec, bootstrap-datetimepicker with Greek locale), `dust-core` client templates (`optionstemplate.js`) and `site.stylesheet.css`. Views add them with `JHtml::script()` and `JHtml::stylesheet()`.
- Views pass data to JS by `JFactory::getDocument()->addScriptDeclaration("var x = " . json_encode($data) . ";")`.
- The site template is `templates/sj_joomla3` (tracked CSS, JS and HTML overrides for core modules and `com_content`/`com_contact`).
- Layouts use Bootstrap 2 classes (Joomla 3) plus component classes: root `div.elg`, `fieldset.three-columns` and `no-print`.
