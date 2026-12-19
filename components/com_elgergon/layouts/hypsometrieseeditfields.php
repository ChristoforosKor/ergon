<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * external hyspometries fields layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
 
             
<div class="elg-column"  >
    
    <div class="formelm" id="hypsometriese">
      
    <?php 
    $dhi = $this->data->hypsometriese;
    $cndhi = count($dhi);
    if ($cndhi > 0) :
        for($i=0; $i < $cndhi; $i++) :?>
         <div><input type="text" name="hypsometrye[]" value="<?php echo $this->data->hypsometriese[$i]->hypsometry ?>"  class="right" /> cm <?php echo ($i> 0? '<button type="button" onclick="deleteHypsometryE(this)">-</button>' : ""); ?></div>
    <?php 
        endfor;
    else: ?>
    
            <div><input type="text" name="hypsometrye[]"  class="right"  /> cm </div>
        
    <?php endif; ?>
    </div>
    
    <div>
        <button type="button" onclick="addHypsometryE()">+</button>
    </div>
<script language="javascript" type="text/javascript" >
    function addHypsometryE()
    {
        var tmpl = '<input type="text" name="hypsometrye[]"  value=""  class="right"  > cm <button type="button" onclick="deleteHypsometryE(this)">-</button>';
        var container = $('hypsometriese');
        var newElm = new Element('div');
        newElm.innerHTML = tmpl;
        newElm.inject(container);
    }
    
    function deleteHypsometryE(tro)
    {
        $(tro).getParent('div').dispose();
    }
</script>