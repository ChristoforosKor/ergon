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
        
            <tr>
                <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_FILE') ?>: </span><span><a href="<?php echo  $this->data->protocol->protocolFile ?>" ><?php echo basename($this->data->protocol->protocolFile) ?></a></span>
                </td>
            </tr>
            
            
            <?php if($this->data->protocol->comments != ''): ?>
            <tr>
                 <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_STATE_COMMENTS') ?></span>
                    <p><?php echo $this->data->protocol->comments ?></p>
                </td>
            </tr>
            <?php endif; ?>
        </tbody>


