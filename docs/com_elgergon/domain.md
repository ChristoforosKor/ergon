# com_elgergon domain model

Read [AGENTS.md](../../AGENTS.md) first. This document describes the business concepts and the numeric IDs hard-coded throughout the code.

> **Verification status.** No database was available when this was written. Meanings marked *(inferred)* come from code usage and language strings, not from lookup-table rows. When you need the authoritative label for an ID, query the lookup table named here, or ask the user.

## Glossary

| Term in code | Meaning |
|---|---|
| **customer** (`#__elg_ergon_customers`) | A person or company: names upper-cased without Greek accents, VAT number (`vatNo`), ID card, tax office, county and municipality |
| **project** (`#__elg_ergon_projects`) | A job for a customer, with exactly one **project type** (`idProjectType`). Links to a bank, financial program, energy inspector, salesman, builders and partners |
| **project step** (`#__elg_ergon_projectsteps`) | A stage in the project's pipeline (`idProjectStep`). `idStepType == 2` marks *implementation* steps |
| **project-project-state** (`#__elg_ergon_projects_projectsstates`, JTable `projectsstates`) | **The central fact table**: one row per step instance of a project (`idProject`, `idProjectStep`, `idProjectStepState`, `stateDate`, `stateRecordedDate`, `stateComments`). Nearly every sub-record hangs off its ID, passed around as `idProjectState`, `idProjectProjectState` or `idStep` |
| **step state** (`idProjectStepState`, `#__elg_ergon_stepstates`) | 1 = open / in progress, 3 = completed (the next step becomes available), 4 = suspended (`transformsuspend`), 5 = cancelled (`transformcancel`). 2 is also used; its meaning is not documented in code. `transformreset` sets it back to 1 |
| **appointment** | Technician or salesman visit tied to an early step (`appointmentedit`). From step 4 onwards the "add" action goes to `jobdeal` instead |
| **data\*** (`datathermalface`, `datagutter`, `datalamp`, `datapower`, `datanatgaz`, `dataznx`, `dataeshop`, ...) | Technical survey data recorded at a step, **specific to a project type**. Each has a `data{x}` view, a `data{x}edit` form, a `data{x}editsave` save, a JForm `administrator/.../forms/data{x}.xml` and a table `#__elg_ergon_projectstates_data_{x}` |
| **measurements / hypsometries** | Numeric measurements per step (`#__elg_ergon_projectstates_hypsometries`, typed by `idHypsometryType`). They are stored comma-separated and shown one per line. `Utils::getHypsometriesNL()` maps type IDs 3–28+ to form fields (`hypsometries`, `dryHeight`, `area`, `perimeter`, ...). `eq*` fields hold the formula or equation text |
| **proposal** (`#__elg_ergon_projectstates_proposals`, `#__elg_ergon_proposal`) | Commercial offer for a project. It has a type (`#__elg_ergon_proposaltype`), systems (`proposal_system`), discounts and installments, and is generated as `.odt`/`.xlsx` through TBS (`proposalmakefile`). Proposals are ranked (`DataUtils::getRankedProposalList`) |
| **sheet** | Energy data sheet ("Ενεργειακό Φύλλο") attached to a proposal or step |
| **jobdeal** (`#__elg_ergon_projectstates_jobdeals`) | The agreed deal after a proposal is accepted. Has payments (`jobdeals_payments`), settlements and installments (`#__elg_deal_settlement*`) and discounts. `jobdealfail` records a lost deal |
| **contract** (`#__elg_ergon_projectstates_contract`) | Signed contract and warranty documents with labour dates. Files are in `images/elgergon/contracts/` |
| **implementation** (`#__elg_ergon_projectstates_implementation*`) | Execution phase: packets, materials used, personnel (with salary implications) and photos. Steps follow a fixed chain per project type (`Utils::getNextImplementationStep`) and end at step **12** |
| **protocol** (`#__elg_ergon_projectstates_protocol`) | Delivery / completion protocol ("Πρωτόκολλο παράδοσης"), generated from `protocol_of_complete.odt` |
| **aftersales\*** (`#__elg_ergon_aftersales_*`) | Post-delivery support and inspection forms per work type (thermal face, gutter, stamped floor, floor elevation, dry basement, protocol, support) |
| **call** (`#__elg_ergon_projectstates_calls`, `#__elg_ergon_calls_import`) | Phone calls. A PBX export is uploaded to `images/elgergon/uploaded/calldata/` and imported by `importcalls`. `findbyphone` matches callers to customers |
| **pm** (`#__elg_pm*`) | Internal private messaging between users, optionally tied to a project (`pmproject`, `pmconversationlist*`) |
| **notification** (`#__elg_ergon_notification*`) | E-mail notifications triggered by step saves, sent to users whose groups subscribe to the notification type (`#__elg_ergon_notification_type_usergroup`) |
| **materials** (`#__elg_ergon_material`, `materialunit`, `material_projecttype`) | Material catalogue (admin: `materialsadmin*`; import: `importmaterials` / `uploadmaterials`) used by implementations and cost calculations |
| **externalpartners / partners** | Subcontractors and partners assigned to projects (`externalpartnersadmin*`, `partner*`) |
| **personnel salaries** (`#__elg_ergon_personnel_salaries`) | Salary entries and percentage-based pay derived from implementations (`personnelsalar*`, `salarytable`) |
| **tziros / statstziros** | Turnover reports and statistics |
| **projectssummary / projectsawaiting** | Dashboards and lists of projects by state |
| **koufomataorder** | Window-frame (κουφώματα) orders |
| **energyinspectors** | Energy inspectors (`#__elg_energy_inspectors`) linked to projects (energy-efficiency subsidy programs, `#__elg_ergon_financialsprograms`) |
| **kefkod** | Project code fragments concatenated for display (`DataUtils::getProjectKefKod`) |
| **municipalities / counties** (`#__elg_geo_*`) | Greek geography lookups. Typing an unknown municipality in the customer form inserts a new one (`CommonUtils::insertNewValue`) |

