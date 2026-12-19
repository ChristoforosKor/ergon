<?php
/*------------------------------------------------------------------------
# com_elgergasia - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
 defined( '_JEXEC' ) or die( 'Restricted access' );
  require dirname(__FILE__) . '/datautils.php';      
  class ElgergonModelImplementationPersonnelEdit extends JModelDatabase{ 
       
    function getState() {
        $state = parent::getState();
        $data = new stdClass();
//        $data= new stdClass();
//        $id = $state->get('id');
//        $form['implementationpersonnel'] = JForm::getInstance('implementationpersonnel', Utils::getDefaultFormPath() .'/implementationpersonnel.xml');
//        if($id > 0)
//        {
//            $row = JTable::getInstance('implementationpersonnel','Table');
//            
//            $form['implementationpersonnel']->bind($row);
//            
//        }
//        $state->set('forms', $form);
        $inp = JFactory::getApplication()->input;
        $idImplementation = $inp->getInt('idImplementation', 0);
        $db = $this->getDb();
        $query = $db->getQuery();
        $data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject', 0));
//        $query->clear();
//          $query->select('p.id as idPersonnel, ifNull(ip.id,0) as idItem, ifNull(ip.idImplementation, 0) as idImplementation, idProject,   externalPartner, ip.payday, ip.overdue, 0 as ro ')
//                    ->from('#__elg_ergon_externalpartners p')
//                    ->leftJoin('#__elg_ergon_projectstates_implementation_personnel ip on p.id = ip.idPersonnel and ip.idImplementation = ' . $idImplementation  )
//                    ->where(' idPartnerType = 6 and p.id >0');
//       
//            $db->setQuery($query);
//             $data->personnel = $db->loadAssocList();
            $data->personnel = DataUtils::getImplementationPersonnel($db, $idImplementation);
          
           
            $state->set('data',  $data);
        return $state;
    }
}
?>