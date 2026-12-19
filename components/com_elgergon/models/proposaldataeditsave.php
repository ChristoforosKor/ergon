<?php

defined('_JEXEC') or die('Restricted access');
jimport('joomla.filesystem.file');
require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
// require_once JPATH_COMPONENT_SITE . '/models/makefiles.php';
require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
//require_once JPATH_COMPONENT_SITE . '/libraries/tbs/opentbs_1.9.11/tbs_plugin_opentbs.php';
require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';



use Joomla\Registry\Registry;

/**
 * Save proposal.
 * @package e-logism.joomla.ergon.site
 * @subpackage models
 * @author Christoforos J. Korifidis.
 */
class ElgergonModelProposalDataEditSave extends JModelDatabase {

    function setState(JRegistry $state) {
        $project_proposal_id = $state->get('project_proposal_id');
        $db = $this->getDb();

        $proposalTemplate = $this->getProposalTemplate($db, $project_proposal_id);
        if ($proposalTemplate == ''):
            return;
        endif;
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $step2id = $this->getStep2Id($db, $project_proposal_id);
        $thermalSelections = DataUtils::getThermalCommon($db, $step2id);
        if ($proposalTemplate === '110.20' || $proposalTemplate === '110.10') // aluminium
        {
            $savedTemplate = $this->getSavedTemplate($db, $project_proposal_id);
            if ($savedTemplate == ''):
                return 'No saved template found';
            endif;
            require_once JPATH_COMPONENT_SITE . '/models/koufomataorder.php';
            $model = new ElgergonModelKoufomataOrder($state, $db);
            $data = $model->getState()->get('data') ['koufomata_order'];
            $thermalSelections = DataUtils::getThermalCommon($db, $step2id);

            $this->updateTemplateKoufomata($db, $savedTemplate, $data, $thermalSelections);
        }
        else
        {
            if ($proposalTemplate !== '120.10') {
                $templateFile = JPATH_COMPONENT_ADMINISTRATOR . '/thermaldata/thermal_' . $proposalTemplate . '.ini';
                if (file_exists($templateFile)) {
                    $templateConfig = parse_ini_file(JPATH_COMPONENT_ADMINISTRATOR . '/thermaldata/thermal_' . $proposalTemplate . '.ini');
                } else {
                    $templateConfig = [
                        'co_year' => 0
                        , 'co_u_nowall' => 0
                        , 'u_loss_no_insulated_wal_year_per_m2' => 0
                        , 'cool_load_no_insulated_wall_year_per_m2' => 0
                        , 'calc_coef' => 0
                        , 'calc_coef2' => 0
                        , 'u_coef' => 0
                    ];
                }
                $commonConfig = parse_ini_file(JPATH_COMPONENT_ADMINISTRATOR . '/thermaldata/thermalcommon.ini');
            }
            $this->deleteOldStoredSystems($db, $query, $project_proposal_id);
        }

        $query->clear();
        $query->select('project_proposal_id , city_id, bu, `by`,discount_prc, labor_cost, material_cost, total_cost')
                ->from('#__elg_ergon_proposal_clima_rel')
                ->where('project_proposal_id = ' . $state->get('project_proposal_id'));
        $db->setQuery($query);
        $pClima = $db->loadObject();
        if ($pClima == null):
            $pClima = new stdClass;
        endif;

        if ($proposalTemplate !== '120.10'):
            $pClima->city_id = $state->get('city_id');
            $pClima->bu = $state->get('bu');
            $pClima->by = $state->get('by');
            $pClima->labor_cost = 0;
            $pClima->material_cost = 0;
            $pClima->discount_prc = 0;
            $pClima->total_cost = $state->get('by');
            $pClima->selected_systems = '';
        else:
            $pClima->city_id = 0;
            $pClima->bu = 0;
            $pClima->by = 0;
            $pClima->labor_cost = $state->get('labor_cost', 0);
            $pClima->material_cost = $state->get('material_cost', 0);
            $pClima->material_cost2 = $state->get('material_cost2', 0);
            $pClima->discount_prc = $state->get('discount_prc', 0);
            $pClima->total_cost = $state->get('total_cost', 0);
            $prices = [];
            forEach ($state->get('double_quantity') as $key => $item):
                if ($item > 0):
                    $prices['p' . $key]['t2'] = $item;
                endif;
            endforeach;
            unset($item);
            unset($key);
            forEach ($state->get('triple_quantity') as $key => $item):
                if ($item > 0):
                    $prices['p' . $key]['t3'] = $item;
                endif;

            endforeach;
            unset($item);
            unset($key);
            $pClima->selected_systems = json_encode($prices);
        endif;
        if ($proposalTemplate === '90.200' || $proposalTemplate === '90.110'):
            $this->storeSelections($db, $query, $state, $project_proposal_id);
        elseif ($proposalTemplate !== '120.10'):
            $item = $this->getSystemByTemplate($db, $query, $proposalTemplate);
            if ($item != null):
                $this->storeSelectionByTemplate($db, $query, $state, $project_proposal_id, $item);
                $pClima->selected_systems = $item['id'];
            endif;
        endif;

        if (isset($pClima->project_proposal_id)):
            $db->updateObject('#__elg_ergon_proposal_clima_rel', $pClima, 'project_proposal_id');
        else:
            $pClima->project_proposal_id = $state->get('project_proposal_id');
            $db->insertObject('#__elg_ergon_proposal_clima_rel', $pClima, 'project_proposal_id');
        endif;

        if ($proposalTemplate == '120.10'):
            $this->updateTemplateZNX($db, $project_proposal_id, $pClima, $prices, $step2id);
        else:

            $this->updateTemplate($db, $project_proposal_id, $proposalTemplate, $commonConfig, $templateConfig, $step2id);
        endif;
        parent::setState($state);
    }

