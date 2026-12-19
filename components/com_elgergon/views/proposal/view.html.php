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

class elgergonViewProposal extends ItemViewEditable
{
    public function render () {
        $this->data = $this->data->data;
        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=proposals&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState']);
        $this->basePath = JUri::base();
        return parent::render();
    }
    
    public function getGoToEditScript() {
         return ' function goToItemEdit0(){ location.href = "' . $this->commonUrl . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&id=' . $this->basicData['id'] . '&view=' . $this->basicData['view'] . 'edit" ;}';
    }
}
