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
require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 
?>

<div class="elg">
    <?php 'partprojecthead.php'; ?>
    <form method="post" action="<?php echo $this->formsActions['implementationmaterial'] ?>" id="adminForm">
        <?php 
            echo   $this->forms['implementationmaterial']->getInput('id'); 
            echo   $this->forms['implementationmaterial']->getInput('idImplementation'); 
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
                <legend><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_MATERIAL_SELECT') ?></legend>
                <div class="elg-column c3" >
                    <div class="formelm ">
                        <table class="table table-bordered" >
                            <thead>
                                <th colspan="2"><?php echo JText::_('COM_ELGERGON_MATERIAL'); ?></th>
                                <th><?php echo JText::_('COM_ELGERGON_UNIT');?></th>
                               <?php if( in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))): ?>
                                <th class="right"><?php echo JText::_('COM_ELGERGON_UNIT_PRICE');?></th>
                                <?php endif;?>
                                <th class="right"><?php echo JText::_('COM_ELGERGON_QUANTITY');?></th>
                            </thead>
                            <tbody>
                        <?php 
                        
                            $TBS = new clsTinyButStrong;
                            if( in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))): 
                                $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementationmaterialedit_tmpleconomic.html');
                            else:
                                $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementationmaterialedit_tmpl.html');
                            endif;
                            $data = $this->state->get('materials');
                            $TBS->MergeBlock('blk1', $data);
                            $TBS->Show(TBS_OUTPUT);
                        ?>
                            </tbody>
                        </table>
                    
                    </div>
                    
                </div>           
            </fieldset>
        </div>
         <div class="clearfix">&nbsp;</div>
            <?php
                $htmlIndex = 0;
                require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
            ?>
    </form>
     
</div>