    private function updateTemplateZNX($db, $project_proposal_id, $clima, $selections, $step2id) {
        $savedTemplate = $this->getSavedTemplate($db, $project_proposal_id);
        if ($savedTemplate == ''):
            return 'No saved template found';
        endif;
        $thermalSelections = DataUtils::getThermalCommon($db, $step2id);
        $tbs = new clsTinyButStrong;
        $tbs->Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs->LoadTemplate(JPATH_SITE . '/' . $savedTemplate, OPENTBS_ALREADY_UTF8);

        $tbs->MergeField('p', $thermalSelections);
        $tbs->MergeField('c', $clima);
        $zs = DataUtils::getZnxSystems($db, $project_proposal_id);
        $res = [];
        for ($i = count($zs) - 1; $i > -1; $i--):
            if (isset($selections['p' . $zs[$i]['id']])):
                if ($selections['p' . $zs[$i]['id']] ['t2'] > 0):
                    $zs[$i]['quantity_double'] = $selections['p' . $zs[$i]['id']] ['t2'];
                    $zs[$i]['price_double'] = $clima->material_cost2;
                    $zs[$i]['quantity_triple'] = '';
                    $zs[$i]['price_triple'] = '';
                    $res[] = $zs[$i];
                elseif ($selections['p' . $zs[$i]['id']] ['t3'] > 0):
                    $zs[$i]['quantity_double'] = '';
                    $zs[$i]['price_double'] = '';
                    $zs[$i]['quantity_triple'] = $selections['p' . $zs[$i]['id']] ['t3'];
                    $zs[$i]['price_triple'] = $clima->material_cost2;
                    $res[] = $zs[$i];
                else:
                    $zs[$i]['quantity_double'] = '';
                    $zs[$i]['price_double'] = '';
                    $zs[$i]['quantity_triple'] = '';
                    $zs[$i]['price_triple'] = '';
                endif;
            endif;

        endfor;
        $tbs->MergeBlock('zs', $res);
        $tbs->Show(OPENTBS_DOWNLOAD);
        exit;
    }

