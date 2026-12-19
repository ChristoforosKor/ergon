<?php
/*------------------------------------------------------------------------
# com_elgalocrm - e-logism's project managment
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
    defined('_JEXEC') or die('Restricted access');
    JText::script('COM_ELGERGON_VALIDATE_ONE_PHONE');
    //if not a manager then the idUser must be the user logged itself 
    $user = JFactory::getUser();
    if ( !in_array(12, $user -> getAuthorisedGroups()) ):
        $this -> forms['customer'] -> setFieldAttribute('idUser', 'type', 'hidden');
        $this -> forms['customer'] -> setValue( 'idUser', null, $user -> id ); 
    endif;
?>
 
<fieldset class="c3 three-columns">
       <legend><?php echo JText::_('COM_ELGERGON_CUSTOMER_DATA'); ?></legend>
        <div class="elg-column" >
            <div class="formelm dropdown" >
               <?php  echo $this->forms['customer']->getLabel('idUser') . $this->forms['customer']->getInput('idUser')  ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('firstname') . $this->forms['customer']->getInput('firstname') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('surname') . $this->forms['customer']->getInput('surname') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('fatherName') . $this->forms['customer']->getInput('fatherName') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('idProfession') . $this->forms['customer']->getInput('idProfession') ?>
            </div>     
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('discreteTitle') . $this->forms['customer']->getInput('discreteTitle') ?>
            </div>
          
        </div>
        <div class="elg-column" >
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('idCounty') . $this->forms['customer']->getInput('idCounty') ?>
            </div>
            <div class="formelm" >
                <label for="idMunicipality"><?php echo JText::_('COM_ELGERGON_CUSTOMER_CITY') ?></label>
                <select id="idMunicipality" name="idMunicipality" class="validate[required]" ></select>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('address') . $this->forms['customer']->getInput('address') ?>
            </div>
            
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('zipCode') . $this->forms['customer']->getInput('zipCode') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('telephone') . $this->forms['customer']->getInput('telephone') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('mobile') . $this->forms['customer']->getInput('mobile') ?>
            </div>
             <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('email') . $this->forms['customer']->getInput('email') ?>
            </div>
            
            
        </div>
        <div class="elg-column" >
           
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('idInformationTool') . $this->forms['customer']->getInput('idInformationTool') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('idCommunicationTool') . $this->forms['customer']->getInput('idCommunicationTool') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('IDNo') . $this->forms['customer']->getInput('IDNo') ?>
            </div>  
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('authorityOfID') . $this->forms['customer']->getInput('authorityOfID') ?>
            </div>
             <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('vatNo') . $this->forms['customer']->getInput('vatNo') ?>
            </div>
            <div class="formelm" >
               <?php echo $this->forms['customer']->getLabel('taxOffice') . $this->forms['customer']->getInput('taxOffice') ?>
            </div>
        </div>
</fieldset>
<div class="modal fade" tabindex="-1" role="dialog" id="customer-search">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Πιθανοί υπάρχοντες πελάτες</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
          <table class="table table-bordered table-striped table-condensed">
              <thead>
                  <tr>
                      <th>Ονοματεπώνυμο</th>
                      <th>Διεύθυνση</th>
                      <th></th>
                  </tr>
                  
              </thead>
              <tbody>
                  
              </tbody>
          </table>
      </div>
        <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="newErgon()">Νέα Καταχώριση</button>
                
                <button type="button" class="btn btn-primary" onclick="updateErgonProject()">Αντιστοίχιση</button>
                <button type="button" class="btn btn-warning" onclick="updateErgonProjectCustomer()">Ενημέρωση</button>
               <button type="button" class="btn btn-primary" onclick="showErgonCustomer()">Προβολή</button>
        </div>
    </div>
  </div>
</div>

<div class="modal fade" tabindex="-1" role="dialog" id="customer-preview">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Πελάτης</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
       <input type="hidden" name="idCustomer" id="modal-customer-id" />
      <div class="modal-body">
          
      </div>
        <div class="modal-footer">
                
        </div>
    </div>
  </div>
</div>
        <script type="text/javascript" src="media/com_elgergon/js/customerfields.js" ></script>