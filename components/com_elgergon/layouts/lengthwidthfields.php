<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * internal hyspometries fields layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
 
             

    
    <div class="formelm" id="hypsometriesi">
       
    <?php 
    $dhi = $this->data->hypsometriesi;
    $cndhi = count($dhi);
    if ($cndhi > 0) :
        for($i=0; $i < $cndhi; $i++) :?>
         <div><input type="text" name="hypsometryi[]" value="<?php echo $this->data->hypsometriesi[$i]->hypsometry   ?>"/> cm x <input type="text" name="length2[]" value="<?php echo $this->data->hypsometriesi[$i]->length2   ?>"/> <?php echo ($i> 0? '<button type="button" onclick="deleteHypsometryI(this)">-</button>' : ""); ?> cm</div>
    <?php 
        endfor;
    else: ?>
    
            <div><input type="text" name="hypsometryi[]" /> cm x <input type="text" name="length2[]" /> cm</div>
        
    <?php endif; ?>
    </div>
    
    <div class="formelm">
        <button type="button" onclick="addHypsometryI()">+</button>
    </div>
<script language="javascript" type="text/javascript" >
    function addHypsometryI()
    {
        var tmpl = '<input type="text" name="hypsometryi[]"  value=""> cm x <input type="text" name="length2[]"  value=""> cm <button type="button" onclick="deleteHypsometryI(this)">-</button>';
        var container = $('hypsometriesi');
        var newElm = new Element('div');
        newElm.innerHTML = tmpl;
        newElm.inject(container);
    }
    
    function deleteHypsometryI(tro)
    {
        $(tro).getParent('div').dispose();
    }
</script>