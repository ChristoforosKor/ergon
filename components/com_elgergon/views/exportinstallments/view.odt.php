<?php
/**
 * e-logism's ergon
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
 require_once JPATH_COMPONENT_SITE . '/libraries/joomla/views/itemview.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_class.php';
 require_once JPATH_COMPONENT_SITE . '/libraries/tbs/tbs_plugin_opentbs.php';
 /**
  * Exort installment call html view.
  * @package e-logism.ergon.
  * @subpackage site.views.
  * @author Christoforos J. Korifidis.
  * 
  */  

class elgergonViewExportInstallments extends ItemView
{
    public function render () 
    {
        $tbs = new clsTinyButStrong;
        $tbs -> Plugin(TBS_INSTALL, OPENTBS_PLUGIN);
        $tbs -> LoadTemplate(JPATH_SITE .'/media/com_elgergon/proposalstemplates/grammatia.odt', OPENTBS_ALREADY_UTF8);
        $tbs -> MergeBlock('inst', $this -> state -> get('data')['tmplData'] );
        //$tbs -> Plugin(OPENTBS_DEBUG_XML_SHOW);
        $tbs -> Show( OPENTBS_DOWNLOAD, 'test.odt');
    }
}