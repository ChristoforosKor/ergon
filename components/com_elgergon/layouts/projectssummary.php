<?php
/**
 * e-logism's ergon.
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 /**
  * Project Summary.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */

?>
<script type="text/javascript" src="media/com_elgergon/js/moment.min.js" ></script>
<h2>Περίληψη έργων</h2>
   <div class="filters" >
        <form method="post" action="index.php?option=com_elgergon&view=projectssummary&controller=projectssummary" >
        <div class="com-md-4 form-group">
            <?php echo $this -> formSummary -> getLabel('dateFrom') . $this -> formSummary -> getInput('dateFrom')  ?>
        </div>
        <div class="col-md-4 form-group ">
            <?php echo $this -> formSummary -> getLabel('dateTo') . $this -> formSummary -> getInput('dateTo')  ?>
        </div>
       
            <button class="btn btn-primary no-print"><?php echo JText::_('COM_ELG_FIND'); ?></button>
        </form>
    </div>
<table class="table table-bordered table-striped table-condensed summary-table">
    <thead>
        <tr>
            <th>Τύπος</th>
            <th>Σύνολο</th>
            <th>Επικοινωνία για επίσκεψη</th>
            <th>Επίσκεψη Τεχνικού</th>
            <th>Επίκοινωνία για παρουσίαση</th>
            <th>Παρουσίαση</th>
            <th>Αναμονή Συμφωνίας</th>
            <th>Επιτυχής Συμφωνία</th>
            <th>Μη Επιτυχής Συμφωνία</th>
        </tr>
    </thead>
    <tbody >
        <?php foreach ($this -> summaryData as $item): ?>
        <tr>
            <th><?php echo $item ['projectType']; ?></th>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&isSubmited=1')" ><?php echo $item ['totals']; ?></a></td>/
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectState=1&idProjectStepState=1&isSubmited=1')" ><?php echo $item ['toCom']; ?></a></td>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectState=2&idProjectStepState=1&isSubmited=1')"  ><?php echo $item ['tech']; ?></a></td>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectState=4&idProjectStepState=1&isSubmited=1')"  ><?php echo $item ['comPres']; ?></a></td>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectState=5&idProjectStepState=1&isSubmited=1')"  ><?php echo $item ['comPres']; ?></a></td>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectStep=[7]&idProjectStepState=0&isSubmited=1')" ><?php echo $item ['pendingDeal']; ?></a></td>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectStep=[7]&idProjectStepState=3&isSubmited=1')" ><?php echo $item ['succeded']; ?></a></td>
            <td><a onclick="goTo('index.php?option=com_elgergon&view=projects&Itemid=113&idProjectType=<?php echo $item['idProjectType']; ?>&idProjectStep=[7]&idProjectStepState=5&isSubmited=1')" ><?php echo $item ['failed']; ?></a></td>
        </tr>
        <?php endforeach; unset($item); ?> 
    </tbody>
</table>
<script type="text/javascript">
    function goTo(url) {
        var dateTo = document.getElementById('dateTo').value.replace(/ /g, '');
        var dateFrom = document.getElementById('dateFrom').value.replace(/ /g, '');
        
        if(dateFrom !== '')
            url += '&currentDateFrom=' + moment(dateFrom, 'DD/MM/YYYY').format('YYYY-MM-DD');
        
        if(dateTo !== '')        
            url += '&currentDateTo=' + moment(dateTo, 'DD/MM/YYYY').format('YYYY-MM-DD');
        
        location.href = url;
    }   
    
</script>

