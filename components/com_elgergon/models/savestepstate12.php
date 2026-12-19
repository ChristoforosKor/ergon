<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/isavestep.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';

 /**
  *  Class that save the state for  step 2.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class SaveStepState12 implements isavestep { 
    
    public static function saveStep(JTable $projectState, JRegistry $state, JTable $project= null)
    {
        $dt = DateTime::createFromFormat('d/m/Y H:i', $projectState -> stateDate);
        $stateDate = $dt -> format('Y-m-d H:i:s');        
        $idProject = $projectState -> idProject;
        $idStepState = $projectState -> idProjectStepState;
        if(!$idStepState == 1):
            return;
        endif;
        $db = JFactory::getDbo();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $labors = DataUtils::getLaborOfProject($db, $idProject);
        $db->setQuery($query);
        $laborNo = count($labors);                   
        if($laborNo == 0 ): 
            return;
        endif;
        $proposal = DataUtils::getProposalSelected($db, $idProject);
        if($proposal == null):
            return;            
        endif;
        $projectData = DataUtils::getPojectDataForDocs($db, $projectState -> id);
	$tbs = new clsTinyButStrong;
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        if ($projectData['idProjectType'] == 16 || $projectData['idProjectType'] == 17 ):
            self::lampPaths($db, $tbs, $labors, $stateDate, $proposal, $projectState);
        else:      
            DataUtils::constructionPath($tbs, $db, $projectState, $projectData);
        endif;    
        self::saveProjectStates( $projectState, $stateDate, $projectData['idProjectType'] ); 
    }    
    
    
   /**
    private static function constructionPath($tbs, $labors, $stateDate, $project, $proposal, $proposalTitle, $projectState)
    {
        $contract =  self::saveContract($projectState, $proposal, $stateDate, $labors);
        $tmplLabors = DataUtils::getContractLabors($labors, $stateDate, $contract -> id);
        if(count($tmplLabors) > 0 ):           
            self::saveContractFiles($tbs, $tmplLabors, $project, $proposal, $proposalTitle, $stateDate);
            self::saveWarrantyFile($tbs, $tmplLabors, $contract, $proposal, $stateDate);
                              
        endif;
    }
  
    private static function saveWarrantyFile($tbs, $tmplLabors, $contract, $proposal, $stateDate)
    {
        $warrantyFile = $contract -> warrantyFile;
        $warrantyPath = JPATH_SITE .'/images/elgergon/contracts/' . $warrantyFile;
        $tbs -> LoadTemplate($warrantyPath, OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('projectend', $proposal -> projectEnd);
        $tbs -> MergeField('signdate', JHTML::_('date', $stateDate, JText::_('DATE_FORMAT_LC')));
        $tbs -> MergeBlock('b', $tmplLabors);
        $tbs -> Show(OPENTBS_FILE, $warrantyPath . '_tmp');
        copy($warrantyPath . '_tmp', $warrantyPath);
    }
    
    
    private static function saveContractFiles($tbs, $tmplLabors, $project, $proposal, $proposalTitle, $stateDate)
    {
       
            if($project['idProjectType'] == 2):               
                $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/thermoprosopis_warranty.odt', OPENTBS_ALREADY_UTF8);
                $tbs -> MergeField('fc', $project);
                $pparts = pathinfo($proposal -> proposalFile);
                $tbs -> MergeField('place', $project['projectaddress']);
                $tbs -> MergeField('proposalname', $proposalTitle);
                $tbs -> MergeField('insurancestart', CommonUtils::getDateFormated($stateDate) );
                $tbs -> MergeField('contractno', str_replace('.odt', '', $proposal->proposalTitle));
                $tbs -> MergeField('customer', $project['fullname']);
                $tbs -> MergeBlock('b', $tmplLabors);
                $testPath = JPATH_SITE . '/images/elgergon/contracts/contract_' . $proposal -> proposalTitle;
                $tbs -> Show(OPENTBS_FILE, $testPath);
            else:
                $nextDate = $tmplLabors[0]['date'];
                $years = 15;
                $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/veveosi2.odt', OPENTBS_ALREADY_UTF8);
                $tbs -> MergeField('fc', $project);
                $pparts = pathinfo($proposal->proposalFile);
                $tbs -> MergeField('projectprotocol', str_replace('.odt', '', $proposal->proposalTitle));
                $tbs -> MergeField('projectend', $proposal->projectEnd);
                $tbs -> MergeField('years', $years);
                $tbs -> MergeField('insurancestart', $stateDate);
                $tbs -> MergeField('insuranceend', $nextDate);
                $tbs -> MergeBlock('b', $tmplLabors);
                $testPath = JPATH_SITE . '/images/elgergon/contracts/contract_' . $proposal -> proposalTitle;
                $tbs -> Show(OPENTBS_FILE, $testPath);
            endif;  //2nd document    
    }    
	**/
   
    

   
    
    /**
     * Added for the lamps type project. Aim to be a strategy for all types;
     * @param type $labors
     * @param type $stateDate
     * @param type $project
     * @param type $proposal
     * @param type $proposalTitle
     * @param type $projectState
     */
    private static function lampPaths($db, $tbs, $labors, $stateDate, $proposal, $projectState)
    {   
        $contract = JTable::getInstance('contract');
        $contract -> load(['idProject' => $projectState -> idProject]);                
        $contract -> idProject = $projectState -> idProject;
        $contract -> idProjectState = $projectState -> id;
        $contract -> warrantyFile = "$projectState->idProject/warranty_$proposal->proposalTypeCode.$proposal->proposalCode_$projectState->idProject.odt";
        $contract -> supportDateStart = $stateDate;
        $contract -> supportDateFinish = ''; //date('Y-m-d', strtotime($stateDate . " +" . (count($labors) * 3 * 12) . " month"));
        $contract -> supportDateStudy = $proposal -> stateDate;
        $contract -> supportFileStudy = $proposal -> proposalFile;
        $contract -> store();
        self::storeFiles($tbs,self::getData($db, $projectState -> idProject), $contract -> warrantyFile); //, $tmplLabors, $project, $proposalTitle, $stateDate);
            
    }
    
    private static function storeFiles($tbs, $data, $warrantyFile)
    {      
        DataUtils::makeDirFolders($warrantyFile);
        setlocale(LC_TIME, 'el_GR');
        $t = strtotime($data['project']['stateDate']);
        $data['project']['stateDate'] = date('d/m/Y', $t);
        $data['project']['dayName'] = strftime('%A', $t);        
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/contract_rent_mobile.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/lamp_guarantee.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('a', $data['project']);
        $tbs -> Show(OPENTBS_FILE, JPATH_SITE . "/images/elgergon/contracts/$warrantyFile");
        
    }
    
    
    
    /**
     * This methdo added for lamp porject to be used in the future as strtegy method
     * @param JDatabaseDriver $db 
     * @param INT $idProject 
     * @return ARRAY
     */
    private static function getData($db, $idProject)
    {
        $res = [];
        $res['project'] =  $db -> setQuery("select p.projectAddress, c.firstName, c.surname, c.discreteTitle, ps.stateDate, c.telephone,
            c.mobile, c.email, mn.municipality, c.address, c.vatNo, c.taxOffice, projectAddress, mp.municipality as projectMunicipality, 
            ep.externalPartner, c.IDNo, c.authorityOfID,c.fatherName
            from #__elg_ergon_projects p
            inner join #__elg_ergon_customers c on p.idCustomer = c.id
            inner join #__elg_ergon_projects_projectsstates ps on ps.idProject = p.id and p.id = $idProject and ps.idProjectStep = 12 
            inner join #__elg_geo_municipalities mn on c.idMunicipality = mn.id
            inner join #__elg_geo_municipalities mp on p.idMunicipalityProject = mp.id 
            inner join #__elg_ergon_externalpartners ep on p.idProjectMechanic = ep.id" ) -> loadAssoc();
        return $res;
    }
    
    
    
    /**
    private static function saveContract($projectState, $proposal, $stateDate, $labors)
    {
        $contract = JTable::getInstance('contract');
        $contract -> load(['idProject' => $projectState -> idProject]);                
        $contract -> idProject = $projectState -> idProject;
        $contract -> idProjectState = $projectState -> id;
        $contract -> contractFile = "$projectState->idProject/contract_$proposal->proposalTypeCode.$proposal->proposalCode_$projectState->idProject.odt";
        $contract -> supportDateStart = $stateDate;
        $contract -> supportDateFinish = date('Y-m-d', strtotime($stateDate . " +" . (count($labors) * 3 * 12) . " month"));
        $contract -> supportDateStudy = $proposal -> stateDate;
        $contract -> supportFileStudy = $proposal -> proposalFile;
        $contract -> store();
        return $contract;
    }   
    **/
    private static function saveProjectStates($projectState, $stateDate, $idProjectType)
    {
        $idProject = $projectState -> idProject;
        $projectState -> idProjectStepState = 3;
        $projectState -> stateDate = $stateDate;
        $projectState -> store();
        $exists = $projectState -> load(array('idProject'=> $projectState -> idProject, 'idProjectStep' => 100));
        if(!$exists) :
            $projectState -> id = null;
            $projectState -> stateRecordedDate = date('Y-m-d h:i:s');
            $projectState -> stateDate = $stateDate;
            $projectState -> stateComments = '';
            if ($idProjectType == 16 || $idProjectType == 17 ):
                $projectState -> idProjectStep = 101;
                $projectState -> idProjectStepState = 3;
            else:
                $projectState -> idProjectStep = 100;
                $projectState -> idProjectStepState = 3;
            endif;           
            $projectState -> idNextStep = 0;
            $projectState -> idProjectState = 14;
            $projectState -> idProject = $idProject;
            $projectState -> store();
        endif;
    }
}