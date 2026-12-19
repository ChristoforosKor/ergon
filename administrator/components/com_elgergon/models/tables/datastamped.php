<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for stamped floor data
 *
 * @author e-logism
 */
            
class TableDataStamped extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $areaSM = null;
    var $meanThickHeight = null;
    var $concreteCM = null;
    var $moldMeters = null;
    var $opticalArea = null;
    var $idFloorType = null;
    var $withPress = null;
    var $withPressComments = null;
    var $madeFromUs = null;
    var $concreteNotOver6 = null;
    var $concreteNotOver6Comments = null;
    var $concreteNotOver10 = null;
    var $concreteNotOver10Comments = null;
    var $concreteSideMoisture = null;
    var $needsStraight = null;
    var $areObstaclesToCut = null;
    var $areObstaclesToCutComments = null;
    var $doorObstacle = null;
    var $doorObstacleComments = null;
    var $isCustomerInformed = null;
    var $isNeedConcreteStraight = null;
    var $naylonCover = null;
    var $isNaylonCoverInformed = null;
 
    
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_stampedfloors', 'id', $db );
    } 
}

?>
