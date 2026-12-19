<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/view.php';
 
 /**
  * Ajax proxy calls for json formated data.
  * @package e-logism.ergon.site.views
  * @subpackage ajaxproxy
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewNotification extends JViewHtml
{
    public function render () {
       
        $this->setLayout('ajaxnotification');
        $this->data = $this->model->getState()->get('data');        
        return parent::render();
    }
}
?>