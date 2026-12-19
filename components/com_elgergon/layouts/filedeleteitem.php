<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Proposal layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
    <table class="table table-bordered table-condensed" >
            <tr>
                <th><?php echo JText::_('COM_ELGERGON_PROPOSAL_FILE') ?>: </th><td><a href="<?php echo str_replace(JPATH_ROOT . '/', $this->basePath, $this -> data -> filePath) ?>" ><?php echo str_replace('images/elgergon/files/', '', $this -> data -> fileTitle) ?></a></td>
            
            </tr>
            <?php if($this -> data -> comments != ''): ?>
            <tr>
                 <td colspan="2">
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></span>
                    <p><?php echo $this -> data -> comments ?></p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>

   </table>
</div>
