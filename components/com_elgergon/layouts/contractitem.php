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
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_CONTRACT_FILE') ?>: </span><span><a href="<?php echo str_replace(JPATH_ROOT . '/', $this->basePath, $this->data->contractFile) ?>" ><?php echo str_replace('images/elgergon/files/', '', $this->data->contractFile) ?></a></span>
                </td>
            </tr>
             <tr>
                <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_WARRANTY_FILE') ?>: </span><span><a href="<?php echo str_replace(JPATH_ROOT . '/', $this->basePath, $this->data->warrantyFile) ?>" ><?php echo str_replace('images/elgergon/files/', '', $this->data->warrantyFile) ?></a></span>
                </td>
            </tr>
           
            
           
        </tbody>


