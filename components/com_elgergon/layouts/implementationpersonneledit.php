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
    <?php include 'partprojecthead.php'; ?>
    <?php /**
    <form method="post" action="<?php echo $this->formsActions['implementationpersonnel'] ?>" id="adminForm">
        <?php 
            echo   $this->forms['implementationpersonnel']->getInput('id'); 
            echo   $this->forms['implementationpersonnel']->getInput('idImplementation'); 
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
            <fieldset>
                <legend><?php echo JText::_('COM_ELGERGON_IMPLEMENTATION_START') ?></legend>
                <div class="elg-column c2" >
                    <div class="formelm ">
                        <?php echo $this->forms['implementationpersonnel']->getLabel('idPersonnel') . $this->forms['implementationpersonnel']->getInput('idPersonnel'); ?>
                    </div>
                    <div class="formelm ">
                        <?php echo $this->forms['implementationpersonnel']->getLabel('idProjectRole') . $this->forms['implementationpersonnel']->getInput('idProjectRole'); ?>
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
     **/ ?>
    
    <form method="post" action="<?php echo $this->formAction; ?>" id="adminForm">
        <input name="idImplementation" type="hidden" value="<?php echo $this->idImplementation ?>" />
        <?php echo JHtml::_('form.token');  ?>
        <?php 
            require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
             $labels =  array('date'=>JText::_('COM_ELGERGON_DATE')
                    , 'partner'=>JText::_('COM_ELGERGON_PARTNER')
                    , 'project'=>JText::_('COM_ELGERGON_PROJECT')
                    , 'days'=>JText::_('COM_ELGERGON_DAYS')
                    , 'overdue'=>JText::_('COM_ELGERGON_DAY_OVERDUE'));
            $data = $this->personnel;
            $b1 = array();
            $b2 = array();
            foreach($data as $item)
            {
                
                    $b1[] = $item;
               
            }
            unset($item);
            if(count($data) > 0):
            $TBS = new clsTinyButStrong;
            $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/implementationpersonnellistedit_tmpl.html');
            $TBS->MergeField('l', $labels);
            $TBS->MergeBlock('b1', $b1);
            $TBS->MergeBlock('b2', $b2);
            
            $TBS->Show(TBS_OUTPUT); 
            endif;
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php';
        ?>
        <?php /**
        <table class="table table-bordered table-condensed">
                <caption><?php echo JText::_('COM_ELGERGON_SELECT_PERSONNEL'); ?></caption>
                <thead>
                    <tr>
                        <th></th>
                        <th><?php echo JText::_('COM_ELGERGON_FULLNAME');?></th>
                        
                        
                    </tr>
                    <?php
                      
                            $htmlIndex = 0;
                            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
                    
                    ?>
                </thead>
                <?php foreach($this->personnel as $item): ?>
                <tr>
                    <td><input type="hidden" name="idItem[]" value="<?php echo $item->idItem ?>" /><input type="checkbox" value="<?php echo $item->idPersonnel ?>" <?php echo ($item->idImplementation > 0 ? 'checked="checked" ' : '' );  ?> name="idPersonnel[]" /></td>
                    <td><?php echo $item->externalPartner; ?></td>
                                   
                </tr>
                <?php endforeach; ?>
            </table>
         * 
         */ ?>
     </form>
</div>
