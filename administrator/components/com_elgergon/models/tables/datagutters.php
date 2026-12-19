<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/
require_once JPATH_COMPONENT_ADMINISTRATOR . '/models/tables/datatechnician.php';
/**
 * JTable class for gutter data
 *
 * @author e-logism
 */
            
class TableDataGutters extends JTableDataTechnician {
    var $id = null;
    var $idProjectState = null;
    var $opticalArea = null;
    var $gutterLength = null;
    var $buildingHeight = null;
    var $needsScaffolding = null;
    var $downloadPieces = null;
    var $downloadMeters = null;
    var $needsOldRip = null;
    var $needsOldRipComment = null;
    var $idBrace = null;
    var $isSketchMade = null;
    var $areTilesGood = null;
    var $isSlopeEnough = null;
    var $futureProblems = null;
    var $futureProblemsComments = null;
    var $areExistingObstacles = null;
            
    var $obstacleComments = null;
    var $isMembraneInGutter = null;
    var $membraneComments = null;
    var $estimatedTime = null;
    var $technicianComments = null;
    var $language = null;
   
    
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_data_gutters', 'id', $db );
    } 
}

?>
