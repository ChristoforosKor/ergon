<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Photos partial layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis
  * 
  */
 $inp = JFactory::getApplication()->input;
 $idProject = $inp->getInt('idProject', 0);
?>  
    <div class="clear-fix">&nbsp;</div>
   
        <div class="col">
            <span class="elg-label"><?php echo JText::_('COM_ELGERGON_SIGN_CUSTOMER'); ?></span>
            <?php
                if($idProject > 0)
                {
                    if(file_exists(JPATH_SITE . '/images/elgergon/' . $idProject . '_st.jpg'))
                    {
                        echo '<img src="images/elgergon/' . $idProject . '_st.jpg" style="width:400px;height=300;border-style:solid;border-color:black;border-width:1px" >';
                    }
                }
            ?>
                       
        </div>
        <div class="col">
            <span class="elg-label"><?php echo JText::_('COM_ELGERGON_SIGN_TECHNICIAN'); ?></span>
            <?php
                if($idProject > 0)
                {
                    if(file_exists(JPATH_SITE . '/images/elgergon/' . $idProject . '_sc.jpg'))
                    {
                        echo '<img src="images/elgergon/' . $idProject . '_sc.jpg" style="width:400px;height=300;border-style:solid;border-color:black;border-width:1px" >';
                    }
                }
            ?>
           
        </div>
    <div>
        
    </div>
   
    <script type="text/javascript" src="media/com_elgergon/js/canvaspaint.js"></script>
   
 
 
   