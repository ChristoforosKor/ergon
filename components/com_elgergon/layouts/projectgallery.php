<div class="elg project-gallery">
 
<?php
	require __DIR__ .'/partprojecthead.php';
	$cnt = count($this->gallery);
	if( $cnt > 0) : ?>
                <div class="gallery-conainer">
                <?php
		$lastStepId = $this->gallery[0]->idProjectState;
		
		echo '<div class="clearfix">&nbsp;</div><h3>', $this->gallery[0]->projectStep, ' ', CommonUtils::getDateFormated($this->gallery[0]->stateDate), '</h3><div class="images" id="images', $this->gallery[0]->idProjectState, '" >';
		foreach($this->gallery as $galleryItem):
			if($galleryItem->idProjectState != $lastStepId)
			{
				echo '</div><div class="clearfix">&nbsp;</div><h3>' . $galleryItem->projectStep, ' ', CommonUtils::getDateFormated($galleryItem->stateDate), '</h3><div class="images" id="images', $galleryItem->idProjectState, '" >';
				$lastStepId = $galleryItem->idProjectState;
			}
			echo '<div class="elg-image-item" ><a href="images/elgergon/'  . ($galleryItem->photoFolder !== '' ?  $galleryItem->photoFolder : '') . '/' . $galleryItem->id . '_large.' . $galleryItem->photoExt, '" class="image-link" data-gallery ><img src="images/elgergon/'  . ($galleryItem->photoFolder !== '' ?  $galleryItem->photoFolder : '') . '/' . $galleryItem->id . '_thumb.' . $galleryItem->photoExt, '" /></a></div>';	
        	endforeach;
		unset($galleryItem);
		echo '</div>';
	else:
		echo '<p>', JText::_('COM_ELG_NO_RECORDS'), '</p>';
	endif;
?>
                </div> <!-- end gallery container -->
 <div class="clearfix"></div>
<div class="actions" >
    <button type="button" onclick="exportErgonImages()" class="btn btn-primary" >Εξαγωγή</button>
</div>
</div>
<div id="blueimp-gallery" class="blueimp-gallery blueimp-gallery-controls" >
    <div class="slides"></div>
    <h3 class="title"></h3>
    <a class="prev">&lsaquo;</a>
    <a class="next">&rsaquo;</a>
    <a class="close">&times;</a>
    <a class="play-pause"></a>
    <ol class="indicator"></ol>
</div>

<div class="progress hide" id="progress_bar">
    <div class="progress-bar-success" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;">
         <span></span>
    </div>
</div>

<p class="hide" id="result"></p>

 <script src="media/com_elgergon/node_modules/jszip/dist/jszip.min.js" type="application/javascript"></script>
 <script src="media/com_elgergon/node_modules/jszip-utils/dist/jszip-utils.min.js" type="application/javascript" ></script>
 <script src="media/com_elgergon/node_modules/file-saver/FileSaver.min.js" type="application/javascript" ></script>
 <script src="//blueimp.github.io/Gallery/js/jquery.blueimp-gallery.min.js" type="application/javascript"></script>
<script type="application/javascript" >
<?php 
$lastStepId = 0;

foreach($this->gallery as $galleryItem) : 
	if($lastStepId != $galleryItem->idProjectState):
		$lastStepId = $galleryItem->idProjectState;
?>
		document.getElementById('images<?php echo $galleryItem->idProjectState; ?>').onclick = function (event) {
			event = event || window.event;
			var target = event.target || event.srcElement,
			link = target.src ? target.parentNode : target,
			options = {index: link, event: event},
			links = jQuery('#images<?php echo $galleryItem->idProjectState; ?> a.image-link');
			blueimp.Gallery(links, options);
		};
		
 <?php 
	endif;
 endforeach; ?>
//        
//if(!JSZip.support.blob) {
//    showError("This demo works only with a recent browser !");
//    return;
//}
        var Promise = window.Promise;
        if (!Promise) {
            Promise = JSZip.external.Promise;
        }
        function exportErgonImages() {
            var anchors = document.querySelectorAll('.images a.image-link');
            if ( anchors.length > 0 ){
                var zip = new JSZip();
                for ( var i = anchors.length -1; i > -1; i --) {
                    var url = anchors[i].getAttribute('href');
                    var filename = url.replace(/.*\//g, "");
                    zip.file(filename, urlToPromise(url), {binary: true} );
                }
                
                        
            // when everything has been downloaded, we can trigger the dl
            zip.generateAsync({type:"blob"}, function updateCallback(metadata) {
            var msg = "progression : " + metadata.percent.toFixed(2) + " %";
            if(metadata.currentFile) {
                msg += ", current file = " + metadata.currentFile;
            }
                showMessage(msg);
                updatePercent(metadata.percent|0);
            })
            .then(function callback(blob) {

                // see FileSaver.js
                saveAs(blob, "images.zip");

                showMessage("done !");
            }, function (e) {
                showError(e);
            });
        }
        }


        
//         $(this).find(":checked").each(function () {
//            var $this = $(this);
//            var url = $this.data("url");
//            var filename = url.replace(/.*\//g, "");
//            zip.file(filename, urlToPromise(url), {binary:true});
//        });
        
        
        function urlToPromise(url) {
            return new Promise(function(resolve, reject) {
                JSZipUtils.getBinaryContent(url, function (err, data) {
                    if(err) {
                        reject(err);
                    } else {
                        resolve(data);
                    }
                });
        });
}



/**
 * Reset the message.
 */
function resetMessage () {
    jQuery("#result")
    .removeClass()
    .text("");
}
/**
 * show a successful message.
 * @param {String} text the text to show.
 */
function showMessage(text) {
    resetMessage();
    jQuery("#result")
    .addClass("alert alert-success")
    .text(text);
}
/**
 * show an error message.
 * @param {String} text the text to show.
 */
function showError(text) {
    resetMessage();
    jQuery("#result")
    .addClass("alert alert-danger")
    .text(text);
}
/**
 * Update the progress bar.
 * @param {Integer} percent the current percent
 */
function updatePercent(percent) {
    jQuery("#progress_bar").removeClass("hide")
    .find(".progress-bar")
    .attr("aria-valuenow", percent)
    .css({
        width : percent + "%"
    });
}



 </script>
