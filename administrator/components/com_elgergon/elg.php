<?php
/*------------------------------------------------------------------------
# e-logism parent JTable
# ------------------------------------------------------------------------
# author    e-logism
# copyright Copyright (C) 2015 e-logism.gr. All Rights Reserved.
# @license - GNU/GPLv3 http://www.e-logism.gr/licence.txt
# Websites: http://www.e-logism.gr
----------------------------------**/
defined( '_JEXEC' ) or die( 'Restricted access' );

class JTableELG extends JTable 
{
     
    function __construct($tbName, $id, $db)
    {
        parent::__construct( $tbName, $id, $db);
    }
     
    public function insertWithPrimaryKey()
    {
        return $this->_db->insertObject($this->_tbl, $this, $this->_tbl_keys[0]);
    }
}