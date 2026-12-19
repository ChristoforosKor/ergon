<?php

/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Phone Call model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgergonModelPersonnelSalaryEdit extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $id= $state->get('id', 0);
        $table = JTable::getInstance('personnelsalaries', 'Table');
        $form['personnelsalary'] = JForm::getInstance('personnelsalary', Utils::getDefaultFormPath() .'/personnelsalary.xml');
        $partnerName = '';
        if($id > 0)
        {
            $table->load($id);
            
            $form['personnelsalary']->bind($table);
            $db = $this->getDb();
            $query = $db->getQuery(true);
            $query->select("externalPartner")->from("#__elg_ergon_externalpartners")->where("id = " . $table->idExternalPartner);
            $db->setQuery($query);
            $partnerName = $db->loadResult();
        }
        $state->set('forms', $form);
        $state->set('partnerName', $partnerName);   
        return $state;
    }
}
?>