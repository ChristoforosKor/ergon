<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * sheets list html layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

?>
<div class="elg">
    <?php require 'partprojecthead.php' ?>
    <table class="table" >
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELG_ID') ?></td>
              
                <td><?php echo JText::_('COM_ELGERGON_PROPOSAL_SHEET') ?></td>
                <td></td>
            </tr>
        </thead>
        <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        <tbody>
            <?php 
                $data = $this->set1;
                if(count($this->set1) > 0 ):
                    foreach($data as $item): 
             ?>
            <tr>
                <td class="right" >
                    <a href="<?php echo JRoute::_($this->commonUrl . '&view=sheet&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] . '&idProjectState=' . $item->idProjectState)?>" ><?php echo CommonUtils::getNumWithZeros($item->id) ?></a>
                </td>
               
               
                <td>
                   <?php echo '<a href="' . str_replace(JPATH_ROOT . '/', $this->basePath, $item->sheet) . '" >' . str_replace(JPATH_ROOT . '/images/elgergon/files/', '', $item->sheet) . '</a>'; ?>
                </td>
                <td><a href="<?php echo $this->commonUrl . '&view=sheetdelete&controller=controllerdelete&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&model=sheet&delPrev=sheetdeleteitem' ?>" > <?php echo JText::_('COM_ELG_DELETE') ;?> </td>
            </tr>
            <?php 
                endforeach; 
                else :
                    echo '<tr><td colspan="5">' . JText::_('COM_ELGERGON_NO_RECORDS_FOUND') .'</td></tr>';
                endif;
            ?>
        </tbody>
    </table>
</div>
