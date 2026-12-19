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
 $materialsadmin = $this->model->getState()->get('data')->materialsadmin;
?>
<div class="elg">
    <h2><?php echo JText::_('COM_ELGERGON_MATERIALS') ?></h2>
   
   <table class="table table-bordered table-striped " >
        <thead>
            <tr>
                <th colspan="5">Αναζήτηση Κωδικού: <form method="post" action="<?php echo "?option=com_elgergon&view=materialsadmin&layout=materialsadmin&controller=materialsadmin&Itemid=1131" ?>" ><input type="text" name="sCode"> <button class="btn btn-primary"> Αναζήτηση</button></form> </th>
            </tr>
            <tr>
                <th style="text-align:center" ><?php echo JText::_('COM_ELGERGON_CODE_SHORT_UCASE'); ?></th>
                <th style="text-align:center" ><?php echo JText::_('COM_ELGERGON_MATERIAL') ?></th>
                <th style="text-align:center" ><?php echo JText::_('COM_ELGERGON_UNIT'); ?></th>
                <th style="text-align:center" ><?php echo JText::_('COM_ELGERGON_UNIT_PRICE'); ?></th>
                <th style="text-align:center" ><?php echo JText::_('COM_ELG_ERGON_UNIT_PRICE_BUY'); ?></th>
            </tr>
        </thead>
        <tfoot>
            <tr>
                <td colspan="6">
                    <a href="index.php?option=com_elgergon&view=materialsadminedit" class="btn btn-primary pull-right"><?php echo JText::_('COM_ELG_ADD'); ?></a>
                </td>
            </tr>
        </tfoot>
     
        <tbody>
        <?php
            $lmatpid = -1;
            foreach($materialsadmin as $material): 
            if($lmatpid != $material->idProjectType):
                echo '<tr><th colspan="5">', $material->projectType, '</th></tr>';
                $lmatpid = $material->idProjectType;
            endif;
        ?>
        <tr>
            <td class="right" ><a href="index.php?option=com_elgergon&view=materialsadminedit&id=<?php echo $material->id; ?>" class="btn" ><?php echo $material->code; ?></a></td>
            <td><?php echo $material->material; ?></td>
            <td><?php echo $material->materialunit; ?></td>
            <td class="right " ><?php echo number_format($material->unitprice, 2, ",", "."); ?></td>
            <!-- td>< ? php echo $material->materialUnitBuy; ?></td -->
            <td class="right " ><?php echo number_format($material->unitPriceBuy, 2, ",", "."); ?></td>                
        </tr>
        <?php 
            endforeach; 
            unset($material);
        ?>
        </tbody>
    </table>    
</div>
