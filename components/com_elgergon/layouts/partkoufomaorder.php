
<?php 
use Joomla\CMS\Factory;
use Joomla\CMS\Form\Form;

$formKoufomaOrder = Form::getInstance( 'koufomataorder', 'koufomataorder');
$html =    '<tr>
                    <td>' . $formKoufomaOrder -> getInput('place[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('shutter_type_id[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('quantity[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('opening_type_id[]') .'</td>
                    <td>' . $formKoufomaOrder -> getInput('isDroped[]') .'</td>
                    <td>' . $formKoufomaOrder -> getInput('color[]') .'</td>
                    <td>' . $formKoufomaOrder -> getInput('thincover_id[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('series_id[]') . '</td>
                    <td>'.  $formKoufomaOrder -> getInput('dimensions[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('cover_type_id[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('cover_dimensions[]') . '</td>
                    <td>' . $formKoufomaOrder -> getInput('price[]') . '</td>
                    
                </tr>';
                
Factory::getDocument() -> addScriptOptions('elKoufOrdTempl', $html);
?>
<div id="tableKoufomataOrder">
    <div class="order">
        <form method="post" action="index.php?option=com_elgergon&view=proposaldataeditsave&controller=proposaldataeditsave&project_proposal_id=<?php echo $this -> project_proposal_id; ?>" id="frmKoufomataOrder" >
            <?php 
            $formKoufomaOrder -> setValue('project_proposal_id', null, $this -> project_proposal_id );
            echo $formKoufomaOrder -> getinput('project_proposal_id');
            ?>
         <table class="table table-bordered table-hover table-striped" id="koufomataOrder">
            <thead>
                <tr>
                    <th>ΘΕΣΗ</th>
                    <th>ΕΙΔΟΣ</th>
                    <th>ΦΥΛΛΑ</th>
                    <th>ΑΝΟΙΓΜΑ</th>
                    <th>ΑΝΑΚΛΙΣΗ</th>
                    <th>ΧΡΩΜΑ</th>
                    <th>ΣΙΤΑ</th>
                    <th colspan="2">ΣΕΙΡΑ ΑLBIO / ΔΙΑΣΤΑΣΕΙΣ</th>
                    <th colspan="2">ΡΟΛΟ ή ΠΑΝΤΖΟΥΡΙ  - ΧΕΙΡΟΣ ή ΗΛΕΚΤΡΙΚΟ / ΔΙΑΣΤΑΣΕΙΣ</th>
                    <th>ΤΙΜΗ</th>
                   
                </tr>
            </thead>
            <tfoot>
                <tr>
                    <td colspan="11">
                        <button class="btn btn-primary" id="sbKoufomataOrder" >Καταχώριση</button>
                    </td>
                    <td>
                        <button type="button" class="btn btn-primary pull-right" id="addKoufOrderItem">+</button>
                    </td>
                </tr>
            </tfoot>
            <tbody>
                <?php 
                if ( count( $this -> koufomaOrder)  > 0 ):
                    forEach ( $this -> koufomaOrder as $item ): 
                        $formKoufomaOrder -> setValue('id[]', null, $item['id'] );
                        $formKoufomaOrder -> setValue('place[]', null, $item['place'] );
                        $formKoufomaOrder -> setValue('shutter_type_id[]', null, $item['shutter_type_id'] );
                        $formKoufomaOrder -> setValue('opening_type_id[]', null, $item['opening_type_id'] );
                        $formKoufomaOrder -> setValue('isDroped[]', null, $item['isDroped'] );
                        $formKoufomaOrder -> setValue('thincover_id[]', null, $item['thincover_id'] );
                        $formKoufomaOrder -> setValue('series_id[]', null, $item['series_id'] );
                        $formKoufomaOrder -> setValue('quantity[]', null, $item['quantity'] );
                        $formKoufomaOrder -> setValue('color[]', null, $item['color'] );
                        $formKoufomaOrder -> setValue('dimensions[]', null, $item['dimensions'] );
                        $formKoufomaOrder -> setValue('cover_type_id[]', null, $item['cover_type_id'] );
                        $formKoufomaOrder -> setValue('cover_dimensions[]', null, $item['cover_dimensions'] );
                        
                        $formKoufomaOrder -> setValue('price[]', null, $item['price'] );
                        ?>
                    <tr>
                        <td><?php echo $formKoufomaOrder -> getInput('place[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('shutter_type_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('quantity[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('opening_type_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('isDroped[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('color[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('thincover_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('series_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('dimensions[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('cover_type_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('cover_dimensions[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('price[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('id[]'); ?><button type="button" class="btn btn-default" onclick="elgTbKoufomataOrder.deleteItem()" >-</button></td>
                    </tr>
                    <?php endforeach;
                    unset( $item );
                else: ?>
                    <tr>
                        <td><?php echo $formKoufomaOrder -> getInput('place[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('shutter_type_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('quantity[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('opening_type_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('isDroped[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('color[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('thincover_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('series_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('dimensions[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('cover_type_id[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('cover_dimensions[]'); ?></td>
                        <td><?php echo $formKoufomaOrder -> getInput('price[]'); ?></td>
                        
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        </form>
    </div>
    <div class="loader-holder-128"></div>
</div>
<style>
    #koufomataOrder tbody td {padding:1px;}
    #koufomataOrder tbody select, #koufomataOrder tbody input[type="text"] { width: 80px} 
</style>
<script type="application/javascript" src="media/com_elgergon/js/tbkoufomataorder.js"></script>
<script type="application/javascript">
    elgTbKoufomataOrder.init( {rowTemplate: Joomla.getOptions('elKoufOrdTempl')} );
</script>