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


    <h3>Έξοδα</h3>
    <table class="table table-bordered">
        <caption class="text-info">Υλικά</caption>
        <tr>
          
            <th>Υλικό</th>
            <th>Μοναδά</th>
            <th>Ποσότητα</th>
        </tr>
        <tr>           
            <td>([b1.code]) [b1.material;block=tr]</td>
            <td>[b1.materialunit]</td>
            <td class="right">[b1.quantity;frm=0.000,00]</td>            
        </tr>       
    </table>
    <div class="clearfix">&nbsp</div>
    <table class="table table-bordered" >
        <caption class="text-info">Ημερομίσθια</caption>      
        <thead>
            <tr>
                <th rowspan="2">Συνεργάτης</th>
                <th colspan="2"  style="text-align:center" >Ποσότητα</th>
            </tr>
            <tr>              
                <th>Ημερομισθ.</th>
                <th>Υπερωρ.</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>[cb1.externalPartner;block=tr]</td>
                <td class="right">[cb1.dayFraction;frm=0.000,0]</td>
                <td class="right">[cb1.overHour;frm=0.000,00]</td>
            </tr>
            <tr class="success" style="font-weight:bold">
                <td>Σύνολα</td>
                <td class="right">[ct1.checkPDays;frm=0.000,00]</td>
                <td class="right">[ct1.checkPOver;frm=0.000,00]</td>
            </tr>
        </tbody>
        
    </table>
  
    <div class="clearfix">&nbsp;</div>
    
