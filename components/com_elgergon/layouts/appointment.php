<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 use Joomla\CMS\Factory;
 $dataUtils = new DataUtils();
 
 /**
  * Appointment layout.
  * @package e-logism.ergon.site.
  * @subpackage layouts.
  * @author Christoforos J. Korifidis.
  * 
  */
?>
<div class="elg">
    <?php require JPATH_COMPONENT_SITE . '/layouts/partprojecthead.php' ; ?>
    <table class="table table-condensed" >
         <?php  
//           if( in_array(12, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(15, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))  || ( DataUtils::isEshopUser() && $this -> idProjectType == 10)  
//                  || (DataUtils::isEshopUser() && $this -> idProjectType == 10 ) 
//                   ): 
         if ( $dataUtils -> canMakePojectSteps( Factory::getUser(), $this -> idProjectType ) ): 
               $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php' ;
            endif;
            ?>
       <?php require JPATH_COMPONENT_SITE . '/layouts/appointmentitem.php'; ?>
   </table>
    <div class="clearfix">&nbsp;</div>
    <?php
     if($this->idStep == 4 || $this->idStep == 5 || $this->idStep == 6 || $this->idStep == 7)
     {
        include JPATH_COMPONENT_SITE . '/layouts/proposalsrotmpl.php';
     }
        ?>
    <div class="clearfix">&nbsp;</div>
    <h3><?php echo JText::_('COM_ELGERGON_PHONE_CALLS') ?></h3>
    <table>
        <thead>
            <tr>
                <th><?php echo JText::_('COM_ELGERGON_DATE'); ?></th>
                <th><?php echo JText::_('COM_ELG_ERGON_PROJECT_CALL_TYPE'); ?></th>
                <th><?php echo JText::_('COM_ELGERGON_CALL_NUMBER'); ?></th>
                <th><?php echo JText::_('COM_ELGERGON_DURATION'); ?></th>
                
                <?php /**
                <th></th>
                 * *
                 */
                ?>
            </tr>
        </thead>
            <?php  
             if( in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))): 
                $htmlIndex = 1;
                require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'  ;
            endif;        
                   
                   ?>
        <tbody>
            <?php 
            $cnt = count($this->data->set2);
            if($cnt >0):
            foreach($this->data->set2 as $item): ?>
            <tr>
                <td><?php echo CommonUtils::getDateFormated($item->callDate, 'd/m/Y H:i'); ?></td>
                <td><?php echo CommonUtils::getCallType($item->callType); ?></td>
                <td><?php echo $item->callNumber; ?></td>
                <td style="text-align:right"><?php echo $item->callDuration; ?></td>                
                <?php
                /**
                <td><a href="<?php echo $this->commonUrl . "&view=call&idProject=" . $this->set1->idProject . "&idProjectState=" . $this->set1->id . "&id=" .$item->id; ?>"><?php echo Jtext::_('COM_ELG_SHOW') ?></a></td>
            
                 * 
                 */ ?>
            </tr>
            <?php endforeach; 
                 endif; ?>
        </tbody>
    </table>
    
</div>
