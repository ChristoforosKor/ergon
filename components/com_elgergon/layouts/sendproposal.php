<?php
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Send proposal html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

?>
<div class="elg proposalmessage">
    <?php require 'partprojecthead.php';?>
    <form method="post" action="index.php?option=com_elgergon&view=sendproposal&controller=sendproposalsend&model=sendproposalsend" >
        <h2>Αποστολή προσφοράς</h2>
        <?php echo $this -> form -> getInput('proposal_id'); ?>
         <div>
            <?php echo $this -> form -> getLabel('sender_mail_id') . $this -> form -> getInput('sender_mail_id'); ?>
        </div>
        <div>
            <?php echo $this -> form -> getLabel('email') . $this -> form -> getInput('email'); ?>
        </div>
        <div>
            <?php echo $this -> form -> getLabel('subject') . $this -> form -> getInput('subject'); ?>
        </div>
        <div>
            <?php echo $this -> form -> getLabel('body') . $this -> form -> getInput('body'); ?>
        </div>
        <div>
            <button class="btn btn-primary">Αποστολή</button>  
        </div>
    </form>
</div>