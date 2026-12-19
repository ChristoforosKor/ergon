<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Proposal edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
 
 
 
?>

<div class="elg">
    
    <div class="com-section">
      
    <form method="post"  id="proposalSystemAdminForm"   >
        <?php  
            
            echo JHtml::_('form.token'); 
        ?>
        <table class="table table-hover table-striped table-bordered"  id="systemTable" >
            <thead>
                <tr>
                    <td colspan="7"  ><button class="btn btn-primary pull-right">Ενημέρωση</button></td>
                </tr>
                <tr>
                    <th> Κατηγορία</th>
                    <th> Κόλλα</th>
                    <th> Θερμομόνωση</th>
                    <th> Βασική Στρώση</th>
                    <th> Επίχρισμα</th>
                    <th> L</th>
                    <th> λ</th>
                </tr>
                
            </thead>
            <tfoot>
                <tr>
                    <td colspan="7"><button class="btn btn-primary pull-right">Ενημέρωση</button></td>
                </tr>
            </tfoot>
            <tbody>
                <?php
                forEach ( $this -> systems as $system): 
                        $this -> formSystems -> setValue('category_id[]', null, $system['category_id']);
                        $this -> formSystems -> setValue('glue[]', null, $system['glue']);
                        $this -> formSystems -> setValue('thermal_insulation[]', null, $system['thermal_insulation']);
                        $this -> formSystems -> setValue('basic_layer[]', null, $system['basic_layer']);
                        $this -> formSystems -> setValue('coating[]', null, $system['coating']);
                        $this -> formSystems -> setValue('L[]', null, $system['L']);
                        $this -> formSystems -> setValue('lambda[]', null, $system['lambda']);
                    ?>
                <tr>
                    <td><input type="hidden" name="status" value="0" />
                        <input type="hidden" name="id[]" value="<?php echo $system['id']; ?>" />
                        <?php echo   $this -> formSystems -> getInput('category_id[]'); ?> </td>
                    <td><?php echo   $this -> formSystems -> getInput('glue[]'); ?> </td>
                    <td><?php echo   $this -> formSystems -> getInput('thermal_insulation[]'); ?></td>
                    <td><?php echo   $this -> formSystems -> getInput('basic_layer[]'); ?></td>
                    <td><?php echo   $this -> formSystems -> getInput('coating[]'); ?></td>
                    <td><?php echo   $this -> formSystems -> getInput('L[]'); ?></td>
                    <td><?php echo   $this -> formSystems -> getInput('lambda[]'); ?></td>
                </tr>
                <?php endforeach;
                unset( $system );
                ?>
            </tbody>
        </table>
       
         
               
    </form>
        </div>
        <div >
                <div class="loader-holder-128" ></div>
        </div>
</div>
 <script type="application/javascript" src="media/com_elgergon/js/site.js" ></script>
<script type="application/javascript" src="media/com_elgergon/js/proposalsystemadmin.js"></script>
