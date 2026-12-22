<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 $doc = JFactory::getDocument();
       // $doc->addStyleSheet("media/com_elgergon/css/magicsuggest-1.3.1.css");
$doc->addStyleSheet("media/com_elgergon/css/site.stylesheettf.css");
$doc->addStyleSheet("media/com_elgergon/css/bootstrap-datetimepicker.min.css");
$doc->addStyleSheet("media/com_elgergon/css/site.filters.css");
 /**
  * Phone layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>

<div class="elg">
    
    <div class="form no-print filters" >
        <form action="<?php echo $this->commonUrl . '&view=' . $this->basicData['view'] . '&controller=salarytable' ?>" method="post">
            <input type="hidden" name="isSubmited" value="1" />
            <?php                
                echo JHtml::_('form.token');  
            ?>
            <!-- fieldset class="c3 three-columns">
                <legend>< ? php echo JText::_('COM_ELGERGON_SEARCH_FILTERS') ?></legend>
                    <div class="elg-column">
                        <div class="formelm date-picker">
                            <label for="implementationDate">Ημερομηνία</label>
                            <div class="input-append date" >
                                <input type="text" readonly="readonly" id="implementationDate" name="implementationDate" value="< ? php echo $this->implementationDate; ?>" />
                                <span class="add-on"><i class="icon-calendar"></i></span>
                            </div>
                            
                         </div>                 
                    </div>            
                    <div class="clearfix"></div>
                    <div class="elg-column no-print">
                       <div class="formelm">
                            <label>&nbsp;</label>
                            <button class="btn btn-primary" type="button" onclick="changeWeek()" >< ? php echo JText::_('COM_ELGERGON_SEARCH') ?></button>
                        </div>
                    </div>
            </fieldset -->
        </form>
    </div>

<script type="text/javascript" src="media/com_elgergon/js/bootstrap-datetimepicker.min.js" ></script>
<script type="text/javascript" src="media/com_elgergon/js/locales/bootstrap-datetimepicker.el.js" ></script>
<script type="text/javascript">
    jQuery(document).ready(function(){
        jQuery('.date-picker .date').datetimepicker(
        {
           todayHighlight: true,
           language: 'el',
           startView: 2,
           minView: 2,
           autoclose: true,
           forceParse: 0,
           format: 'dd/mm/yyyy'
        });  
       
    });
    
    Date.prototype.getWeek = function() {
        var onejan = new Date(this.getFullYear(),0,1);
        return Math.ceil((((this - onejan) / 86400000) + onejan.getDay()+1)/7);
    } 
    
    function changeWeek() {
        var parts = document.getElementById('implementationDate').value.split('/');
        var dt = new Date(parts[2], parts[1]-1, parts[0]);
       
        location.href= 'http://localhost/krimatoglou/ergon/index.php?option=com_elgergon&Itemid=120&lang=el&view=salarytable&controller=salarytable&impweek=' + (dt.getWeek() - 1) + '&impyear=' + parts[2];
    }
</script>
    <?php
        $cnt = count($this->salaries);
        if($cnt > 0 ) :
            $salaries = $this->salaries;
            $lPartner= '';
            $partners = array();
            foreach($salaries as $item) :
                if($lPartner != $item->externalPartner) :
                    $lPartner = $item->externalPartner;
                    $partners[$lPartner] = array();
                    $partners[$lPartner]['sumOverHour'] = array();
                    $partners[$lPartner]['overCost'] = array();
                    $partners[$lPartner]['sumDayCost'] = array();
                    $partners[$lPartner]['day'] = array();
                    $partners[$lPartner]['dayFraction'] = array();
                    $partners[$lPartner]['idProject'] = array();
                    $partners[$lPartner]['payday'] = array();
                    $partners[$lPartner]['insurance'] = array();
                    $partners[$lPartner]['overdue'] = array();
                    $partners[$lPartner]['idPartner'] = $item->idPartner;
                endif;
                $partners[$lPartner]['day'][] = $item->implementationDate;
                $partners[$lPartner]['idProject'][] = $item->idProject;
                $partners[$lPartner]['sumOverHour'][] = $item->sumOverHour;
                $partners[$lPartner]['sumDayCost'][] = $item->sumDayCost;
                $partners[$lPartner]['payday'][] = $item->payday;
                $partners[$lPartner]['insurance'][] = $item->insurance;
                $partners[$lPartner]['overdue'][] = $item->overdue;
                $partners[$lPartner]['sumDayFraction'][] = $item->sumDayFraction;
            endforeach;
            unset($item);
            $week = $this->week;
            $weekDays = array( JText::_('SATURDAY'),  JText::_('SUNDAY'), JText::_('MONDAY'), JText::_('TUESDAY'), JText::_('WEDNESDAY'), JText::_('THURSDAY'), JText::_('FRIDAY'));
            $dayOverHourSum= array(0, 0, 0, 0, 0, 0, 0, 0);
            // Delete button per employee/day: only for groups 12, 13 (re-checked in controller personnelsalarydaydelete).
            $canDeleteSalaries = DataUtils::canDeletePersonnelSalaries();
            $salaryDeleteAction = $this->commonUrl . '&controller=personnelsalarydaydelete';
            $salaryImpYear = (int) $this->state->get('implementationYear');
    ?>
  <table class="table table-bordered table-condensed salaries" style="font-size:smaller">
    <caption>ΠΡΟΓΡΑΜΜΑ ΕΡΓΑΖΟΜΕΝΩΝ</caption>
    <thead>
        <tr>
            <th>&nbsp;</th>
            <?php                 
                for($i=0; $i < 7; $i++) : ?>
                    <th colspan="2" style="text-align: center; border-left:1px solid black;"><?php echo $weekDays[$i]; ?><br /><?php echo CommonUtils::getDateFormated($week[$i]); ?></th>
            <?php endfor; ?>
            <th colspan="3" style="text-align:center;border-left:1px solid black;">ΣΥΝΟΛΑ</th>
        </tr>
      <tr>
        <td>ΟΝΟΜΑΤΑ</td>
        <?php for($i=0; $i < 7; $i++) : ?>
            <td style="border-left:1px solid black;" >ΕΡΓΑ</td>
            <td style="" >ΩΡΕΣ</td>
        <?php endfor; ?>
        
        <th style="text-align:center;vertical-align: top;border-left:1px solid black;">ΩΡΕΣ</th>
        <th style="text-align:center">ΜΕΡΟΚΑΜΜΑΤΑ<br /></th>
        <th style="text-align:center;vertical-align: top">ΟΛΙΚΑ</th>
      </tr>
    </thead>
    <tbody>
            <?php
                $shT = 0;
                $sD = 0;
                $psOC = 0;
                $psDC = 0;
                $total = 0;
                $sIKA = 0;
                $sSalKatharo = 0;
      /** employee loop **/
      foreach($partners as $key=>$value):  ?>
      <tr>
          <td style="border-bottom: 1px solid black" ><?php echo $key ?></td>
            <?php 
                /** details of 7 days for an employee **/
                $sH = 0;
                $cnt3 = 0;
                for($i =0; $i < 7; $i++) :
		//echo $week[$i], ' - ' , var_dump($partners[$key]['day']), '<br />'; exit();
                      $key2 =  array_search($week[$i], $partners[$key]['day']);
                      if($key2 !== false) : 
                        $dayOverHourSum[$i] += $partners[$key]['sumOverHour'][$key2];
                        $df = round($partners[$key]['sumDayFraction'][$key2], 1);
                        $cnt3 += $df;                        
                        $dayProjects = explode(',', $partners[$key]['idProject'][$key2]);
                ?>
            <td style="border-left:1px solid black; border-bottom: 1px solid black">
                <span style="color:red">Ημ:&nbsp;<?php echo $df ; ?></span>
                <br />
                <?php 
                foreach( $dayProjects as $dayProject): ?>
                <a href="<?php echo 'index.php?option=com_elgergon&view=project&Itemid=113&id=', $dayProject ?>" ><?php echo $dayProject ?></a><br />
                <?php endforeach;
                unset( $dayProject );
                ?>
                <?php if ( $canDeleteSalaries ) :
                    $confirmText = JText::sprintf('COM_ELGERGON_SALARY_DAY_DELETE_CONFIRM', $key, CommonUtils::getDateFormated($week[$i], 'd/m/Y'));
                ?>
                <form method="post" action="<?php echo $salaryDeleteAction; ?>" class="no-print" style="margin:0"
                      onsubmit="return confirm(<?php echo htmlspecialchars(json_encode($confirmText), ENT_QUOTES, 'UTF-8'); ?>);">
                    <input type="hidden" name="idPartner" value="<?php echo (int) $partners[$key]['idPartner']; ?>" />
                    <input type="hidden" name="salaryDate" value="<?php echo htmlspecialchars($week[$i], ENT_QUOTES, 'UTF-8'); ?>" />
                    <input type="hidden" name="weekstart" value="<?php echo htmlspecialchars($week[0], ENT_QUOTES, 'UTF-8'); ?>" />
                    <input type="hidden" name="impyear" value="<?php echo $salaryImpYear; ?>" />
                    <?php echo JHtml::_('form.token'); ?>
                    <button type="submit" class="btn btn-mini btn-danger" title="<?php echo htmlspecialchars(JText::_('COM_ELGERGON_SALARY_DAY_DELETE'), ENT_QUOTES, 'UTF-8'); ?>"><i class="icon-trash"></i></button>
                </form>
                <?php endif; ?>

                </td>
                <td style="text-align:right; border-bottom: 1px solid black;color: green"><?php echo  $partners[$key]['sumOverHour'][$key2]; $sH += $partners[$key]['sumOverHour'][$key2]; ?></td>
                <?php else: ?>
                          <td style="border-left:1px solid black; border-bottom: 1px solid black" ></td>
                          <td style="border-bottom: 1px solid black"></td>
                <?php 
                      endif;                       
                endfor;
                /** end details for employee **/
                $shT = $shT + $sH;
              ?>
            <td style="text-align:right;border-left:1px solid black;border-bottom: 1px solid black;color:red" ><?php $partnerHourCost = $sH * $partners[$key]['overdue'][$key2]; $psOC += $partnerHourCost; echo $sH, 'x', $partners[$key]['overdue'][$key2], ' =', $partnerHourCost;  ?></td>
            <td  style="text-align:right;border-bottom: 1px solid black;color:red" ><?php   $sD += $cnt3; $partnerDayCost = $cnt3 * ($partners[$key]['payday'][$key2] ); $sSalKatharo += $partners[$key]['payday'][$key2]; $psDC += $partnerDayCost; echo $cnt3, ' x ',$partners[$key]['payday'][$key2], ' = ' , $partnerDayCost ;  ?></td>
            <td  style="text-align:right;border-bottom: 1px solid black;color:red" ><?php $partnetTotal = ($cnt3 * ($partners[$key]['payday'][$key2])) + ($sH * $partners[$key]['overdue'][$key2] ); $total += $partnetTotal;echo $partnetTotal ;  ?></td>
      </tr>
      
        <?php 
            endforeach; 
            unset($key);
            unset($value);
            /** end loop on all employees **/
            ?>
        <tr>
            <td style="text-align: right;font-weight: bold">Σύνολα</td>
            <td style="border-left:1px solid black;" ></td>
            <td style="text-align:right;"><?php echo number_format($dayOverHourSum[0], 2, ",", "."); ?></td>
            <td style="border-left:1px solid black;" ></td>
            <td style="text-align:right;"><?php echo number_format($dayOverHourSum[1], 2, ",", "."); ?></td>
            <td style="border-left:1px solid black;"></td>
            <td style="text-align:right;"><?php echo number_format($dayOverHourSum[2], 2, ",", "."); ?></td>
            <td style="border-left:1px solid black;"></td>
            <td style="text-align:right;"><?php echo number_format($dayOverHourSum[3], 2, ",", "."); ?></td>
            <td style="border-left:1px solid black;"></td>
            <td style="text-align:right"><?php echo number_format($dayOverHourSum[4], 2, ",", "."); ?></td>
            <td style="border-left:1px solid black;"></td>
            <td style="text-align:right"><?php echo number_format($dayOverHourSum[5], 2, ",", "."); ?></td>
            <td style="border-left:1px solid black;"></td>
            <td style="text-align:right"><?php echo number_format($dayOverHourSum[6], 2, ",", "."); ?></td>
            
            
            
            <td style="text-align: right;font-weight: bold; border-left:1px solid black;color:red;"><?php echo $shT , ' / ',$psOC  ; ?></td>
            <td style="text-align: right;font-weight: bold;color:red;"><?php echo $sD, ' / ' , $psDC  ; ?></td>
            <td style="text-align: right;font-weight: bold;color:red;"><?php echo number_format($total, 2, ",", "."); ?></td>
      </tr>
        
    </tbody>
  </table>
<?php else: ?>
<p style="font-weight: bold">
    <?php echo JText::_('COM_ELGERGON_NO_RECORDS_FOUND'); ?>
</p>
<?php endif; ?>
</div>