<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Phone layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
 <tbody class="no-zebra" >
            <?php if($this->set1->idProjectStepState == 5 ): ?>
            <tr>
                <td colspan="2" >
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_IS_NOT_CUSTOMER_REALLY_INTEREST') ?></p>
                </td>
            </tr>
            <?php endif; ?>
            <tr>
               
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_RECORD_STATE') ?></p>
                    <p><?php echo $this->set1->stepState ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_STEP') ?></p>
                    <p><?php echo $this->set1->projectStep ?></p>
                </td>
            </tr>
          
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_APPOINTMENT_DATE') ?></p>
                    <p>
                        <?php 
                           
                            echo CommonUtils::getDateFormated($this->set1->stateDate, 'd /m /Y H:i:s') ;
                       ?>
                    </p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_DATE_RECORDED') ?></p>
                    <p><?php echo  CommonUtils::getDateFormated($this->set1->stateRecordedDate, 'd /m /Y H:i:s'); ?></p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_USER_RESPONSIBLE') ?></p>
                    <p><?php echo $this->set1->name ?></p>
                </td>
                <td></td>
            </tr>
            <tr>
                <td colspan="2" >
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></p>
                    <p><?php echo nl2br( $this-> set1 -> stateComments); ?></p>
                </td>
                 
            </tr>
        </tbody>