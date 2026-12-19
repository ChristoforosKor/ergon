<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Next step partial layout fof forms in technician data step.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */ 
 ?>

<label  for="idNextStep"><?php echo JText::_('COM_ELGERGON_NEXT_STEP') ?></label>
<?php 

    $options = array();
    foreach($this->nextSteps as $nextStep)
    {
       
        $options[] = JHtml::_('select.option', $nextStep->id, $nextStep->nextStep);
    }
    echo JHTML::_('select.genericlist', $options, 'idNextStep', '', 'value','text', $this->idNextStep);
?>
