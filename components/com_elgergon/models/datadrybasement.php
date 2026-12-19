<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * dry basement data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


require JPATH_COMPONENT_SITE . '/models/datautils.php';
class ElgergonModelDataDryBasement extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $idProjectState = $state->get('idProjectState');
        $query  ->select('drb.id, idProjectState, opticalArea, isThermalStudies, thermalStudiesComments, idInsolationType, isDigged, isDiggedComments, 
areMetalsCut, areMetalsCutComments, areInTube, areInTubeComments, arePlasters, arePlastersComments, isJoint, 
isJointComments, areJoints, areJointsComments, technicianComments, isConcreteGood, isConcreteGoodComments, 
areTubesTouch, areTubesTouchComments, areSpecialPoints, areSpecialPointsComments, isInLadder
, isInLaderComments, isWithBricks, isWithBricksComments, isLevel0Good, isLevel0GoodComments, 
it.insolationType, tho.thermalOrganisation, isDelivered, digDepth, needsMoreDig, moreDigDepth, 
jointDepth, concreteNormMeters, concreteState, idConcreteState, areaHeightType
,at.appointmentType, drb.appointmentDate')
                ->from('#__elg_ergon_projectstates_data_drybasement drb')
                ->innerJoin('#__elg_ergon_insolationtypes it on drb.idInsolationType = it.id')
                ->leftJoin("#__elg_ergon_thermalorganisations tho on drb.idThermalOrganisation = tho.id ")
                 ->leftJoin("#__elg_ergon_concretestates cst on drb.idConcreteState = cst.id ")
                 ->leftJoin( "#__elg_ergon_areaheighttypes ah on drb.isLevel0Good = ah.id")
                   ->leftJoin('#__elg_ergon_appointment_types at  on drb.idAppointmentType = at.id')
            ->where('idProjectState = ' . $idProjectState);
   
        $db->setQuery($query);
        $set1 = $db->loadObject();
        $data->set1 = ($set1 == null ? DataUtils::getNullDryBasement(): $set1);
       
        $query->clear();
        $data->dataProjectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
       // $data->nextStep = DataUtils::getNextStep($db, $query, $idProjectState);
         $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_drybasement');
        $state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        $state->set('data', $data);
        
        return $state;
    }
}
?>