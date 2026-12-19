<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave.php';
    jimport('joomla.filesystem.file');
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelPersonnelSalaryDelete extends ModelSave
 { 
    function setState(JRegistry $state) {
        parent::setState($state);  
        $res = $this->tables['personnelsalaries']->delete($state->get('id'));
        if(!$res)
        {
             $state->set('errors', $this->tables['personnelsalaries']->getErrors());
        }
    }
}
?>