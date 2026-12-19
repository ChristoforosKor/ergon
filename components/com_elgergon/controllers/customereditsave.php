<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * elgergon controller that saves customers's data.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  */
class ElgergonControllerCustomerEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
        $this->submitedValues = array(
            'id'=> array('INT', 0, array(), 'customers'),
            'idCustomerTable'=> array('INT', 0, array(), 'customers'),
            'idUser'=> array('INT', 0, array(), 'customers'),
            'idCommunicationTool'=> array('INT', 0, array(), 'customers'),
            'idInformationTool'=> array('INT', 0, array(), 'customers'),
            'firstname'=> array('STRING', '', array('nogreekaccent','upper', 'trim', 'singlespaces'), 'customers'),
            'surname'=> array('STRING', '', array('nogreekaccent', 'upper', 'trim', 'singlespaces'), 'customers'),
            'idProfession'=> array('INT', 0, array(), 'customers'),
            'telephone'=> array('STRING', '', array('upper', 'nospace'), 'customers'),
            'mobile'=> array('STRING', '', array('upper', 'nosapce'), 'customers'),
            'email'=> array('STRING', '', array('nospace'), 'customers'),
            'idCounty'=> array('INT', 0, array(), 'customers'),
            'idMunicipality'=>array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'customers'),
            'address'=> array('STRING', '', array('nogreekaccent','upper','trim', 'singlespaces'), 'customers'),
            'vatNo'=>array('STRING', '', array('upper', 'nowhitespace'), 'customers'),
            'IDNo'=>array('STRING', '', array('upper', 'nowhitespace'), 'customers'),
            'taxOffice'=>array('STRING', '', array('nogreekaccent','upper', 'singlespaces'), 'customers'),
            'authorityOfID'=>array('STRING', '', array('nogreekaccent', 'upper', 'singlespaces'), 'customers'),
            'discreteTitle'=>array('STRING', '', array('nogreekaccent', 'upper'), 'customers'),
            'zipCode'=>array('STRING', '', array('nospace', 'nogreekaccent', 'upper'), 'customers'),
            'fatherName'=>array('STRING', '', array('nospace', 'nogreekaccent', 'upper'), 'customers')
            
        );
        parent::__construct($input, $app);
    }
}
