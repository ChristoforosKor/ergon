<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Floor elevation data model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

defined( '_JEXEC' ) or die( 'Restricted access' );
require JPATH_COMPONENT_SITE . '/models/datautils.php';
class ElgergonModelDataThermalFace extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
        $db = $this->getDb();
        $query = $db->getQuery();
        $query->clear();
        $idProjectState = $state->get('idProjectState');
        $query  ->select('tf.id, idProjectState, idFixationMethod, opticalArea, opticalThermal, area,
frameSeries, frameThick, frameMeters, areaClearMeters, cornerStuff, skoties, 
kornizes, boxespipes, dryzone, startdryzone, balconyWorks, idSlopeDirection, 
areMostMarbles, isCustomerInformed, isSidePlasterGood, isVerticalGood, needsScaffold, 
scaffoldMeters, isCustomerInformed2, technicianComments, idPadAbility, 
fixationMethod, padAbility, slopeDirection, runningSupport, isBalconyWorksNeeded, thf.fillType, tfo.tfhpOption,
isFaultFramePlaced, sr.satisfactionRank, pc.plasterCondition, idSidePlasterCondition,
verticalCondition, isExtraInsulationNeeded, isPlasteForRip, isCustomerInformed4,idVerticalCondition, frameType, rpt.rollPlacementType, tf.idRollPlacementType, isCustomerInformed3
,at.appointmentType, tf.appointmentDate')
                ->from('#__elg_ergon_projectstates_data_thermalfaces tf')
                ->leftJoin('#__elg_ergon_fixationmethods fm on fm.id = tf.idFixationMethod')
                ->leftJoin('#__elg_ergon_padabilities pa on pa.id = tf.idPadAbility')
                ->leftJoin('#__elg_ergon_slopedirections sd on tf.idSlopeDirection = sd.id')
                ->leftJoin('#__elg_ergon_thfilltypes thf on tf.idFillType = thf.id')
                ->leftJoin('#__elg_ergon_tfhpoptions tfo on tf.idHighestPlaceWork = tfo.id')
                ->leftJoin('#__elg_ergon_satisfactionranks sr on tf.idSatisfactionRank = sr.id')
                ->leftJoin('#__elg_ergon_plastercondition pc on tf.idSidePlasterCondition = pc.id')
                ->leftJoin('#__elg_ergon_verticalconditions vc on tf.idVerticalCondition = vc.id')
                ->leftJoin('#__elg_ergon_frametypes ft on tf.idFrameType = ft.id')
                ->leftJoin('#__elg_ergon_rollplacementtypes rpt on tf.idRollPlacementType = rpt.id')
                   ->leftJoin('#__elg_ergon_appointment_types at  on tf.idAppointmentType = at.id')
                
            ->where('idProjectState = ' . $idProjectState);
      // echo $query->dump();
        $db->setQuery($query);
        $set1 = $db->loadObject();
        $data->set1 = ($set1 == null ? DataUtils::getNullThermalFace(): $set1);
        $data -> thermalCommon = DataUtils::getThermalCommon( $db, $idProjectState );
        $idThermalFace = $data->set1->id;
        if($idThermalFace > 0)
        {
            $query->clear();
            $query->select("buildingDetail")  
                ->from("#__elg_ergon_thermalfaces_buildingdetails tbd")
                ->innerJoin("#__elg_ergon_buildingdetails bd on tbd.idBuildingDetail = bd.id")
                ->where(" idThermalFace = " . $idThermalFace);
            
            $data->dataBuildingDetails = $db->loadObjectList();
            $query->clear();
            $query->select("faceElement")  
                ->from("#__elg_ergon_thermalfaces_faceelements tfe")
                ->innerJoin('#__elg_ergon_faceelements fe on tfe.idFaceElement = fe.id')
                ->where(" idThermalFace = " . $idThermalFace);
            $data->dataFaceElements = $db->loadObjectList();
            $query->clear();
            $query->select("padRank")  
                ->from("#__elg_ergon_thermalfaces_padranks tpr")
                ->innerJoin('#__elg_ergon_padranks pr on tpr.idPadRank = pr.id')
                ->where(" idThermalFace = " . $idThermalFace);
            $data->dataPadRanks = $db->loadObjectList();
            $query->clear();
            $query->select("scaffolding")  
                ->from("#__elg_ergon_thermalfaces_scaffoldings tsc")
                ->innerJoin('#__elg_ergon_scaffoldings sc on sc.id = tsc.idScaffolding')
                ->where(" idThermalFace = " . $idThermalFace);
            $data->dataScaffoldings = $db->loadObjectList();
            
            
        }
        else 
        {
           $data->dataBuildingDetails = array();  
           $data->dataFaceElements = array();
           $data->dataPadRanks = array();
           $data->dataScaffoldings = array();
        }
        $query->clear();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject'));
        $data->photos = DataUtils::getProjectStatePhotos($db, $query, $idProjectState);
        $data->dataFooter = DataUtils::getDataFooterView($db, $idProjectState, '#__elg_ergon_projectstates_data_thermalfaces');
        $state = DataUtils::getHypsometriesForProjectType($db, $idProjectState, $state);
        $state->set('data', $data);
        
        return $state;
    }
}
?>