    private function updateTemplateKoufomata($db, $template, $data, $thermalSelections) {
        $tbs = new clsTinyButStrong;
        $tbs->Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs->LoadTemplate(JPATH_SITE . '/' . $template, OPENTBS_ALREADY_UTF8);
        $yes = JText::_('JYes');
        $no = JText::_('JNo');
        $tbs->MergeField('p', $thermalSelections);

        $tmplData = array_map(function ($item) use ($yes, $no) {
            if ($item['isDroped'] === 0):
                $item['isDroppedYN'] = $no;
            else:
                $item['isDroppedYN'] = $yes;
            endif;
            return $item;
        }, $data);
        $s = [];
        $s['order_total'] = array_reduce($tmplData, function ($a, $b) {
            return $a + $b['price'];
        }, 0);
        $tbs->MergeField('s', $s);
        $tbs->MergeBlock('a', $tmplData);
        $tbs->Show(OPENTBS_DOWNLOAD);
        exit;
    }

    private function updateTemplate($db, $project_proposal_id, $proposalTemplate, $commonConfig, $templateConfig, $step2id) {

//        var_dump($proposalTemplate);
//        exit;
        $savedTemplate = $this->getSavedTemplate($db, $project_proposal_id);
        if ($savedTemplate == ''):
            return 'No saved template found';
        endif;
        try {
            $hyps = DataUtils::getSumHypsometries($step2id, $db);
            if ($proposalTemplate === '90.200' || $proposalTemplate === '90.110'):
                $wallArea = ( isset($hyps[7]) ? $hyps[7][0] : 0 );
            else:
                $wallArea = ( isset($hyps[5]) ? $hyps[5][0] : 0 );  //$hyps[5][0]; //array_filter (
            endif;
            $tbs = new clsTinyButStrong;
            $tbs->Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
            $tbs->LoadTemplate(JPATH_SITE . '/' . $savedTemplate, OPENTBS_ALREADY_UTF8);
        } catch (Exception $ex) {
            return [];
        }


        if ($proposalTemplate === '90.200' || $proposalTemplate === '90.110'):
            $sd = $this->getListSystem($db, $project_proposal_id);
            $tbs->MergeBlock('sd', $sd);
        endif;
        $query = $db->getQuery(true);
        $query->clear();
        $db->setQuery($query);
        $query->select('id,idPhotoType, photoExt, photoFolder')
                ->from('#__elg_ergon_projectstates_photos')
                ->where('idProjectState = ' . $step2id . ' and idPhotoType in (119, 120, 121) ');
        $img = [];
        $img['view'] = '';
        $img['thermal'] = '';
        $img['map'] = '';
        forEach ($db->loadAssocList() as $item):
            if ($item['idPhotoType'] === '119'):
                $img['view'] = JPATH_SITE . '/images/elgergon/' . $item['photoFolder'] . '/' . $item['id'] . '.' . $item['photoExt'];
            elseif ($item['idPhotoType'] === '120'):
                $img['thermal'] = JPATH_SITE . '/images/elgergon/' . $item['photoFolder'] . '/' . $item['id'] . '.' . $item['photoExt'];
            elseif ($item['idPhotoType'] === '121'):
                $img['map'] = JPATH_SITE . '/images/elgergon/' . $item['photoFolder'] . '/' . $item['id'] . '.' . $item['photoExt'];
            endif;
        endforeach;
        unset($item);

        $tbs->MergeField('imgs', $img);
        $climaData = DataUtils::getProposalClima($this->getDb(), $project_proposal_id);

        $thermalSelections = DataUtils::getThermalCommon($db, $step2id);
        if (!isset($thermalSelections['power_provider'])) {
            $thermalSelections['power_provider'] = '';
        }
        if (!isset($thermalSelections['natgaz_provider'])) {
            $thermalSelections['natgaz_provider'] = '';
        }
        if ($proposalTemplate === '90.200' || $proposalTemplate === '10.100' || $proposalTemplate === '90.110'):
            $l = 0.033;
        elseif ($proposalTemplate === '10.60') :
            $l = 0.037;
        else:
            $l = 0;
        endif;
        $thermalSelections['l'] = $l;
        if ( !isset($thermalSelections['construction_year']) ) {
            $thermalSelections['construction_year'] = '';
        }
        $tbs->MergeField('p', $thermalSelections);
        
        $systemsSelected = $this->getSystemsSelected($db, $project_proposal_id);
        $en = $this->energyAnalysis($climaData, $thermalSelections, $wallArea, $commonConfig, $templateConfig);
        $tbs->MergeField('en', $en);
        $tbs->MergeBlock('c', $systemsSelected);
        $costs = [];
        $graphData = [];
        if ($proposalTemplate === '90.200' || $proposalTemplate === '90.110'):
            $graphYears = 20;
        else:
            $graphYears = 15;
        endif;

        if ($proposalTemplate !== '90.110' && $proposalTemplate !== '10.120' && $proposalTemplate !== '50.11'):
            forEach ($systemsSelected as $system):

                $cost = $this->costAnalysis($en['totalCost'], $system, $thermalSelections, $climaData, $wallArea, $commonConfig, $templateConfig, $proposalTemplate);

                $gd = $this->getGraphData($graphYears, $cost['yearProfit'], $system['final_price']);
                $keys = array_keys($gd);
                $key = $keys[count($keys) - 1];
                $cost['final_profit'] = $gd[$key];
                $costs[] = $cost;

                if ($system['final_selection'] > 0):
                    $graphData[] = $gd;
                endif;

            endforeach;
            unset($system);
            $tbs->MergeBlock('ca', $costs);

            $ChartNameOrNum = 'SelectedSystems';
            $l = count($graphData);
            for ($i = 0; $i < $l; $i++):
                $SeriesNameOrNum = 'Column' . $i;
                $xAxis = array_keys($graphData[$i]);
                $values = array_values($graphData[$i]);
                $NewValues = [$xAxis, $values];
                $NewLegend = $systemsSelected[$i]['thermal_insulation'] . ' (' . $systemsSelected[$i]['code'] . ')';
                //     $tbs -> PlugIn(OPENTBS_CHART, $ChartNameOrNum, $SeriesNameOrNum, $NewValues, $NewLegend);
            endfor;
        endif;
        $tbs->Show(OPENTBS_DOWNLOAD, $savedTemplate);
        exit;
    }