## Project types (`idProjectType`, table `#__elg_ergon_projecttypes`)

The labels are in the DB (`projectType` column, ordered by `ordering`). The code reveals:

| ID | Evidence |
|---|---|
| 1 | Implementation code `ΘΔΩ` (roof/terrace thermal insulation, *inferred*). Implementation chain 14 → 17 → 18 → 20 → 12 |
| 2 | Code `ΘΠΡ` (thermal façade / θερμοπρόσοψη, *inferred*). Chain 30 → 31 → 32 → 33 → 34 → 12 |
| 4 | Code `ΣΥΠ`. Chain 27 → 28 → 29 → 12 |
| 5 | Code `ΥΔΡ`. Chain 42 → 12 |
| 6, 9 | Code `ΣΑΜ`. Chains 22 → 23 → 12 and 23 → 12 |
| 7 | Code `ΥΔΑ`. Chain 24 → 25 → 26 → 12 |
| 8 | Code `ΣΤΔ`. Chain 43 → 44 → 45 → 46 → 12 |
| 10 | E-shop (`dataeshop`, `notifier10.php`, user group 25). New projects of this type start at step 2 instead of 1 (`savestepstate1.php`) |
| 15 | Code `ΣΒΔ`. Chain 35 → … → 40 → 12 |
| 16 | Lamps (`makefilespt16.php`, `proposalcost16.php`, user group 23). Chain 49 → 12 |
| 17 | Lamps, rental / private agreement (`makefilespt17.php`, lamp tables, user group 22). Chain 50 → 12 |
| 18 | User group 20 (salesmen). Chain 60 → 61 → 62 → 63 → 12 |
| 21 | Chain 70 → 12 |
| 3, 11–14, 22, 23 | Exist (they appear in authorisation lists) but have no special-cased code |

When adding a type-specific behaviour, follow the dispatch-by-file-name pattern (`...pt{idProjectType}.php`), and update the arrays in `Utils::getNextImplementationStep()` and `getPjojectTypeImplementationCode()` if the type has an implementation phase.

## Step pipeline

