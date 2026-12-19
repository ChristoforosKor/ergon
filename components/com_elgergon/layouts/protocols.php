<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Protocols list html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

?>
<div class="elg">
    <?php require 'partprojecthead.php';?>
   
    <table class="list" >
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_FILE') ?></td>                
                <td></td>
            </tr>
        </thead>
        <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        <tbody class="table table-bordered" >
            <?php 
                if(count($this->data->protocols) > 0 ):
                    foreach($this->data->protocols as $item): 
            ?>
            <tr>
                <td>
                     <a target="_blank" href="<?php echo JRoute::_($this->commonUrl . '&view=download&controller=downloadprotocol&id=' . $item->id); /**echo $item->proposalFile**/  ?>" ><?php echo baseName($item->protocolFile); ?></a>
                </td>
                <td>
                    <ul>
                        <li>
                            <a href="<?php echo JRoute::_($this->commonUrl . '&view=protocoledit&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $item->idProjectState)?>" ><?php echo JText::_('COM_ELG_EDIT') ?></a>
                        </li>
                        <li>
                            <a href="<?php echo $this->commonUrl . '&view=protocoldelete&controller=controllerdelete&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&model=protocol&delPrev=protocoldeleteitem' ?>" > <?php echo JText::_('COM_ELG_DELETE') ;?></a> 
                        </li>
                    </ul>
                    
                </td>
            </tr>
            <?php 
                endforeach; 
                else :
                    echo '<tr><td colspan="2">' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') .'</td></tr>';
                endif;
            ?>
        </tbody>
    </table>
</div>
