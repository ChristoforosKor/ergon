<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * project head layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<h2 style="font-size:large; font-weight:bolder"><a target="_blank" href="index.php?option=com_elgergon&view=project&Itemid=113&id=<?php echo $this -> dataProjectHead -> id; ?>#projectSteps"><?php echo (isset($this->projectHeadText)?$this->projectHeadText:JText::_('COM_ELG_ERGON_PROJECT_TECHNICAL_SHEET')), ' ', CommonUtils::getNumWithZeros($this->dataProjectHead->id),' (', $this->dataProjectHead->projectType , ') <small>', $this->dataProjectHead->surname, ' ', $this->dataProjectHead->firstname, '</small>' ?></a> </h2>
<span style="display:none" id="global_project_id"><?php echo $this -> dataProjectHead -> id; ?></span>
<span style="display:none" id="global_project_type_id"><?php echo $this -> dataProjectHead -> idProjectType; ?></span>