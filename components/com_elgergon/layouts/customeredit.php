<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Customer edit form layout.
  * @package e-logism.ergon.
  * @subpackage site.layouts.
  * @author Christoforos J. Korifidis.
  * 
  */
?>

<div class="elg">
    
    <form method="post" action="<?php echo $this->formsActions['customer'] ?>" id="elgform" novalidate="novalidate">
        <?php  
       
            echo $this->forms['customer']->getInput('id');
            echo $this->forms['customer']->getInput('idCustomer');
            echo JHtml::_('form.token'); 
        ?>
        <div class="form">
             <fieldset class="three-columns">
                <?php require 'customervisiblefields.php' ?>
                <div class="clearfix" >&nbsp</div>
                <?php 
                    $htmlIndex = 0;
                    require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
                ?>     
            </fieldset>
            
        </div>
    </form>
     <div class="right" >
        <?php // require JPATH_COMPONENT_SITE . '/common/html/deleteitembutton.php'?>
    </div>
</div>