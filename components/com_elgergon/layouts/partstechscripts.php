<?php
/*------------------------------------------------------------------------
# com_elgalocrm - e-logism library.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr 
----------------------------------**/
    defined('_JEXEC') or die('Restricted access');
?>
  <script src='media/com_elgergon/js/jquery.ui.widget.js'></script>
  <script src="media/com_elgergon/js/jquery.iframe-transport.js"></script>
  <script src="media/com_elgergon/js/jquery.fileupload.js"></script>

  <script type="text/javascript">
      function initFUpload(idPhotoType, isInAAppl, singleFile) {
        if(isInAAppl == 0)
        {
            var sf = (singleFile === true ? 1: 0);
            var bar = jQuery('.progress' + idPhotoType + ' .bar');
            jQuery('#fileupload'+idPhotoType).fileupload({
                // Uncomment the following to send cross-domain cookies:
                //xhrFields: {withCredentials: true},
                start : function(e){bar.css('background-color', 'green');},
                url: "<?php echo $this->commonUrl. '&format=ajax&controller=multiplefilessave&model=multiplefilessave&idProjectState=' . $this->basicData['idProjectState'] . '&phototype=" + idPhotoType + "&' .  JSession::getFormToken() . '=1&sf=';  ?>" + sf,
                progressall: function (e, data) {
                var progress = parseInt(data.loaded / data.total * 100, 10);
                    jQuery('.progress' + idPhotoType + ' .bar').css(
                    'width',
                     progress + '%'
                    );}
                    ,
                singleFileUploads: false,
                done: function(e){ location.reload(true);}
            });
        }
        else {
           jQuery('#takeShot' + idPhotoType).click(function(){
                window.appHandle.takeAShot(<?php echo $this->basicData['idProject']; ?>, <?php echo $this->basicData['idProjectState']; ?>, idPhotoType);
                alert(idPhotoType)
           });
        }
    }
</script>
<div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls" >
        <div class="slides"></div>
        <h3 class="title"></h3>
        <a class="prev">‹</a>
        <a class="next">›</a>
        <a class="close">×</a>
        <a class="play-pause"></a>
        <ol class="indicator"></ol>
</div>

 <script src="//blueimp.github.io/Gallery/js/jquery.blueimp-gallery.min.js" type="application/javascript"></script>