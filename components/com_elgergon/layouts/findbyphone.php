<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 
 /**
  * Project edit form layout.
  * @package e-logism.joomla.ergon.site
  * @subpackage layouts
  * @author Christoforos J. Korifidis.
  * 
  */
//require JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
  if(isset($this->queryVars['layout'])) unset($this->queryVars['layout']); 
  $this->queryVars['controller'] = 'findbyphonesearch';
  $isPhoneSearch =1;
?>
<div class="elg">
    <?php $search2ErgonEdit = 1; ?>
    <?php include JPATH_COMPONENT_SITE . '/layouts/projectsfilters.php'; ?>
</div>
<?php
/**
<div class="elg" style="width:200px;margin:auto">
    
    <form method="post" action="<?php echo $this->commonUrl ?>&controller=findbyphonesearch" >
        <?php 
     echo JHtml::_('form.token'); 
    ?>
        <div class="form">
            <div class="formelm">
                 <?php echo $this->forms['findbyphone']->getLabel('telephone') . $this->forms['findbyphone']->getInput('telephone') ?>
            </div>
        </div>
         <?php
            $htmlIndex = 0;
            require JPATH_COMPONENT_SITE . '/libraries/joomla/html/actionbuttons.php'
         ?>
    </form>
</div>
**/
?>