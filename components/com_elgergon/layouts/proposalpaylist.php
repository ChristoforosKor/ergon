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
    <?php include dirname(__FILE__) . '/partprojecthead.php'; ?>
    <h3><?php echo JText::_('COM_ELGERGON_PROPOSAL_FOR_PAY'); ?></h3>
    <table class="table table-condensed table-bordered" >
       
       <thead>
            <tr>
                <th>
                    <?php echo JText::_('COM_ELGERGON_PROPOSAL') ?>
                </th>
                <th class="right">
                    <?php echo JText::_('COM_ELGERGON_TOTAL_VALUE') ?>
                </th>
                <th class="right">
                    <?php echo JText::_('COM_ELGERGON_PAYMENTS') ?>
                </th>
                 <th class="right">
                    <?php echo JText::_('COM_ELGERGON_PAYMENT_REST') ?>
                </th>
                 <th class="no-print">
                    <?php echo JText::_('COM_ELGERGON_ACTION') ?>
                </th>
            </tr>
       </thead>
       <tfoot class="no-print">
           <tr>
               <td colspan="5">
                   <a href="index.php?option=com_elgergon&view=project&Itemid=113&id=<?php echo $this->state->get('idProject'); ?>#projectSteps" class="btn pull-right"><?php echo JText::_('COM_ELGERGON_RETURN_TO_TAB_PROJECT'); ?></a>
               </td>
           </tr>
       </tfoot>
       <tbody>
            <?php 
                $tbs = new clsTinyButStrong;
                $tbs->LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/proposalpaylist_tmpl.html');
                $data = $this->data->payments;
                $pc = count($data); 
                for($i=$pc-1; $i >=0; $i--)
                {
                    $data[$i]['editproposal'] = ($data[$i]['idProposalTypeType'] == ''  ? '' : JText::_('COM_ELG_EDIT'));
                    $data[$i]['showproposal'] = ($data[$i]['idProposalTypeType'] == '' || $data[$i]['totalAmount'] ==0 ? '' : JText::_('COM_ELG_SHOW'));
                }
                $tbs->MergeBlock('b', $data);               
                $tbs->Show(TBS_OUTPUT);
           ?>
       </tbody>
   </table>
   <?php if(isset($this -> files)): ?>
   <br />
   <table class="table table-condensed table-bordered">
       <thead>
           <tr>
               <th>Αρχείο</th><th></th>
           </tr>
       </thead>
       <tfoot class="hidden-print">
           <tr><td colspan="2"><a class="btn btn-primary" href="index.php?option=com_elgergon&controller=makefiles&id=<?php echo $this -> idProjectState ?>" >Δημιουργία Συμβάσεων</a></td></tr>
       </tfoot>
       <tbody>
           <?php foreach($this -> files as $item): ?>
           <tr>
               <td><a href="<?php echo $item['filePath']; ?>"> <?php echo $item['fileTitle']; ?></a></td>     
               <td>
                    <a href="<?php echo JRoute::_($this -> commonUrl . '&view=fileedit&id=' . $item['id'] . '&idProject=' . $this -> basicData['idProject'] . '&idProjectState=' . $item['idProjectState'])?>" ><?php echo JText::_('COM_ELG_EDIT') ?></a>
                    <br />
                    <a href="<?php echo $this -> commonUrl . '&view=filedelete&controller=controllerdelete&id=' . $item['id'] . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&model=file&delPrev=filedeleteitem' ?>" > <?php echo JText::_('COM_ELG_DELETE') ;?></a> 
               </td>
           </tr>
           <?php endforeach; unset($item); ?>
       </tbody>
   </table>
       
   <?php endif;?>
</div>
