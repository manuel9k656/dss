<?php
class MachineOeeModel{
    public $id;
    public $machinery_id;
    public $oee;
    public $mix;
    public $adherence;
    public $measurement_time;
    public $date_added;
    public $staff_user_id;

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
                    `oee`,
                    `mix`,
                    `adherence`,
                    `measurement_time`,
                     DATE_FORMAT(`measurement_time`, "%H:%i") AS `time_capture`,
                    `date_added`,
                    `staff_user_id`
                    FROM `dss_machine_oee`
                    WHERE `machinery_id` = ? AND DATE(`date_added`) = CURDATE()
                    ORDER BY `measurement_time` DESC
                    LIMIT 1;';
        $params = [$machinery_id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0]: false ;
    }


    public function save_oee(){
        $query = 'INSERT INTO `dss_machine_oee`(
                                `machinery_id`,
                                `oee`,
                                `mix`,
                                `adherence`,
                                `measurement_time`,
                                `staff_user_id`
                                )VALUES (?,?,?,?,?,?);';
        $params = [
            $this->machinery_id,
            $this->oee,
            $this->mix,
            $this->adherence,
            $this->measurement_time,
            $this->staff_user_id
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }




}