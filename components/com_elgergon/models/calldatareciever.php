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


class ElgergonModelCallDataReciever extends JModelDatabase{ 
    function getState() {
        $state = parent::getState();
        $phone = $state->get('phone','');
        if($phone != '')
        {
           $data = new stdClass();
           $db = $this->getDb();
           $phone = $db->quote('%' . $db->escape( $phone ) . '%');
           //$phone = $db->quote($db->getEscaped( $phone) );
            
            $query = $db->getQuery();
            $query->clear();
            $query->select("p.id, max(ps.idProjectStep) as idProjectStep")
                    ->from("#__elg_ergon_projects p")
                    ->innerJoin("#__elg_ergon_customers c on p.idCustomer = c.id")
                    ->innerJoin("#__elg_ergon_projects_projectsstates ps on p.id = ps.idProject and (c.telephone like " . $phone . " or mobile like " . $phone . ")")
                    ->group("p.id");
            $dbg = $query->dump();
            $db->setQuery($query);
            $dataO = $db->loadObject();
            if($dataO == null)
            {
                $dataO = DataUtils::getNullCallDataReciever();
            }
        }   
        else
        {
            $dataO = DataUtils::getNullCallDataReciever();
        }
       
        $data->set1 = $dataO;
        //$data->projectHead = DataUtils::getProjectHead($db, $query, $state->get('idProject', 0));
        $state->set('data', $data);
        return $state;
    }
}
?>