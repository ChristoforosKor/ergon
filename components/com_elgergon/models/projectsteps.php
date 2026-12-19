<?php
/*------------------------------------------------------------------------
# com_elgergon: e-logism's project managment.
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2013 e-logism. All Rights Reserved.
# @license - GNU/GPLv3 http://www.gnu.org/licenses/gpl-3.0.html
# Websites: http://www.e-logism.gr
----------------------------------**/
defined( '_JEXEC' ) or die( 'Restricted access' );
require 'datautils.php';
class ElgergonModelProjectSteps extends JModelDatabase{
    public function getState() {
        $state = parent::getState();
        $db = $this->getDb();
        $query = $db->getQuery(true);
        $db->setQuery($query);
        $query->select('id, projectStep')->from('#__elg_ergon_projectsteps');
        $state->set('data', $db->loadObjectList());
        return $state;
    }
}
     
     
?>