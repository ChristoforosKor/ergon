<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE .'/libraries/tbs/tbs_class.php';
 /**
  * Appointment layout.
  * @package e-logism.ergon.site.
  * @subpackage layouts.
  * @author Christoforos J. Korifidis.
  * 
  */
?>
<div class="elg">
    
   
    <div class="clearfix">&nbsp;</div>
     <?php 
        $data=$this->data->calls;
       
            $tbs = new clsTinyButStrong;
            $tbs->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/calls_tmpl.html');
            $labels = array('date'=>JText::_('COM_ELGERGON_DATE'), 'duration'=>JText::_('COM_ELGERGON_DURATION'), 'sectionhead'=>JText::_('COM_ELGERGON_PHONE_CALLS'), 'show'=>Jtext::_('COM_ELG_SHOW'));
            $fixed = array('commonUrl'=> $this->commonUrl, 'idProject'=>$this->basicData['idProject'], 'idProjectState'=>$this->basicData['idProjectState']);        
            
            $tbs->MergeField('l', $labels);
            $tbs->MergeField('f', $fixed);
            $tbs->MergeBlock('d', $data);
            
            $tbs->Show(TBS_OUTPUT);
        
    ?>
    
</div>