    private function energyAnalysis($climaData, $thermalSelections, $wallArea, $commonConfig, $configData) {

        $res = [];
        $res['yearThermalLoss'] = $configData['u_loss_no_insulated_wal_year_per_m2'] * $wallArea;
        $res['yearCoolLoad'] = $configData['cool_load_no_insulated_wall_year_per_m2'] * $wallArea;
        $res['yearOilNeeds'] = round($climaData['bu'] * ( $configData['calc_coef2'] / 7820) * $wallArea, 2);
        $res['yearGazNeeds'] = round($climaData['bu'] * ( $configData['calc_coef2'] / 9600 ) * $wallArea, 2);
        $res['yearPelletNeeds'] = round($climaData['bu'] * ($configData['calc_coef2'] / 3660 ) * $wallArea, 2);
        $res['yearNeedPowerForHeatPumper'] = round($climaData['bu'] * ( $configData['calc_coef2'] / 4200) * $wallArea, 2);
        $res['yearNeedPowerForCoolingPumper'] = round($climaData['by'] * ( $configData['calc_coef2'] / 3800) * $wallArea, 2);
        $res['yearNeedPowerForClimaCooling'] = round($climaData['by'] * ($configData['calc_coef2'] / 2200) * $wallArea, 2);
        $res['yearNeedPowerForClimaHeat'] = round($climaData['bu'] * ($configData['calc_coef2'] / 2500) * $wallArea, 2);

        $res['oilCost'] = $commonConfig['oil_cost'];
        $res['yearCostOil'] = round($res['yearOilNeeds'] * $res['oilCost'], 0);
        $res['gazCost'] = $commonConfig['gaz_cost'];
        $res['yearCostGaz'] = round($res['yearGazNeeds'] * $res['gazCost'], 0);
        $res['pelletCost'] = $commonConfig['pellet_cost'];
        $res['yearCostPellet'] = round($res['yearPelletNeeds'] * $res['pelletCost'], 0);
        $res['electricityCost'] = $commonConfig['electricity_cost'];
        $res['yearPowerPumberHeatCost'] = round($res['yearNeedPowerForHeatPumper'] * $res['electricityCost'], 0);
        $res['yearPowerPumberCoolCost'] = round($res['yearNeedPowerForCoolingPumper'] * $res['electricityCost'], 0);
        $res['yearPowerNeedCoolingClimaCost'] = round($res['yearNeedPowerForClimaCooling'] * $res['electricityCost'], 0);
        $res['yearPowerNeedHeatClimaCost'] = round($res['yearNeedPowerForClimaHeat'] * $res['electricityCost'], 0);

        if ($thermalSelections != null) :
            if (!isset($thermalSelections['heat_system_id'])):
                $thermalSelections['heat_system_id'] = null;
            endif;
            switch ($thermalSelections['heat_system_id']):
                case 1:
                    $res['thermalCost'] = $res['yearCostOil'];
                    break;
                case 2:
                    $res['thermalCost'] = $res['yearCostGaz'];
                    break;
                case 3:
                    $res['thermalCost'] = $res['yearCostPellet'];
                    break;
                case 4:
                    $res['thermalCost'] = $res['yearPowerPumberHeatCost'];
                    break;
                case 5:
                    $res['thermalCost'] = $res['yearPowerNeedHeatClimaCost'];
                    break;
                default:
                    $res['thermalCost'] = 0;
            endswitch;

            if (!isset($thermalSelections['cooling_system_id'])):
                $thermalSelections['cooling_system_id'] = null;
            endif;

            switch ($thermalSelections['cooling_system_id']):

                case 1:
                    $res['coolingCost'] = $res['yearPowerPumberCoolCost'];
                    break;
                case 2:
                    $res['coolingCost'] = $res['yearPowerNeedCoolingClimaCost'];
                    break;
                default:
                    $res['coolingCost'] = 0;
            endswitch;
        else:
            $res['thermalCost'] = 0;
            $res['coolingCost'] = 0;
        endif;
        $res['totalCost'] = $res['thermalCost'] + $res['coolingCost'];
        return $res;
    }

