<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Sheet item layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
    
     <tbody class="no-zebra" >
           
            
            <tr>
                <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROPOSAL_SHEET') ?>: </span><span><a href="<?php echo str_replace(JPATH_ROOT . '/', $this->basePath, $this->data->sheet) ?>" ><?php echo str_replace(JPATH_ROOT . '/images/elgergon/files/', '', $this->data->sheet) ?></a></span>
                </td>
            </tr>
             <tr>
                <td>
                    <span class="elg-label" ><?php echo JText::_('COM_ELGERGON_COMMENTS') ?></span>
                    <p><?php echo $this->data->comments ?></p>
                </td>
            </tr>
        </tbody>


