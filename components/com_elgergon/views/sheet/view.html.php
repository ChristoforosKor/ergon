<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemvieweditable.php';
 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewSheet extends ItemViewEditable
{
    public function render () {
        //
         $this->linksUrls[0] = $this->commonUrl .'&view=sheets&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->basePath = JUri::base();
         $this->dataProjectHead = $this->data->projectHead;
         $this->data = $this->data->data;
        return parent::render();
    }
    
    public function getGoToEditScript() {
         return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&id=' . $this->basicData['id'] . '&view=' . $this->basicData['view'] . 'edit" ;}';
    }
}
 ?>