    private function getStep2Id($db, $project_proposal_id) {
        $query = $db->getQuery(true);

        $query->select('distinct ps1.id')
                ->from('#__elg_ergon_projects_projectsstates ps1')
                ->innerJoin(' ( select ps.idProject
                    from #__elg_ergon_projects_projectsstates ps
                    inner join #__elg_ergon_projectstates_proposals pro on ps.id = pro.idProjectState and pro.id = ' . $project_proposal_id
                        . ' ) as ppr on ps1.idProject = ppr.idProject and ps1.idProjectStep = 2');
        return $db->setQuery($query)->loadResult();
    }

    private function getSystemsSelected($db, $proposal_id) {
        $query = $db->getQuery(true);
        $query->clear();
        $query->select("rel.id, rel.project_proposal_id, rel.proposal_system_id, rel.final_selection, rel.isolation_thick, rel.final_price"
                        . ", ps.thermal_insulation, ps.L, rel.felizol_thick, ps.thermal_insulation,  ps.id as code ")
                ->from('#__elg_ergon_projectstates_proposal_system_rel rel')
                ->innerJoin('#__elg_ergon_proposal_system ps on rel.proposal_system_id = ps.id and project_proposal_id  = ' . $proposal_id);

        return $db->setQuery($query)->loadAssocList();
    }

