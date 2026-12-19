<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
// require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
// require 'datautils.php';
 require_once JPATH_SITE . '/components/com_elgergon/models/modelsavestep.php';
 /**
  * Data stamped floor save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelDataStampedEditSave extends ModelSaveStep
 { 
    function setState(JRegistry $state) {
       parent::setState($state);   
       
        DataUtils::setDataFooter($this->tables['datastamped'], $this->data->datafooter);
        if($this->tables['datastamped']->idExternalPartner == 0)
        {
            $jt = JTable::getInstance("ExternalPartners",'Table');
            $idNV = 0;
           if(trim($this->data->datastamped->externalPartnerOther) !=  '')
           {
               
               $values = array(
                    array("externalPartner", $this->data->datastamped->externalPartnerOther,array('nogreekaccent', 'upper', 'trim', 'singlespaces')),
                    array("idPartnerType", 6,array())
                );
                $idNV= CommonUtils::insertNewValue($jt, $values );
           }
            
          
           if($idNV > 0)
           {
            $this->tables['datastamped']->idExternalPartner = $idNV;
           }
       }
       $res = $this->tables['datastamped']->store();
     
       if(!$res) 
       {
           $state->set('errors', $this->tables['datastambed']->getErrors());
       }
       else 
       {
            $idProjectState =  $this -> tables['datastamped'] -> idProjectState;
            $this -> tables['projectsstates'] -> id = $idProjectState; 
            $this -> saveStep(2, $this -> tables['projectsstates'], $state, NULL);
             $this->tables['datathermalcommon'] -> delete ( $idProjectState );
           $this->tables['datathermalcommon'] -> bind ( $this -> data -> datathermalcommon  );
           $this->tables['datathermalcommon'] -> projectstate_id =  $idProjectState ;
           $this->tables['datathermalcommon']  -> insertWithUniqueKey();
            $db = $this -> getDb();
            $hypsometries = new stdClass();
            $hypsometries -> idProjectState = $idProjectState;
            $hypsometries -> idHypsometryType = 28;
            $hypsometries -> values = $this -> data -> hypsometries -> measurementsHypsometries;
            $hypsometries->equation = $this->data->hypsometries->eqmeasurementsHypsometries;
            utils::storeHypsometries($db, $hypsometries);

            $hypsometries->idHypsometryType = 29;
            $hypsometries->values = $this->data->hypsometries->areaSM;
            $hypsometries->equation = $this->data->hypsometries->eqareaSM;
            utils::storeHypsometries($db, $hypsometries);

            $hypsometries->idHypsometryType = 30;
            $hypsometries->values = $this->data->hypsometries->areaSMSub;
            $hypsometries->equation = $this->data->hypsometries->eqareaSMSub;
            utils::storeHypsometries($db, $hypsometries);

            $hypsometries->idHypsometryType = 31;
            $hypsometries->values = $this->data->hypsometries->moldMeters;
            $hypsometries->equation = $this->data->hypsometries->eqmoldMeters;
            utils::storeHypsometries($db, $hypsometries);
    
            $this->tables['projectsstates']->id = $this->tables['datastamped']->idProjectState;
            $this->tables['projectsstates']->stateComments = $this->tables['datastamped']->technicianComments;
        }
    }
}