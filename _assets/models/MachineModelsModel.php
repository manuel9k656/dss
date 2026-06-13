<?php
class MachineModelsModel{
    public $id;
    public $machinery_id;
    public $number_change;
    public $time;
    public $model;
    public $date_added;
    public $staff_user_id;
    public $active;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_row_machinery($machinery_id){
        $query = 'SELECT
                    `id`,
                    `machinery_id`,
                    `number_change`,
                    `time`,
                    `model`,
                    `date_added`,
                    `staff_user_id`,
                    `active`
                     FROM `dss_machine_models`
                    WHERE `machinery_id` = ? AND `active` = 1 AND DATE(`date_added`) = CURDATE()
                    ORDER BY `number_change` DESC';
        $params = [$machinery_id];
        return ($rs = $this->sql->select($query,$params)) ? $rs: false ;
    }


    public function add_model(){
        $query = 'INSERT INTO `dss_machine_models`(
                                `machinery_id`,
                                `number_change`,
                                `time`,
                                `model`,
                                `staff_user_id`
                                )VALUES (?,?,?,?,?);';
        $params = [
            $this->machinery_id,
            $this->number_change,
            $this->time,
            $this->model,
            $this->staff_user_id,
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }
    function inactive_model($id) {
        $query = 'UPDATE `dss_machine_models` SET `active`= 0 WHERE `id` = ?;';
        return ($this->sql->update($query,array($id))) ? true : false ;
    }





}