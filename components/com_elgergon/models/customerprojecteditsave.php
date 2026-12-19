<?php

/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
defined('_JEXEC') or die('Restricted access');
require JPATH_COMPONENT_SITE . '/models/modelsavestep.php';
require JPATH_COMPONENT_SITE . '/models/notifier.php';

/**
 * Customer save model.
 * @package e-logism.ergon.
 * @subpackage site.models.
 * @author Christoforos J. Korifidis.
 * 
 * @todo implement transactions
 */
class ElgergonModelCustomerProjectEditSave extends ModelSaveStep {

    function setState(JRegistry $state) {
        
        parent::setState($state);
        $dataUtils = new DataUtils();
        $jtMun = JTable::getInstance("Municipalities", 'Table');
        if (!is_numeric($this->tables['customers']->idMunicipality)):
            $values = array(
                array("municipality", $this->data->customers->idMunicipality, array('nogreekaccent', 'upper', 'trim', 'singlespaces')),
                array("idCounty", $this->tables['customers']->idCounty, array())
            );
            $idMunicipality = CommonUtils::insertNewValue($jtMun, $values);
            if ($idMunicipality > 0):
                $this->tables['customers']->idMunicipality = $idMunicipality;
            endif;
        endif;

        if ($state->get('idCustomer', 0) > 0):
            $this->tables['customers']->id = $state->get('idCustomer', 0);
        endif;
        $res = $this->tables['customers']->store();

        if (!$res):
            $state->set('errors', $this->tables['customers']->getErrors());
        else:
            $idCustomer = $this->tables['customers']->id;
            $state->set('id', $idCustomer);
            $this->tables['projects']->id = null;
            $this->tables['projects']->idCustomer = $idCustomer;
            $user = JFactory::getUser();
            if (DataUtils::isSalesMan($user) || $dataUtils -> isEshopUser() ):
                $this->tables['projects']->idSalesMan = $user->id;
            endif;

            //municipalities
            $this->tables['projects']->idMunicipalityProject = $this->tables['projects']->idMunicipalityProject;
            if (!is_numeric($this->tables['projects']->idMunicipalityProject)):
                $values = [
                    array("municipality", $this->tables['projects']->idMunicipalityProject, array('upper', 'trim', 'singlespaces')),
                    array("idCounty", $this->tables['projects']->idProjectCounty, array())
                ];
                $idMunicipality = CommonUtils::insertNewValue($jtMun, $values);
                if ($idMunicipality > 0):
                    $this->tables['projects']->idMunicipalityProject = $idMunicipality;
                endif;
            endif;


            //bank contact
            $this->tables['projects']->idBankContact = trim($this->tables['projects']->idBankContact, '"[]');
            if (!is_numeric($this->tables['projects']->idBankContact)):
                $values = [
                    array("externalPartner", $this->tables['projects']->idBankContact, array('upper', 'trim', 'singlespaces')),
                    array("idPartnerType", "1", array())
                ];
                $jtBC = JTable::getInstance("ExternalPartners", 'Table');
                $idBankContact = CommonUtils::insertNewValue($jtBC, $values);
                if ($idBankContact > 0):
                    $this->tables['projects']->idBankContact = $idBankContact;
                endif;
            endif;


            //project mechanic
            $this->tables['projects']->idProjectMechanic = trim($this->tables['projects']->idProjectMechanic, '"[]');
            if (!is_numeric($this->tables['projects']->idProjectMechanic)):
                $values = array(
                    array("externalPartner", $this->tables['projects']->idProjectMechanic, array('upper', 'trim', 'singlespaces')),
                    array("idPartnerType", "2", array())
                );
                $jtEM = JTable::getInstance("ExternalPartners", 'Table');
                $idProjectMechanic = CommonUtils::insertNewValue($jtEM, $values);
                if ($idProjectMechanic > 0):
                    $this->tables['projects']->idProjectMechanic = $idProjectMechanic;
                endif;
            endif;


            //project builder
            $this->tables['projects']->idProjectBuilder = trim($this->tables['projects']->idProjectBuilder, '"[]');
            if (!is_numeric($this->tables['projects']->idProjectBuilder)):
                $values = array(
                    array("externalPartner", $this->tables['projects']->idProjectBuilder, array('upper', 'trim', 'singlespaces')),
                    array("idPartnerType", "3", array())
                );
                $jtEB = JTable::getInstance("ExternalPartners", 'Table');
                $idProjectBuilder = CommonUtils::insertNewValue($jtEB, $values);
                if ($idProjectBuilder > 0):
                    $this->tables['projects']->idProjectBuilder = $idProjectBuilder;
                endif;
            endif;

            //project tile roof man
            $this->tables['projects']->idProjectTileRoofMan = trim($this->tables['projects']->idProjectTileRoofMan, '"[]');
            if (!is_numeric($this->tables['projects']->idProjectTileRoofMan)):
                $values = array(
                    array("externalPartner", $this->tables['projects']->idProjectTileRoofMan, array('upper', 'trim', 'singlespaces')),
                    array("idPartnerType", "4", array())
                );
                $jtER = JTable::getInstance("ExternalPartners", 'Table');
                $idProjectTileRoofMan = CommonUtils::insertNewValue($jtER, $values);
                if ($idProjectTileRoofMan > 0):
                    $this->tables['projects']->idProjectTileRoofMan = $idProjectTileRoofMan;
                endif;
            endif;

            //project plate man
            $this->tables['projects']->idProjectPlateMan = trim($this->tables['projects']->idProjectPlateMan, '"[]');
            if (!is_numeric($this->tables['projects']->idProjectPlateMan)):
                $values = array(
                    array("externalPartner", $this->tables['projects']->idProjectPlateMan, array('upper', 'trim', 'singlespaces')),
                    array("idPartnerType", "5", array())
                );
                $jtEP = JTable::getInstance("ExternalPartners", 'Table');
                $idProjectPlateMan = CommonUtils::insertNewValue($jtEP, $values);
                if ($idProjectPlateMan > 0):
                    $this->tables['projects']->idProjectPlateMan = $idProjectPlateMan;
                endif;
            endif;

            $res = $this->tables['projects']->store(true);



            if (!$res):
                $state->set('errors', $this->tables['projects']->getErrors());
            else:
                $project_id = $this->tables['projects'] -> id;
                $db = $this->getDb();
                $query = $db->getQuery(true);
                $db->setQuery($query);
               // echo json_encode ($this->data->projectfinancialrel->financial_id);

                if ($this->tables['projects']->idFinancialProgram > 0):
            
                    $query->clear();
                    $query->delete('#__elg_ergon_project_financial_rel')->where('project_id = ' . $db->quote($this->tables['projects']->id));
                    $db->execute();
            
                    
                       
                        $query->clear();
                        $query->insert($db->quoteName('#__elg_ergon_project_financial_rel'))
                                ->columns($db->quoteName(['project_id', 'financial_id', 'financial_property_id', 'financial_property_extra_value']));

                        if ($this->data->projectfinancialrel->financial_id_1 > 0):
                            $query->values($project_id . ', 1 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_3 > 0):
                            $query->values($project_id . ', 3 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_4 > 0):
                            $query->values($project_id . ', 4 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_5 > 0):
                            $query->values($project_id . ', 5 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_6 > 0):
                            $query->values($project_id . ', 6 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_7 > 0):
                            $query->values($project_id . ', 7 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_9 > 0):
                            $query->values($project_id . ', 9 ' . ", 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_10 > 0):
                            $query->values($project_id . ', 10, ' . $db->quote($this->data->projectfinancialrel->financial_id_10) . ",'' ");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_11 > 0):
                            $query->values($project_id . ', 11, 6, ' . $db->quote($this->data->projectfinancialrel->financial_property_extra_value_11));
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_12 > 0):
                            $query->values($project_id . ", 12, 6, ''");
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_13 > 0):
                            $query->values($project_id . ', 13, ' . $db->quote($this->data->projectfinancialrel->financial_id_13) . ",'' ");
                        endif;
                        if (count($this->data->projectfinancialrel->financial_id_14) > 0):
                            $query->values($project_id . ', 14, 6, ' . $db->quote(json_encode($this->data->projectfinancialrel->financial_id_14)));
                        endif;
                        if ($this->data->projectfinancialrel->financial_id_8 > 0):
                            $query->values($project_id . ', ' . $db->quote($this->data->projectfinancialrel->financial_id_8) . ", 6,''");
                        endif;
                        $db->execute();
                  

                    if (!is_numeric($this->data->projectfinancialrel->financial_property_id)):
                        $property_id = DataUtils::addNewFinacialProperty([
                                    ['financial_detail_property', $this->data->projectfinancialrel->financial_property_id, ['nogreekaccent', 'upper', 'trim', 'singlespaces']],
                                    ['financial_detail_id', 2, []]
                        ]);
                    else:
                        $property_id = $this->data->projectfinancialrel->financial_property_id;
                    endif;
                    $query->clear();
                    $db->setQuery($query);
                    $query->insert($db->quoteName('#__elg_ergon_project_financial_rel'))
                            ->columns($db->quoteName(['project_id', 'financial_id', 'financial_property_id', 'financial_property_extra_value']))
                            ->values( $project_id  . ',2 ,' . $db->quote($property_id) .  ",'' " );
                    $db->execute();

                endif;


                if ( $this->tables['projects'] -> idProjectType  ==  10 ):
                    $eshopUser = JFactory::getUser(258);
              
//                    $eshopUsers = DataUtils::getEshopUsers($this ->getDb());
                    $notifyData = new stdClass();
                    $notifyData -> idType = 10;
                    $notifyData -> idProject = $this->tables['projects'] -> id;
                    $notifyData -> idStep = 1;
  //                  foreach ( $eshopUsers as $eshopUser )
    //                {
                        $notifyData -> email = $eshopUser -> email;
                        $notifyData -> name = $eshopUser -> name;
                        $notifier = new ElgNotifier($notifyData);
                        $notifier -> notify();
   //                 }
                    
                elseif ($this->tables['projects']->idSalesMan > 0):
                    $notifications = DataUtils::getUserNotificationTypes($user);
                   
                    forEach( $notifications as $notificationType )
                    {
                        $this->notifySalesMan($this->getDb(), $this->tables['projects'], $notificationType);
                    }
                
                endif;
                foreach ($this->data->visithours->visithours as $item):
                    $data = explode(",", $item);
                    $this->tables['visithours']->id = null;
                    $this->tables['visithours']->idProject = $this->tables['projects']->id;
                    $this->tables['visithours']->idDay = $data[0];
                    $this->tables['visithours']->idHour = $data[1];
                    $this->tables['visithours']->store();
                endforeach;
                unset($item);
                $this->state->set('idProject', $this->tables['projects']->id);
                $dt = DateTime::createFromFormat('d/m/Y H:i', $this->tables['projectsstates']->stateDate);
                $this->tables['projectsstates']->stateDate = $dt->format('Y-m-d H:i:s');
                $this->tables['projectsstates']->idProject = $this->tables['projects']->id;
                $this->saveStep(1, $this->tables['projectsstates'], $state, $this->tables['projects']);
            endif;
        endif;
    }

    private function notifySalesMan($db, $tbProject, $notifyType =16) {
        $notifyData = new stdClass();
        $notifyData->idType = $notifyType;
        $notifyData->db = $db;
        $notifyData->idUser = $tbProject->idSalesMan;
        $notifyData->idProject = $tbProject->id;
        $notifyData -> idStep = 1;
        $notifier = new ElgNotifier($notifyData);
        $notifier -> notify();
    }

}
