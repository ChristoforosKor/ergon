<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 /**
  * Customer layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
 
 
?>
<div class="elg">
    <h3><?php echo JText::_('COM_ELGERGON_PARTNERS'); ?></h3>
    <table class="list" >
        <?php 
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
       <thead>
            <tr>
                <th>
                    <?php echo JText::_('COM_ELG_ID') ?>
                </th>
                <th>
                    <?php echo JText::_('COM_ELGERGON_FULLNAME') ?>
                </th>
                <th>
                    <?php echo JText::_('COM_ELGERGON_TELEPHONE') ?>
                </th>
                 <th>
                    <?php echo JText::_('COM_ELGERGON_EMAIL') ?>
                </th>
            </tr>
       </thead>
       <tbody>
            <?php 
               $TBS = new clsTinyButStrong;
               $TBS->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/partners_tmpl.html');
               //$TBS->MergeField('createLink', $this->commonUrl . '&id=' . $this->basicData['id'] . '&view=proposaledit&model=proposaledit&controller=proposalmakefile&idProjectState=' . $this->basicData['idProjectState'] . '&idProject=' . $this->basicData['idProject'] .'&idp=' );
               $data = $this->state->get('data')->partners;
               $TBS->MergeBlock('b', $data);
               $TBS->Show(TBS_OUTPUT);
           ?>
       </tbody>
   </table>
</div>
