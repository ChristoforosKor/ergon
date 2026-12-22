<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 //require_once JPATH_SITE . '/components/com_elgergon/libraries/tbs/tbs_class.php';
 //require_once JPATH_SITE . '/components/com_elgergon/libraries/tbs/tbs_plugin_opentbs.php';

 /**
  * Class f that holds static functions used by e-logism's components.
  * @package e-logism.joomla;
  * @author Christoforos J. Korifidis
  * 
  */

use Joomla\CMS\Factory;
JLoader::register('FieldsHelper', JPATH_ADMINISTRATOR . '/components/com_fields/helpers/fields.php');
 
class DataUtils {
    public static $FILE_TYPE_RENT_MOBILE  = 3;
    public static $FILE_TYPE_PRIVATE_AGREEMENT = 4;
    
    
    
//    public static function getFields($context, $item, $prepareValues) {
//        'com_users.user'
//        JFactory::getUser()
//                true
//        $userFields = FieldsHelper::getFields($context, $item, $prepareValues );
//                
//        
//        $filterItems = array_filter($userFields, function($item){
//            if ( $item -> id == 1 ) {
//                return true;
//            }
//            else {
//                return false;
//            }
//        });  
//    }
//    
    public static function getFileBaseUrl() 
    {
        return 'images/elgergon';
    }
    public static function getFileBaseDirectory()
    {
        return  JPATH_SITE . '/' . self::getFileBaseUrl();
    }
    
    /**
     * Checks if the user belongs to sales men group
     * @param JUser $user The joomla user object
     * @return boolean Wether the user is a sales man.
     */
    public static function isSalesMan($user = null)
    {
        if ($user === null):
            $user = JFactory::getUser();
        endif;
       
         if( count( array_intersect($user -> getAuthorisedGroups(), [17, 20] ) ) > 0 ):
            return true;
        else:
            return false;
        endif;
    }
    
    public static function isSalesManSuperVisor( $idProjectType = null,  $user = null)
    { 
        if ($user === null):
            $user = JFactory::getUser();
        endif;
        
        if( count( array_intersect($user -> getAuthorisedGroups(), [26] ) ) > 0 ):
            return true;
        else:
            return false;
        endif;
    }
    
      public function isEshopUser( $user = null ) {
      
        if ($user === null):
            $user = Factory::getUser();
        endif;
       
       
         if( count( array_intersect($user -> getAuthorisedGroups(), [25] ) ) > 0 ):
            return true;
        else:
            return false;
        endif;
    }
    
    public static function getEshopUsers( $db )
    {
            $db = Factory::getDbo();
            $query = $db -> getQuery(true);
            $query -> select('u.id, u.name, u.email')
                    -> from ('#__users u ')
                    -> innerJoin('#__user_usergroup_map um on u.id = um.user_id and um.group_id = 25 and u.block = 0 ');
            $db -> setQuery( $query );
            return $db -> loadObjectList();
  //           $user = $data -> db -> setQuery("select u.name, u.email from #__users u inner join #__user_usergroup_map um on u.id = um.user_id and um.group_id = 17 and u.block = 0 and u.id = $data->idUser") -> loadObjectList();
    }
    
     /**
     * Checks if the user belongs to manager-lamp group
     * @param JUser $user The joomla user object
     * @return boolean Wether the user is a lamp manger.
     */
    public static function isLampManager($user = null)
    {
        if ($user === null):
            $user = JFactory::getUser();
        endif;
        if( array_values($user -> getAuthorisedGroups()) === [1, 2, 19]):
            return true;
        else:
            return false;
        endif;
    }

    /**
     * Checks if the user may delete personnel daily wages (and their implementation assignment).
     * Allowed groups: 12 (supervisor), 13 (manager).
     * @param JUser $user The joomla user object
     * @return boolean Wether the user can delete personnel salaries.
     */
    public static function canDeletePersonnelSalaries($user = null)
    {
        if ($user === null):
            $user = JFactory::getUser();
        endif;
        return count( array_intersect($user -> getAuthorisedGroups(), [12, 13] ) ) > 0;
    }

    public static function getJobDealIdsByProposalId($db, $idProposal)
    {
        return $db ->setQuery("select psp.discount, pps.idProject, psj.id as idProjectsStates, psj.stateDate, psj.stateComments, jd.id as idDeal, p.idSalesMan  "
                . "from #__elg_ergon_projectstates_proposals psp "
                . "inner join #__elg_ergon_projects_projectsstates pps on psp.idProjectState = pps.id and psp.id = $idProposal "  
                . "inner join #__elg_ergon_projects_projectsstates psj on psj.idProject = pps.idProject and psj.idProjectStep = 7 "
                . "inner join #__elg_ergon_projects p on psj.idProject = p.id "
                . "left join #__elg_ergon_projectstates_jobdeals jd on jd.idProjectState = psj.id") -> loadObject();
    }
    
   
    /**
     * Checks if the user can open steps in the project.
    
     * @param type $user
     * @return boolean
     * 
     * @todo Make it with acl.
     */
    public function canMakePojectSteps($user, $idProjectType) {
        // 12: supervisors, 13:ergonmanager, 14: ergoneconomic, 15: marketing, 11: developers, 29: periorismos 
        $allowedGroups = [12, 13, 14, 15, 11, 29];
        $authorisedGroups = $user -> getAuthorisedGroups();
         
        if ( count ( array_intersect($allowedGroups, $authorisedGroups) ) > 0 || DataUtils::isSalesManSuperVisor() ||  ( $this -> isEshopUser() && $idProjectType == 10 ) ) {
            return true;
        }
   
        return false;        
    }
    
    
    
    
     /**
     * Returns the directory where a n autogeneratewd file maut be stored
     * @param String $categoryFolder The subfolder depending on the file type, for example contracts, files etc
     * @param Int $idProject The Id of the project currnelty proccessing 
     * @return String The directory where to store the file.
     */
    public static function getDirectory2Save($categoryFolder, $idProject)
    {
        $dir = self::getFileBaseDirectory(). "/$categoryFolder/$idProject";
        if(!file_exists($dir)):
            mkdir($dir);
        endif;
        return $dir;
    }
    
    public static function getRankedProposalList($proposals)
    {
        $res = '';
        if(count($proposals) > 0)
        {
            $res = '<ul>';
            foreach($proposals as $item)
            {                                                                                                                                                                                                               
                $res .= '<li><strong>' . $item->proposalRank  . '</strong>: <a href="http://ergon.krimatoglou.elogism.gr/images/elgergon/files/' . $item->proposalTitle . '" >' . $item->proposalTitle . '</a></li>'; 
            }
            $res .= '</ul>';
        }
        return $res;
    }
    
