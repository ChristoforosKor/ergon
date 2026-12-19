<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined('_JEXEC') or die('Restricted access');
 $this->queryVars['Itemid'] = utils::PROJECTS_MENU_ID;
 $this->queryVars['view']='projects';
 if(isset($this->queryVars['layout'])) unset($this->queryVars['layout']); 

?>
<div class="elg">
    <h2><?php echo JText::_('COM_ELGERGON_PROJECTS');  ?></h2>
   
    <?php include JPATH_COMPONENT_SITE . '/layouts/projectsfilters.php' ?>
    

    <table class="table projects" >
        <thead>
            <tr>
                <td></td>
                <td><?php echo JText::_('COM_ELGERGON_PROJECT_ID') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_CURRENT_DATE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_STEP') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_PROJECT_TYPE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_CUSTOMER') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_CITY') ?></td>
                <!-- td>< ? php echo JText::_('COM_ELGERGON_STATE') ?></td -->
            </tr>
        </thead>
        <tbody>
            <?php 
            
                $comUrl = $this->currentUri->current() . '?option=com_elgergon&Itemid=' . $this->queryVars['Itemid'] ; 
                $cr = 0;
                $data = $this->data;
                $kefkods = $this->state->get('kefkods');
                $today = new  DateTime();
                $today->setTime(0, 0, 0);
                foreach($data as $item): 
                $cr ++;
             ?>
            <tr>
                <td class="right" rowspan="2"><?php echo $cr; ?></td>
                <td class="right">
                    <?php
                      
                    ?>
                    <a href="<?php echo JRoute::_($comUrl . '&view=project&id=' . $item->id . '#projectSteps')?>" ><?php echo CommonUtils::getNumWithZeros($item->id) ?></a>
                    <?php echo (array_key_exists($item->id, $kefkods) ? '<br /><em class="text-info" >(' . str_replace(',', ')<br />(', $kefkods[$item->id]['kefkod']) . ')</em>' : ''); ?>
                    <br />
                    <a  data-toggle="modal" data-target="#histModal"  style="font-size:smaller" href="?option=com_elgergon&Itemid=113&view=history&id=<?php echo $item->id; ?>&format=ajax" ><?php echo JText::_('COM_ELG_ERGON_HISTORY') ?></a>
                   
                </td>
                 <td>
                   <?php 
                    $date1 = new DateTime($item->stateDate);
                    $date1->setTime(0, 0, 0);
                    $interval = $date1->diff($today);
                    $delay =  $interval->days ;
                    
                    //echo '[' , $delay , ']';
                   // $date->now();
                    //var_dump($today->compare($item->stateDate)->getComparisonArray());
                    
                    if($interval->invert == 1)
                    {
                        $delay = $delay * -1;
                        $class = 'text-success';
                    }
                    elseif($delay > 2) 
                    {
                        $class = 'text-error';
                    }
                    else 
                    {
                        $class = 'text-info';
                    }
                     //var_dump($interval);
                   echo CommonUtils::getDateFormated($item->stateDate, 'd /m/Y H:i'), ($item->idProjectStep != 101 && !($item->idProjectStep == 100 && $item->idProjectStepState == 2) && $item->idProjectStepState != 5 ? '<em style="padding:1ex" class="' . $class . '" >(' . $delay . ')</em>' : '') ; 
                    ?>
                      <br />
                      <em class="text-info"><?php echo $item -> name; ?></em>
                </td>
                <td>
                   <?php echo $item->projectStep, '<br /><em class="text-info">', $item->stepState, '</em>' ; ?>
                </td>
               
                 <td>
                   <?php echo $item->projectType, '<br /><em class="text-info" >' , $item->financialProgram, '</em> <em class="text-info">',  $item->financialProgramState, '</em>'; ?>
                </td>
                <td>
                    <?php echo $item->fullname ?> <br />
                    <?php echo $item->telephone, '  ', $item->mobile; ?>
                </td>
                <td>
                   <?php echo $item->municipality ?>
                </td>
                <!-- td>
                   < ? php echo $item->projectState ?>
                </td -->
            </tr>
            <tr>
                <td colspan="6"><?php echo nl2br($item -> stateComments); ?> </td>
            </tr>
            <?php 
                endforeach; 
                unset($item);
            ?>
    </table>
</div>
<div class="modal fade" id="histModal" tabindex="-1" role="dialog" aria-labelledby="basicModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">x</button>
            <h4 class="modal-title" id="myModalLabel"><?php JText::_('COM_ELG_ERGON_HISTORY') ?></h4>
            </div>
            <div class="modal-body" style="text-align: left">
             <p style="text-align:center"><img src="media/com_elgergon/images/486.GIF" /></p>   
            </div>
            <div class="modal-footer">
              
                
        </div>
    </div>
  </div>
</div>

<script type="text/javascript">
    jQuery(function() {
    var loader1 = jQuery('<p style="text-align:center"><img src="media/com_elgergon/images/486.GIF" /></p>');
    jQuery('#histModal').on('hidden', function() {
        jQuery(this).removeData('modal');
         jQuery('#histModal div.modal-body').html(loader1);
    });
})
</script>