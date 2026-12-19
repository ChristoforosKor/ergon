<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_SITE . '/components/com_elgergon/libraries/joomla/views/itemvieweditable.php';
 require_once JPATH_SITE .  '/components/com_elgergon/libraries/tbs/tbs_class.php';
 /**
  * Project Item html view.
  * @package e-logism.joomla.ergon.site
  * @subpackage views
  * @author Christoforos J. Korifidis.
  * 
  */

class ElgErgonViewProjectCost extends ItemViewEditable
{
   
    public function render () 
    {
        $groups = JFactory::getUser()->getAuthorisedGroups();
        $this->setLayout('projectcost');
        $data = $this->model->getState()->get('data');
        $sums = array();
        $sums['material'] = 0;
        
        foreach($data->material as $item)
        {
            $sums['material'] += $item['cost'];
        }
        unset($item);
        
        $sums['personnel'] = 0;
        $sums['overCost'] = 0;
        $sums['insurance'] = 0;
        $sums['total'] = 0;
        $sums['qDays'] = 0;
        $sums['qOver'] = 0;
        
        foreach($data->personnel as $item)
        {
            $sums['personnel'] += $item['amount'];
            $sums['overCost'] += $item['overCost'];
            $sums['insurance'] += $item['insurance'];
            $sums['qDays'] += $item['dayFraction'];
            $sums['qOver'] += $item['overHour'];
            $sums['total'] += $item['total'];
        }
        unset($item);
        
        $sums['checkPDays'] = 0;
        $sums['checkPOver'] = 0;
        foreach($data->checkPersonel as $item)
        {
            $sums['checkPDays'] += $item['dayFraction'];
            $sums['checkPOver'] += $item['overHour'];
        }
        unset($item);
        
        $sums['percentPayment'] =0;
        foreach($data -> percentPayments as $item)
        {
            $sums['percentPayment'] += $item['amount'];
        }
        unset($item);
        
        $sums['payment'] = 0;
        foreach($data->payment as $item)
        {
            $sums['payment'] += $item['amount'];
        }
        unset($item);
       
        
        
        
        $sums['jobdeal'] = 0;
        $sums['jobdealvat'] =0;
        $sums['insurance'] = 0;
        $sums['sumCost'] = 0;
        $sums['insuranceCost'] = 0;
        $sums['commission'] = 0;
        //$totCost = array();
        $countd = count($data->jobdeal);
        for($i = $countd-1; $i >=0; $i --)
        {
            $sums['jobdeal'] += $data->jobdeal[$i]['cost'];
            $sums['jobdealvat'] += $data->jobdeal[$i]['costvat'];
            $sums['insuranceCost'] += $data->jobdeal[$i]['insuranceCost'];
            $data->jobdeal[$i]['totCost']  = $data->jobdeal[$i]['cost'] + $data->jobdeal[$i]['costvat'] + $data->jobdeal[$i]['insuranceCost'];
            $sums['sumCost'] += $data->jobdeal[$i]['totCost'];
            $sums['commission'] += $data->jobdeal[$i]['commission'];
        }
        $sumtotals = array();
        
        $sumtotals['expenses'] = $sums['material'] + $sums['total']  + $sums['jobdealvat'] + $sums['percentPayment'];
        $sumtotals['currentProfit'] = $sums['payment'] - $sumtotals['expenses'];
        $sumtotals['expected'] = $sums['jobdeal'] - $sums['payment'];
        
        $sumtotals['profit'] =  $sums['jobdeal'] - ($sums['material'] + $sums['total'] + $sums['commission'] + $sums['percentPayment']) ;
        $sumtotals['rest'] =  ($sums['jobdeal'] + $sums['jobdealvat'] + $sums['insuranceCost']) - $sums['payment'] ;
        
        $tbs = new clsTinyButStrong;
        if(in_array(13, $groups))
        {
            $tbs->loadTemplate(JPATH_COMPONENT_SITE . '/layouts/projectcost_tmpl.php');
        }
        else 
        {
            $tbs->loadTemplate(JPATH_COMPONENT_SITE . '/layouts/projectcost_tmplunprivileged.php');
        }
        $tbs -> MergeBlock('b1', $data -> material);
        $tbs -> MergeBlock('b2', $data -> personnel);
        $tbs -> MergeBlock('b3', $data -> payment);
        $tbs -> MergeBlock('bp', $data -> percentPayments);
        $tbs -> MergeBlock('b4', $data->jobdeal);
        $tbs -> MergeField('f1', $sums);
        $tbs -> MergeField('f2', $sumtotals);
        $tbs -> MergeField('f2', $sumtotals);
        $tbs -> MergeField('bps', $sums);
        $tbs -> MergeBlock('cb1', $data -> checkPersonel);
        $tbs -> MergeField('ct1', $sums);
        
        
        $this -> tbs = $tbs;
        $this -> dataProjectHead = $this -> data -> projectHead;
        $this -> customerHead = $this -> data -> customerHead;
        return parent::render();
    }   
}