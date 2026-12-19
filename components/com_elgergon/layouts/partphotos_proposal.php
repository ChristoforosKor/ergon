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
    <div class="container">
        <div class="row">
            <div class="span4">
                <h3 style="font-size:large">Απεικόνιση για την μελέτη</h3>
                <div class="fileUploadholder">
                    <?php $idPhotoType = 119 ?>
                    <div class="images" id="images<?php echo $idPhotoType ?>">
                    <?php 
                        if(array_key_exists($idPhotoType,$this->photos)):        
                            $typePhotos = $this->photos[$idPhotoType];
                        else:
                            $typePhotos = [];
                        endif;
                        if(is_array($typePhotos)):
                            foreach ($typePhotos as $item):
                                echo '<div class="elg-image-item"><a  href="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] . '_large.' . $item['photoExt'] . '" class="image-link" ><img src="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] .'_thumb.' . $item['photoExt'] . '"  /></a></div>';              
                             endforeach;
                             unset($item);
                        endif;
                    ?>
                </div>
                <div class="clear-fix">&nbsp;</div>
                <span class="btn btn-success fileinput-button no-print">
                    <i class="glyphicon glyphicon-plus"></i>
                    <span>Add files...</span>
                    <!-- The file input field used as target for the file upload widget -->
                    <input id="fileupload<?php echo $idPhotoType?>" type="file" name="url[]" >
                </span>
                <br/>

                <!-- The global progress bar -->
                <div class="progress<?php echo $idPhotoType; ?> noo-print">
                    <div class="bar" ></div>
                </div>
                <!-- The container for the uploaded files -->
                <div id="files" class="files"></div>

                </div>
                <script type="text/javascript">
                    jQuery(document).ready(function(){
                        var isInAAppl = 0;
                        initFUpload(<?php echo $idPhotoType ?>, isInAAppl, true);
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
            </div>
            <div class="span4">
                <h3 style="font-size:large" >Θερμογραφία για την μελέτη</h3>
                <div class="fileUploadholder">
                    <?php $idPhotoType = 120 ?>
                    <div class="images" id="images<?php echo $idPhotoType ?>">
                    <?php 
                        if(array_key_exists($idPhotoType,$this->photos)):        
                            $typePhotos = $this->photos[$idPhotoType];
                        else:
                            $typePhotos = [];
                        endif;
                        if(is_array($typePhotos)):
                            foreach ($typePhotos as $item):
                                echo '<div class="elg-image-item"><a  href="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] . '_large.' . $item['photoExt'] . '" class="image-link" ><img src="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] .'_thumb.' . $item['photoExt'] . '"  /></a></div>';              
                             endforeach;
                             unset($item);
                        endif;
                    ?>
                </div>
                <div class="clear-fix">&nbsp;</div>
                <span class="btn btn-success fileinput-button no-print">
                    <i class="glyphicon glyphicon-plus"></i>
                    <span>Add files...</span>
                    <!-- The file input field used as target for the file upload widget -->
                    <input id="fileupload<?php echo $idPhotoType?>" type="file" name="url[]" >
                </span>
                <br/>

                <!-- The global progress bar -->
                <div class="progress<?php echo $idPhotoType; ?> noo-print">
                    <div class="bar" ></div>
                </div>
                <!-- The container for the uploaded files -->
                <div id="files" class="files"></div>

                </div>
                <script type="text/javascript">
                    jQuery(document).ready(function(){
                        var isInAAppl = 0;
                        initFUpload(<?php echo $idPhotoType ?>, isInAAppl, true);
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
            </div>
            <div class="span4">
                <h3 style="font-size:large" >Χάρτης για την μελέτη</h3>
                <div class="fileUploadholder">
                    <?php $idPhotoType = 121 ?>
                    <div class="images" id="images<?php echo $idPhotoType ?>">
                    <?php 
                        if(array_key_exists($idPhotoType,$this->photos)):        
                            $typePhotos = $this->photos[$idPhotoType];
                        else:
                            $typePhotos = [];
                        endif;
                        if(is_array($typePhotos)):
                            foreach ($typePhotos as $item):
                                echo '<div class="elg-image-item"><a  href="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] . '_large.' . $item['photoExt'] . '" class="image-link" ><img src="images/elgergon/' . ($item['photoFolder'] !== '' ?  $item['photoFolder'] : '') . '/' . $item['id'] .'_thumb.' . $item['photoExt'] . '"  /></a></div>';              
                             endforeach;
                             unset($item);
                        endif;
                    ?>
                </div>
                <div class="clear-fix">&nbsp;</div>
                <span class="btn btn-success fileinput-button no-print">
                    <i class="glyphicon glyphicon-plus"></i>
                    <span>Add files...</span>
                    <!-- The file input field used as target for the file upload widget -->
                    <input id="fileupload<?php echo $idPhotoType?>" type="file" name="url[]" >
                </span>
                <br/>

                <!-- The global progress bar -->
                <div class="progress<?php echo $idPhotoType; ?> noo-print">
                    <div class="bar" ></div>
                </div>
                <!-- The container for the uploaded files -->
                <div id="files" class="files"></div>

                </div>
                <script type="text/javascript">
                    jQuery(document).ready(function(){
                        var isInAAppl = 0;
                        initFUpload(<?php echo $idPhotoType ?>, isInAAppl, true);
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
            </div>
    </div>
<div class="clear-fix" >&nbsp;</div>
