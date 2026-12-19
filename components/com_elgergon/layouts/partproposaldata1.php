<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Project private messages layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */

?>
<div class="elg proposal-data-edit container">
    <form method="post" enctype="mulitpart/form-data" action="index.php?option=com_elgergon&view=proposaldataeditsave&controller=proposaldataeditsave">
        <input type="hidden" name="project_proposal_id" value="<?php echo $this -> project_proposal_Id; ?>" />
        <input type="hidden" name="idProjectState" value="<?php echo $this -> state -> get('idProjectState'); ?>" />
        <input type="hidden" name="idProject" value="<?php echo $this -> state -> get('idProject'); ?>" />
        <?php if ( $this -> proposal_type !== '46' ): ?>
        <div class="row">
            <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('city_id')  . $this -> formClima ->getInput('city_id');
                ?>
            </div>
            <?php if ( $this -> proposal_type !== '43' ): ?>
            <div class="span3">
                <?php
                    echo $this -> formClima ->getLabel('isolation_thick')  . $this -> formClima ->getInput('isolation_thick');
                ?>
            </div>
            <?php endif; ?>
               <div class="span3">
                <?php
                    echo $this -> formClima ->getLabel('felizol_thick')  . $this -> formClima ->getInput('felizol_thick');
                ?>
            </div>
        </div>
         <div class="row">
            <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('bu')  . $this -> formClima ->getInput('bu');
                ?>
            </div>
            <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('by')  . $this -> formClima ->getInput('by');
                ?>
            </div>
             <?php if ( $this -> proposal_type !== '43' && $this -> proposal_type !== '47' ): ?>
               <div class="span3">
                <?php
                    echo $this -> formClima ->getLabel('total_cost')  . $this -> formClima ->getInput('total_cost');
                ?>
            </div>
             <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php if ( $this -> proposal_type === '46' ): ?>
        <div class="row">
            <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('labor_cost')  . $this -> formClima ->getInput('labor_cost');
                ?>
            </div>
              <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('material_cost')  . $this -> formClima ->getInput('material_cost');
                ?>
            </div>
               <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('discount_prc')  . $this -> formClima ->getInput('discount_prc');
                ?>
            </div>
                   
               <div class="span3">
                <?php
                    echo $this -> formClima ->getLabel('total_cost')  . $this -> formClima ->getInput('total_cost');
                ?>
            </div>
           <div class="span3">

                <?php
                    echo $this -> formClima ->getLabel('material_cost2')  . $this -> formClima ->getInput('material_cost2');
                ?>
            </div>
        </div>
        <?php endif; ?>
        
        <div>
        <?php if ( count( $this -> proposals_systems ) > 0 ) : ?> 
        <h2>Συστήματα</h2>
        
        <table class="table table-bordered table-striped table-hover" id="thermal_systems_data_edit" >
        <?php 
            
            forEach( $this -> proposals_systems as $catName => $category): ?>
                <tr>
                    <th colspan="7" ><?php echo $catName; ?></th>
                </tr>
                <tr>
                    <th>Κόλλα</th>
                    <th>Θερμομόνωση</th>
                    <th>Βασική Στρώση</th>
                    <th>Επίχρισμα</th>
                    <th>Τελική Τιμή</th>
                    <th></th>
                    <th></th>
                </tr>    
            <?php    
                forEach ( $category as $item ):
            ?>
            <tr>
                
                <td><?php echo $item['glue']; ?></td>
                <td><?php echo $item['thermal_insulation']; ?></td>
                <td><?php echo $item['basic_layer']; ?></td>
                <td><?php echo $item['coating']; ?></td>
                <td><input type="text" name="final_price[<?php echo $item['id']; ?>]" value="<?php echo $item['final_price']; ?>" /></td>
                <td><input type="checkbox" name="selection[<?php echo $item['id']; ?>]" value="<?php echo $item['id']; ?>" <?php echo ( $item['selection_id'] > 0 ? ' checked="checked" ': ''); ?> /></td>
                <td><input type="radio" name="final_selection" value="<?php echo $item['id']; ?>"  <?php echo ( $item['final_selection'] > 0 ? ' checked="checked" ': ''); ?> /></td>
            </tr>
        <?php 
            endforeach;
            unset( $item );
        endForeach; 
        unset ( $category );
        ?>
        </table>
        
         <?php 
         endif;
         if ( count( $this -> znx_systems ) > 0 ) : ?> 
        <h2>Συστήματα</h2>
        <table class="table table-bordered table-striped table-hover" id="znx_systems_data_edit">
            <tr>
                    <th rowspan="2">Τύπος</th>
                    <th  rowspan="2">Συλλεκτική Επιφάνεια</th>
                    <th  rowspan="2" >Χωρητικότητα (lit)</th>
                    <th colspan="2" >Διπλής Ενέργειας</th>
                    <th  colspan="2"  >Τριπλής Ενέργειας</th>
                
                </tr>    
                <tr>
                    <th>Τιμή</th>
                    <th> Ποσότητα</th>
                </tr>
                <?php    
                    forEach ( $this -> znx_systems as $item ):
                ?>                <tr>
                    <td><?php echo $item['type']; ?></td>
                    <td><?php echo $item['area']; ?></td>
                    <td><?php echo $item['capacity']; ?></td>
                    <td><?php 
                        if ( isset( $this -> selectedSystems['p' . $item['id'] ] ) ):
                            $ssys = $this -> selectedSystems['p' . $item['id'] ];
                            $p2 = (isset($ssys['t2']) ? $ssys['t2'] : '' );
                            $p3 = (isset($ssys['t3']) ? $ssys['t3'] : '' );
                        else:
                            $p2 = '';
                            $p3 = '';
                        endif;
                        echo (isset($item['price_id'] ) && $item['type_id'] == 2  ? '<strong style="font-size:larger" >*</strong> ': '') . '<input type="text" readonly="redonly"  name="price_double[' . $item['id'] . ']"  value="'. $item['price_double'] . '" />' ; ?></td>
                    <td><input type="text" name="double_quantity[<?php echo $item['id']; ?>]"  value="<?php echo $p2; ?>" /></td>
                    <td><?php 
                               echo (isset($item['price_id'] ) && $item['type_id'] == 3  ? '<strong style="font-size:larger" >*</strong> ': '') . '<input  type="text"   readonly="redonly"   name="price_triple[' . $item['id'] . ']" value="'. $item['price_triple'] . '" />' ?></td>
                    <td><input type="text" name="triple_quantity[<?php echo $item['id']; ?>]"  value="<?php echo $p3; ?>"  /></td>
                <?php endforeach;
                unset($item);
                ?>
        </table>
       <?php endif; ?>
           <script type="application/javascript" src="media/com_elgergon/js/elgproposaldataedit.js" ></script>
        <script type="application/javascript" >
               elgProposalDataEdit.init( {} );
        </script>
   
    </div>
        <div>
            <button class="btn btn-primary proposal-submiter" >Καταχώριση</button>
        </div>
    </form>
        
    
</div>

