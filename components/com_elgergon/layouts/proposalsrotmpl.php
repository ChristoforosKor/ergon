<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Customers list html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

?>

  
   
    <table class="list" >
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_PROPOSAL_FILE') ?></td>
           
                <td><?php echo JText::_('COM_ELGERGON_PROPOSAL_RANK') ?></td>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <td colspan="2"><a href="index.php?option=com_elgergon&Itemid=113&lang=el&view=proposals&idProjectState=<?php echo $this->editProjectState; ?>&idProject=<?php echo $this->idProject ?>&idStep=47"><?php echo JText::_('COM_ELG_EDIT'); ?></a></td>
            </tr>
        </tfoot>
        <tbody class="table table-bordered" >
            <?php 
                $data = $this->proposals;
                if(count($this->proposals) > 0 ):
                    foreach($data as $item): 
             ?>
            <tr>
                <td>
                     <a target="_blank" href="<?php echo JRoute::_($this->commonUrl . '&view=download&controller=downloadproposal&id=' . $item->id); //echo $item->proposalFile  ?>" ><?php echo $item->proposalTitle; ?></a>
                </td>
            
                <td>
                    <?php echo $item->proposalRank; ?>
                </td>
            </tr>
            <?php 
                endforeach; 
                else :
                    echo '<tr><td colspan="3">' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') .'</td></tr>';
                endif;
            ?>
        </tbody>
    </table>
        