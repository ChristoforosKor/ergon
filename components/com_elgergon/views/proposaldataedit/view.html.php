<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 use Joomla\CMS\Form\Form;
 /**
  * Phone call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class ElgErgonViewProposalDataEdit extends ItemView
{
    
    public function render () 
    {
        
        $data = $this -> state -> get('data');
        $this -> proposal_type = $data['proposal_type'];
        if ( $this -> proposal_type === '44' || $this -> proposal_type === '45') :
          
            $this -> koufomaOrder = $data['koufomataOrder'];
            $this -> project_proposal_id = $data['project_proposal_id'];
          
            $this ->setLayout( 'partkoufomaorder' );
        else:
            $this -> setLayout( 'partproposaldata1' );
            $this -> proposals_systems = $this -> reformProposalSystemList( $data['proposals_systems'] );
            $this -> project_proposal_Id = $data['project_proposal_Id'];
            $this -> formClima = $this -> state -> get('forms')['clima'];
            $sSys = $data['proposal_clima']['selected_systems'];
            $sys = json_decode( $sSys , true);
            if (is_array( $sys ) ):
                $this -> selectedSystems = $sys;
            else:
                $this -> selectedSystems = [];
            endif;
            $this -> proposal_type = $data['proposal_type'];
            $this ->znx_systems = $data['znx_systems'];
        endif; 
        
        return parent::render();
    }   
    
    private function reformProposalSystemList($proposalList)
    {
        $res = [];
        forEach ( $proposalList as $item):
            if ( !isset( $res[ $item['category'] ] ) ):
                $res[ $item['category'] ] = [];
            endif;
            $res[ $item['category'] ][ ]= $item ;
        endforeach;
        unset($item);
        return $res;
    }
   
}