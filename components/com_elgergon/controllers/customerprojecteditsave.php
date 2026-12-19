<?php
/**
 * e-logism's online crm
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves customers's first phone call data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerCustomerProjectEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
         $inp = JFactory::getApplication()->input;
        
         
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'customers'),
            'idUser'=> array('INT', 0, array(), 'customers'),
            'idCommunicationTool'=> array('INT', 0, array(), 'customers'),
            'idInformationTool'=> array('INT', 0, array(), 'customers'),
           
            'idProfession'=> array('INT', 0, array(), 'customers'),
            
            'idCounty'=> array('INT', 0, array('upper', 'trim', 'singlespaces'), 'customers'),
           
            'telephone'=> array('STRING', '', array('upper', 'trim', 'singlespaces'), 'customers'),
            'mobile'=> array('STRING', '', array('upper', 'trim', 'singlespaces'), 'customers'),
            'email'=> array('STRING', '', array('upper', 'trim', 'nowhitespace'), 'customers'),
            'firstname'=> array('STRING', '', array('nogreekaccent', 'upper', 'trim', 'singlespaces'), 'customers'),
            'surname'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'customers'),
            'address'=> array('STRING', '', array('nogreekaccent', 'upper', 'trim', 'singlespaces'), 'customers'),
            'proffession'=> array('STRING', '', array('upper', 'trim', 'singlespaces'), 'customers'),
            'dateCreated'=>array('STRING', '', array('upper', 'nowhitespace'), 'customers'),
            'vatNo'=>array('STRING', '', array('upper', 'nowhitespace'), 'customers'),
            'IDNo'=>array('STRING', '', array('upper', 'nowhitespace'), 'customers'),
            'taxOffice'=>array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'customers'),
            'authorityOfID'=>array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'customers'),
            'discreteTitle'=>array('STRING', '', array('nogreekaccent', 'upper', ''), 'customers'),
            'zipCode'=>array('STRING', '', array('nospace', 'nogreekaccent', 'upper'), 'customers'),
            'fatherName'=>array('STRING', '', array('nospace', 'nogreekaccent', 'upper'), 'customers'),
            
            'idMunicipality'=>array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'customers'),
            'idUserCreated'=> array('INT', 0, array(), 'projects'),
            'projectAddress'=> array('STRING', '', array('nogreekaccent','nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idBankContact'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idProjectMechanic'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idProjectBuilder'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idProjectPlateMan'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idProjectTileRoofMan'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idMunicipalityProject'=> array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'projects'),
            'projectAddress'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            'idCustomerInterest'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'projects'),
            
            
            'idProjectType'=> array('INT', 0, array(), 'projects'),
            'idBank'=> array('INT', null, array(), 'projects'),
            'idFinancialProgram'=> array('INT', 0, array(), 'projects'),
            'idEnergyInspector'=> array('INT', null, array(), 'projects'),
            'idProjectCounty'=> array('INT', 0, array(), 'projects'),
            'idProjectCounty'=> array('INT', 0, array(), 'projects'),
            'idSalesMan' => array('INT', 0, array(), 'projects'),
           'financial_id_1' => array('int', [], [], 'projectfinancialrel'),
               'financial_id' => array('String', 1, [], 'projectfinancialrel'),
                'financial_id_3' => array('int', [], [], 'projectfinancialrel'),
                'financial_id_4' => array('int', [], [], 'projectfinancialrel'),
                'financial_id_5' => array('int', [], [], 'projectfinancialrel'),
                'financial_id_6' => array('int', [], [], 'projectfinancialrel'),
              'financial_id_7' => array('int', [], [], 'projectfinancialrel'),
             'financial_id_8' => array('int', [], [], 'projectfinancialrel'),
                'financial_id_9' => array('int', [], [], 'projectfinancialrel'),
                'financial_id_10' => array('INT', 0,[], 'projectfinancialrel'),
             'financial_id_11' => array('INT', 0,[], 'projectfinancialrel'),
              'financial_id_12' => array('INT', 0,[], 'projectfinancialrel'),
              'financial_id_13' => array('INT', 0,[], 'projectfinancialrel'),
              'financial_id_14' => array('ARRAY', 0,[], 'projectfinancialrel'),
            'financial_property_extra_value_11' => array('STRING', 0,[], 'projectfinancialrel'),
            'financial_property_id' => array('STRING', 0,[], 'projectfinancialrel'),          
            'visithours'=>array('ARRAY',array(), array('trim'), 'visithours'),
            
            'idProjectState'=> array('INT', 0, array(), 'projectsstates'),
            'stateDate'=> array('STRING', '', array('upper', 'trim', 'singlespaces' ), 'projectsstates'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates')           
        );
        
        
        parent::__construct($input, $app);
    }
    
    protected function setRedirect()
    {
        $state= $this->model->getState();
        $errors = $state->get('errors');
        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
        if($hasErrors) {
            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id'), false);
        }
        else {

            $this->redirectUrl = JRoute::_($this->commonUrl  . '&view=project&id=' . $state->get('idProject') . '#projectSteps', false);
        }
    }

    
}
