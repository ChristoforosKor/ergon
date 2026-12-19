<?php
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Customers list html layout.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */
require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
?>
<div class="elg">
    <?php require 'partprojecthead.php'; ?>
   
    <table class="table table-bordered" >
        <thead>
            <tr>
                <td coslpan='2" '><?php echo JText::_('COM_ELGERGON_PROPOSAL_FILE') ?></td>               
            </tr>
        </thead>
        <?php
            $htmlIndex = 0;
               unset($this->buttonsTexts[0]);
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php';
        ?>
        <tbody >
            <?php 
                $data = $this -> files;
                foreach($this -> files as $item): 
             ?>
            <tr>              
                <td>
                    <?php if ( $item -> proposalFile === null ): ?>
                        <a class="btn btn-primary" href="<?php echo $this -> commonUrl . '&idProjectState=' . $this -> idProjectStateState . '&view=filemake&controller=filemake&idFileType=' . $item -> idProposalType . '&' . JSession::getFormToken() .'=1'?>" >Δημιουργία Αρχείου (<?php echo $item -> proposalType; ?>)</a>
                        <?php else: ?>
                            <a target="_blank" href="<?php echo JRoute::_($this -> commonUrl . '&view=download&controller=downloadproposal&id=' . $item -> id); ?>" ><?php echo $item -> proposalTitle; ?></a>
                        <?php endif; ?>
                            <br/>
                </td>
           
                <td>
                    <?php
                        if ( !in_array(17, JFactory::getUser() ->getAuthorisedGroups())  && $item -> proposalFile !== null ): ?>
                    <ul>
                        <li>
                            <a href="<?php echo JRoute::_($this -> commonUrl . '&view=proposaledit&id=' . $item -> id . '&idProject=' . $this -> dataProjectHead -> id  . '&idProjectState=' . $item -> idProjectState)?>&ret=filelist" ><?php echo JText::_('COM_ELG_EDIT') ?></a>
                        </li>
                        <?php /*
                        <li>
                            <a href="<?php echo JRoute::_($this -> commonUrl . '&view=proposaldataedit&id=' . $item -> id . '&idProject=' . $this -> basicData['idProject'] . '&idProjectState=' . $item -> idProjectState)?>" >Επεξεργασία Δεδομένων</a>
                        </li>
                         * *
                         */ ?>
                        <li>
                            <a href="<?php echo $this -> commonUrl . '&view=proposaldelete&controller=controllerdelete&id=' . $item -> id . '&idProject=' . $this -> basicData['idProject'] .'&idProjectState=' . $this -> basicData['idProjectState'] . '&model=proposal&delPrev=proposaldeleteitem&ret=filelist' ?>" > <?php echo JText::_('COM_ELG_DELETE') ;?></a> 
                        </li>
                       
                        
                    </ul>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="clearfix"></div>
     
