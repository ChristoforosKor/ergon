<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewformssubmitable.php';
 
 /**
  * photo edit html view.
  * @package e-logism.joolma.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

  class elgergonViewPhotoEdit extends ItemViewFormsSubmitable{
   
      
      public function render() {
        $this->forms['photo']->setValue('idProjectState', null, $this->basicData['idProjectState']);
        $this->formsActions['photo'] .= '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&typeview=' . $this->basicData['typeview'];
        $this->dataProjectHead = $this->data->set1;
        $this->projectHeadText = JText::_('COM_ELG_ERGON_PROJECT_PHOTO');
        $this->formActionToDelete = $this->commonUrl . '&view=photodelete&id=' . $this->basicData['id'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] . '&typeview=' . $this->basicData['typeview'] . '&model=photo&controller=controllerdelete&delPrev=photoitem';
        
        $this->linksUrls[0] = $this->commonUrl . "&view=" . $this->basicData['typeview'] . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'];
        return parent::render();
      }
  }
 ?>