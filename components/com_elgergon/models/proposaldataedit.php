<?php

/**
 * e-logism's ergon
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Projects Private messages with out project connection.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */


class ElgErgonModelProposalDataEdit extends JModelDatabase
{ 
    function getState() 
    {
        $state = parent::getState();     
        $project_proposal_id = $state -> get('id', 0);
        $db = $this ->getDb();
        $proposalType = DataUtils::getProposalIDCode( $db, $project_proposal_id );
        if ( $proposalType === '44' || $proposalType === '45' ):
            require_once JPATH_COMPONENT_SITE . '/models/koufomataordereditdata.php';
            $model = new  ElgergonModelKoufomataOrderEdit($state, $db);
            $state2 =  $model -> getState();
            $data = $state2 -> get('data');
            $data['proposal_type'] = $proposalType;
            $data['project_proposal_id'] = $project_proposal_id;
            $state -> set('data', $data);
            return $state2;
        else:
            $formClima =    JForm::getInstance('clima', Utils::getDefaultFormPath() .'/clima.xml');
            if ( $proposalType === '46' ):            
                 $data = [
                   'znx_systems' =>   DataUtils::getZnxSystems($this ->getDb(), $project_proposal_id)
                     ,'project_proposal_Id' => $project_proposal_id
                     ,'proposal_clima' => DataUtils::getProposalClima( $this -> getDb(), $project_proposal_id )
                    ,'proposal_type' => $proposalType
                    ,  'proposals_systems' => []
                 ];
              $formClima -> bind ( $data['proposal_clima'] );
            else:             
                $systems  = $this -> getList( $this ->getDb(), $project_proposal_id, $proposalType);
                $data = [
                    'proposals_systems' => ( $proposalType === '43'  || $proposalType === '47'  ? $systems: [] ) 
                    ,'project_proposal_Id' => $project_proposal_id
                     ,'proposal_clima' => DataUtils::getProposalClima( $this -> getDb(), $project_proposal_id )
                    ,'proposal_type' => $proposalType
                        , 'znx_systems' => []
                    ];
                if ( count( $systems ) > 0 ):
                   $formClima -> bind ( $systems[0] ); 
                endif;
                $formClima -> bind ( $data['proposal_clima'] );           
            endif;
            $state -> set('data', $data );
            $state -> set('forms' , ['clima' => $formClima]);
        endif;
        return $state;
    }
    
    private function getList($db, $project_proposal_Id, $proposalType) {
        
        $query = $db -> getQuery( true );
        
        $query -> select( 's.id, s.category_id, c.category, s.glue, s.thermal_insulation, s.basic_layer, s.coating, srel.final_selection, srel.id as selection_id, srel.final_price, srel.isolation_thick, srel.felizol_thick')
        -> from ( '#__elg_ergon_proposal_system s' )
        -> innerJoin ('#__elg_ergon_proposal_system_category c on s.category_id = c.id');
        if ( $proposalType === '43' || $proposalType === '47'):
            $query -> leftJoin ('#__elg_ergon_projectstates_proposal_system_rel srel on srel.proposal_system_id = s.id  and srel.project_proposal_id = ' . $project_proposal_Id);
        else:
            $query -> innerJoin ('#__elg_ergon_projectstates_proposal_system_rel srel on srel.proposal_system_id = s.id  and srel.project_proposal_id = ' . $project_proposal_Id);
        endif;
        if ( $proposalType === '43'  || $proposalType === '47'):
            $query -> where ('c.id != 4');
        endif;
        $query  -> order ( 'category_id, glue, thermal_insulation, basic_layer,coating');
        return $db -> setQuery( $query ) -> loadAssocList();
    }
    
   
    
    
}