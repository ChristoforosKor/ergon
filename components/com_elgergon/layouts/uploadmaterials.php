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
    <div class="upload-materials">
        <h2>Εισαγωγή Υλικών</h2>
        <div id="upload-messages"></div>
        <form method="post" id="materialform" action="index.php?option=com_elgergon&view=importmaterials&controller=importmaterials&Itemid=1183&format=json" enctype="multipart/form-data">


                <div class="formelm col-md-12" >
                     <label for="materials" >Αρχείο υλικών</label>
                     <input type="file" name="materials" id="materials" aria-required />
                </div>
                <div class="formelm col-md-12">
                    <br />
                    <button class="btn btn-primary">Αποστολή</button>
                </div>  

        </form>
        <script type="application/javascript" src="media/com_elgergon/js/site.js" ></script>
        <script type="application/javascript" src="media/com_elgergon/js/materialform.js" > </script>    
    </div>
    <div class="loader-holder-128" ></div>
</div>
