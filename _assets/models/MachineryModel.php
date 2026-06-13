<?php
class MachineryModel{
    public $id;
    public $id_local;
    public $machinery_description;
    public $brand;
    public $type;
    public $model;
    public $serial_number;
    public $energy_consumption;
    public $air_consumption;
    public $electrical_substation;
    public $dimmension_width;
    public $dimmension_long;
    public $dimmension_height;
    public $weight;
    public $commissioning_date;
    public $active;
    public $date_updated;
    public $date_added;
    public $sql;
    public $voltage;
    public $stream;
    public $lubricant;
    public $power;
    public $torque;
    public $comments;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                 * FROM `dss_machinery`
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_rows_process(){
        $query = 'SELECT t1.id, t1.machinery_description, t2.machine_id FROM `dss_machinery` t1 RIGHT JOIN `dss_process_letter_module` t2 ON t1.`id` = t2.`machine_id` GROUP by t1.id;';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT
                 * FROM `dss_machinery`
                 WHERE `id` = ? LIMIT 1;
        ';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    public function add(){
        $query = 'INSERT INTO `dss_machinery`(`machinery_description`,`brand`, `type`, `model`, `serial_number`, `voltage`, `stream`, `air_consumption`, `lubricant`, `power`, `torque`, `comments`, `commissioning_date`,`date_added`) 
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,NOW());';
        $params = [
            $this->machinery_description,
            $this->brand,
            $this->type,
            $this->model,
            $this->serial_number,
            $this->voltage,
            $this->stream,
            $this->air_consumption,
            $this->lubricant,
            $this->power,
            $this->torque,
            $this->comments,
            $this->commissioning_date
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }

    public function update_machinery(){
        $query = 'UPDATE
                    `dss_machinery`
                    SET
                    `id_local`=?,
                    `machinery_description`=?,
                    `brand`=?,
                    `type`=?,
                    `model`=?,
                    `serial_number`=?,
                    `voltage`=?,
                    `stream`=?,
                    `air_consumption`=?,
                    `lubricant`=?,
                    `power`=?,
                    `torque`=?,
                    `comments`=?,
                    `commissioning_date`=?,
                    `date_updated`= NOW()
                    WHERE `id` =?;
                    ';
        $params = [
            $this->id_local,
            $this->machinery_description,
            $this->brand,
            $this->type,
            $this->model,
            $this->serial_number,
            $this->voltage,
            $this->stream,
            $this->air_consumption,
            $this->lubricant,
            $this->power,
            $this->torque,
            $this->comments,
            $this->commissioning_date,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function exist_maquinery($id){
        $query='SELECT * FROM `dss_maintenance` WHERE `machinery_id` = ? AND `status` != 4';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }


    public function status_maquinery($id){
        $query = 'UPDATE
                    `dss_machinery`
                    SET
                    `status`=2
                    WHERE `id` =?;
                    ';
        $params = [
            $id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function status_pass($id){
        $query = 'UPDATE
                    `dss_machinery`
                    SET
                    `status`=1
                    WHERE `id` =?;
                    ';
        $params = [
           $id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }


    function id_local_get_rows($id_local){
        $query = 'SELECT * FROM `dss_machinery` WHERE `id_local` = ?
        ';
        $params = [$id_local];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }


}