    public static function getRankedProposalOfProject($db, $idProject)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select('proposalTitle, proposalRank')
                ->from('#__elg_ergon_projectstates_proposals p')
                ->innerJoin('#__elg_ergon_proposalrank pr on p.idProposalRank = pr.id and p.idProject = ' . $idProject);
        return $db->loadObjectList();
    }
    
    public static function getNullLabor()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->laborCode = '';
        return $o;
    }
    public static function getLaborOfProject($db, $idProject)
    {
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('p.id, group_concat(laborCode) as laborCode')
        ->from('#__elg_ergon_projects p')
        ->innerJoin('#__elg_ergon_insurancelabor_projecttype ipt on p.idProjectType = ipt.idProjectType and p.id = ' . $idProject)
        ->innerJoin ('#__elg_ergon_insurancelabor il on il.id = ipt.idLabor')
        ->group('p.id');
        $labors = $db->loadObject();
        return ($labors == null ? self::getNullLabor() : $labors) ;
    }
    
	
    
    
    public static function getContractData($db, $idProject)
    {
        $data = new stdClass();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('stateDate, pr.proposalFile, pr.proposalTitle, (select stateDate from #__elg_ergon_projects_projectsstates ps2 where ps2.idProject = ' . $idProject . ' and ps2.idProjectStep = 90) as  projectEnd')
        ->from('#__elg_ergon_projects_projectsstates ps')
        ->innerJoin('#__elg_ergon_projectstates_proposals  pr on ps.id = pr.idProjectState and ps.idProject = ' . $idProject . ' and pr.isSelected = 1');
        $proposal = $db->loadObject();
        if($proposal == null) {
            $data->proposal = null;
            $data->project = array();
        }
        else
        {
            $query->clear();
            $query->select('concat(c.surname, \' \', firstname) as fullname, c.address as customeraddress, c.email, concat(c.telephone, \' \', c.mobile) as telephone, p.projectAddress as projectaddress, pt.projectType as projecttype')
                ->from('#__elg_ergon_customers c')
                ->innerJoin ('#__elg_ergon_projects p on p.idCustomer = c.id and p.id = ' . $idProject )
                ->innerJoin('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id');
           
            $project = $db->loadAssoc();
        }
        
        $data->proposal = $proposal;
        $data->project = $project;
        return $data;
    }
    
     public static function makePath($path, $permissions ='766', $recursive = true) 
    {
        if ( !file_exists ( $path ) ):
            mkdir($path, $permissions, $recursive);
        endif;
    }
    
   
    
    /**
     * @todo Check how I am filtering project types on the filters of the projects. The implementation here must be better .
     * @todo Exrpess the relation between projecttypes and user types in the database.
     * 
     * @param Array $authorisedGroups Grops the user blongs to.
     * @return Array ProjectTypes the user is can 
     */
    public  function getSalesManProjectTypes( $user )
    {
        $authorisedGroups = $user -> getAuthorisedGroups();
        $userFields = FieldsHelper::getFields('com_users.user', $user, true);
       
        $authorisedProjectTypesIds = $this -> getProjectTypesIdsFromNames( 
                Factory::getDbo()
                , $this -> getAuthorisedProjectTypes( $userFields ) );
      
        if ( count( $authorisedProjectTypesIds ) > 0 ) {
            $res = $authorisedProjectTypesIds;          
            
        }
        elseif ( in_array( 24, $authorisedGroups ) /* || in_array( 13, $authorisedGroups )   || in_array( 12, $authorisedGroups ) */  ) {
                 $res = [ 1, 2, 3, 4, 5, 6, 7, 8, 9,  11, 12, 13, 14, 15, 18,  21, 22, 23] ;
                if ( in_array(22, $authorisedGroups) )
                {
                    $res [] = 17;
                }
        }
        elseif ( in_array( 23, $authorisedGroups )   /* || in_array( 13, $authorisedGroups )  || in_array( 12, $authorisedGroups ) */   )
        {
            $res[] = 16;
        }
        elseif ( in_array(  22, $authorisedGroups )  /* || in_array( 13, $authorisedGroups )  || in_array( 12, $authorisedGroups ) */   )
        {
            $res[] = 17;
        }
        elseif ( in_array( 20, $authorisedGroups )  /* || in_array( 13, $authorisedGroups )   || in_array( 12, $authorisedGroups )  */ )
        {
            $res[] = 18;
        }
        elseif ( in_array( 25, $authorisedGroups )  /* || in_array( 13, $authorisedGroups )   || in_array( 12, $authorisedGroups )  */ )
        {
            $res[] = 10;
        }
        elseif  (  in_array( 13, $authorisedGroups )   || in_array( 12, $authorisedGroups )  )
        {
            $res =  [ 1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 21, 22, 23];
        }
        else 
        {
            return [];
        }
//        print_r ( $res );
        return $res;
       
    }
    
    
    
    
    
    private function getAuthorisedProjectTypes($fieldsArray) {

        $field = $this ->getField($fieldsArray, 1);
        $projectTypesNames = [];
        if ( is_array($field -> rawvalue) ) {
            $projectTypesNames = array_merge($projectTypesNames, $field -> rawvalue);
        }
        elseif( $field !== null ) {
            $projectTypesNames[] = $field -> rawvalue;
        }
       
        return $projectTypesNames;                   
      
    }

    private function getProjectTypesIdsFromNames( $db, $namesArray ) {
       
        if ( $namesArray == '') {
            return [];
        }       
        $query = $db -> getQuery(true);
        $query -> select("id") -> from("#__elg_ergon_projecttypes") -> where (" projectType in ('" . implode("','", $namesArray ). "') ");
      
        return array_column( $db -> setQuery( $query ) -> loadRowList(), 0);
    }
    
    
    private function getField($fieldsArray, $fieldId) {
       
        forEach($fieldsArray as $field) {
            if ( $field -> id == $fieldId ) {
                return $field;
            }
        }
        return null;
    }
    
    
    public function getUserField($user, $fieldId, $prepareValues = true ) {
        $userFields = FieldsHelper::getFields('com_users.user', $user, $prepareValues);
        return $this -> getField($userFields, $fieldId ) ;
    }
    
    
    
    public static function getUserNotificationTypes( $user = null )
    {
        if ( $user == null )
        {
            $user = Factory::getUser();
        }
        $groups = $user -> getAuthorisedGroups();
        // 22 power, 23 led, 25 eshop
        
        if (array_intersect( [22, 23], $groups ) !== [] )
        {
            return [16];
        }
        elseif(array_intersect( [25], $groups ) !== [] )
        {
            return [10];
        }
        else
        {
            return [];
        }
            
    }
    
    /**********************make contracts warranties*****************************/
    
    
    
    public static function makeDirFolders($path)
    {
        $fileParts = explode("/", $path);
        if (count($fileParts) > 1 ):
            $dir  = JPATH_SITE . '/images/elgergon/contracts/' . $fileParts[0] . '/';
        else:
            $dir  = JPATH_SITE . '/images/elgergon/contracts/';
        endif;
        if(!file_exists($dir)):
            mkdir($dir);
        endif;
        return $dir;
    }
    
    public static function getPojectDataForDocs($db, $idProjectState)
    {
        return $db -> setQuery("select stateDate, idProject, concat(c.surname, ' ', firstname) as fullname, c.address as customeraddress, c.email, concat(c.telephone, ' ', c.mobile) as telephone, p.projectaddress, pt.projecttype, p.idProjectType "
                . "from #__elg_ergon_projects_projectsstates ps "
                . "inner join #__elg_ergon_projects p on p.id = ps.idProject and ps.id = $idProjectState "
                . "inner join #__elg_ergon_customers c on p.idCustomer = c.id "
                . "inner join #__elg_ergon_projecttypes pt on p.idProjectType = pt.id" ) -> loadAssoc();
    }
      
    
    public static function constructionPath($tbs, $db, $idProjectState, $project)
    {
        $proposal = DataUtils::getProposalSelected($db, $project['idProject']);
        $labors = DataUtils::getLaborOfProject($db, $project['idProject']);
	$contract =  self::saveContract($idProjectState, $proposal, $project['stateDate'], $labors, $project['idProject'] );
        $tmplLabors = self::getContractLabors($labors, $project['stateDate'], $contract -> id);
        if(count($tmplLabors) > 0 ):           
            self::saveContractFiles($tbs, $tmplLabors, $project, $proposal, $project['stateDate']);
            $contract -> warrantyFile = self::makeWarranty( $db, $project, 15);
            self::saveWarrantyFile($tbs, $project, $proposal, $tmplLabors, $contract -> warrantyFile);                        
        endif;
    }
   
    private static function saveContract($idProjectState, $proposal, $stateDate, $labors, $idProject)
    {
        $contract = JTable::getInstance('contract');
        $contract -> load(['idProject' => $idProject]);                
        $contract -> idProject = $idProject;
        $contract -> idProjectState = $idProjectState;
        $contract -> contractFile = "$idProject/contract_$proposal->proposalTitle.odt";
        $contract -> supportDateStart = $stateDate;
        $contract -> supportDateFinish = date('Y-m-d', strtotime($stateDate . " +" . (count($labors) * 3 * 12) . " month"));
        $contract -> supportDateStudy = $proposal -> stateDate;
        $contract -> supportFileStudy = $proposal -> proposalFile;
        $contract -> store();
        return $contract;
    }   

    /**
     * 2nd step for making warrante file
     * @param type $project
     * @param type $proposal
     * @param type $years
     * @param type $tmplLabors
     */
    private static function saveWarrantyFile($tbs, $project, $proposal, $tmplLabors, $warrantyFile)
    {
        $oldPath = JPATH_SITE . '/images/elgergon/contracts/' . $warrantyFile;
        $newPath = JPATH_SITE . '/images/elgergon/contracts/' . $warrantyFile . '_tmp';
        rename($oldPath, $newPath);
//        $tbs = new clsTinyButStrong;
//        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN); // iso xreiazete
        $tbs -> LoadTemplate($newPath, OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('signdate', date('d/m/Y'));
        $tbs -> MergeBlock('b', $tmplLabors);
        self::makePath(dirname($newPath));
        $tbs -> Show(OPENTBS_FILE, $oldPath);
        
        if (file_exists( $oldFile ) ):
            unlink( $oldFile );
        endif;
        
	
    }
    
    
    /**
     * 1st step of making a warranty file.
     * @param type $db
     * @param type $idProject
     * @param type $years
     * @param type $warrantyFile
     */
    
    public static function makeWarranty($db, $project, $years)
    {
        
        $proposal = DataUtils::getProposalSelected($db, $project['idProject']);
        $fileName = $project['idProject'] . '/warranty_' . $proposal -> proposalTitle . '.odt';
        $tbs = new clsTinyButStrong;
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/eggiisi.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> MergeField('fc', $project);
        $tbs -> MergeField('projectprotocol', $proposal -> proposalTitle);
        $tbs -> MergeField('projectend', $project['projectEnd']);
        $tbs -> MergeField('years', $years);
        $tbs -> MergeField('studydate',  $proposal -> stateDate );
        $warrantyPath = JPATH_SITE . '/images/elgergon/contracts/' . $fileName;
        if (file_exists( $warrantyPath ) ):
            unlink( $warrantyPath );
        endif;
        self::makePath(dirname($warrantyPath));
	$tbs -> Show(OPENTBS_FILE, $warrantyPath);	
        return $fileName;
    }
    
	
    private static function saveContractFiles($tbs, $tmplLabors, $project, $proposal, $stateDate)
    {
       
            if($project['idProjectType'] == 2):               
                $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/thermoprosopis_warranty.odt', OPENTBS_ALREADY_UTF8);
                $tbs -> MergeField('fc', $project);
                $pparts = pathinfo($proposal -> proposalFile);
                $tbs -> MergeField('place', $project['projectaddress']);
                $tbs -> MergeField('proposalname', $proposal -> proposal );
                $tbs -> MergeField('insurancestart', CommonUtils::getDateFormated($stateDate) );
                $tbs -> MergeField('contractno', $proposal -> proposalTitle );
                $tbs -> MergeField('customer', $project['fullname']);
                $tbs -> MergeBlock('b', $tmplLabors);
                $testPath = JPATH_SITE . '/images/elgergon/contracts/' . $project['idProject'] . '/contract_' . $proposal -> proposalTitle . '.odt';
                if (file_exists( $testPath ) ):
                    unlink( $testPath );
                endif;
                self::makePath(dirname($testPath));
                $tbs -> Show(OPENTBS_FILE, $testPath);
            else:
                $nextDate = $tmplLabors[0]['date'];
                $years = 15;
                $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/veveosi2.odt', OPENTBS_ALREADY_UTF8);
                $tbs -> MergeField('fc', $project);
                $pparts = pathinfo($proposal -> proposalFile);
                $tbs -> MergeField('projectprotocol', $proposal -> proposalTitle );
                $tbs -> MergeField('projectend', $proposal -> projectEnd);
                $tbs -> MergeField('years', $years);
                $tbs -> MergeField('insurancestart', $stateDate);
                $tbs -> MergeField('insuranceend', $nextDate);
                $tbs -> MergeField('contractno', $proposal -> proposalTitle );
                $tbs -> MergeBlock('b', $tmplLabors);
                $testPath = JPATH_SITE . '/images/elgergon/contracts/' . $project['idProject'] . '/contract_' . $proposal -> proposalTitle . '.odt';
                if (file_exists( $testPath) ):
                    unlink( $testPath);
                endif;
                self::makePath(dirname($testPath));
                $tbs -> Show(OPENTBS_FILE, $testPath);
            endif;  //2nd document    
    }
	
	
   
//    public static function getCustomerProjectData($db, $idProject)
//    {
//        $query = "select concat(c.surname, ' ', firstname) as fullname, c.address as customeraddress, c.email, concat(c.telephone, ' ', c.mobile) as telephone, p.projectAddress as projectaddress, pt.projectType as projecttype, p.idProjectType, p.id as idProject
//        from #__elg_ergon_customers c
//        inner join #__elg_ergon_projects p on p.idCustomer = c.id and p.id = $idProject
//        inner join #__elg_ergon_projecttypes pt on p.idProjectType = pt.id";
//        return $db -> setQuery($query) -> loadAssoc();        
//    }
	
    public static function getProposalTitle($db, $prCodes)
    {
        if(is_array($prCodes)):
			$query = $db -> getQuery(true);
            $query -> clear();
            $query -> select('proposal')
            -> from('#__elg_ergon_proposal p')
            -> innerJoin('#__elg_ergon_proposaltype pt on p.idProposalType = pt.id')
            -> where('pt.proposalCode=' . $prCodes[0] . ' and p.proposalCode = ' . $prCodes[1]);
            $db -> setQuery($query);
            return $db->loadResult();
        else:
            return '';
        endif;
    }

     public static function getProposalSelected($db, $idProject)
    {
       
        $db -> setQuery("select stateDate, pr.proposalFile, replace (pr.proposalTitle, '.odt', '') as proposalTitle
                        , (select stateDate from #__elg_ergon_projects_projectsstates ps2 where ps2.idProject = $idProject and ps2.idProjectStep = 90) as  projectEnd
                        ,prop.proposal
                        from #__elg_ergon_projects_projectsstates ps
                        inner join #__elg_ergon_projectstates_jobdeals jd on ps.id = jd.idProjectState and ps.idProject = $idProject
                        inner join #__elg_ergon_projectstates_proposals  pr on pr.id = jd.idProposal
                        left join #__elg_ergon_proposal prop on prop.id = pr.idProposalCategory");
 
        $res = $db->loadObject();
       
        return ($res == null ? self::getNullProposal() : $res);
    }
    
    public static function getContractLabors($labors, $stateDate, $idContract)
    {
        if($labors->id  > 0):
            $laborDates = JTable::getInstance('contractlabordate');
            $startDate = date('Y', strtotime($stateDate)) . '-1-1';
            $tmplLabors = array();
            for($i = 3; $i <= 12; $i += 3):
                $nextDate = date('Y-m-d', strtotime($startDate . " +" . ($i * 12)  . " month"));
                $laborDates->id = null;
                $laborDates->idContract = $idContract;
                $laborDates->supportLaborDate = $nextDate;
                $laborDates->idSupportLabor = $labors->laborCode;
                $laborDates->isComplete = 0;
                $laborDates->store();
                $tmplLabors[] = ['date'=>$laborDates -> supportLaborDate, 'laborCode' => $labors->laborCode];
            endfor;
            return $tmplLabors;
        else:
            return [];
        endif;
    }
    
    
    

    /***************end make contracts warranties*************************/
	
	
	
	
    public static function getNullCustomer() {
        $o = new stdClass();
        $o->id = 0;
        $o->name = '';
        $o->communicationTool = '';
        $o->informationTool = '';
        $o->fullname = '';
        $o->profession = '';
        $o->county = '';
        $o->city = '';
        $o->address = '';
        $o->telephone = '';
        $o->mobile = '';
        $o->email = '';
        $o->dateCreated = '0000-00-00';
        return $o;
    }
    
    public static function getNullFinancialData() {
        $o = new stdClass();
        $o->id = 0;
        $o->financialProgram = '';
        $o->financialProgramState = '';
        return $o;
    }
    
    public static function getNullProtocol() {
        $o = new stdClass();
        $o->id = 0;
        $o->idProject = 0;
        $o->idProjectState = 0;
        $o->protocolFile = '';
        $o->protocolTitle = '';
        $o->comment = '';
        return $o;
    }
    
     public static function getNullProject() {
        $o = new stdClass();
        $o->id = 0;
        $o->idCustomer = 0;
        $o->fullname = '';
        $o->profession = '';
        $o->customerCounty = '';
        $o->customerCity = '';
        $o->customerAddress = '';
        $o->county = '';
        $o->city = '';
        $o->address = '';
        $o->projectType = '';
        $o->bank = '';
        $o->financialProgram = '0000-00-00';
        
        $o->eifullname = '';
        $o->customerInterest = '';
        $o->bankContact = '';
        $o->projectMechanic = '';
        $o->municipality ='';
        $o->projectAddress = '';
        
        $o->projectBuilder = '';
        $o->projectPlateMan = '';
        $o->projectTileRoofMan = '';
        //$o->visitHours = '';
        return $o;
    }
    
    public static function getNullProjectState() {
        $o = new stdClass();
        $o->id = 0;
        $o->idProject = 0;
        $o->projectState = '';
        $o->idProjectStepState = 0;
        $o->idProjectStep = '';
        $o->stateDate = '0000-00-00';
        $o->stateRecordedDate = '0000-00-00';
        $o->stateComments = '';
        $o->stepState = '';
        return $o;
    }
    
    public static function getNullDataExistingProblem() {
        $o = new stdClass();
        $o->id = 0;
        $o->idExistingProbleAction = 0;
        return $o;
    }
    
    public static function getNullGutter()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = '';
        $o->opticalArea ='';
        $o->gutterLength = '';
        $o->buildingHeight= '';
        $o->needScafolding = '';
        $o->downloadPieces= '';
        $o->downloadMeters='';
        $o->needsOldRip = '';
        $o->needsScaffolding = '';
        $o->needsOldRipComment = '';
        $o->brace = '';
        $o->isSketchMade = '';
        $o->areTilesGood = '';
        $o->isSlopeEnough = '';
        $o->futureProblems = '';
        $o->futureProblemsComments='';
        $o->areExistingObstacles='';
        $o->obstaclesComments='';
        $o->isMembraneInGutter = '';
        $o->membraneComments = '';
        $o->estimatedTime = '';
        $o->technicianComments = ''; 
        return $o;
    }
    
    public static function getNullDryAsphaltic()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = '';
       
        return $o;
    }
    
    public static function getNullDataStamped()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = '';
       
        return $o;
    }
    
    public static function getNullFloorElevation()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = '';
       
        return $o;
    }
    
    public static function getNullDryBasement()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = '';
       
        return $o;
    }
    
    public static function getNullThermalFace()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = '';
       
        return $o;
    }
    
    public static function getNullPhoto()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = 0;
        $o->photoLegend = '';
        $o->photoComments = '';
        $o->photoExt = '';
        return $o;
    }
    
    public static function getNullCall()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = 0;
        $o->idUser = 0;
        $o->callNumber = '';
        $o->callDate = '';
        $o->comments = '';
        $o->callDuration = '';
        return $o;
    }
    
    public static function getNullProposal()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = 0;
        $o->proposalFile = '';
        $o->proposalSheet = '';
        $o->proposalTitle = '';
        $o->comments = '';
        return $o;
    }
    
    public static function getNullJobDeal()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectState = 0;
        $o->advance = '';
        $o->isSuccess = '';
        $o->competitor = '';
        $o->comments = '';
        $o->idDeal = 0;
        $o->idProject =0;
        $o->projectType = '';
        $o->surname = '';
        $o->firstname = '';
        $o->profession = '';
        $o->telephone = '';
        $o->mobile = '';
        $o->email = '';
        $o->financialProgram = '';
        $o->stateDate = '';
        $o->isNotSuccess = 0;
        $o->stateComments = 0;
        $o->cost = 0;
        $o->costvat = 0;
        return $o;
    }
    
    public static function getNullPayment()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idJobDeal = 0;
        $o->idProject = 0;
        $o->idProjectState = 0;
        $o->idPaymentType = 0;
        $o->idPaymentOption = 0;
        $o->idPaymentAttribute = 0;
        $o->paymentDate = '';
        $o->expireDate = '';
        $o->amount = 0;
        $o->comments = '';
        
        return $o;
    }
    
    
    
     public static function getNullCallDataReciever()
     {
        $o = new stdClass();
        $o->id = 0;
        $o->idProjectStep = 0;
        return $o;
    }
    
    public static function getNullImplementation()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idProject = 0;
        $o->idProjectState = 0;
        $o->implementationDate = '';
        return $o;
    }
    
    public static function getNullFilterMaterials()
    {
        $o = new stdClass();
        $o->idProject = 0;
        $o->idImplementation = 0;
        $o->paymentDateFrom ='';
        $o->paymentDateTo = '';
        $o->implementationDateFrom ='';
        $o->implementationDateTo = '';
        $o->dateCreatedFrom ='';
        $o->dateCreatedTo = '';
        $o->currentDateFrom ='';
        $o->currentDateTo = '';
        $o->idMaterial = 0;
        $o->idProjectType = 0;
        $o->customer = '';
        $o->idPaymentType = 0;
        $o->idCustomer = 0;
        $o->idImplementation =0;
        $o->telephone = '';
        $o->idProjectMunicipality = 0;
        $o->idCustomerMunicipality = 0;
        $o->idProjectStep = 0;
        $o->idPersonnel = 0;
        $o->showUnpaid = 0;
        return $o;
    }
    
    public static function getNullFilterMaterialsQuantities()
    {
        $o = new stdClass();
        $o->idProject = 0;
        $o->idImplementation = 0;
        $o->paymentDateFrom ='';
        $o->paymentDateTo = '';
        $o->idMaterial = 0;
        return $o;
    }
    
    public static function getNullEmail()
    {
        $o = new stdClass();
        $o->id = 0;
        $o->idDelivery = 0;
        $o->idUser = 0;
        $o->email = '';
        return $o;
    }
    
    public static function getNullImportCalls()
    {
        $o = new stdClass();
        $o->readLines = 0;
        $o->badLines = 0;
        $o->matched = 0;
        $o->dateTo = '0000-00-0';
        
        return $o;
    }
    public static function getHypsometries($db, $idProjectState)
    {
         $query = $db->getQuery();
         $query->clear();
         $query->select("idProjectState, idHypsometryType, group_concat(length1) as hypsometries, group_concat(equation) as equations ")
                ->from("#__elg_ergon_projectstates_hypsometries")
                ->where("idProjectState = " . $idProjectState)
                ->group("idProjectState, idHypsometryType")->order("idHypsometryType" );
       //  $dbg = $query->dump();  
         $db->setQuery($query);
         return $db->loadObjectList();
    }
    
    public static function getSumHypsometries( $project_state_id, $db )
    {
        $query = $db -> getQuery( true );
        $query -> select(  'sum(length1) as sum1, idHypsometryType')
                -> from ('#__elg_ergon_projectstates_hypsometries')
                -> where('idProjectState = ' . $project_state_id)
                -> group ( 'idHypsometryType');
        return $db -> setQuery ( $query ) -> loadRowList(1);
    }
    
     public static function materialsQuantitesSum($db, $filters)
    {
        $query = $db->getQuery(true);
        $query->select("i.implementationDate, i.idProject,  m.material, materialunit, sum(im.quantity) as quantity, idPacket")
                ->from("#__elg_ergon_projectstates_implementation_material im")
                ->innerJoin("#__elg_ergon_projectstates_implementation i on im.idImplementation = i.id")
                ->innerJoin("#__elg_ergon_material m on im.idMaterial = m .id")
                ->innerJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
                ->group("implementationdate, m.material, mu.materialunit, im.unitPrice, idPacket,idProject")
                ->order("material, implementationDate, idProject, idPacket desc ");
        $andV = '';
        $whereV ='';
        if($filters->idImplementation >0)
        {
            $whereV .= $andV . ' im.idImplementation = ' . $filters->idImplementation;
            $andV = ' and ';
        }
               
        if($filters->idProject >0)
        {
            $whereV .= $andV . ' i.idProject = ' . $filters->idProject;
            $andV = ' and ';
        }
        if($filters->paymentDateFrom != '')
        {
            $whereV .= $andV . ' i.implementationDate >= ' . $db->quote($filters->paymentDateFrom);
            $andV = ' and ';
        }
        if($filters->paymentDateTo != '')
        {
            $whereV .= $andV . ' i.implementationDate <= ' . $db->quote($filters->paymentDateTo);
            $andV = ' and ';
        }
        if($filters->idMaterial > 0 )
        {
            $whereV .= $andV . ' m.id = ' . $filters->idMaterial;
            $andV = ' and ';
        }
        
        if($whereV != '')
        {
            $query->where($whereV);
        }
        $db->setQuery($query);
        return $db->loadObjectList();
    }
    
    public static function getProjectTypeSums($db, $idProjectState, $idProjectType)
    {
        $hypsometries =  CommonUtils::getObjectListGrouped(self::getHyspometriesList($db, $idProjectState ), "idHypsometryType");
        $maped= array();
        foreach($hypsometries as $key=>$value)
        {
           $maped[self::mapHypsometriesTypesNames($key)] =  $value;
        }
        switch($idProjectType)
        {
            case 1 :
                $sa = 0;
                $sp = 0;
                foreach($maped['area'] as $item)
                {
                    $sa = $sa + $item->length1;
                }
                foreach($maped['perimeter'] as $item)
                {
                    $sp = $sp + $item->length1;
                }
                break;
        }
        return $hypsometries;
    }
    
    
    public static function getHypsometriesForProjectType($db, $idProjectState, $state)
    {
        $hypsometries = CommonUtils::getObjectListGrouped(DataUtils::getHyspometriesList($db, $idProjectState ), "idHypsometryType");
        foreach($hypsometries as $key=>$value)
        {
           $state->set( DataUtils::mapHypsometriesTypesNames($key), $value);
        }
        unset($key);
        unset($value);
        return $state;
    }
    public static function getHyspometriesList($db, $idProjectState, $idHypsometryType = null)
    {
        
         $query = $db->getQuery();
         $query->clear();
         $query->select("idProjectState, idHypsometryType, length1, equation ")
                ->from("#__elg_ergon_projectstates_hypsometries")
                ->where("idProjectState = " . $idProjectState . (is_numeric($idHypsometryType)? " and idHypsometryType = " . $idHypsometryType : ""))
                ->order("idHypsometryType" );
           // $dbg = $query->dump();
         $db->setQuery($query);
         return  $db->loadObjectList();         
    }
    public static function mapHypsometriesTypesNames($idHypsometryType)
    {
        switch($idHypsometryType)
        {
            case '3': 
                return "hypsometries";
                break;
            case '4': 
                return 'dryHeight';
                break;
            case '5': 
                return 'area';
                break;
            case '6': 
                return 'perimeter';
                break;
             case '7': 
                return 'hypsometriesArea';
                break;
            case '8': 
                return 'hypsometriesFrames';
                break;
            case '9': 
                return 'hypsometriesCornerStuf';
                break;
            case '10': 
                return 'hypsometriesSkoties';
                break;
            case '11': 
                return 'hypsometriesKornizes';
                break;
            case '12': 
                return 'hypsometriesBoxPipes';
                break;
            case '13': 
                return 'hypsometriesLampades';
                break;
            case '14': 
                return 'measurementsadd';
                break;
            case '16':
                return "measurements";
                break;
             case '17':
                return "measurementsarea";
                break;
             case '18':
                return "measuremetnsareasubt";
                break;
            case '19':
                return "measuremetnshypsometries";
                break;
            case '20':
                return "mesuremetnsdryHeight";
                break;
            case '21':
                return "measurementsPerimeter";
                break;
            case '22':
                return "measurementsHypsometriesOutside";
                break;
            case '23':
                return "measurementsHypsometriesInside";
                break;
            case '24':
                return "measurementAreaOutside";
                break;
             case '25':
                return "measurementAreaInside";
                break;
              case '26':
                return "measurementPerimetricOutside";
                break;
            case '27':
                return "measurementPerimetricInside";
                break;
            case '28':
                return "measurementsHypsometries";
                break;
             case '29':
                return "areaSM";
                break;
            case '30':
                return "areaSMSub";
                break;
            case '31':
                return "moldMeters";
                break;
            case '32':
                return "downloadMeters";
                break;
            case '33':
                return "corners";
                break;
            case '34':
                return "corners45";
                break;
             case '36':
                return "measurementsHypsometriesOutside";
                break;
            case '37':
                return "measurementsHypsometriesInside";
                break;
            case '38':
                return "measurementAreaOutside";
                break;
            case '39':
                return "measurementAreaInside";
                break;
            case '40':
                return "measurementPerimetricOutside";
                break;
            case '41':
                return "measurementPerimetricInside";
                break;
        }
    }
    
    public static function getTechExtraData($db,$idProjectProjectState)
    {
        $res = array();
        $query = $db->getQuery();
        $query->clear();
        $query->select('idProjectType, ps.idProject')->from('#__elg_ergon_projects_projectsstates ps')
                ->innerJoin('#__elg_ergon_projects p on ps.idProject = p.id and ps.id  '  . (
                is_array($idProjectProjectState) ? 
                        ' in (' . implode(',', $idProjectProjectState). ')' 
                        : ' = ' . $idProjectProjectState)
                        )
                ->innerJoin('#__elg_ergon_projecttypes pt on pt.id = p.idProjectType');
        $dbg = $query->dump();
        $qr = $db->loadObject();
        if($qr->idProjectType != null)
        {
            $query->clear();
            $tn = '';
            switch($qr->idProjectType)
            {
                case 1 :
                    $tn = '#__elg_ergon_projectstates_data_thermaldoma';
                    break;
                case 2 : 
                    $tn = '#__elg_ergon_projectstates_data_thermalfaces';
                    break;
                case 4 :
                    $tn = '#__elg_ergon_projectstates_data_drybasement';
                    break;
                case 5 :
                    $tn = '#__elg_ergon_projectstates_data_gutters';
                    break;
                case 9 :
                case 6 :
                    $tn = '#__elg_ergon_projectstates_data_dryasphaltic';
                    break;
                case 7 :
                    $tn = '#__elg_ergon_projectstates_data_floorelevation';
                    break;
                case 8 : 
                    $tn = '#__elg_ergon_projectstates_data_stampedfloors';
                    break;
                case 15:
                    $tn = '#__elg_ergon_projectstates_data_vatodoma';
                    break;
            }
            if($tn != '')
            {
                $query->select('d.idProjectState, idAppointmentType, appointmentDate, appointmentType, appointmentDateTo ')
                        ->from($tn . ' d ')
                        ->innerJoin('#__elg_ergon_appointment_types at on d.idAppointmentType = at.id')
                        ->where('idProjectState in (select id from #__elg_ergon_projects_projectsstates where idProject = ' . $qr->idProject . ' and idProjectStep =2  and idProjectStepState = 3)');
                $res = $db->loadObjectList();
            }
        }
       
        return $res;
    }
  
    
    public static function groupRowsToObjectArray($rowList, $groupKey)
    {
        $lType ="";
        $data = array();
        foreach($rowList as $item)
        {
            if($lType != $item->$groupKey)
            {
                $lType = $item->$groupKey;
                $data[$lType] = array();
                
            }
            $data[$lType][] = $item;
        }
        unset($item);
        return $data;
    }
    
    public static function getProjectHead($db, $query, $idProject)
    {
        $query->clear();
        $query->select('p.id, projectType, idProjectType, c.surname, c.firstname')
                ->from('#__elg_ergon_projects p')
                ->innerJoin('#__elg_ergon_projecttypes pt on p.idProjectType = pt.id')
                ->innerJoin('#__elg_ergon_customers c on p.idCustomer = c.id')
                ->where ('p.id = ' . $idProject);
        $db->setQuery($query);
        
        $data = $db->loadObject();
        $query->clear();
        return ($data == null? self::getNullProject(): $data);
    }
    
    public static function getCustomerHead($db, $query, $idProject)
    {
        $query->clear();
        $query->select('c.id, firstName, surname')
                ->from('#__elg_ergon_customers c')
                ->where ('c.id in (select idCustomer from #__elg_ergon_projects where id = '. $idProject . ')');
        $db->setQuery($query);
        
        $data = $db->loadObject();
        $query->clear();
        return ($data == null? self::getNullCustomer(): $data);
    }
    
    public static function getProjectStatePhotos($db, $query, $idProjectState)
    {
        $query->clear(); 
        $query->select('id, idProjectState, photoLegend, photoComments,  photoExt, idPhotoType, photoFolder ')
                ->from('#__elg_ergon_projectstates_photos ')
                ->where('idProjectState = ' . $idProjectState);
       //echo $query->dump();
        $db->setQuery($query);
        $data = $db->loadAssocList();
        return CommonUtils::array_group_by($data, "idPhotoType");
        
    }
    
    
    
    
    public static function getNextStepInSequence($db, $query, $idProjectType, $idCurrentStep)
    {
        $query->clear();
        $query->select('idProjectStep')->from('#__elg_ergon_projectstep_projecttype') 
                -> where('idProjectType = ' . $idProjectType . ' and idProjectStep > ' . $idCurrentStep )
                -> order('ordering');
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    public static function getIdNextStep($db, $query, $idProjectState)
    {
        $query->clear();
        $query->select('ifNull(idNextStep, 0) as idNextStep')->from('#__elg_ergon_projects_projectsstates')->where('id=' . $idProjectState);
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    public static function getNextStep($db, $query, $idProjectState)
    {
        $query->clear();
        $query->select("ifNull(nextStep, '') as nextStep")->from('#__elg_ergon_projects_projectsstates ps')->innerJoin('#__elg_ergon_projectnextsteps pns on ps.idNextStep= pns.id')->where('ps.id=' . $idProjectState);
       // echo $query->dump();
        $db->setQuery($query);
        return $db->loadResult();
    }
    
    public static function getDataFooterView($db, $idProjectState, $tableName)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select('ns.nextStep, dt.appointmentDate, dt.appointmentDateTo, apt.appointmentType, idAppointmentType, idNextStep, sendAddress, sendMail, sendFax, stateComments')
            ->from('#__elg_ergon_projects_projectsstates ps')
            ->leftJoin('#__elg_ergon_projectnextsteps ns on ps.idNextStep = ns.id')
            ->innerJoin( $tableName . ' dt on ps.id = dt.idProjectState')
            ->leftJoin('#__elg_ergon_appointment_types apt on dt.idAppointmentType = apt.id')
            ->where('ps.id = ' . $idProjectState);
       return $db->loadObject();
    }
    
    public static function setDataFooter($table, $footerData)
    {
       $dt =  DateTime::createFromFormat('d/m/Y H:i', $footerData->appointmentDate);
       if($dt == null)
       {                 
           $footerData -> appointmentDate = date('d/m/Y H:i');
       }
       else
       {
           $footerData -> appointmentDate = $dt -> format('Y-m-d H:i');
       }
       $dt =  DateTime::createFromFormat('d/m/Y H:i', $footerData->appointmentDateTo);
       if($dt == null)
       {                  
           $footerData ->  appointmentDateTo = date('d/m/Y H:i');
       }
       else
       {
           $footerData -> appointmentDateTo = $dt -> format('Y-m-d H:i');
       }
       $table -> appointmentDate = $footerData -> appointmentDate;
       $table -> appointmentDateTo = $footerData -> appointmentDateTo;
       $table -> idAppointmentType = $footerData -> idAppointmentType;
       $table -> sendFax = $footerData -> sendFax;
       $table -> sendAddress = $footerData -> sendAddress;
       $table -> sendMail = $footerData -> sendMail;
    }
    
    
    public static function getCallsQuery($db,  $idProject = 0)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select("c.id, c.callDate, c.callNumber, c.callDuration, ifNull(idProject,0) as idProject, c.callType")
            ->from('#__elg_ergon_projectstates_calls c')
            ->innerJoin('#__elg_ergon_projects p on c.idCustomer = p.idCustomer')
            ->order("callDate desc");
        $where = '';
        if($idProject > 0 )
        {
            $where .= " p.id = $idProject"; 
        }
        $query->where($where);
        $db->setQuery($query);
        return $db->loadAssocList();
    }
    
    public static function setProjectsLatestStatesFilter(JDatabasequery $query, $id=0) {
        $query->from('#__elg_ergon_projects_projectsstates psd')
        ->innerJoin('#__elg_ergon_projectstates ps on psd.idProjectState = ps.id');
        $where  = 'psd.id in (select max(id) from #__elg_ergon_projects_projectsstates group by idProject)';
        if($id >0) {
            $where .= ' and psd.idProject = ' . $id ;
        }
        $query->where($where);
               
    }
    
    public static function getImplentationsSteps($db)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select ("id, projectStep")->from("#__elg_ergon_projectsteps")->where("id >=14 and id != 47 and id != 48 and id < 100 ");
        $db->setQuery($query);
        return $db->loadObjectList("id");
         
    }
    
    public static function getProjectType($db, $idProject)
    {
        $query = $db->getQuery(true);
        $query->clear();
        $query->select('idProjectType')->from("#__elg_ergon_projects")->where("id=" . $idProject);
        $db->setQuery($query);
        $result  =$db->loadResult();
        if($result == null)
        {
            $result = 0;
        }
        return $result;
    }
    
   
    
    
    public static function getProjectByStateStep($db, $idProjectState)
    {
        $query = "select * from #__elg_ergon_projects p inner join #__elg_ergon_projects_projectsstates ps on p.id = ps.idProject and ps.id = $idProjectState";
        return $db -> setQuery($query) -> loadAssoc();
    }
    
    public static function getImplementationStepsOfProject($db, $idProject)
    {
        $results = array(0);
        $code = Utils::getPjojectTypeImplementationCode(self::getProjectType($db, $idProject));
        if($code != '')
        {
            $query = $db->getQuery();
            $query->clear();
            $query->select("id")->from("#__elg_ergon_projectsteps")->where("stepCode like '" . $code . "%'")->order('ordering');
            $db->setQuery($query);
            $results =  $db->loadColumn();
        }
        if(count($results) == 0) $results = array(0);
        return $results;
    }
    
    public static function getExecutedImplementationStepsOfProject($db, $idProject, $sortBy='id', $sortType='desc')
    {
        $steps = implode(",", self::getImplementationStepsOfProject($db, $idProject));
        $query = $db->getQuery();
        $query->clear();
        $query->select("id, idProjectStep, idProjectStepState, idProjectState ")
                ->from("#__elg_ergon_projects_projectsstates")
                ->where("idProject = " . $idProject . " and idProjectStep in (" . $steps . ")" )
                ->order($sortBy . " " . $sortType);
        $db->setQuery($query);
        return $db->loadAssocList();
    }
    
    public static function getLastExecutedStepOfProject($db, $idProject)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select("max(id) as id")->from("#__elg_ergon_projects_projectsstates")->where("idProject = " . $idProject);
        $db->setQuery($query);
        return $db->loadResult();
                
    }
    
    public static function isImplementationOnLastStep($db, $idProject)
    {
        $isOnFinalStep = false;
        $executedSteps = self::getExecutedImplementationStepsOfProject($db, $idProject);
        $lSt = count($executedSteps);
       
        if($lSt > 0)
        {
         
            $steps = self::getImplementationStepsOfProject($db, $idProject);
            //$lastExecutedStep = self::getLastExecutedStepOfProject($db, $idProject);
         //   echo $executedSteps[0]["idProjectStep"] . '-' . $steps[count($steps) - 1];
            if($executedSteps[0]["idProjectStep"] == $steps[count($steps) - 1])
            {
                $isOnFinalStep = true;
            }
        }
        return $isOnFinalStep;
    }
    
    public static function getFiltersData()
    {
        $inp = JFactory::getApplication()->input;
        $filters = DataUtils::getNullFilterMaterials();
        $filters->isSubmited = $inp->getInt('isSubmited',0);
        if($filters->isSubmited == 0)
        {
           
            $mL = mktime(23, 59, 59, date('m')+1 , date('d') +1,   date('Y'));
            $m1 = mktime(0,0,0,date('m')-1,date('d'),date('Y')); //strtotime($mL .' -1 months');
            
            
            $filters->implementationDateFrom = date('Y-m-d', $m1);
            $filters->implementationDateTo = date('Y-m-d', $mL);
            $filters->paymentDateFrom = date('Y-m-d', $m1);
            $filters->paymentDateTo = date('Y-m-d', $mL);
            $filters->dateCreatedFrom = date('Y-m-d', $m1);
            $filters->dateCreatedTo = date('Y-m-d', $mL);
            $filters->currentDateFrom = date('Y-m-d', $m1);
            $filters->currentDateTo = date('Y-m-d', $mL);
        }
        else 
        {
            $filters->implementationDateFrom = $inp->getString('implementationDateFrom','');
            $filters->implementationDateTo = $inp->getString('implementationDateTo','');
            $filters->paymentDateFrom = $inp->getString('paymentDateFrom','');
            $filters->paymentDateTo = $inp->getString('paymentDateTo','');
            $filters->dateCreatedFrom = $inp->getString('dateCreatedFrom','');
            $filters->dateCreatedTo = $inp->getString('dateCreatedTo','');
            $filters->currentDateFrom = $inp->getString('currentDateFrom','');
            $filters->currentDateTo = $inp->getString('currentDateTo','');
            if($filters->implementationDateFrom != '') $filters->implementationDateFrom .= " 00:00:00";
            if($filters->implementationDateTo != '') $filters->implementationDateTo .= " 23:59:59";
            if($filters->paymentDateFrom != '') $filters->paymentDateFrom .= " 00:00:00";
            if($filters->paymentDateTo != '') $filters->paymentDateTo .= " 23:59:59";
            if($filters->dateCreatedFrom != '') $filters->dateCreatedFrom .= " 00:00:00";
            if($filters->dateCreatedTo != '') $filters->dateCreatedTo .= " 23:59:59";
            if($filters->currentDateFrom != '') $filters->currentDateFrom .= " 00:00:00";
            if($filters->currentDateTo != '') $filters->currentDateTo .= " 23:59:59";
        }
       
        $filters->idProject = trim($inp->getString('idProject', ''), '"[]');
        $filters->idMaterial = $inp->getString('idMaterial', '');
        $filters->idProjectType = $inp->getInt('idProjectType', 0);
        $filters->idCustomer = trim($inp->getString('idCustomer', ''), '"[]');
        $filters->telephone = $inp->getString('telephone', '');
        $filters->idProjectMunicipality = $inp->getInt('idProjectMunicipality', 0);
        $filters->idCustomerMunicipality = $inp->getInt('idCustomerMunicipality', 0);
        $filters->idProjectState = $inp->getInt('idProjectState', 0);
        $filters->laborYear = $inp->getInt('laborYear', 0);
        $filters->idProjectStep = trim($inp->getString('idProjectStep', ''), '"[]');
        $filters->idPersonnel = $inp->getInt('idPersonnel', 0);
        $filters->idProjectStepState = $inp->getString('idProjectStepState', '');
        $filters->delay = $inp->getInt('delay', '');
        $filters->idFinancialProgram = $inp->getString('idFinancialProgram', '');
        $filters -> idUserCreated = $inp -> getInt('idUserCreated', 0);
        return $filters;
    }
    
    public static function getFilters($db, $filters=null, $group= null)
    {
        $andV = '';
        $whereV = '';
            
        if($filters->idImplementation >0)
        {
            $whereV .= $andV . ' im.idImplementation = ' . $filters->idImplementation;
            $andV = ' and ';
            
        }
               
        if($filters->idProject >0)
        {
            $whereV .= $andV . ' pr.id = ' . $filters->idProject;
             $andV = ' and ';
        }
       
        if($filters->implementationDateFrom != '')
        {
            $whereV .= $andV . ' i.implementationDate >= ' . $db->quote($filters->implementationDateFrom . ' 00:00:00');
            $andV = ' and ';
        }
        
        if($filters->implementationDateTo != '')
        {
            $whereV .= $andV . ' i.implementationDate <= ' . $db->quote($filters->implementationDateTo . ' 23:59:59');
            $andV = ' and ';
        }
        
        if($filters->paymentDateFrom != '')
        {
            $whereV .= $andV . ' jpa.paymentDate >= ' . $db->quote($filters->paymentDateFrom . ' 00:00:00');
            $andV = ' and ';
        }
        
        if($filters->paymentDateTo != '')
        {
            $whereV .= $andV . ' jpa.paymentDate <= ' . $db->quote($filters->paymentDateTo . ' 23:59:59');
            $andV = ' and ';
        }
                        
        if($filters->idMaterial != '' )
        {
            $whereV .= $andV . ' m.code like ' . $db->quote('%' . $db->escape( $filters->idMaterial ) . '%'); 
            $andV = ' and ';
        }
       
        if($filters->idProjectType > 0 )
        {
            $whereV .= $andV . ' prt.id = ' . $filters->idProjectType;
            $andV = ' and ';
        }
        
        if($filters->customer != '') 
        {
            $whereV .= $andV . 'c.surname  like' . $db->quote('%' . $db->escape( $filters->customer ) . '%'); 
            $andV = ' and ';
        }
        
        if($filters->telephone != '') 
        {
            $whereV .= $andV . '( c.telephone  like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ' or  c.mobile like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ') '; 
            $andV = ' and ';
        }
            
        if($filters->idCustomer > 0) 
        {
            $whereV .= $andV . 'c.id =' . $filters->idCustomer ;
            $andV = ' and ';
        }
        
        if($filters->idPaymentType > 0) 
        {
            $whereV .= $andV . ' idPaymentType=' . $filters->idPaymentType ;
            $andV = ' and ';
        }
      
        return $whereV;
    }
    
     public static function  saveStep($idStep, JTable $projectState, JRegistry $state, JTable $project = null, $saveClassName=null)
     {
         if($saveClassName == null)
         {
             require 'savestepstate' . $idStep . '.php';
             $saveClassName = 'SaveStepState' . $idStep;
            
         }
         $saveClassName::saveStep($projectState, $state, $project);
     }
    public static function materialsSum($db, $filters)
    {
        //$filters = self::getFiltersData();
        $query = $db->getQuery(true);
        $query->select("distinct i.implementationDate, i.idProject,  m.material,   mu.materialunit, im.unitPrice, prt.projectType , sum(case when im.quantity >= 0 then im.quantity else 0 end ) as quantity 
                , sum(case when im.quantity < 0 then im.quantity else 0 end ) as quantitym, sum(im.cost) as cost, pst.projectStep, c.surname, c.firstName")
                ->from("#__elg_ergon_projectstates_implementation_material im")
                ->innerJoin("#__elg_ergon_projectstates_implementation i on im.idImplementation = i.id " . ($filters->idImplementation > 0 ? " and im.idImplementation = " . $filters->idImplementation : "") . " " . ($filters->implementationDateFrom != '' ? " and i.implementationDate >= " . $db->quote($filters->implementationDateFrom ) : "" ) . " " . ($filters->implementationDateTo != ''? " and i.implementationDate <= " . $db->quote($filters->implementationDateTo) : ""))
                ->innerJoin("#__elg_ergon_projects_projectsstates ps on ps.id = i.idProjectState")
                ->innerJoin("#__elg_ergon_projects p on p.id = i.idProject " . ($filters->idProject > 0 ? " and p.id = " . $filters->idProject : "") . " " . ($filters->idProjectType > 0 ? " and p.idProjectType = " . $filters->idProjectType : ""))
                ->innerJoin("#__elg_ergon_projecttypes prt on p.idProjectType = prt.id")
                ->innerJoin("#__elg_ergon_customers c on c.id = p.idCustomer " . ($filters->telephone != '' ? ' and ( c.telephone  like' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ' or  c.mobile like ' . $db->quote('%' . $db->escape( $filters->telephone ) . '%' ) . ') ': '') . " " . ($filters->idCustomer > 0 ? ' and c.id = ' . $filters->idCustomer  :'')) 
                ->innerJoin("#__elg_ergon_material m on im.idMaterial = m .id " . ($filters->idMaterial != "" ? " and  m.id= " . $filters->idMaterial : ""))
                ->innerJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id")
                ->innerJoin('#__elg_ergon_projectsteps pst on pst.id = ps.idProjectStep')
                ->group ('i.implementationDate, i.idProject,  m.material,   mu.materialunit, im.unitPrice, prt.projectType, pst.projectStep, c.surname, c.firstName')
                ->order("implementationDate, idProject, material");
       
         // echo $query->dump();
        
       
        $db->setQuery($query);
        return $db->loadObjectList();
    }
    
    public static function storeImplementationMaterials(JTable $tbMaterial, JDatabase $db, $params,$idImplementation, $delWith0 = false)
    {
       
        if ( count( $params -> materials ) > 0 ):
            $query = $db->getQuery(true);
            $query->select(' m.id, m.material, mu.materialUnit, unitPrice')
                    ->from("#__elg_ergon_material m")
                    ->innerJoin("#__elg_ergon_materialunit mu on m.idUnit = mu.id  ")
                    ->where("m.id in (" . implode(",", $params->materials) . ")" );
            $db->setQuery($query);
            $data = $db->loadAssocList("id");
        else:
            $data = [];
        endif;
        $cnt = count($params->materials);
        for($i = $cnt - 1; $i>=0 ; $i--)
        {
            
            if(is_numeric($params->quantities[$i] ))
            {
                if($params->quantities[$i] != 0)
                {
                    $tbMaterial->id = ($params->ids[$i] == 0 ? null : $params->ids[$i]);
                    $tbMaterial->idImplementation = $idImplementation;
                    $tbMaterial->idMaterial  = $params->materials[$i];
                    $tbMaterial->quantity  = $params->quantities[$i];
                    $tbMaterial->unitPrice = $data[$params->materials[$i]]["unitPrice"];
                    $tbMaterial->cost = ($tbMaterial->unitPrice * $params->quantities[$i]);
                    $tbMaterial->idPacket = $params->idPacket[$i];
                    $tbMaterial->store();
                }
                else
                {
                    if($params->ids[$i] > 0)
                    {
                        $tbMaterial->delete($params->ids[$i]);
                    }
                }
                
            }
            
        }
    }
    
    public static function getImplementationPersonnel($db, $idImplementation, $showall = true)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select("p.id, ifNull(ip.id,0) as idItem, ifNull(ip.idImplementation, 0) as idImplementation, i.idProject, p.id as idPersonnel,   externalPartner, ifNull(ip.payday,0) as payday, ifNull(ip.overdue,0) as overdue")
                    ->from("#__elg_ergon_externalpartners p")
                    ->leftJoin("#__elg_ergon_projectstates_implementation_personnel ip on p.id = ip.idPersonnel and ip.idImplementation = $idImplementation")
                    ->leftJoin('#__elg_ergon_projectstates_implementation i on i.id = ip.idImplementation')
                    ->where('idPartnerType = 6' . ($showall == false ? ' and ip.idImplementation = ' . $idImplementation : ''));
        $db->setQuery($query);
       // echo $query->dump();
        $res=  $db->loadAssocList();
        $query->clear();
        return $res;
            
    }
    public static function getPersonnelSalaries($db, $filters)
    {
        $query = $db->getQuery();
        $query->clear();
        $db->setQuery($query);
        $query->select("ep.externalPartner, pim.implementationDate, pim.idProject, pt.projectType, pim.id as idImplemenation
            , pim.idProjectState, ip.idPersonnel, ip.payday, ip.overdue
            ,weekofyear(pim.implementationDate) as yearWeek, DATE_ADD(implementationDate, INTERVAL(1-DAYOFWEEK(implementationDate)) DAY) as weekStart
            ,DATE_ADD(implementationDate, INTERVAL(7-DAYOFWEEK(implementationDate)) DAY) as weekEnd, ep.payday  as dayPayment, ep.overdue as overduePayment, ep.insurance as insurancePayment ")
            ->from("#__elg_ergon_externalpartners ep")
            ->innerJoin("#__elg_ergon_projectstates_implementation_personnel ip on ip.idPersonnel = ep.id")
            ->innerJoin("#__elg_ergon_projectstates_implementation pim on pim.id = ip.idImplementation")
            ->innerJoin("#__elg_ergon_projects p on pim.idProject = p.id")
            ->innerJoin("#__elg_ergon_projecttypes pt on pt.id = p.idProjectType")
            ->leftJoin ("#__elg_ergon_personnel_salaries psal on ip.idImplementation = psal.idImplementation  and  ip.idPersonnel =  psal.idExternalPartner")
            //->where()
            ->order("implementationDate, externalPartner");
            // $where = ' psal.amount is null '; 
            // $filters = DataUtils::getFiltersData();
            $where2 = '';        
            $and = '';
        
        if($filters->paymentDateFrom != '')
        {
            $where2 .=   $and . ' pim.implementationDate >= ' . $db->quote($filters->paymentDateFrom);
            $and = ' and ';
        }
        
        if($filters->paymentDateTo != '')
        {
            $where2 .= $and . '  pim.implementationDate <= ' . $db->quote($filters->paymentDateTo);
            $and = ' and ';
        }
        
        if($filters->idProject >0 )
        {
            $where2 .= $and . '  pim.idProject = '  . $filters->idProject;
            $and = ' and ';
        }
        if($filters->idPersonnel >0 )
        {
            $where2 .= $and . '  ep.id = '  . $filters->idPersonnel;
            $and = ' and ';
        }
        if($filters->showUnpaid == 1) {
            $where2 .= $and . '  psal.amount is null ';
            $and = ' and ';
        }
        $query->where( $where2);
        return $db->loadObjectList();
    }
    
  
    
    
    public static function getHistoryComments($db, $idProject)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select('stateComments, projectStep, stateDate from #__elg_ergon_projects_projectsstates ps inner join #__elg_ergon_projectsteps pst on ps.idProjectStep = pst.id where idProject = ' . $idProject . ' order by ps.id desc');
        $res = $db->loadAssocList();
        $query->clear();
        return $res;
    }
    
    
