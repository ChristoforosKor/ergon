<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    use Joomla\CMS\Factory;
 /**
  * Appointment save model.
  * @package e-logism.ergon.site.
  * @subpackage models.
  * @author Christoforos J. Korifidis.
  * 
  */
  
 class ElgergonModelKoufomataOrderDeletedata extends JModelDatabase
 { 
    function setState(JRegistry $state) 
    {
        parent::setState($state);
        try {
            $this -> getDb() -> setQuery ( "delete from #__el_koufoma_order where id = " . $state -> get('id') ) -> execute();
            Factory::getApplication() -> enqueueMessage(JText::_('COM_ELG_DELETE_SUCCESS') , 'success');
        } catch (Exception $ex) {
            Factory::getApplication() -> enqueueMessage( $ex ->getMessage() , 'warning');
        }        
    }
}