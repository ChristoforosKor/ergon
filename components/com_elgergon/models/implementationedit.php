<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require JPATH_COMPONENT_SITE . '/models/datautils.php';
 require JPATH_COMPONENT_SITE . '/models/implementationmaterialedit.php';
 /**
  * Job deal edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */

        
  class ElgergonModelImplementationEdit extends JModelDatabase{ 
       
    function getState() {
        $input = JFactory::getApplication()->input;
        $idImplementation = $input->getInt('idImplementation', 0);
        $idPacket = $input->getInt('idPacket', 0);
        $state = parent::getState();
        $data = new stdClass();
        $form = array();
        $db = $this->getDb();
        $query= $db->getQuery(true); 
        $db->setQuery($query);
        $form['implementation'] = JForm::getInstance('implementation', Utils::getDefaultFormPath() .'/implementation.xml');
        $form['implementationpacket'] = JForm::getInstance('implementationpacket', Utils::getDefaultFormPath() .'/implementationpacket.xml');
        
        $table = JTable::getInstance('implementation');
        $tableP = JTable::getInstance('implementationPacket');
        $tablePP = JTable::getInstance('projects_projectsstates');
        if( $idImplementation > 0 ) {
            $table->load($idImplementation);
            $rp = $tablePP->load($table->idProjectState);
            if($rp === false)
            {
                exit('wrong projectprojectstate while loading imeplementationedit');
            }
        }
        else {
            $query->clear();
            
            $query->select('stateDate')->from('#__elg_ergon_projects_projectsstates')->where('id=' . $state->get('idProjectState'));
            $db->setQuery($query);
            $table->implementationDate =  $db->loadResult();
            $query->clear();
        }
         if($idPacket > 0)
        {
            $tableP->load($idPacket);
        }
        else 
        {
            $tableP->departure = $table->implementationDate;
        }
        $form['implementation']->bind($table);
        $form['implementationpacket']->bind($tableP);
        $form['implementationpacket']->setValue('idImplementation', null, $idImplementation); // force implementation id even when new packet.
        $idProject = $state->get('idProject');
        if($form['implementationpacket']->getValue('kefkod', '') == '')
        {
            $kefKods = DataUtils::getProjectKefKod($db, $idProject );
            $form['implementationpacket']->setValue('kefkod', null, $kefKods[$idProject]['kefkod'] );
        }
        $form['implementation']->setValue('stateComments', null, $tablePP->stateComments);
        $data->projectHead = DataUtils::getProjectHead($db, $query, $idProject);
        
        $matModel = new ElgergonModelImplementationMaterialEdit();
        $matModel->setState($state);
        $data->materials = $matModel->getState()->get('materials');
        
        
        
        $state->set('data', $data);
        $state->set('forms',$form);
        return $state;
    }
}