<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemviewdelete.php';
 /**
  * Delete photo html view.
  * @package e-logism.joomlla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewPersonnelSalaryDelete extends ItemViewDelete
{
    public function render () {
        $this->deleteMessage .= ' ' . JText::_('COM_ELGERGON_OF_PERSONEL_SALARY_SEEN');
        $this->deleteFormAction = $this->commonUrl .'&controller= personnelsalarydelete&id=' . $this->basicData['id']  ;
        $this->cancelDeleteFormAction = $this->commonUrl . '&view=personnelsalaryedit&id=' . $this->basicData['id']  ;
        $this->setLayout('deleteitem');
        $script = ' function goToItemEdit1(){ location.href = "' . $this->commonUrl . '&view=personnelsalaryedit&id=' . $this->basicData['id'] .'" ;}';
        //var_dump($this->data);
        //$this->data = $this->data->personnelSalary;
        $this->basePath = JUri::base();
        JFactory::getDocument()->addScriptDeclaration($script);
        return parent::render();
       
    }
    
    
}
 ?>