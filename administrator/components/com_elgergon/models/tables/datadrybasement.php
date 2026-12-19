<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for  dry basement data
 *
 * @author e-logism
 */
            
class TableDataDryBasement extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $opticalArea = null;
    var $isThermalStudies = null;
    var $thermalStudiesComments = null;
    var $idInsolationType = null;
    var $isDigged = null;
    var $isDiggedComments = null;
    var $areMetalsCut = null;
    var $areMetalsCutComments = null;
    var $areInTube = null;
    var $areInTubeComments = null;
    var $arePlasters = null;
    var $arePlastersComments = null;
    var $isJoint = null;
   // var $isJointComments = null;
    var $areJoints = null;
   // var $areJointsComments = null;
    var $technicianComments = null;
    var $isConcreteGood = null;
    var $isConcreteGoodComments = null;
    var $areTubesTouch = null;
   // var $areTubesTouchComments = null;
    var $areSpecialPoints = null;
    var $areSpecialPointsComments = null;
    var $isInLadder = null;
    var $isInLaderComments = null;
    var $isWithBricks = null;
    var $isWithBricksComments = null;
    var $isLevel0Good = null;
   // var $isLevel0GoodComments = null;
    var $jointDepth = null;
    var $isDelivered = null;
    var $needsMoreDig = null;
    var $idConcreteState = null;
   
  
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_drybasement', 'id', $db );
    } 
}

?>
