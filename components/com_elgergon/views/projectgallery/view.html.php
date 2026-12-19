<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require JPATH_COMPONENT_SITE . '/views/plugins.php';
 /**
  * Project Gallery html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

class ElgErgonViewProjectGallery extends JViewHtml
{
   
    public function render () 
    {
        $data = $this->model->getState()->get('data');
        $this->gallery = $data->gallery;
        $this->dataProjectHead = $data->projectHead;
        Plugins::getPluginsFiles(JFactory::getDocument());
        return parent::render();
    }
}