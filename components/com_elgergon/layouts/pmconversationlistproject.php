<?php

 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/models/datautils.php';
 /**
  * Project private messages layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */

?>
<div class="elg">
    <div>
        <h2>Μηνύματα Έργων</h2>
        <div style="width:50%; float:left">
            <div class="col-md-3" ><?php echo $this -> npfilters -> getLabel('send_date_from'), $this -> npfilters -> getInput('send_date_from') ?></div>
            <div class="col-md-3" ><?php echo $this -> npfilters -> getLabel('send_date_to'), $this -> npfilters -> getInput('send_date_to') ?></div>
        </div>
        <div style="width:50%; float:left">
            <?php if ($this -> showSenderFilter() ): ?>
            <div class="col-md-3" ><?php echo $this -> npfilters -> getLabel('sender_id'), $this -> npfilters -> getInput('sender_id') ?></div>
            <?php endif;
            if ( $this -> showRecieverFilter() ): ?>
            <div class="col-md-3" ><?php echo $this -> npfilters -> getLabel('receiver_id'), $this -> npfilters -> getInput('receiver_id') ?></div>
            <?php endif; ?>
            <div class="col-md-3" ><?php echo $this -> npfilters -> getLabel('project_id'), $this -> npfilters -> getInput('project_id') ?></div>
        </div>
        <div class="clearfix"></div>
        <div class="col-md-3" ><?php echo $this -> npfilters -> getLabel('is_read'), $this -> npfilters -> getInput('is_read') ?></div>
        <p>
            <button type="button" class="btn btn-primary" onclick="elgPms.getData()">Αναζήτηση</button>
        </p>
    </div>
    <script type="application/javascript" src="media/com_elgergon/js/bootstrap-table.min.js"></script>
    <script type="application/javascript" src="media/com_elgergon/js/moment.min.js"></script>
    <script type="application/javascript" src="media/com_elgergon/js/select2.min.js"></script>
    <div class="pmdata" >
        <table id="elgPmMessages" class="table table-striped table-bordered table-hover" data-side-pagination="client" data-pagination="true" data-page-size="25">
            <thead>
                <tr>
                    <th data-sortable="true" data-field="send_date" data-formatter="elgPms.frmDateProject" >Ημερομηνία</th>
                    <th data-sortable="true" data-field="project_id" >Έργο</th>
                    <th data-sortable="true" data-field="sender">Αποστολέας</th>
                    <th data-sortable="true" data-field="recipient">Παραλήπτης</th>
                    <th data-sortable="true" data-field="subject" >Θέμα</th>
                </tr>
            </thead>
        </table>
    </div>
    <div class="loader-holder-128" ></div>
    <script type="application/javascript">
        var elgPmDataUrl = '<?php echo $this -> dataURL; ?>';
    </script>
    <script type="application/javascript" src="media/com_elgergon/js/elgpms.js"></script>
</div>
