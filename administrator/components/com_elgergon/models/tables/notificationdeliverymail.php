<?php
/**
 * @author e-logism http://www.e-logism.gr
 * @copyright (C) 2013 e-logism. All rights reserved.
 * @license GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
 **/

/**
 * JTable class for project notifications
 *
 * @author e-logism
 */
            
class JTableNotificationDeliveryMail extends JTable {
    var $id = null;
    var $idDelivery = null;
    var $idUser = null;
    var $email = null;
       
    function __construct($db) {
        parent::__construct( '#__elg_ergon_notification_delivery_mail', 'id', $db );
    }
}

?>
