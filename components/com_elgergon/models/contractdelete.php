<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
    jimport('joomla.filesystem.file');
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelContractDelete extends ModelSave2
 { 
    function setState(JRegistry $state) {
        parent::setState($state); 
        $this->tables['contract']->load($state->get('id'));
        $idProjectProjectState =  $this->tables['contract']->idProjectState;
        $res = $this->tables['contract']->delete();
//        if($res)
//        {
//            $projectsstates = JTable::getInstance('projectsstates', 'Table');
//            $projectsstates->load($idProjectProjectState);
//            $projectsstates->idProjectStepState = 1;
//            $projectsstates->store();
//        }
//        else
//        {
//            $state->set('errors', $this->tables['contract']->getErrors());
//        }
    }
}
?>