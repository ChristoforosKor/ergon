<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer layout.
  * @package e-logism.joomla;
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
?>
<div class="elg">
    <table class="info" >
        <?php 
            $htmlIndex = 0;
       //     require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
        
        <tbody class="no-zebra" >
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ID') ?></p>
                    <p><?php echo CommonUtils::getNumWithZeros($this->set1->id) ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_FULLNAME') ?></p>
                    <p><?php echo $this->set1->surname . ' ' .  $this->set1->firstname  ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMER_CREATED_BY') ?></p>
                    <p><?php echo $this->set1->registarName ?></p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_PROFESSION') ?></p>
                    <p><?php echo $this->set1->profession ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_COMMUNICATION_TOOL') ?></p>
                    <p><?php echo $this->set1->communicationTool ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_INFORMATION_TOOL') ?></p>
                    <p><?php echo $this->set1->informationTool ?></p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMER_COUNTY') ?></p>
                    <p><?php echo $this->set1->county ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMER_CITY') ?></p>
                    <p><?php echo $this->set1->municipality ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_CUSTOMER_ADDRESS') ?></p>
                    <p><?php echo $this->set1->address ?></p>
                </td>
            </tr>
            <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_TELEPHONE') ?></p>
                    <p><?php echo $this->set1->telephone ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_MOBILE') ?></p>
                    <p><?php echo $this->set1->mobile ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_EMAIL') ?></p>
                    <p><?php echo $this->set1->email ?></p>
                </td>
            </tr>
             <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_IDNO') ?></p>
                    <p><?php echo $this->set1->IDNo ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_TAX_NO') ?></p>
                    <p><?php echo $this->set1->vatNo ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_TAX_OFFICE') ?></p>
                    <p><?php echo $this->set1->taxOffice ?></p>
                </td>
            </tr>
             <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_AUTHORITY_OF_ID') ?></p>
                    <p><?php echo $this->set1->authorityOfID ?></p>
                </td>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_DISCRETE_TITLE') ?></p>
                    <p><?php echo $this->set1->discreteTitle ?></p>
                </td>
                <td> 
                    <p class="elg-label" ><?php echo JText::_('COM_ELGERGON_ZIP_CODE_AR') ?></p>
                    <p><?php echo $this->set1->zipCode ?></p>
                </td>
            </tr>
             <tr>
                <td>
                    <p class="elg-label" ><?php echo JText::_('COM_ELG_ERGON_FATHER_NAME') ?></p>
                    <p><?php echo $this -> set1 -> fatherName ?></p>
                </td>
                <td></td>
                <td></td>
            </tr>
        </tbody>
   </table>
    <?php 
   
    if( in_array(12, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(13, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) || in_array(14, JFactory::getApplication()->getUserState("com_elgergon.user_groups"))  || in_array(17, JFactory::getApplication()->getUserState("com_elgergon.user_groups")) ):  // supervisor ?>
    <h3><?php echo JText::_('COM_ELGERGON_REGISTERED_PROJECTS') ?></h3>
    
    <table class="list" >
        <thead>
            <tr>
                <td><?php echo JText::_('COM_ELGERGON_PROJECT_TYPE') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_COUNTY') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_CITY') ?></td>
                 <td><?php echo JText::_('COM_ELGERGON_ADDRESS') ?></td>
                <td><?php echo JText::_('COM_ELGERGON_ACTION') ?></td>
            </tr>
        </thead>
        <?php 
            $htmlIndex = 1;
           // require JPATH_COMPONENT_SITE . '/libraries/joomla/html/tfooteractionbuttons.php'
        ?>     
        <tbody>
            <?php 
            if(count($this->set2) > 0) :
                foreach($this->set2 as $item):
                    echo    '<tr>
                                <td> ' . $item->id . ' ' . $item->projectType . '</td><td>' . $item->county . '</td><td>' . $item->municipality . '</td><td>' . $item->projectAddress . '</td>
                                <td>
                                    <a href="' . JRoute::_($this->commonUrl . '&view=project&id=' . $item->id. '&Itemid=113') . '">' . JText::_('COM_ELG_SHOW_PROJECT') . '</a>                                    
                                </td>
                            </tr>';
                endforeach;
                unset($item);
            else:
                echo '<tr><td colspan="5">' . JText::_('COM_ELG_NO_RECORDS') . '</td></tr>';
            endif; 
            ?>
    </table>
   
   
    <?php endif; ?>
</div>
