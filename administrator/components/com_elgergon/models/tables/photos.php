<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for projects photos
 *
 * @author e-logism
 */
            
class TablePhotos extends JTable {
    var $id = null;
    var $idProjectState = null;
    var $idPhotoType = null;
    var $photoLegend = null;
    var $photoComments = null;
    var $photoFileName = null;
    var $photoExt = null;
    var $photoFolder = null;
    function __construct($db) {
        parent::__construct( '#__elg_ergon_projectstates_photos', 'id', $db );
    } 
}
