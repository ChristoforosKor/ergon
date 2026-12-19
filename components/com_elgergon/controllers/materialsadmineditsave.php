<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontrollersave.php';
 
 /**
  * Controller that saves job deal's data.
  * @package e-logism.jomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerMaterialsAdminEditSave extends ItemControllerSave{
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            $this->submitedValues = array(
                'id'=> array('INT', 0, array(), 'material'),
                'language'=>array('STRING', 0, array(), 'material'),
                'code'=>array('STRING', 0, array('upper'), 'material'),         
                'material'=> array('STRING', 0, array('upper'), 'material'),
                'idUnit'=> array('INT', 0, array(), 'material'),
                'unitprice'=> array('STRING', 0, array(), 'material'),
                'idProjectType'=>array('INT', 0, ARRAY(), 'material'),
                'idUnitBuy'=> array('INT', 0, array(), 'material'),
                'unitPriceBuy'=>array('STRING', 0, ARRAY(), 'material')
        );   
    }
}

