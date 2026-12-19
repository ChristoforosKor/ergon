<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 /**
  * Customer Item and and associated projects list html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewContractEdit extends ItemViewFormsSubmitable
{
    public function render () {

        $this->linksUrls[0] = JRoute::_($this->commonUrl . '&view=contracts&idProject=' . $this->basicData['idProject'] . '&idStep=' . $this->basicData['idStep'] );
        $this->dataProjectHead = $this->data->projectHead;
        $this->formsActions['contract'] .= '&idProject=' . $this->basicData['idProject'] . '&idStep=' . $this->basicData['idStep']; 
        return parent::render();
    }
    
    
    
    
}
 ?>