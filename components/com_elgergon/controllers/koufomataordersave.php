<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
  // require JPATH_SITE .'/components/com_elgergon/libraries/joomla/controllers/itemcontrollersave.php';
 use Joomla\Registry\Registry;
 
 /**
  * elgergon controller that saves appointments's data.
  * @package e-logism.ergon.site
  * @subpackage controllers
  * @author Christoforos J. Korifidis
  * 
  * 
  */
class ElgergonControllerKoufomataOrderSave extends JControllerBase {
         public function execute() {
      
        $submitted = [
            'project_proposal_id'=> $this -> input -> getInt('project_proposal_id', 0)
            , 'id'=> $this -> input -> get('id',[], 'ARRAY')
            ,'shutter_type_id'=> $this -> input -> get('shutter_type_id', [], 'ARRAY')
            ,'opening_type_id'=> $this -> input -> get('opening_type_id', [], 'ARRAY')
            ,'isDroped'=> $this -> input -> get('isDroped', [], 'ARRAY')
            ,'thincover_id'=> $this -> input -> get('thincover_id', [], 'ARRAY')          
            ,'series_id'=> $this -> input -> get('series_id', [], 'ARRAY')
            ,'cover_type_id'=> $this -> input -> get('cover_type_id', [] , 'ARRAY')
            ,'quantity'=> $this -> input -> get('quantity', [], 'ARRAY')
            ,'place'=> $this -> input -> get('place', [], 'ARRAY' )
            ,'color'=> $this -> input -> get('color', [], 'ARRAY' )
            ,'dimensions'=> $this -> input -> get('dimensions', [], 'ARRAY')
            ,'cover_dimensions'=> $this -> input -> get('cover_dimensions', [], 'ARRAY')
            ,'price'=> $this -> input -> get('price', [], 'ARRAY')
        ];
        require_once JPATH_COMPONENT_SITE . '/models/koufomataordersave.php';
        $model = new ElgergonModelKoufomataOrderSave(  );
        $flattenData = $this -> flattenData( $submitted, $submitted['project_proposal_id'] );
        $model ->setState( new Registry( 
                [
                    'orderData' =>$flattenData
                    , 'project_proposal_id' => $submitted['project_proposal_id']
                ] 
            ) );
        if ( $this -> input ->getCmd('ctype') === 'input' ):
            $this -> input -> set('KoufomataOrderSave', $submitted);
        else:
           // implement view rendering
        endif;
    }
     private function flattenData( $data, $project_proposal_id )
     {
         $res = [];
        
         for ( $i = count($data['series_id']) -1; $i > -1; $i --):
           
               $res [] = [
                    'project_proposal_id'=> $project_proposal_id
                    ,'id'=> ( isset($data['id'][$i]) ? $data['id'][$i] : null) 
                    ,'shutter_type_id' => $data['shutter_type_id'][$i]
                    ,'opening_type_id' => $data['opening_type_id'][$i]
                    ,'isDroped'=> $data['isDroped'][$i]
                    ,'thincover_id'=> $data['thincover_id'][$i]          
                    ,'series_id'=> $data['series_id'][$i]
                    ,'cover_type_id'=> $data['cover_type_id'][$i]
                    ,'quantity'=> $data['quantity'][$i]
                    ,'place'=> $data['place'][$i]
                    ,'color'=> $data['color'][$i]
                    ,'dimensions'=> $data['dimensions'][$i]
                    ,'cover_dimensions'=> $data['cover_dimensions'][$i]
                    ,'price'=> $data['price'][$i]
                 ];
         endfor;
         return $res;
     }
    
    protected function setRedirect()
    {
        
//        $state= $this->model->getState();
//        $errors = $state->get('errors');
//        $hasErrors= CommonUtils::canQueueErrorsMessages($errors, JText::_('COM_ELG_SUBMIT_SUCCESS'));
//        if($hasErrors) {
//           
//            $this->redirectUrl = JRoute::_($this->commonUrl .'&view=' . str_replace('save', '', $this->basicData['controller']) . '&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectSate'] . '&typeview=' . str_replace('save', '', $this->basicData['controller']) , false);
//        }
//        else {
//            $this->redirectUrl = JRoute::_('?option=' . $this->basicData['option'] . '&view=project&id=' . $state->get('idProject'), false);
//            $this->redirectUrl = JRoute::_($this->commonUrl . '&view=koufomataorder&id=' . $state->get('id') . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $this->basicData['idProjectState'] , false);
//        }
    }
}