    private function costAnalysis($oldCost, $systemSelected, $thermalSelections, $climaData, $wallArea, $commnConfig, $configData, $proposalTemplate) {

        $res = [];
        $res['thick'] = $systemSelected['isolation_thick'];
        $res['felizol'] = $systemSelected['felizol_thick'];
        $res['yearNoInsulationCost'] = $oldCost;

        if ($proposalTemplate === '10.100'):
            //echo $configData['u_coef'], '-', $thermalSelections['l'], '-',$systemSelected['L'];
            $U = round(1 / ( (1 / $configData['u_coef'] ) + ( ( $systemSelected['felizol_thick'] / 100) / $thermalSelections['l'] ) + ( ( $res['thick'] / 100) / $systemSelected['L'] ) ), 2);
        elseif ($proposalTemplate === '10.60'):
            $U = round(1 / ( (1 / $configData['u_coef'] ) + ( ( $systemSelected['felizol_thick'] / 100) / ($thermalSelections['l'] * 1.49) ) + ( ( $res['thick'] / 100) / $systemSelected['L'] ) ), 2);
        elseif ($proposalTemplate === '90.200'):
            $U = round(1 / ( ( 1 / $configData['u_coef'] ) + ( ( $res['felizol'] / 100 ) / $systemSelected['L'] ) ), 2);
        else:
            $U = round(1 / ( ( 1 / $configData['u_coef'] ) + ( ( $res['thick'] / 100 ) / $systemSelected['L'] ) ), 2);
        endif;

        if ($thermalSelections != null) :
            switch ($thermalSelections['heat_system_id']):
                case 1:
                    $thermalCoef = 7820;
                    $thermalUnitCost = $commnConfig['oil_cost'];
                    break;
                case 2:
                    $thermalCoef = 9600;
                    $thermalUnitCost = $commnConfig['gaz_cost'];
                    break;
                case 3:
                    $thermalCoef = 3660;
                    $thermalUnitCost = $commnConfig['pellet_cost'];
                    break;
                case 4:
                    $thermalCoef = 4200;
                    $thermalUnitCost = $commnConfig['electricity_cost'];
                    break;
                case 5:
                    $thermalCoef = 2200;
                    $thermalUnitCost = $commnConfig['electricity_cost'];
                    break;
                default:
                    $thermalCoef = 0;
                    $thermalUnitCost = 0;
            endswitch;

            switch ($thermalSelections['cooling_system_id']):
                case 1:
                    $coolingCoef = 3800;
                    $coolingUnitCost = $commnConfig['electricity_cost'];
                    break;
                case 2:
                    $coolingCoef = 2200;
                    $coolingUnitCost = $commnConfig['electricity_cost'];
                    break;
                default:
                    $coolingCoef = 0;
                    $coolingUnitCost = 0;
            endswitch;
        else:
            $thermalCoef = 0;
            $coolingCoef = 0;
            $thermalUnitCost = 0;
            $coolingUnitCost = 0;
        endif;
        if ( $thermalCoef > 0 )
        {
            $yearThermalCost = round($climaData['bu'] * ($U * $configData['calc_coef'] / $thermalCoef) * $thermalUnitCost * $wallArea, 0);
        }
        else 
        {
            $yearThermalCost = 0;
        }
        if ( $coolingCoef > 0 )
        {

            $yearCoolingCost = round($climaData['by'] * ($U * $configData['calc_coef'] / $coolingCoef ) * $coolingUnitCost * $wallArea, 0);
        }
        else 
        {
            $yearCoolingCost = 0;
        }
        $res['yearNewCost'] = $yearThermalCost + $yearCoolingCost;
        $res['yearProfit'] = round($res['yearNoInsulationCost'] - $res['yearNewCost'], 1);
        if( $res['yearProfit'] > 0 ) {
            $res['evenPoint'] = round($systemSelected['final_price'] / $res['yearProfit'], 1);
        }
        else
        {
            $res['evenPoint'] = 0;
        }
        
        $res['efficiency'] = round(100 * $res['yearProfit'] / $systemSelected['final_price'], 2);
        $res['system'] = $systemSelected['thermal_insulation'] . ' (' . $systemSelected['code'] . ')';
        return $res;
    }

    private function getGraphData($years, $yearProfit, $initCost) {
        $res = [];
        for ($x = 0; $x <= $years; $x++):
            $key = ($x === 0 ? 'Έναρξη' : $x . ' Έτος');
            $res [$key] = ($yearProfit * $x) - $initCost;
        endfor;
        return $res;
    }

