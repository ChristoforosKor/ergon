<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 /**
  * Energy sheet Item and and associated projects list html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewSheetEdit extends ItemViewFormsSubmitable
{
    public function render () {

        $this->linksUrls[0] = $this->commonUrl .'&view=sheets&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        $this->dataProjectHead = $this->data->projectHead;
        $this->formsActions['sheet'] .= '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState']; 
        return parent::render();
    }
    
    
    
    
}
 ?>