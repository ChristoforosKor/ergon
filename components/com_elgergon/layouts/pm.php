<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Conversation layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  */
 
?>
<div class="elg pm-messages">
    <div class="data">
        <?php if(count($this -> m1) > 0 ):
            $jDate = JDate::getInstance($this -> m1['send_date']); ?>
        <h2><a href="index.php?option=com_elgergon&Itemid=113&view=project&id=<?php echo $this -> m1['connection_id']; ?> " target="_blank" ><?php echo $this -> m1['subject']; ?></a> <small><?php echo $jDate ->format( 'l j/n/Y H:i'); ?></small></h2>
            <div><span class="label label-info">Αποστολέας</span>: <strong><?php echo $this -> m1['sender']?></strong>, <span class="label label-info">Παραλήπτης</span>: <strong><?php echo $this -> m1['recipients']?></strong></div>
            <p class="pm-message"><?php echo $this -> m1['body']; ?></p>
             <hr />
            <?php foreach($this -> messages as $message):
                $jDate = JDate::getInstance($message ['send_date']); ?>
             <h3><a href="index.php?option=com_elgergon&Itemid=113&view=project&id=<?php echo $message['connection_id']; ?> " target="_blank" ><?php echo $message['subject']; ?></a> <small><?php echo $jDate ->format( 'l j/n/Y H:i'); ?></small></h3>
            <div><span class="label label-info">Αποστολέας</span>: <strong><?php echo $message['sender']?></strong>, <span class="label label-info">Παραλήπτης</span>: <strong><?php echo $message['recipients']?></strong></div>
            <p class="pm-message"><?php echo $message['body']; ?></p>
           
            <?php endforeach; unset($message); ?>
           
            
            <div class="pm-answer-form">
                <div class="message">
                    <h4>Απαντήστε</h4>
                    <input type="hidden" name="pm_id" id="pm_id" value="<?php echo $this -> m1['connection_id']; ?>" />
                    <input type="hidden" name="current_pm_id" id="current_pm_id" value="<?php echo $this -> current_pm_id; ?>" />
                    <input type="hidden" name="pm_connection_type_id" id="pm_connection_type_id" value="<?php echo $this -> pm_connection_type_id; ?>" />
                    <div>
                        <label>Θέμα</label>
                        <select name="subject" id="cmSubject">
                            <option value=""></option>
                            <option value="Επικοινωνία Άμεσα">Επικοινωνία Άμεσα</option>
                            <option value="Επικοινωνία με Διοίκηση">Επικοινωνία με Διοίκηση</option>
                            <option value="Πρόβλημα Έργου">Πρόβλημα Έργου</option>
                            <option value="Διαδικασία Επίλυσης">Διαδικασία Επίλυσης</option>
                            <option value="Επιλύθηκε">Επιλύθηκε</option>
                        </select>
                       
                    </div>
                    <div>
                        <?php echo $this -> form -> getLabel('user_id'), $this -> form -> getInput('user_id'); ?>
                    </div>
                    <div>
                        <label>Μήνυμα</label>
                        <textarea rows="10" cols="50" name="body" id="cmBody"></textarea>
                    </div>
                    <div>
                        <button type="button"  class="btn btn-default" id="replayConversation">Απαντήστε</button>
                    </div>
                </div>        
            </div>
        <?php endif;?>    
        
    </div>    
    <div class="loader-holder-128"></div>     
</div>
<script type="application/javascript" src="media/com_elgergon/js/cmmessage.js"></script>
