<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Phone layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

  
    <?php include JPATH_COMPONENT_SITE .'/layouts/jobdealitemproject.php'; ?>
    <h3>
        <?php echo JText::_('COM_ELGERGON_PROJECT_PROPOSAL_VALUE')  ?>
    </h3>
    <table class="table table-condensed">
       
        <?php include JPATH_COMPONENT_SITE . '/layouts/jobdealitemdeal.php'; ?>      
    </table>