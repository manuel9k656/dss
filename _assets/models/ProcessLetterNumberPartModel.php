<?php
class ProcessLetterNumberPartModel{
    public $id;
    public $letter_id ;
    public $number_part_id;
    public $indicator_id;
    public $value;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function update_letter_number_part(){
        $query = 'UPDATE
                    `dss_process_letter_number_part`
                    SET
                    `value`=?
                    WHERE `number_part_id` = ? and `indicator_id` = ?';
        $params = [
            $this->value,
            $this->number_part_id,
            $this->indicator_id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function insert_process_letter() {
        $query = 'INSERT INTO
                    `dss_process_letter_number_part`(
                        `letter_id`,
                        `number_part_id`,
                        `indicator_id`,
                        `value`
                        ) VALUES (?,?,?,?)';
        $params=[
            $this->letter_id ,
            $this->number_part_id,
            $this->indicator_id,
            $this->value
        ];
        return $this->sql->insert($query,$params);
    }

    function get_parts() {
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`indicator_id`,
                    t1.`value`,
                    t1.`date_added`,
                    t2.`number_part`,
                    t3.`name` `customer`
                    FROM `dss_process_letter_number_part` t1
                    LEFT JOIN dos.`dlc_parts` t2 ON t1.number_part_id = t2.`number_part_id`
                    LEFT JOIN dos.`dlc_clients` t3 ON t2.`client_id` = t3.`client_id`
                    GROUP BY t1.number_part_id';
        return $this->sql->select($query,array());
    }

    function get_machinery_np($id) {
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`indicator_id`,
                    t1.`value`,
                    t2.`name` as `name_indicator`,
                    t2.indicator_order,
                    t2.img,
                    t2.module_id,
                    t3.name as `name_module`,
                    t3.module_order,
                    t3.machine_id,
                    t4.machinery_description,
                    t4.nom,
                    IFNULL(t5.comment,"") AS  `comment`
                    FROM `dss_process_letter_number_part` t1
                    LEFT JOIN `dss_process_letter_indicator` t2 ON t1.indicator_id = t2.id
                    LEFT JOIN `dss_process_letter_module` t3 ON t2.module_id = t3.id
                    LEFT JOIN `dss_machinery` t4 ON t3.machine_id = t4.id
                    LEFT JOIN `dss_process_letter` t5 ON t1.letter_id = t5.id
                    WHERE t1.number_part_id = ?
                    GROUP by t3.machine_id;';
        $params=[$id];
        return $this->sql->select($query,$params);
    }

    function get_modules_np($machine_id,$number_part_id) {
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`indicator_id`,
                    t1.`value`,
                    t2.`name` as `name_indicator`,
                    t2.indicator_order,
                    t2.img,
                    t2.module_id,
                    t3.name as `name_module`,
                    t3.module_order,
                    t3.machine_id,
                    t4.machinery_description
                    FROM `dss_process_letter_number_part` t1
                    LEFT JOIN `dss_process_letter_indicator` t2 ON t1.indicator_id = t2.id
                    LEFT JOIN `dss_process_letter_module` t3 ON t2.module_id = t3.id
                    LEFT JOIN `dss_machinery` t4 ON t3.machine_id = t4.id
                    WHERE t1.number_part_id = ? and t3.machine_id = ?
                    GROUP by t2.module_id ORDER by t3.module_order ASC
                    ';
        $params=[
            $number_part_id,
            $machine_id
        ];
        return $this->sql->select($query,$params);
    }
    function get_indicator_np($number_part_id,$machine_id,$module_id) {
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`indicator_id`,
                    t1.`value`,
                    CONCAT(UCASE(LEFT(t2.`name`, 1)), LCASE(SUBSTRING(t2.`name`, 2))) AS `name_indicator`,
                    t2.indicator_order,
                    t2.img,
                    t2.module_id,
                    t3.name as `name_module`,
                    t3.module_order,
                    t3.machine_id,
                    t4.machinery_description
                    FROM `dss_process_letter_number_part` t1
                    LEFT JOIN `dss_process_letter_indicator` t2 ON t1.indicator_id = t2.id
                    LEFT JOIN `dss_process_letter_module` t3 ON t2.module_id = t3.id
                    LEFT JOIN `dss_machinery` t4 ON t3.machine_id = t4.id
                    WHERE t1.number_part_id = ? and t3.machine_id = ? and t2.module_id = ?;
                    ';
        $params=[
            $number_part_id,
            $machine_id,
            $module_id
        ];
        return $this->sql->select($query,$params);
    }

    function exis_np($number_part_id,$machine_id) {
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`indicator_id`,
                    t1.`value`,
                    CONCAT(UCASE(LEFT(t2.`name`, 1)), LCASE(SUBSTRING(t2.`name`, 2))) AS `name_indicator`,
                    t2.indicator_order,
                    t2.img,
                    t2.module_id,
                    t3.name as `name_module`,
                    t3.module_order,
                    t3.machine_id,
                    t4.machinery_description
                    FROM `dss_process_letter_number_part` t1
                    LEFT JOIN `dss_process_letter_indicator` t2 ON t1.indicator_id = t2.id
                    LEFT JOIN `dss_process_letter_module` t3 ON t2.module_id = t3.id
                    LEFT JOIN `dss_machinery` t4 ON t3.machine_id = t4.id
                    WHERE t1.number_part_id = ? and t3.machine_id = ? ;
                    ';
        $params=[
            $number_part_id,
            $machine_id
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    


}