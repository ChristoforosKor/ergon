<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves project's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerProjectEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'idUser'=> array('INT', 0, array(), 'projects'),
            'id'=> array('INT', 0, array(), 'projects'),
            'idProjectType'=> array('INT', 0, array(), 'projects'),
            'idCustomer'=>array('INT', 0, array(), 'projects'),
            'idBank'=> array('INT', 0, array(),'projects'),
            'idFinancialProgram'=> array('STRING', 0, array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'idEnergyInspector' => array('INT', 0, array(), 'projects'),
            'idSalesMan' => array('INT', 0, array(), 'projects'),
            'idCustomerInterest'=> array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'idProjectCounty'=> array('STRING', 0, array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'projectAddress'=> array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'projects'),
            'idBankContact'=> array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'idProjectMechanic'=> array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'idProjectBuilder'=> array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'idProjectPlateMan'=> array('STRING', '', array('nogreekaccent',  'upper', 'singlespaces'), 'projects'),
            'idProjectTileRoofMan'=> array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
            'idProjectCounty'=> array('INT', 0, array('nogreekaccent', 'upper'), 'projects'),
             'idMunicipalityProject'=> array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'projects'),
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
            
            'idProjectProjectState'=> array('INT', 0, array(), 'projectsstates'),
            'idProjectState'=> array('INT', 0, array('nowhitespace', 'upper'), 'projectsstates'),
            'stateDate'=> array('STRING', '', array('trim', 'upper', 'singlespace'), 'projectsstates'),
            'stateComments'=> array('STRING', '', array('trim'), 'projectsstates')           
        );
        parent::__construct($input, $app);
    }
}