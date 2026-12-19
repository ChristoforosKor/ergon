<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_SITE .'/components/com_elgergon/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that is father of all data techicianl data saving controllers.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerDataTechnicianEditSave extends ItemControllerSave{
    protected $techDataCommon = array();
    public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $this->techDataCommon = array(
                'appointmentDate'=>array('STRING', '', array(), 'datafooter'),
                'appointmentDateTo'=>array('STRING', '', array(), 'datafooter'),
                'idAppointmentType'=>array('INT', '', array(), 'datafooter'),  
                'idNextStep'=>array('INT', 0, array(), 'projectsstates'),
                'idProjectStepState'=>array('INT', 0, array(), 'projectsstates'),
                'sendMail'=>array('STRING', '', array(), 'datafooter'),
                'sendFax'=>array('STRING', '', array(), 'datafooter'),
                'sendAddress'=>array('STRING', '', array(), 'datafooter'),
                'stateComments'=> array('STRING', '', array(), 'datafooter')
            );  
            
    }
}
