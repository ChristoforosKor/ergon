<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/controllers/aftersaleseditsave.php';
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  * @version 1.0
  * 
  */
class ElgergonControllerAfterSalesFloorElevationEditSave extends ElgergonControllerAfterSalesEditSave {
     public function __construct($input = null, $app = null) {
            parent::__construct($input, $app);
            
            $this->submitedValues = array(
            
            'id'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'productionDate'=> array('STRING', '', array(), 'aftersalesfloorelevation'),     
            'idCarbobeton'=> array('INT', 0, array(), 'aftersalesfloorelevation'),     
            'isPerimetricFilmOk'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'isJointInternalOk'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'isGutterCheckOk'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'internalJointPlace'=> array('STRING', '', array('upper','nogreekaccent'), 'aftersalesfloorelevation'),
            'isJointExternalOk'=> array('INT', 0, array(), 'aftersalesfloorelevation'),     
            'extrnalJointPlace'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesfloorelevation'),     
            'isCustomerDryInformed'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'isOpticalImageOk'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'glueUsed'=> array('STRING', '', array('upper', 'nogreekaccent'), 'aftersalesfloorelevation'),
            'tileSizeAndQuality'=> array('STRING', '', array('upper','nogreekaccent'), 'aftersalesfloorelevation'),     
            'idResin'=> array('INT', 0, array(), 'aftersalesfloorelevation'),     
            'timeBetweenBetonAndTiles'=> array('INT', '', array(), 'aftersalesfloorelevation'),
            'hasHydraulicPhotoDeliverd'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'isSignPlacedOk'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'idGarbagePlace'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'idProjectState'=> array('INT', 0, array(), 'aftersalesfloorelevation'),
            'afComments'=> array('STRING', '', array('trim'), 'aftersalesfloorelevation')
        );       
    }   
}
?>
