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
            <th>Τιμή Μοναδάς</th>
           
            <th>Σύνολο</th>
        </tr>
        <tr>
           
            <td><a href="index.php?option=com_elgergon&view=materialsadminedit&id=[b1.id]" target="_blank">([b1.code]) [b1.material;block=tr]</a></td>
            <td>[b1.materialunit]</td>
            <td class="right">[b1.quantity;frm=0.000,00]</td>
            <td class="right">[b1.unitPrice;frm=0.000,00]</td>
            
            <td class="right" >[b1.cost;frm=0.000,00]</td>
        </tr>
        <tr class="success" style="font-weight:bold">
            <td colspan="4" class="right ">Σύνολο Υλικών</td><td class="right ">[f1.material;frm=0.000,00]</td>
        </tr>
    </table>
    <div class="clearfix">&nbsp</div>
    <table class="table table-bordered" >
        <caption class="text-info">Ημερομίσθια</caption>
       
           
       
        <thead>
            <tr>
                <!-- th rowspan="2">Ημερομηνία</th -->
                <th rowspan="2">Συνεργάτης</th>
                <th colspan="3" style="text-align:center" >Τιμή μονάδας</th>
                <th colspan="2"  style="text-align:center" >Ποσότητα</th>
                <th colspan="3"  style="text-align:center" >Κόστη</th>
            </tr>
            <tr>
                <th>Ημερομισθ.</th> 
                <th>Υπερωρ.</th>
                <th>Ασφάλεια</th>
                <th>Ημερομισθ.</th>
                <th>Υπερωρ.</th>
                <th>Ημερομισθ.</th>                
                <th>Υπερωρ.</th>
                <th>Ασφάλεια</th>
                <th>Σύνολο</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>[b2.externalPartner;block=tr]</td>
                <td class="right">[b2.eppayday;frm=0.000,00]</td>
                <td class="right">[b2.epoverdue;frm=0.000,00]</td>
                <td class="right">[b2.epinsurance;frm=0.000,00]</td>
                <td class="right">[b2.dayFraction;frm=0.000,0]</td>
                <td class="right">[b2.overHour;frm=0.000,00]</td>
                <td class="right" >[b2.dayCost;frm=0.000,00]</td>
                <td class="right" >[b2.overCost;frm=0.000,00]</td>
                <td class="right" >[b2.insurance;frm=0.000,00]</td>            
                <td class="right" >[b2.total;frm=0.000,00]</td>
            </tr>
            <tr class="success" style="font-weight:bold">
                <td class="right" colspan="4" >Σύνολα</td>
                <td class="right">[f1.qDays;frm=0.000,00]</td>
                <td class="right">[f1.qOver;frm=0.000,00]</td>
                <td class="right">[f1.personnel;frm=0.000,00]</td>
                <td class="right">[f1.overCost;frm=0.000,00]</td>
                <td class="right">[f1.insurance;frm=0.000,00]</td>
                <td class="right">[f1.total;frm=0.000,00]</td>
            </tr>
        </tbody>
        
    </table>
    
    <table class="table table-bordered" >
        <caption class="text-info">Πωλητές</caption>      
        <thead>
            <tr>
                <th rowspan="2" >Πωλητής</th>
                <th rowspan="2" >Έργο</th>
                <th colspan="4" >Πληρωμές</th>
                <th rowspan="2" >Αμοιβή</th>
            </tr>
            <tr>
                <th >Ημερομηνία</th>
                <th >Τύπος</th>
                <th >Ποσό</th>
                <th >Ποσoστό (%)</th>
            </tr>
        </thead>
        <tbody>
            
            <tr>
                <td>[bp.name;block=tr]</td>
                <td class="right">[bp.project_id]</td>
                <td class="right">[bp.paymentDate;frm=dd/mm/yyyy]</td>
                <td class="right">[bp.paymenttype]</td>
                <td class="right">[bp.payAmount;frm=0.000,0]</td>
                <td class="right">[bp.percent;frm=0.000,00]%</td>
                <td class="right" >[bp.amount;frm=0.000,00]</td>
            </tr>
            <tr class="success" style="font-weight:bold">
                <td class="right" colspan="6" >Σύνολα</td>
                <td class="right">[bps.percentPayment;frm=0.000,00]</td>
            </tr>
        </tbody>
        
    </table>
    
    <h3>Έσοδα</h3>
    <table class="table table-bordered" >
        <caption class="text-info">Πληρωμές</caption>
        <thead>
            <tr>
                <th>Ημερομηνία</th>
                <th>Μελέτη</th>
                <th>Ποσό</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>[b3.paymentDate;block=tr;frm=dd/mm/yyyy]</td>
                <td><a href="index.php?option=com_elgergon&Itemid=116&lang=el&view=jobdeal&id=[b3.idJobDeal]&idProjectState=[b3.idProjectState]&idProject=[b3.idProject]&idProposal=[b3.idProposal]&idStep=7" target="_blank" >[b3.proposalTitle]</a></td>
                <td class="right"><a href="index.php?option=com_elgergon&Itemid=116&lang=el&view=payment&id=[b3.id]&idProject=[b3.idProject]&idProjectState=[b3.idProjectState]&idStep=7&idProposal=[b3.idProposal]" target="_blank">[b3.amount;frm=0.000,00]</a></td>
            </tr>
            <tr class="success" style="font-weight:bold">
                <td class="right" colspan="2">Σύνολο Πληρωμών</td>
                <td class="right">[f1.payment;frm=0.000,00]</td>
            </tr>
        </tbody>        
    </table>
    <h3>Αξία Έργου</h3>
    <table class="table table-bordered" >
        <caption class="text-info">Συμφωνηθέντα ποσά</caption>
        
        <thead>
            <tr>
                <th>Μελέτη</th>
                <th>Κωδ. Κεφαλαίου</th>
                <th>ΦΠΑ</th>
                <th>Ι.Κ.Α.</th>
                <th>Καθαρή Αξία</th>
                <th>Σύνολο</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><a href="index.php?option=com_elgergon&Itemid=113&lang=el&view=download&controller=downloadproposal&id=[b4.idProposal]" >[b4.proposalTitle;block=tr]</a></td>
                <td>[b4.kefkod]</td>
                <td class="right" >[b4.costvat;frm=0.000,00]</td>
				<td class="right" >[b4.insuranceCost;frm=0.000,00]</td>
                <td class="right" >[b4.cost;frm=0.000,00]</td>
				<td class="right" >[b4.totCost;frm=0.000,00]</td>
            </tr>
            <tr class="success" style="font-weight:bold">
                <td class="right" colspan="2" >Αξία Έργου</td>
                <td class="right">[f1.jobdealvat;frm=0.000,00]</td>
                <td class="right">[f1.insuranceCost;frm=0.000,00]</td>
                <td class="right">[f1.jobdeal;frm=0.000,00]</td>
                <td class="right">[f1.sumCost;frm=0.000,00]</td>
            </tr>
        </tbody>
        
    </table>
    <h3>Σύνολα</h3>
     <table class="table table-bordered"> 
         <caption class="text-info">Καθαρά κέρδη</caption>
         <tr>
            <th class="right">Καθαρή αξία έργου</th>
            <td class="right">[f1.jobdeal;frm=0.000,00]</td>
        </tr>
        <tr>
            <th class="right" >Υλικά</th>
            <td class="right text-danger" >[f1.material;frm=0.000,00]</td>
        </tr>
        <tr>
            <th class="right">Ημερομίσθια</th>
            <td class="right text-danger" >[f1.total;frm=0.000,00]</td>
        </tr>
         <tr>
            <th class="right">Προμήθεια</th>
            <td class="right" >[f1.commission;frm=0.000,00]</td>
        </tr>
        <tr class="success " style="font-weight: bold">
            <th class="right ">Καθαρό κέρδος</th>
            <td class="right ">[f2.profit; frm=0.000,00]</td>
        </tr>         
    </table>
    <div class="clearfix">&nbsp;</div>
     <table class="table table-bordered"> 
         <caption class="text-info">Υπόλοιπα</caption>
         <tr>
            <th class="right">Καθαρή αξία έργου</th>
            <td class="right">[f1.jobdeal;frm=0.000,00]</td>
        </tr>
         <tr>
            <th class="right">ΦΠΑ</th>
            <td class="right" >[f1.jobdealvat;frm=0.000,00]</td>
        </tr>
        <tr>
            <th class="right">IKA</th>
            <td class="right" >[f1.insuranceCost;frm=0.000,00]</td>
        </tr>
      
        <tr>
            <th class="right">Πληρωμές</th>
            <td class="right text-success" >[f1.payment;frm=0.000,00]</td>
        </tr>
        <tr class="success " style="font-weight: bold" >
            <th class="right">Υπόλοιπο</th>
            <td class="right text-danger">[f2.rest; frm=0.000,00]</td>
        </tr>         
    </table>
    <div class="clearfix">&nbsp;</div>
    
