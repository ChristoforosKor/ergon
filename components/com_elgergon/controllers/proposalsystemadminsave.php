<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );

 
 /**
  * elgergon controller that saves project's data.
  * @package e-logism.ergon;
  * @subpackage site.controllers
  * @author Christoforos J. Korifidis
  * 
  */

class ElgergonControllerProposalSystemAdminSave extends JControllerBase
{
     public function execute() 
     {
        $state = new jRegistry( $this -> input);
           
        require_once JPATH_SITE . '/components/com_elgergon/models/proposalsystemadminsave.php';
        require_once JPATH_SITE . '/components/com_elgergon/views/proposalsystemadminsave/view.json.php';
     
        $model = new ElgergonModelProposalSystemAdminSave();  
        $state -> set ('id', $this -> input -> get('id', [], 'ARRAY') );
        $state -> set ('category_id', $this -> input -> get('category_id', [], 'ARRAY') );
        $state -> set ('glue', $this -> input -> get('glue', [], 'ARRAY') );
        $state -> set('thermal_insulation', $this -> input -> get('thermal_insulation', [], 'ARRAY') );
        $state -> set('basic_layer', $this -> input -> get('basic_layer', [], 'ARRAY') );
        $state -> set('coating', $this -> input -> get('coating', [], 'ARRAY') );
        $state -> set('L', $this -> input -> get('L', [], 'ARRAY') );
        $state -> set('lambda', $this -> input -> get('lambda', [], 'ARRAY') );
        
        $model -> setState($state);    
        $p = new SplPriorityQueue();
        $p ->insert( JPATH_COMPONENT_SITE . '/layouts', 'normal');
        $view = new elgergonViewProposalSystemAdminSave($model,$p);
        echo $view ->render();
       // JFactory::getApplication() ->redirect('index.php?option=com_elgergon&Itemid=1233lang=el&view=proposalsystemadmin&idProjectState=' . $state -> get('idProjectState') . '&idProject=' . $state -> get('idProject') . '&idStep=47');
        
    }
    public function redirect(){}
}