<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 *
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE .'/libraries/joomla/controllers/itemcontroller.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
// require JPATH_COMPONENT_SITE . '/models/modelsavestep2.php';
  require_once JPATH_COMPONENT_SITE . '/libraries/joomla/notifications/notificatorimmediatelyfactory.php';
 /**
  * elgergon controller that makes.
  * @package e-logism.joomla.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  *
  */
class ElgergonControllerProtocolMakeFile extends ItemController{
     public function execute()
    {
        parent::execute();
        $this->makeProtocol($this->basicData['idProject'], $this->basicData['idProjectState']);
        $this->redirectUrl = $this->commonUrl .'&view=protocols&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'];
        $this->redirect();
    }

  

    private function makeProtocol($idProject, $idProjectState)
    {
            $fields = array();
            $db = JFactory::getDbo();
            $query = $db->getQuery(true);
            $db->setQuery($query);
            $query->clear();            
            $query->select('c.surname, c.firstname')->from('#__elg_ergon_customers c')->innerJoin("#__elg_ergon_projects p on c.id = p.idCustomer and p.id = $idProject");
            $customerData = $db->loadObject();
            if($customerData == null)
            {
                $customerData = DataUtils::getNullCustomer();
            }
            
            $proposal = DataUtils::getProposalSelected($db, $idProject);
            
            $fields['customer']= $customerData->surname . ' ' . $customerData->firstname;
            $fields['date'] = CommonUtils::getDateFormated(date('Y-m-d'), 'd/m/Y'); 
            
            
            
            $table = JTable::getInstance('protocol');
            
//            $protocol = DataUtils::getNullProtocol();
//            $table->bind($protocol);
            $table->id = null;
            $table->idProjectState = $idProjectState;
            $table->idProject = $idProject;
            $table->store();
            $table->protocolTitle = $idProject . '_' . $table->id;
            $table->protocolFile = '/images/elgergon/protocols/protocol_' . $table->protocolTitle . '.odt';
            $table->store();
            $fields['protocol'] = str_replace('.odt', '', $proposal->proposalTitle); //$table->id;
            $TBS = new clsTinyButStrong;
            $TBS->Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
            $TBS->LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/protocol_of_complete.odt', OPENTBS_ALREADY_UTF8);
            $TBS->MergeField('f', $fields);
          
            $savePath = JPATH_SITE . $table->protocolFile;
            $TBS->Show(OPENTBS_FILE, $savePath);          
           
    }





}
?>