//    public static function getHistoryCommentsHTML($db, $idProject)
//    {
//        $data = self::getHistoryComments($db, $idProject);
//        
//    }
    public static function setManagerComments($originalComments) {
       
                $originalComments = str_replace(')', '</span>', str_replace('(', '<br /><span style="color:red" >', $originalComments));
                //$originalComments =  str_replace($item, $ns, $originalComments);
           
        return $originalComments;
    }
    

    public static function getProjectKefKod($db, $idProject=0)
    {
        $query = $db->getQuery();
        $query->clear();
        $query->select('idProject, group_concat(kefkod) as kefkod')
                ->from('#__elg_ergon_projectstates_jobdeals')
                ->where('kefkod is not null and kefkod != \'\'' . ($idProject != 0 ? ' and idProject = ' . $idProject : ''))
                ->group('idProject');
        
        return $db->loadAssocList('idProject'); 
    }
    
   

      public static function getProposalsData($db, $idProject)
    {
        $results = new stdClass();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('id')->from('#__elg_ergon_projects_projectsstates')->where('idProject=' . $idProject . '  and idProjectStep=47');
        $results->editProjectState = $db->loadResult();
        if($results->editProjectState != null)
        {
            $query->clear();
            $query->select('p.id, p.proposalFile, p.proposalTitle, pr.proposalRank')->from('#__elg_ergon_projectstates_proposals p')->leftJoin('#__elg_ergon_proposalrank pr on  p.idProposalRank = pr.id')->where('p.idProject=' . $idProject . '  and p.idProjectState = ' . $results->editProjectState);
            $results->proposals = $db->loadObjectList();
            
        }
        else
        {
            $results->proposals = array();
        }
        return $results;
    }
    
    public static function getDealSettlements($db, $idDeal)
    {
        return $db -> setQuery("select s.id as idSet, s.idDeal, s.sDate, s.amount as totalSet, s.idType, si.id,  si.idSettlement, si.amount, si.interest, si.total,  si.expireDate, si.idStatus 
                from haedf_elg_deal_settlement s
                inner join haedf_elg_deal_settlement_installment si on s.id = si.idSettlement and s.idDeal = $idDeal
                order by s.sDate desc, idSet asc, si.expireDate desc") -> loadAssocList();
    }
    
    
    public static function addNewFinacialProperty( $data )
    {
        $table = JTable::getInstance( 'FinancialDetailProperty' );
        return CommonUtils::insertNewValue($table, $data );
    }
    
    
    /** thermal **/
    public static function getThermalCommon( $db , $projectstate_id)
    {
        $query = $db -> getQuery( true );
        $query -> select(' tc.projectstate_id, tc.construction_year, hs.heat_system, hs.id as heat_system_id, cs.cooling_system'
                . ', cs.id as cooling_system_id, pw.provider as power_provider, ng.natgaz_provider')
            -> from('#__elg_ergon_projectstates_data_thermal_common tc')
            ->  leftJoin ( '#__elg_ergon_heat_system hs on tc.heat_system_id = hs.id' )
            ->  leftJoin ( '#__elg_ergon_cooling_system cs on tc.cooling_system_id = cs.id' )
            -> leftJoin('#__elg_power_provider pw on tc.power_provider_id = pw.id')
            -> leftJoin('#__elg_natgaz_provider ng on tc.gaz_provider_id = ng.id')
                -> where ( 'projectstate_id = '  . $projectstate_id );
        return $db -> setQuery( $query ) -> loadAssoc();
    }
    
    
    public static function getProposalClima($db, $project_proposal_id)
    {
        $query = $db -> getQuery();
        $query -> clear();
        $query -> select ('project_proposal_id, city_id, bu, `by`, discount_prc, labor_cost, material_cost, total_cost, selected_systems, material_cost2')
                -> from ( '#__elg_ergon_proposal_clima_rel')
                -> where( 'project_proposal_id = ' . $project_proposal_id );
        return $db -> loadAssoc();
    }
    
     public static function getZnxSystems($db, $project_proposal_Id)
    {
         
        $query = $db -> getQuery( true );
        $query -> select('z.id, z.type, z.area, capacity, z.price_double, z.price_triple, dz.price_id, dz.type_id')
                -> from('#__elg_znx z')
                -> leftJoin('#__elg_ergon_projectstates_data_znx  dz on z.id = dz.price_id')
                -> leftJoin('#__elg_ergon_projects_projectsstates ps on dz.idProjectState = ps.id  ' )
                -> leftJoin('#__elg_ergon_projectstates_proposals pr on pr.idProjectState = ps.id and pr.id = ' . $project_proposal_Id)
                ->order('z.price_double, z.price_triple');
        return $db -> setQuery( $query ) -> loadAssocList();                
    
    }
    
     public static function getProposalIDCode( $db, $project_proposal_id)
    {
        $query = $db -> getQuery(true);
        $query -> select('proposalTitle') -> from ('#__elg_ergon_projectstates_proposals') -> where ('id = ' . $project_proposal_id );
        $proposal = $db -> setQuery ( $query ) -> loadResult();
        if ($proposal != null ):
            return explode('.', $proposal) [0];
        else:
            return 0;
        endif;
    }
    
    public static function saveThermlaData( $thermalTable, $idProjectState, $data)
    {
         $thermalTable -> delete ( $idProjectState );
         $thermalTable -> bind ( $data );
         $thermalTable -> projectstate_id =$idProjectState  ;
         return $thermalTable  -> insertWithUniqueKey();
    }
}
