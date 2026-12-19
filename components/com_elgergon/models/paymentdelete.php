<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
    defined( '_JEXEC' ) or die( 'Restricted access' );
    require JPATH_COMPONENT_SITE . '/libraries/joomla/models/modelsave2.php';
    jimport('joomla.filesystem.file');
 /**
  * Photos save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelPaymentDelete extends ModelSave2
 { 
    function setState(JRegistry $state) 
    {
        parent::setState($state);  
        $this -> tables['payment'] -> load($state -> get('id'));
        $idJobDeal = $this -> tables['payment'] -> idJobDeal;
        $res = $this -> tables['payment'] -> delete();
        if(!$res):
             $state -> set('errors', $this -> tables['payment'] -> getErrors());
        endif;
        $db = $this -> getDb();
        $idProjectType = $db -> setQuery("select idProjectType from #__elg_ergon_projectstates_jobdeals jd inner join #__elg_ergon_projects_projectsstates ps on jd.idProjectState = ps.id and jd.id = $idJobDeal inner join #__elg_ergon_projects p on ps.idProject = p.id") -> loadResult();
        if ($idProjectType == 16):
            $this -> removeSalesmanSallary($db, $state -> get('id'));
        endif;
        
        $state -> set('idJobDeal', $idJobDeal);
    }
    
    
    private function removeSalesmanSallary($db, $payment_id)
    {
       
         if($payment_id > 0):
            $ids = $db -> setQuery ("select wp.id,count(*)  as cnt from #__elg_work_payment_connection wpc "
            . "inner join #__elg_work_payment wp on wpc.work_payment_id = wp.id and  wpc.connection_type_id =1 and  wpc.connection_id = $payment_id "
            . "group by wp.id having count(*) = 1" ) ->  loadColumn(0);
            if ( count($ids) > 0 ):
                $db -> setQuery('delete from #__elg_work_payment where id in (' . implode(',', $ids) . ')' ) -> execute(); 
            endif;
            $db-> setQuery("delete from #__elg_work_payment_connection where connection_id = $payment_id") -> execute();
            $db -> setQuery("delete from #__elg_ergon_projectstates_jobdeals_payments where id = $payment_id") -> execute();
        endif;
    }
}
