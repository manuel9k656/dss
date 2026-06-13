<?php
class ProcessLetterIndicatorModel{
    public $id;
    public $module_id;
    public $name;
    public $img;
    public $date_added;
    public $indicator_order;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_indicator($id) {
        $query = 'SELECT
                    `id`,
                    `module_id`,
                    CONCAT(UCASE(LEFT(`name`, 1)), LCASE(SUBSTRING(`name`, 2))) AS `name`,
                    `img`,
                    `date_added`,
                    `indicator_order`
                    FROM `dss_process_letter_indicator`
                    WHERE `module_id` = ?';
        $params=[$id];
        return $this->sql->select($query,$params);
    }
    function get_indicator_np($id) {
        $query = 'SELECT
                    `id`,
                    `module_id`,
                    CONCAT(UCASE(LEFT(`name`, 1)), LCASE(SUBSTRING(`name`, 2))) AS `name`,
                    `img`,
                    `date_added`,
                    `indicator_order`
                    FROM `dss_process_letter_indicator`
                    WHERE `module_id` = ?';
        $params=[$id];
        return $this->sql->select($query,$params);
    }

    


}