<?php
class PartDescriptionsModel{
    public $id;
    public $description;
    public $staff_user_id;
    public $date_updated;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows() {
        $query = 'SELECT * FROM `dss_parts_description`;';
        return ($rs=$this->sql->select($query,array())) ? $rs : false ;
    }

    function get_row($id) {
        $query = 'SELECT * FROM `dss_parts_description` WHERE `id` = ? LIMIT 1;';
        return ($rs=$this->sql->select($query,array($id))) ? $rs[0] : false ;
    }
}