# com_elgergon database

Read [AGENTS.md](../../AGENTS.md) first.

- MySQL/MariaDB through Joomla's `JDatabaseDriver` (`mysqli`). Always write the table prefix as `#__`; the real prefix (`haedf_`) is set in `configuration.php`.
- **There is no schema file, install SQL or migration system** in the repo. The schema is known only from JTable classes (column lists as `var $col`), JForm XML field names and queries. Schema changes have to be applied to the DB by hand. When a change needs one, include the SQL in your report.
- About 178 distinct `#__elg_*` tables are referenced. One stray table uses another prefix: `#__el_koufoma_order` (`koufomataorder.php`).
- Joomla core tables used: `#__users`, `#__user_usergroup_map`, `#__usergroups`, and user custom fields (`com_users.user` through `FieldsHelper`).

## Querying conventions

```php
$db    = JFactory::getDbo();              // inside JModelDatabase: $this->getDb()
$query = $db->getQuery(true)
    ->select('p.id, p.idProjectType, c.surname')
    ->from('#__elg_ergon_projects p')
    ->innerJoin('#__elg_ergon_customers c ON c.id = p.idCustomer')
    ->where('p.id = ' . (int) $idProject);     // cast or $db->quote() — legacy code often doesn't
$db->setQuery($query);
$row = $db->loadObject();                 // loadObjectList / loadRowList / loadAssocList / loadResult
```

- Writes go through JTable (`bind` → `store`, errors from `getErrors()`) or `$db->insertObject('#__table', $obj)` / `$db->insertid()`.
- Column naming is camelCase, with foreign keys written as `id{Entity}` (`idProject`, `idProjectState`, `idCustomer`, `idProjectType`, `idUser`, ...). Timestamps include `dateCreated` (set in JTable constructors when there is no ID), `stateDate`, `stateRecordedDate` and `startDate`/`endDate`.
- Several JTable constructors set default values such as `dateCreated = date('Y-m-d H:i:s')`.

## JTable class naming

| Prefix | Load with | Examples |
|---|---|---|
| `Table{Name}` | `JTable::getInstance('name', 'Table')` | `TableCustomers`, `TableProjects`, `TableProjectsStates`, `TableCalls`, `TableSheet`, most `TableData*` |
| `JTable{Name}` | `JTable::getInstance('name')` | `JTableProposal`, `JTableContract`, `JTableJobDeal`, `JTableImplementation*`, `JTablePayment`, `JTableNotification*`, `JTablePM*`, `JTableAfterSales*` |
| Base classes | n/a | `JTableELG` (`elg.php`, adds `insertWithPrimaryKey()`), `JTableDataTechnician` (`datatechnician.php`: shared columns `idAppointmentType`, `appointmentDate`, `appointmentDateTo`, `idNextStep`, `sendMail`, `sendFax`, `sendAddress`) |

A few tables have two JTable files: `projects_projectsstates.php` and `projectsstates.php`, `contractlabordate.php` and `contractlabordates.php`, `externalpartner.php`, `externalpartners.php` and `partner.php`, `buildingmaterial.php` and `buildingmaterials.php`, `hypsometries.php` and `datahypsometries_.php` (backup). Grep for which one the code you're touching uses.

## Table families

### Core entities
| Table | JTable file | Notes |
|---|---|---|
| `#__elg_ergon_customers` | `customers.php` | Customer master |
| `#__elg_ergon_projects` | `projects.php` | Project master (`idCustomer`, `idProjectType`, partners, salesman, bank, financial program) |
| `#__elg_ergon_projects_projectsstates` | `projectsstates.php` | **Step instances**: the most-referenced table (`idProject`, `idProjectStep`, `idProjectStepState`, `stateDate`, `stateComments`) |
| `#__elg_ergon_projectsteps`, `#__elg_ergon_stepstates`, `#__elg_ergon_projectnextsteps`, `#__elg_ergon_projectstep_projecttype`, `#__elg_ergon_projecttypes` | n/a | Workflow lookups |
| `#__elg_ergon_project_visithours`, `#__elg_ergon_projectsstates_obstacles`, `#__elg_ergon_projectobstacles` | `visithours.php`, `projectobstacles.php` | Project details |
| `#__elg_ergon_project_financial_rel`, `#__elg_financial_detail*` | `financialdetailproperty.php` | Financial data per project |