</div>
<script type="text/javascript">
        var elgIdProject = <?php echo $this -> basicData['idProject']; ?>;
        function createProposal(idProposal) {
            var lnk = '<?php echo $this -> commonUrl . '&id=' . $this -> basicData['id'] . '&view=proposaledit&model=proposaledit&controller=proposalmakefile&idProjectState=' . $this -> basicData['idProjectState'] . '&idProject=' . $this -> basicData['idProject'] .'&idp='; ?>' + idProposal;
            if(document.getElementById('discount')) {
                lnk += '&disc=' + document.getElementById('discount').value.replace(',', '.');
            }
            if(document.getElementById('installments')) {
                lnk += '&installments=' + document.getElementById('installments').value.replace(',', '.');
            }
            location.href = lnk;
        }
        
        function showCost(idProject) {
            jQuery('#prepareProposal').modal('show');
        }
        
        jQuery('#prepareProposal').on('show.bs.modal', function (e) {
            elgDiscountsBusy();
            var xhr = new XMLHttpRequest();
            xhr.open('GET',  'index.php?option=com_elgergon&Itemid=113&lang=el&view=proposaldiscountedit&idProject=' + elgIdProject + '&format=json', true);
            xhr.responseType = 'json';
            xhr.send(null);    
            xhr.onreadystatechange = function(){
                if(xhr.readyState === 4){
                    if(xhr.status === 200){
                        var data = xhr.response.data.discounts;
                        document.getElementById('materials').innerHTML = getElgRows(data[0]);
                        elgInitSum();
                        setEarn(data[1]);
                        calcTotals();
                        document.getElementById('materialLoader').style.display = 'none';
                        document.getElementById('materialTable').style.display = 'table'; 
                    }
                }
            };
        });
        
        function elgDiscountsBusy() {
            document.getElementById('materialTable').style.display = 'none';
            document.getElementById('materialLoader').style.display = 'block';
        }
        function getElgRows(data) {
            var html = '';
            
            for(var i = data.length - 1; i >=0; i --) {
                html += getElgRow( data[i] );
            }           
            return html;
        }
         
        function setEarn(data) {
            var oldConsume = 0, totalOldConsume = 0, newConsume = 0, totalNewConsume = 0, oldCost = 0, newCost = 0, yearOldCost =0, yearNewCost = 0, yearEarn = 0;
            for(var i = data.length - 1; i >=0; i --) {
                oldConsume = parseFloat(data[i].hoursQuantity) * parseFloat(data[i].oldWatt) / 1000; 
                totalOldConsume += oldConsume;
                newConsume = parseFloat(data[i].hoursQuantity * data[i].newWatt) / 1000;
                totalNewConsume += newConsume;
                oldCost = oldConsume * parseFloat(data[i].wattCost);
                newCost = newConsume * parseFloat(data[i].wattCost);
                yearOldCost += oldCost;
                yearNewCost += newCost;
            }
            yearEarn = yearOldCost - yearNewCost;
            document.getElementById('savings').textContent= (yearEarn / 12).toFixed(2);
        }
        
        
        function getElgRow(item) {
            var priceSell = item.unitPrice * item.quantity;
            var priceBuy = item.unitPriceBuy * item.quantity;
            var earn = priceSell - priceBuy;
            return '<tr><td>' + item.code + '</td>'
                    + '<td>' + item.material + '</td>'
                    + '<td>' + item.quantity + '</td>'                   
                    + '<td>' + item.unitPriceBuy  + '</td>'               
                    + '<td>' + priceBuy.toFixed(2) + '</td>'
                    + '<td>' + item.unitPrice  + '</td>' 
                    + '<td><strong>' + item.unitPrice  + '</strong><input type="hidden" name="discountPrice[' + item.id + ']" value="' +  item. unitPrice + '" /></td>' 
                    + '<td class="initSum" ><strong >' + (priceSell).toFixed(2) + '</strong></td>'
                    + '<td  class="sum" ><strong >' + (priceSell).toFixed(2) + '</strong><input type="hidden" value="' + (priceSell).toFixed(2) + '" name="finalPrice[' + item.id + ']" /></td>'
                    + '<td>' + earn.toFixed(2) + '</td>'
                    + '<td><input type="text" name="itemDiscount[' + item.id + ']" onblur="elgCalcDiscount(this)" /></td></tr>';              
        }
        
        function elgCalcDiscount(trg)
        {
            if (isNaN(trg.value)) {
                return '';
            }
            else {
                var td = trg.parentNode;
                var initVal = td.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.textContent;
                var quantity = td.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.textContent;
                var discountUnitPrice = (initVal * (1 - (trg.value / 100))).toFixed(2);
                var sumPrice =  (discountUnitPrice * quantity).toFixed(2);
                td.previousSibling.previousSibling.previousSibling.previousSibling.children[0].textContent = discountUnitPrice;
                td.previousSibling.previousSibling.previousSibling.previousSibling.children[1].value = discountUnitPrice;
                td.previousSibling.previousSibling.children[0].textContent = sumPrice;
                td.previousSibling.previousSibling.children[1].value = sumPrice;     
                td.previousSibling.textContent = (sumPrice - td.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.previousSibling.textContent).toFixed(2); 
            }
            calcTotals();
        }
        
        function calcTotals() {
            var sums = elgCalcSums();
            var sumDisc = getSumWithDiscount(sums[0]);
            document.getElementById('materialsSums').textContent = sums[0].toFixed(2);
            document.getElementById('materialsBuySums').textContent = sums[1].toFixed(2);
            document.getElementById('materialsEarnSums').textContent = (sums[0] - sums[1]).toFixed(2);
            
            document.getElementById('materialsSumsDisc').textContent = sumDisc.toFixed(2);
            //document.getElementById('materialsBuySumsDisc').textContent = sums[1].toFixed(2);
            document.getElementById('materialsEarnSumsDisc').textContent = (sumDisc - sums[1]).toFixed(2);
        }
        
        
        function elgCalcSums()
        {
            var l = document.querySelectorAll('#materials tr td.sum');
            var sum = 0, searn =0, scost =0;
            for(var i = l.length - 1 ; i >= 0; i -- )
            {
                sum += parseFloat(l[i].children[1].value);
                scost += parseFloat(l[i].previousSibling.previousSibling.previousSibling.previousSibling.textContent);
                searn += parseFloat(l[i].nextSibling.textContent);
               
            }
            return [sum, scost, searn];
        }
        
        function elgInitSum() {
            var sinit = 0;
            var l = document.querySelectorAll('#materials tr td.initSum');
            for(var i = l.length -1; i >= 0; i --) {
                sinit += parseFloat(l[i].textContent);
            }
            document.getElementById('materialsInitSums').textContent = sinit.toFixed(2);
        }
        
        function getSumWithDiscount(sum) {
            var disc = document.getElementById('discount').value.replace(/ /g, '');
            if (isNaN(disc) ||  disc === '') 
                return parseFloat(sum);
            else 
                return parseFloat(sum * (1 - (disc /100)));
            
        }
               
        function calcFromInstallment() {
            var installment = '';
            var no = getNumValue(document.getElementById('installments').value); 
            
            if (no === 0)
                installment =  0;
            else
                installment =  ( document.getElementById('materialsInitSums').textContent/ no).toFixed(2);
            
            document.getElementById('materialInstallment').textContent = installment;
            var monthSave = document.getElementById('savings').textContent;
            var buySum = document.getElementById('materialsBuySums').textContent;
            document.getElementById('earnPerMonth').value = ((1 - ( installment / monthSave)) * 100).toFixed(2);
            document.getElementById('paymentsForZero').value = (buySum / installment).toFixed(2);
        }
        
        function calcFromEarnPerMonth() {
            var earnPerMonth = getNumValue(document.getElementById('earnPerMonth').value); 
            var monthSave = document.getElementById('savings').textContent;
            var monthPay = monthSave * ( 1 - ( earnPerMonth /100));
            var sum = document.getElementById('materialsInitSums').textContent;
            var buySum = document.getElementById('materialsBuySums').textContent; 
            document.getElementById('materialInstallment').textContent = monthPay.toFixed(2);
            document.getElementById('installments').value = ( sum / monthPay).toFixed(2);
            document.getElementById('paymentsForZero').value = (buySum / monthPay).toFixed(2); 
        }
        
        function calcFromPaymentZero() {
            var paymentsForZero = getNumValue( document.getElementById('paymentsForZero').value ); 
            var sum = document.getElementById('materialsBuySums').textContent;
            var installment = sum / paymentsForZero;
            var installments = sum / installment;
            var savings = document.getElementById('savings').textContent;
            var earnPerMonth =  (1 - (installment / savings) ) * 100;
            document.getElementById('materialInstallment').textContent = installment.toFixed(2);
            document.getElementById('installments').value = installments.toFixed(2);
            document.getElementById('earnPerMonth').value = earnPerMonth.toFixed(2); 
        }
        
        
        
        
        function getNumValue(val) {
            return (isNaN(val) || val.replace(/ /g, '') === '' ? 0 : parseFloat(val));
        }
        
        document.getElementById('preparedProposalSubmit').addEventListener('submit', function(){elgDiscountsBusy();});
    </script>