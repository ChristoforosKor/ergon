<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  // require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/view.php';
 
 /**
  * Ajax proxy calls for projects json formated data.
  * @package e-logism.ergon.site.views
  * @subpackage project
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewProjects extends JViewHtml
{
    public function render () {
        
        try 
        {
            
            echo json_encode($this->model->getState()->get('data'));
       
        }
        catch(Exception $e)
        {
            echo json_encode($e);
        }
    }
}
?>