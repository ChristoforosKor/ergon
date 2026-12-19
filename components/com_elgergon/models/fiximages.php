<?php
/**
 * @copyright (c) 2013, e-logism.
 * @license http://www.gnu.org/licenses/gpl.txt GPL version 3.
 * 
 */
 defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
 
 /**
  * Phone call edit item html view.
  * @package e-logism.ergon.site
  * @subpackage models
  * @author Christoforos J. Korifidis.
  * 
  */
 
        
class ElgergonModelFixImages extends JModelDatabase
{ 
    function setState(JRegistry $state) {
        $idProject = $state -> get('sendedData')['idProject'];
        if ($idProject > 0 ):
            $photos = $this ->getDb() -> setQuery("select p.id FROM `haedf_elg_ergon_projectstates_photos` p inner join haedf_elg_ergon_projects_projectsstates ps on p.idProjectState = ps.id and ps.idProject = $idProject") -> loadRowList();
            foreach ($photos as $item):
                try {
                    unlink(JPATH_COMPONENT_SITE . '/images/elgergon/' . $item['id'] . '_thumb.jpg' );
                    unlink(JPATH_COMPONENT_SITE . '/images/elgergon/' . $item['id'] . '_med.jpg' );
                    unlink(JPATH_COMPONENT_SITE . '/images/elgergon/' . $item['id'] . '_large.jpg' );
                } catch (Exception $ex) {
                    JLog::add($ex -> getMessage(), JLog::WARNING);
                }
            endforeach;
            unset($item);
        endif;
    }
}
