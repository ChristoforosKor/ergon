<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer edit form layout.
  * @package e-logism.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<section class="elg">
    
    <form method="post" action="<?php echo $this->formsActions['datathermalpump'] ?>" id="adminForm">
        <?php  
       
            echo $this->forms['datathermalpump']->getInput('id');            
            echo $this->forms['datathermalpump']->getInput('idProjectState');
            echo $this->forms['projectstate']->getInput('idProjectStepState');
             
            echo JHtml::_('form.token'); 
        ?>
        <div class="row">
              <?php // require_once JPATH_COMPONENT_SITE . '/layouts/datathermalcommonedit.php'; ?>
          
            <h3>Επιλέξτε</h3>
            <div class="col-sm-12">
                <table class="table table-hover table-striped table-bordered" >
                <tr>
                    <th>Τύπος</th>
                    <th>Συλλεκτική Επιφάνεια (m2)</th>
                    <th>Χωρητικότητα (lit)</th>
                    <th>Δίπλης Ενέργειας</th>
                    <th>Τριπλής Ενέργειας</th>
                </tr>
                <?php forEach ( $this -> prices as $item ): ?>
                <tr>
                    <td><?php echo $item['type']; ?></td>
                    <td><?php echo $item['area'];?></td>
                    <td><?php echo$item['capacity']; ?></td>
                    <td><input type="radio" name="price_id" value="<?php echo $item['id'], '_2'; ?>"  <?php echo ( $this -> priceId == $item['id'] && $this -> typeId ==2 ? ' checked="checked" ': ''); ?> /></td>
                    <td><input type="radio" name="price_id" value="<?php echo $item['id'], '_3';; ?>"  <?php echo (  $this -> priceId == $item['id'] && $this -> typeId ==3 ? ' checked="checked" ': ''); ?> /></td>
                </tr>
               <?php 
               endforeach;
                unset ( $item );
                ?>
                </table>
            </div>
            
        </div>
           
        <div class="row form">
            
            <?php //$this -> dataPartFooterStyle = "display:none"; ?>
            <div class="col-sm-12">
                <?php require JPATH_COMPONENT_SITE . '/layouts/datapartfooter.php' ?>
            </div>
            
            <div class="col-sm-12">
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?>  
            </div>
        </div>
           
    </form>
     
</section>

