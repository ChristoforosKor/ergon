
<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
  
?>

<div class="elg">
    <h2><?php echo JText::_('COM_ELGERGON_NOTIFICATIONS');?></h3>
    <table>
        <thead>
             <tr>
                <th style="text-algn:left" ><?php echo JText::_('COM_ELGERGON_DATE') ?></th>
                <th style="text-algn:left" ><?php echo JText::_('COM_ELGERGON_DAYS_OVERDUE') ?></th>
                <th style="text-algn:left" ><?php echo JText::_('COM_ELGERGON_PROJECT') ?></th>
                <th style="text-algn:left" ><?php echo JText::_('COM_ELGERGON_CUSTOMER') ?></th>
                <th style="text-algn:left" ><?php echo JText::_('COM_ELGERGON_COMMUNICATION') ?></th>
                <th style="text-algn:left" ><?php echo JText::_('COM_ELGERGON_STATE') ?></th>
            </tr>
         </thead>
         <tbody>
            <?php 
                 
                $TBS = new clsTinyButStrong;
                $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/notifications_tmpl.html');
                $TBS->MergeBlock('b', $this->data);
                $TBS->Show(TBS_OUTPUT);
            ?>
         </tbody>
    </table>
     
</div>
<script type="text/javascript" >

function loadMessage(idUser, idNotification, trg) {
    jmodal = jQuery('#ajax-modal').modal({backdrop: false, show:false});
    trg.style.visibility = 'hidden';
    jmodal.load('index.php?option=com_elgergon&view=notification&format=ajax&controller=ajaxproxy&data[idUser]=' + idUser + '&data[idNotification]=' + idNotification, '', 
        function(){
            jmodal.modal('show');
            trg.style.visibility = 'visible';
        });
    
}

</script>
<div id="ajax-modal" class="modal hide fade  modal-lg" tabindex="-1" style="text-align:left"></div>
