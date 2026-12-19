<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Gutter data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';

class ElgergonModelDataGutter extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $query  ->select('d.id, idProjectState, opticalArea, gutterLength, buildingHeight, needsScaffolding, downloadPieces, downloadMeters, needsOldRip, needsOldRipComment, brace, 
            isSketchMade, areTilesGood, isSlopeEnough, futureProblems, futureProblemsComments, areExistingObstacles, obstacleComments, 
            isMembraneInGutter, membraneComments, estimatedTime, technicianComments, scaffoldingSize, areDereWaters,
            needsDownloads, dereOption, slopeRank, gutterFutureProblem, grateMeters
            , at.appointmentType, d.appointmentDate')
            ->from('#__elg_ergon_projectstates_data_gutters d')
            ->innerJoin(' #__elg_ergon_braces b on d.idBrace = b.id')
            ->leftJoin('#__elg_ergon_doreoptions do on d.idDereOptions = do.id ')
            ->leftJoin('#__elg_ergon_sloperank sr on d.idSlopeEnough = sr.id ')
            ->leftjoin('#__elg_ergon_gutterfutureproblems fp on d.idGutterFutureProblems = fp.id')
                   ->leftJoin('#__elg_ergon_appointment_types at  on d.idAppointmentType = at.id')
            ->where('idProjectState = ' . $state->get('idProjectState'));
        $idProjectState = $state->get('idProjectState');    
        
        $dataGutter = $db->loadObject();
        $db->setQuery($query); 
        $data->set1 = ($dataGutter == null ? DataUtils::getNullGutter(): $dataGutter);
        $query->clear();
        $query->select('gutterObstacle')->from('#__elg_ergon_projectobstacles o inner join #__elg_ergon_projectsstates_obstacles po on po.idObstacle = o.id')->where('po.idProjectState=' . $idProjectState);
        $db->setQuery($query);
        $data->dataObstacles = $db->loadObjectList();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_gutters');
        $state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        $state->set('data', $data);
        return $state;
    }
}