```
customer + project created ── step 1 (technician visit; type 10 starts at step 2)
   → 2 technician visit → 4 appointment for presentation → 5 study presentation → 6 study sent
   → (proposal / sheet / jobdeal / contract steps)
   → implementation chain for the project type (see table above)
   → 12 (completion / maintenance contracts, "Συμβόλαια συντήρησης")
   → after-sales
```

Step labels exist only for some IDs in the language file (`COM_ELGERGON_PROJECTSTEP_LEGEND_{id}`: 1, 2, 4, 5, 6, 12, 47). The rest are in `#__elg_ergon_projectsteps`. The allowed next steps are stored in `#__elg_ergon_projectnextsteps` and `#__elg_ergon_projectstep_projecttype`, and are resolved by `DataUtils::getNextStep()`, `getIdNextStep()` and `getNextStepInSequence()`.

### Saving a step

1. A step form posts to a `*editsave` controller. Its model extends `ModelSaveStep` (`models/modelsavestep.php`) or `ModelSaveStep2`.
2. `ModelSaveStep::saveStep($idStep, $projectStateTable, $state, $projectTable)` requires `models/savestepstate{idStep}.php` and calls `SaveStepState{idStep}::saveStep()` (interface `ISaveStep`). Specialised savers exist for steps 1, 2, 4, 5, 6, 7, 9, 10, 12 and 47, with `savestepstate.php` as the shared one.
3. If this was not an edit (`edit == 0`), `NotificatorImmediatelyFactory::getNotificator($projectState->id)->sendMails()` sends the step's e-mails.
4. A step's state changes (cancel / suspend / reset) go through `projectstateeditsave` → `Transformer::transform($table, $action)`.

## Notifications

- **Immediate** (on step save): `libraries/joomla/notifications/`. `Notificator` (base: inserts rows into `#__elg_ergon_notification` and `notification_delivery`, renders `layouts/notificationmail_tmpl.html` with TBS, and sends with `JFactory::getMailer()`) → `NotificatorImmediately` → per-step subclasses `NotificatorImmediatelySt4`, `St6` and `St47`, plus `NotificatorImmediatelyImplementation` for implementation steps.
- **Typed notifiers** (`models/notifier.php` → `notifier{10,16,17}.php`) handle project-type-specific mails (e-shop and lamps).
- Recipients come from users in the groups mapped to the notification type (`DataUtils::getUserNotificationTypes`, `#__elg_ergon_notification_type_usergroup`). Sent mails are logged in `#__elg_ergon_notification_delivery_mail`.
- The links in mails come from `Notificator::$linkPrefix`, which is hard-coded to an old host. Flag this; don't change it silently.

## Roles: Joomla user-group IDs used in code

Authorisation is done by checking group IDs (`JFactory::getUser()->getAuthorisedGroups()` or the cached user state `com_elgergon.user_groups`). The group names are in `#__usergroups`. The code implies:

| Group ID | Usage / inferred role |
|---|---|
| 10 | Extra project-field visibility (`layouts/projectfields.php`) |
| 11 | Project actions (commented-out checks in `layouts/project.php`) |
| 12 | "Supervisor" (comment in `customermodal.php`). Wide access: all project types (with 13); some fields are hidden from non-12 users |
| 13 | Manager or admin-level. All project types; implementation edit rights (with 14) |
| 14 | Implementation editing; customer-list privileges |
| 15 | Project-related actions |
| 17 | Salesman (`DataUtils::isSalesMan`: groups 17 or 20); has its own project-page branch |
| 19 | Lamp manager (`isLampManager`: groups exactly `[1, 2, 19]`) |
| 20 | Salesman; sees project type 18 |
| 22 | Sees project type 17 (lamp rental) |
| 23 | Sees project type 16 (lamps) |
| 24 | Sees most project types (1–9, 11–15, 18, 21–23, plus 17 if also in 22) |
| 25 | E-shop user (`isEshopUser`); sees project type 10 |
| 26 | Salesman supervisor (`isSalesManSuperVisor`) |

`DataUtils` also reads a custom **user field** (`FieldsHelper::getFields('com_users.user', ...)`) listing authorised project-type names. When that field is set, it overrides the group-based project-type list. Look for that logic around `DataUtils::getAuthorisedProjectTypes`.
