<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require 'datautils.php';
 /**
  * Job deal edit item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */        
  class ElgergonModelJobDealEdit extends JModelDatabase{ 
      
    function getState() 
    {
        $state = parent::getState();
        $data = new stdClass();
        $form = array();                                                                                                                    
        $form['jobdeal'] = JForm::getInstance('jobdeal', Utils::getDefaultFormPath() .'/jobdeal.xml');
        $db = $this->getDb();
        $id = $state -> get('id', 0); // id of proposal
       
        if($id > 0 ):
            $dd = dataUtils::getJobDealIdsByProposalId($db, $id);
       
            if( $dd -> idDeal > 0):
             
                $table = JTable::getInstance('jobdeal');
                $table -> load($dd -> idDeal);
                $form['jobdeal'] -> bind($table);
                $form['jobdeal'] -> setValue('idProposal', null, $id);
            else:
                 
                $idProjectType = DataUtils::getProjectType($db, $dd -> idProject ) ;
                if( $idProjectType  == 16 ||  $idProjectType  == 17 ):
//                    $initCost = $db -> setQuery("select sum(m.unitPrice * ldt.quantity) as initCost
//                    from #__elg_ergon_projectstates_data_lamp_detail ldt
//                    inner join #__elg_ergon_projectstates_data_lamp l on l.id = ldt.`idProjectStateLamp`
//                    inner join #__elg_ergon_projects_projectsstates ps on l.idProjectState = ps.id and idProject = $dd->idProject
//                    inner join haedf_elg_ergon_material m on ldt.idNewLamp = m.id") -> loadResult();
                    
                    $initCost = $db -> setQuery ("select sum(pd.discountPrice * ld.quantity) as initCost "
                                                . " from #__elg_ergon_projectstates_proposals pp " 
                                                . " inner join #__elg_ergon_projects_projectsstates ps on pp.idProjectState = ps.id and pp.id = $id "
                                                . " inner join #__elg_deal_proposal_discount pd on pd.idProposal = pp.id " 
                                                . " inner join #__elg_ergon_material m on m.id = pd.idMaterial "
                                                . " inner join #__elg_ergon_projects_projectsstates pst on pst.idProject = ps.idProject and pst.idProjectStep = 2 and pst.idProjectStepState = 3 "
                                                . " inner join #__elg_ergon_projectstates_data_lamp l on l.idProjectState =  pst.id "
                                                . " inner join #__elg_ergon_projectstates_data_lamp_detail ld on l.id = ld.idProjectStateLamp and ld.idNewLamp = pd.idMaterial"
                                                ) -> loadResult();
                $form['jobdeal'] -> setValue ( 'initCost', null, $initCost );
                    if($form['jobdeal'] -> getValue('percentSalary', '') == ''):
                        $profile = JUserHelper::getProfile($dd -> idSalesMan) -> userkelpno;
                        if (isset($profile['percent'])):
                            $form['jobdeal'] -> setValue ( 'percentSalary', null, $profile['percent'] );
                        else:
                            $form['jobdeal'] -> setValue ( 'percentSalary', null, 0 );
                        endif;
                    endif;
                endif;   
               
                $form['jobdeal'] -> setValue('idProposal', null, $id);
                $form['jobdeal'] -> setValue('discount', null, $dd -> discount);
                $form['jobdeal'] -> setValue('cost', null, $form['jobdeal'] -> getValue('initCost') * (1 - ($dd -> discount / 100)) );
            endif;   
            
            $form['jobdeal'] -> setValue('stateDate', null, $dd -> stateDate);
            $form['jobdeal'] -> setValue('stateComments', null, $dd -> stateComments);
            $query= $db -> getQuery(true); 
            $data -> projectHead = DataUtils::getProjectHead($db, $query, $dd -> idProject);
            $data -> dealIds = $dd;
        else:
            
             $query= $db -> getQuery(true); 
                $data -> projectHead = DataUtils::getProjectHead($db, $query, $state ->get('idProject') );
        endif;
        
        $state -> set('data', $data);
        $state -> set('forms',$form);
        return $state;
    }
    
    
}