### Per-step data (`#__elg_ergon_projectstates_*`)
All keyed by the step-instance ID:
- Technician and survey data: `_data_{aluminium, dryasphaltic, drybasement, eshop, existingproblem, floorelevation, gutters, hotel, lamp, lamp_detail, natgaz, power, stampedfloors, techcommon, thermal_common, thermalcheck, thermaldoma, thermalfaces, thermalpump, vatodoma, wholesales, znx}`
- `_hypsometries` (measurements), `_photos`, `_sheets`, `_calls`
- `_proposals`, `_proposal_system_rel`, `_jobdeals`, `_jobdeals_payments`, `_contract`, `_contract_labordate`, `_protocol`
- `_implementation`, `_implementation_material`, `_implementation_personnel`, plus `#__elg_ergon_projectstate_implementation_packet` (note the singular `projectstate`)

### Commercial and finance
`#__elg_ergon_proposal`, `proposaltype`, `proposaltype_projecttype`, `proposal_system`, `proposal_system_category`, `proposalrank`, `proposal_clima_rel`. Also `#__elg_deal_settlement`, `#__elg_deal_settlement_installment`, `#__elg_deal_proposal_discount`, `#__elg_deal_payment_connection`, `#__elg_deal_invoice_type`, `#__elg_invoicetype`, `#__elg_ergon_paymenttypes`, `paymentoptions`, `paymentattributes`, `#__elg_work_payment`, `#__elg_work_payment_connection`, `#__elg_ergon_personnel_salaries`, `#__elg_ergon_personnel`, `personnelspecialities`.

### After-sales
`#__elg_ergon_aftersales_{drybasement, floorelevation, gutter, protocol, stampedfloor, support, thermalface}`, `#__elg_ergon_aftersalestypes`, `#__elg_ergon_aftersales_projecttypes`.

### Communication
- Notifications: `#__elg_ergon_notification`, `_notification_delivery`, `_notification_delivery_mail`, `_notification_type`, `_notification_type_usergroup`
- Private messages: `#__elg_pm`, `#__elg_pm_body`, `#__elg_pm_connection`, `#__elg_pm_reciever` (sic), `#__elg_pm_reply`, `#__elg_pmsystemmail`
- Calls: `#__elg_ergon_calls_import`

### Materials, partners, people
`#__elg_ergon_material`, `materialunit`, `material_projecttype`, `materialtoimport`, `buildingmaterial(s)`. Also `#__elg_ergon_externalpartners`, `partnertypes`, `projectroles`, `#__elg_energy_inspectors`, `#__elg_ergon_thermalorganisations`.

### Lookups (small reference tables, typically `id` + label + `ordering`)
- Geography: `#__elg_geo_counties`, `#__elg_geo_municipalities`, `#__elg_geo_departmetns` (sic)
- Customer: `#__elg_ergon_profession`, `communicationtools`, `informationtools`, `customerinterests`
- Finance: `#__elg_banks`, `#__elg_ergon_financialsprograms`, `financialprogramstate`
- Utilities: `#__elg_power_provider`, `power_voltage`, `power_contract_category`, `#__elg_ergon_power_{type, company, merchant_type}`, `#__elg_natgaz_provider`, `#__elg_znx`, `#__elg_thermalpump`
- Technical: thermal / gutter / floor technical options (`betontype`, `braces`, `scaffoldings`, `padranks`, `faceelements`, `buildingdetails`, `fixationmethods`, `glasstypes`, `frametypes`, `slopedirections`, `sloperank`, `guttersupporttypes`, `gutterobstacles`, `gutterfutureproblems`, `jointdimension`, `mastichpoint`, `epoxydpoint`, `resinoption`, `medialift`, `movetype`, `garbageplace`, `floortypes`, `insolationtypes`, `heat_system`, `cooling_system`, `insurancelabor`, `satisfactionranks`, ...)
- Appointments and partners: `#__elg_ergon_appointment_types`, `#__elg_ergon_partnertypes`

The JForm `sql*` field types (in `administrator/.../models/fields/`) and `type="sql"` fields in the form XML read these lookups directly with inline SQL in the XML `query` attribute. Grep `models/forms/*.xml` for a table name to find which form uses it.
