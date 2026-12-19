<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project privet messages layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */

?>
<div class="elg">
    <h2>Μηνήματα Έργου <?php echo $this -> projectId; ?></h2>
    <ol>
        <?php foreach($this -> pm as $message): ?>
        <li><?php 
             $jDate =  JDate::getInstance($message ['send_date']);
            echo $jDate -> format('l j/n/Y', $message ['send_date']), ' Από:', $message ['sender'], ' προς:', $message['recipient'], '<br />'
                , '<strong>', $message['subject'], '</strong><p>', $message['body'], '</p>'; ?></li>
        <?php endforeach;
        unset($message); ?>
    </ol>
</div>
