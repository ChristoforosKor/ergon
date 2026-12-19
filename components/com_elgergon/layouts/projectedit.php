<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */

?>

<div class="elg">
    <?php if($this->basicData['id'] > 0 ) include 'partprojecthead.php'; else  echo '<h2>' . JText::_('COM_ELGERGON_NEW_PROJECT') . '</h2>';  ?>
 
    <form method="post" action="<?php echo $this->formsActions['project'] ?>" id="elgform" novalidate="novalidate">
       
        <div class="form">
            <?php require 'projectfields.php' ?>
        </div>
    </form>
     
</div>