    private function getProposalTemplate($db, $project_proposal_id) {
        $query = $db->getQuery(true);
        $query->select('proposalTitle')
                ->from('#__elg_ergon_projectstates_proposals')
                ->where('id = ' . $project_proposal_id);
        $proposal = $db->setQuery($query)->loadResult();
        if ($proposal == ''):
            return '';
        else:
            $proposalCodeID = explode('.', $proposal)[0];
        endif;
        //$proposalCodeID = DataUtils::getProposalIDCode($db, $project_proposal_id);
        $query->clear();
        $query->select("concat(pt.proposalCode,'.', p.proposalCode)")
                ->from('#__elg_ergon_proposaltype pt')
                ->innerJoin('#__elg_ergon_proposal p on p.idProposalType = pt.id and p.proposal like ' . $db->quote($proposalCodeID . '%'));
        return $db->setQuery($query)->loadResult();
    }

    private function getListSystem($db, $project_proposal_id) {
        $query = $db->getQuery(true);
        $query->select('s.id, s.category_id, c.category, s.glue, s.thermal_insulation, s.basic_layer, s.coating, srel.final_selection, srel.id as selection_id, pp.proposalFile')
                ->from('#__elg_ergon_proposal_system s')
                ->innerJoin('#__elg_ergon_proposal_system_category c on s.category_id = c.id')
                ->innerJoin('#__elg_ergon_projectstates_proposal_system_rel srel on srel.proposal_system_id = s.id ')
                ->innerJoin('#__elg_ergon_projectstates_proposals pp on pp.id = srel.project_proposal_id and pp.id =' . $project_proposal_id)
                ->order('category_id');

        return $db->setQuery($query)->loadAssocList();
    }

    private function getSavedTemplate($db, $project_proposal_id) {
        $query = $db->getQuery(true);
        $query->select('proposalFile')
                ->from('#__elg_ergon_projectstates_proposals')
                ->where('id = ' . $project_proposal_id);
        return $db->setQuery($query)->loadResult();
    }

    private function deleteOldStoredSystems($db, $query, $project_proposal_id) {
        $query->clear();
        $query->delete('#__elg_ergon_projectstates_proposal_system_rel')->where('project_proposal_id = ' . $project_proposal_id);
        return $db->execute();
    }

    private function storeSelections($db, $query, $state, $project_proposal_id) {
        $final_price = $state->get('final_price');
        $final_selection = $state->get('final_selection');
        $rel = new stdClass();
        foreach ($state->get('selection') as $item):
            $rel->id = null;
            $rel->proposal_system_id = $item;
            $rel->final_selection = ( $final_selection == $item ? $final_selection : 0 );
            $rel->project_proposal_id = $project_proposal_id;
            $rel->final_price = $final_price[$item];
            $rel->isolation_thick = $state->get('isolation_thick');
            $rel->felizol_thick = $state->get('felizol_thick');
            $query->clear();
            $db->insertObject('#__elg_ergon_projectstates_proposal_system_rel', $rel);
        endforeach;
        unset($item);
    }

    private function storeSelectionByTemplate($db, $query, $state, $project_proposal_id, $item) {
        $rel = new stdClass();
        $rel->id = null;
        $rel->proposal_system_id = $item['id'];
        $rel->final_selection = $item['id'];
        $rel->project_proposal_id = $project_proposal_id;
        $rel->final_price = $state->get('total_cost');
        $rel->isolation_thick = $state->get('isolation_thick');
        $rel->felizol_thick = $state->get('felizol_thick');
        $query->clear();
        return $db->insertObject('#__elg_ergon_projectstates_proposal_system_rel', $rel);
    }

    private function getSystemByTemplate($db, $query, $proposal_template) {
        $query->clear();
        $query->select('id, category_id, glue, thermal_insulation, basic_layer, coating, L')
                ->from('#__elg_ergon_proposal_system ')
                ->where('glue = ' . $db->quote($proposal_template));
        return $db->loadAssoc();
    }

}
