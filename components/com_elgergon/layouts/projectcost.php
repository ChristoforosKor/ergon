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

<div class="elg condensed-list">
  <?php
    require __DIR__.'/partprojecthead.php';
    require __DIR__. '/partcustomerhead.php'; 
    echo '<div><a  class="btn" href="index.php?option=com_elgergon&view=project&Itemid=113&id=', $this->dataProjectHead->id . '" >', JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT'), ' >> </a></div>';
    $this->tbs->Show(TBS_OUTPUT) ; 
    ?>
    <h3>Μετρήσεις</h3>
    <table class="table table-bordered" >
        <tbody>
        <?php foreach($this->data->measurements as $measurement) : ?>
            <tr>
                <td><?php echo CommonUtils::getDateFormated($measurement['stateDate']); ?></td>
                <td>
                    <?php if($measurement['idProjectStep'] == 2):
                            switch($this->dataProjectHead->idProjectType):
                                case 1: $view = 'datathermaldoma';
                                break;
                                case 2 : $view = 'datathermalface';
                                break;
                                case 4: $view = 'datadrybasement.php';
                                break;
                                case 5: $view = 'dataguttergutter.php';
                                break;
                                case 9:
                                case 6: $view = 'datadryasphaltic';
                                break;
                                case 7: $view = 'datafloorelevation';
                                break;
                                case 8: $view = 'datastamped';
                                break;
                                case 15: $view = 'datavatodoma';
                            endswitch;
                    ?>
                    <a target="_blank" href="index.php?option=com_elgergon&Itemid=113&lang=el&view=<?php echo $view; ?>&idProjectState=<?php echo $measurement['id']; ?>&idProject=<?php echo $measurement['idProject']; ?>&idStep=2" ><?php echo $measurement['projectStep']; ?></a>
                    <?php else: ?>
                        <a target="_blank" href="index.php?option=com_elgergon&view=measurements&idProject=<?php echo $measurement['idProject']?>&idProjectState=<?php echo $measurement['id']; ?>&idStep=<?php echo $measurement['idProjectStep']; ?>&Itemid=113&lang=el" ><?php echo $measurement['projectStep']; ?></a>
                    <?php endif; ?>
                        </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php  echo '<div><a  class="btn" href="index.php?option=com_elgergon&view=project&Itemid=113&id=', $this->dataProjectHead->id . '" >', JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT'), ' >> </a></div>'; ?>
</div>