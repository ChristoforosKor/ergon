<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_SITE . '/components/com_elgergon/libraries/tbs/tbs_class.php';
 /**
  * Phone layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
    <h2>
        <?php echo JText::_('COM_ELGERGON_PROJECT_DEAL_TITLE') ?>
    </h2>
    <?php require 'partprojecthead.php' ?>
    <?php include JPATH_COMPONENT_SITE .'/layouts/jobdealitemproject.php';
     $groups = JFactory::getUser() -> groups;
    if ( in_array(12, $groups) || in_array(13, $groups) || in_array(14, $groups) || in_array(15, $groups) ): ?>
    <h3>
        <?php echo JText::_('COM_ELGERGON_PROJECT_PROPOSAL_VALUE')  ?>
    </h3>
    <table class="table table-condensed">
        <tfoot class="no-print">
            <tr>
                <td colspan="5">
                    <a class="btn" href="?option=com_elgergon&Itemid=116&lang=el&view=jobdealedit&id=<?php echo $this->data->set1->idProposal; ?>"><?php echo JText::_('COM_ELGERGON_EDIT_JOB_DEAL'); ?></a>
                     <a class="btn btn-danger pull-right" href="index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdealdelete&controller=controllerdelete&id=<?php echo $this->data->set1->idDeal;?>&model=jobdeal&delPrev=jobdealdeleteitem"><?php echo JText::_('COM_ELGERGON_DELETE_JOB_DEAL');?></a>
                </td>
            </tr>
        </tfoot>
        <?php include JPATH_COMPONENT_SITE . '/layouts/jobdealitemdeal.php'; ?>      
    </table>
    <h3>
        <?php echo JText::_('COM_ELGERGON_PAYMENTS')  ?>
    </h3>
    <table class="table table-striped table-condensed deal-payments">
        <thead>
            <tr>
               
                <th class="text-right" >
                    <?php echo JText::_('COM_ELGERGON_DATE'); ?>
                </th>
                <th>
                    <?php echo JText::_('COM_ELGERGON_PAYMENT_TYPE'); ?>
                </th>
                <th colspan="2" style="text-align:left">
                    <?php echo JText::_('COM_ELGERGON_PAYMENT_OPTION'); ?>
                </th>
                <th>
                    <?php echo JText::_('COM_ELGERGON_PAYMENT_AMOUNT'); ?>
                </th>      
                <th>
                    <?php echo JText::_('COM_ELGERGON_PAYMENT_REST'); ?>
                </th>  
                <th></th>
            </tr>
        </thead>
         <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        <tbody>
        <?php   
                $sam =0;
                $rest = $this->data->set1->cost + $this->data->set1->costvat + $this->data->set1->insuranceCost + $this->data->set1->insuranceCost + $this->data->set1->extraFee;         
        if (count($this->data->set2) > 0):
            $ds = $this->data->set2;foreach($ds as $item): ?>
        <tr>
            
            <td>
                    <?php echo CommonUtils::getDateFormated($item->paymentDate) ?>
            </td>
             <td>
                    <?php echo $item->paymentType ?>
            </td>
            <td>
                    <?php echo $item->paymentOption ?>
            </td>
            <td>
                    <?php 
                        switch($item->idPaymentOption)
                        {
                            case 2 :
                                echo ' ' . $item->paymentAttribute;
                                break;
                            case 3 :
                                echo ' ' . JText::_('COM_ELGERGON_PAYMENT_CHECK_EXPIRE_DATE_SHORT') . ' ' . CommonUtils::getDateFormated($item->expireDate, 'd /m /Y');
                                break;
                            default:
                                echo '';
                                
                        }
                        ?>
            </td>
            <td class="right">
                <?php echo number_format($item->amount, 2, ",", "."); $sam += $item->amount?>
            </td>
            <td class="right">
                <?php echo number_format($rest - $sam, 2, ",", ".");?>
            </td>
            <td>
                <a href="index.php?option=com_elgergon&Itemid=116&lang=el&id=<?php echo $item->id; ?>&view=paymentedit&idJobDeal=<?php echo $item->idJobDeal; ?>" />
                    <?php echo JText::_('COM_ELG_EDIT'); ?>
                </a>
                 <br />
                <a href="<?php echo $this->commonUrl . '&view=payment&id=' . $item->id; ?>" ><?php echo JText::_('COM_ELG_SHOW') ;?></a>  
                <?php if($item -> idPaymentOption != 4): ?>
                    <br />
                    <a href="<?php echo $this->commonUrl . '&view=paymentdelete&controller=controllerdelete&id=' . $item->id . '&idProject=' . $this->basicData['idProject'] .'&idProjectState=' . $this->basicData['idProjectState'] . '&model=payment&delPrev=paymentdeleteitem' ?>" class="text-danger"> <?php echo JText::_('COM_ELG_DELETE') ;?></a> 
                <?php endif; ?>
                
            </td>
        </tr>
        <?php endforeach; unset($item);
        else:
            echo '<td colspan="7">', JText::_('COM_ELG_NO_RECORDS'), '</td>'; 
        endif;?>
        <tr>
            <th colspan="4" class="right">
                <?php echo JText::_('COM_ELGERGON_SUM'); ?>
            </th>
            <td class="right">
                <?php echo number_format($sam, 2, ",", "."); ?>
            </td>
            <td colspan="2"></td>
        </tr>
        </tbody>
    </table>
    
    <?php
    endif; // surpevisor groups
    $data = $this -> settlements;
    if(count($data) > 0):
        echo '<hr /><h3>ΓΡΑΜΜΑΤΙΑ</h3>';
        $tbs = new clsTinyButStrong;
        $tbs -> LoadTemplate(JPATH_COMPONENT_SITE .'/layouts/settlementtype1.html');
        $tbs -> MergeField('s', $data[0]);
        $tbs -> MergeBlock('si', $data);
        $tbs -> Show(TBS_OUTPUT);
    endif;
    ?>
    
</div>
