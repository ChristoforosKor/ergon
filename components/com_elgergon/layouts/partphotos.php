<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Photos partial layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
    <div class="clear-fix">&nbsp;</div>
    <div class="fileUploadholder">
        <div class="images" id="images<?php echo $idPhotoType ?>">
            <?php 
            if(array_key_exists($idPhotoType,$this->photos))
            {        
                $typePhotos = $this->photos[$idPhotoType];
            }
            else
            {
                $typePhotos = array();
            }
            if(is_array($typePhotos))
            {
                foreach ($typePhotos as $item) {
              
                    echo '<div class="elg-image-item"><a  href="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] . '_large.' . $item['photoExt'] . '" class="image-link" ><img src="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] .'_thumb.' . $item['photoExt'] . '"  /></a></div>';              
   
                }
            }
            ?>
        </div>
        <div class="clear-fix">&nbsp;</div>
        <span class="btn btn-success fileinput-button no-print">
            <i class="glyphicon glyphicon-plus"></i>
            <span>Add files...</span>
            <!-- The file input field used as target for the file upload widget -->
            <input id="fileupload<?php echo $idPhotoType?>" type="file" name="url[]" multiple>
        </span>
        <br/>
        
        <!-- The global progress bar -->
        <div class="progress<?php echo $idPhotoType; ?> noo-print">
            <div class="bar" ></div>
        </div>
        <!-- The container for the uploaded files -->
        <div id="files" class="files"></div>
        
    </div>
    <div class="takeShotHolder no-print" style="display:none">
        <button type="button" class="btn" id="takeShot<?php echo $idPhotoType ?>">
            <?php echo JText::_('COM_ELGERGON_ANDORIOD_TAKE_PHOTO'); ?>
        </button>
    </div>

<div class="clear-fix" >&nbsp;</div>
<script type="text/javascript">
    jQuery(document).ready(function(){
        var isInAAppl = 0;
        try {
            isInAAppl = window.appHandle.isInAndroidApp();
            jQuery('.fileUploadholder').hide();
            jQuery('.takeShotHolder').show();
        }
        catch(exception) {
            isInAAppl = 0;
            jQuery('.fileUploadholder').show();
            jQuery('.takeShotHolder').hide();
        }
        initFUpload(<?php echo $idPhotoType ?>, isInAAppl);
        document.getElementById('images<?php echo $idPhotoType ?>').onclick = function (event) {
        event = event || window.event;
        var target = event.target || event.srcElement,
        link = target.src ? target.parentNode : target,
        options = {index: link, event: event},
        links = jQuery('#images<?php echo $idPhotoType ?> a.image-link');
        blueimp.Gallery(links, options);
    
    };
    
});
</script>
