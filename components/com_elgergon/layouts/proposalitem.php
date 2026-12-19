<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Photo item layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
    
     <tbody class="no-zebra" >
         <?php /**   
         <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROPOSAL_TITLE') ?></p>
                    <p><?php echo $this->data->proposalTitle ?></p>
                </td>
            </tr>
          * 
          */?>
            <tr>
                <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROPOSAL_FILE') ?>: </span><span><a href="<?php echo str_replace(JPATH_ROOT . '/', $this->basePath, $this->data->proposalFile) ?>" ><?php echo str_replace('images/elgergon/files/', '', $this->data->proposalFile) ?></a></span>
                </td>
            </tr>
            <?php /**
            <tr>
                <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROPOSAL_SHEET') ?>: </span><span><a href="<?php echo str_replace(JPATH_ROOT . '/', $this->basePath, $this->data->proposalSheet) ?>" ><?php echo str_replace('images/elgergon/files/', '', $this->data->proposalSheet) ?></a></span>
                </td>
            </tr>
             * 
             */ ?>
            
            <?php if($this->data->comments != ''): ?>
            <tr>
                 <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></span>
                    <p><?php echo $this->data->comments ?></p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>


