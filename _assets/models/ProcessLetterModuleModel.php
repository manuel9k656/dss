<?php
class ProcessLetterModuleModel{
    public $id;
    public $machine_id ;
    public $name;
    public $module_order;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_modules($machine_id) {
        $query = 'SELECT * FROM `dss_process_letter_module` WHERE `machine_id` = ?  ORDER BY `module_order` ASC';
        $params=[$machine_id];
        return $this->sql->select($query,$params);
    }


}