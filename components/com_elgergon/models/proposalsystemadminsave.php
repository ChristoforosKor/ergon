<?php
/**
 * @copyright (c) 2015, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 use Joomla\CMS\Factory;
 use Joomla\CMS\Table\Table;
 /**
  * Data lamp save model.
  * @package e-logism.joomla.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
 class ElgergonModelProposalSystemAdminSave extends JModelDatabase
 { 
     
    function setState(JRegistry $state) {
       
       
       $tb = Table::getInstance('ProposalSystem');
       
       try
       {
            for( $i = count( $state -> get('id') ) - 1; $i > -1; $i --) :
                $tb -> id = $state -> get('id')[$i];
                $tb -> category_id = $state -> get('cateogry_id')[$i];
                $tb -> glue = $state -> get('glue')[$i];
                $tb -> thermal_insulation = $state -> get('thermal_insulation')[$i];
                $tb -> basic_layer = $state -> get('basic_layer')[$i];
                $tb -> coating = $state -> get('coating')[$i];
                $tb -> L = $state -> get('L')[$i];
                $tb -> lambda = $state -> get('lambda')[$i];
                $tb -> store();
                
            endfor;
            Factory::getApplication() ->enqueueMessage( jText::_('COM_ELG_SUBMIT_SUCCESS'), 'success' );
       }
       catch(Exception $e) {
           Factory::getApplication() ->enqueueMessage( $e ->getMessage(), 'warning' );
       }
       parent::setState($state);
     }  
    
}