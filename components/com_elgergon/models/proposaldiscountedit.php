<?php
defined( '_JEXEC' ) or die( 'Restricted access' );
require_once JPATH_COMPONENT_SITE . '/models/datautils.php'; 
 /**
  * Proposal cost for Project type 16.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
        
    class ElgergonModelProposalDiscountEdit extends JModelDatabase
    { 
        function getState() 
        {
            $state = parent::getState();
            $data = [];
            $idProjectType = DataUtils::getProjectType($this -> getDB(), $state -> get('idProject', 0) );
            if (file_exists(JPATH_COMPONENT_SITE ."/models/proposaldiscountedit$idProjectType.php")):
                include_once JPATH_COMPONENT_SITE ."/models/proposaldiscountedit$idProjectType.php";
                $className = "ElgergonModelProposalDiscountEdit$idProjectType";
                $class = new $className( parent::getState() );
                $data['discounts'] = $class -> getState() -> get('data')['discounts'];
            else:
                $data['discounts'] = [];
            endif;
            $state -> set('data', $data);
            return $state;
        }
    }
