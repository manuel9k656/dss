<?php
class DesignActivitiesModel{
    public $id;
    public $date_added;
    public $date_commitment;
    public $date_finish;
    public $project;
    public $estimated_time;
    public $real_time;
    public $priority;
    public $activity;
    public $asigned;
    public $requirementer;
    public $comments;
    public $state;
    public $user_create;
    public $user_finish;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`date_added`,
                    t1.`date_commitment`,
                    t1.`date_finish`,
                    t1.`project`,
                    t1.`estimated_time`,
                    t1.`real_time`,
                    t1.`priority`,
                    t1.`activity`,
                    t1.`asigned`,
                    t1.`requirementer`,
                    t1.`comments`,
                    t1.`state`,
                    CONCAT(CONCAT(UCASE(LEFT(t2.`name`, 1)), LCASE(SUBSTRING(t2.`name`, 2)))," ",  CONCAT(UCASE(LEFT(t2.`last_name`, 1)), LCASE(SUBSTRING(t2.`last_name`, 2)))) AS `responsable`
                    FROM `dss_design_activities` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.asigned =t2.id
                    WHERE t1.`state`IN (0, 2, 3, 4);
                    ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_rows_inactive(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`date_added`,
                    t1.`date_commitment`,
                    t1.`date_finish`,
                    t1.`project`,
                    t1.`estimated_time`,
                    t1.`real_time`,
                    t1.`priority`,
                    t1.`activity`,
                    t1.`asigned`,
                    t1.`requirementer`,
                    t1.`comments`,
                    t1.`state`,
                    CONCAT(CONCAT(UCASE(LEFT(t2.`name`, 1)), LCASE(SUBSTRING(t2.`name`, 2)))," ",  CONCAT(UCASE(LEFT(t2.`last_name`, 1)), LCASE(SUBSTRING(t2.`last_name`, 2)))) AS `responsable`
                    FROM `dss_design_activities` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.asigned =t2.id
                    WHERE t1.`state`= 1
                    ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_row($id){
        $query = 'SELECT
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`
                    FROM `dss_design_activities` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.asigned =t2.id
                    WHERE t1.`id` = ?
        ';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    public function add(){
        $query = 'INSERT INTO
                    `dss_design_activities`(
                        `date_commitment`,
                        `project`,
                        `estimated_time`,
                        `priority`,
                        `activity`,
                        `asigned`,
                        `requirementer`,
                        `comments`,
                        `user_create`
                        )VALUES (?,?,?,?,?,?,?,?,?)';
        $params = [
        $this->date_commitment,
        $this->project,
        $this->estimated_time,
        $this->priority,
        $this->activity,
        $this->asigned,
        $this->requirementer,
        $this->comments,
        $this->user_create
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function update_activity(){
        $query = 'UPDATE
                    `dss_design_activities`
                    SET
                    `date_commitment`= ?,
                    `project`= ?,
                    `estimated_time`= ?,
                    `activity`= ?,
                    `asigned`= ?,
                    `requirementer`= ?,
                    `comments`=?
                    WHERE
                    `id` = ?';
        $params = [
            $this->date_commitment,
            $this->project,
            $this->estimated_time,
            $this->activity,
            $this->asigned,
            $this->requirementer,
            $this->comments,
            $this->id
            ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function update_priority(){
        $query = 'UPDATE
                    `dss_design_activities`
                    SET
                    `priority`= ?
                    WHERE
                    `id` = ?';
        $params = [
            $this->priority,
            $this->id
            ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function status_activity(){
        $query = 'UPDATE
                    `dss_design_activities`
                    SET
                    `state`= ?
                    WHERE
                    `id` = ?';
        $params = [
            $this->state,
            $this->id
            ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function finish_activity(){
        $query = 'UPDATE
                    `dss_design_activities`
                    SET
                    `date_finish`= NOW(),
                    `real_time`= ?,
                    `state`= 1,
                    `user_finish`= ?
                    WHERE
                    `id` = ?';
        $params = [
            $this->real_time,
            $this->user_finish,
            $this->id
            ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

}