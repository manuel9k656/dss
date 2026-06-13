<?php
class NewPartActivitiesModel{
    public $id;
    public $new_part_id;
    public $secuence;
    public $description;
    public $comment;
    public $department_asignament;
    public $asignament_users;
    public $status;
    public $data_start;
    public $user_pass;
    public $date_pass;
    public $date_added;
    public $master_desing;
    public $sql;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
   
    public function get_rows_part($id){
        $query = 'SELECT 
                    t1.*,
                    CONCAT(t2.`name`,\' \',t2.`last_name`) AS `asignament_user`,
                    CONCAT(t3.`name`,\' \',t3.`last_name`) AS `user_pass_name`,
                    t4.`department_name`,
                    t5.`id` AS `new_part_id`,
                    t5.`client`,
                    t5.`np_dos`
                    FROM `dss_new_part_activities`t1
                    LEFT JOIN `dss_staff_users`t2 ON t1.`asignament_users`=t2.`id`
                    LEFT JOIN `dss_staff_users`t3 ON t1.`user_pass`=t3.`id`
                    LEFT JOIN `dss_departments`t4 ON t1.`department_asignament`=t4.`id`
                    LEFT JOIN `dss_new_part`t5 ON t1.`new_part_id`=t5.`id`
                    WHERE t1.`status` IN (0,1,2) AND t1.`new_part_id` = ?
                    order by t1.`secuence';
        $params=[
            $id
        ];
        return $this->sql->select($query,$params);
    }
    public function get_rows_tasks($department,$status,$active){
        $query = 'SELECT 
                    t1.*,
                    CONCAT(t2.`name`,\' \',t2.`last_name`) AS `asignament_user`,
                    CONCAT(t3.`name`,\' \',t3.`last_name`) AS `user_pass_name`,
                    t4.`department_name`,
                    t5.`id` AS `new_part_id`,
                    t5.`np_dos`,
                    t5.`number_part`,
                    t5.`master`
                    FROM `dss_new_part_activities`t1
                    LEFT JOIN `dss_staff_users`t2 ON t1.`asignament_users`=t2.`id`
                    LEFT JOIN `dss_staff_users`t3 ON t1.`user_pass`=t3.`id`
                    LEFT JOIN `dss_departments`t4 ON t1.`department_asignament`=t4.`id`
                    LEFT JOIN `dss_new_part`t5 ON t1.`new_part_id`=t5.`id`
                    WHERE  t1.`department_asignament` IN ('.$department.' ) AND '.$status.' AND'.$active.' ';
        return ($rs=$this->sql->select($query))? $rs:null;
    }

    public function get_row($id){
        $query = 'SELECT
                        t1.*,
                        CONCAT(t2.`name`,\' \',t2.`last_name`) AS `asignament_user`,
                        CONCAT(t3.`name`,\' \',t3.`last_name`) AS `user_pass_name`,
                        t4.`department_name`
                        FROM `dss_new_part_activities`t1
                        LEFT JOIN `dss_staff_users`t2 ON t1.`asignament_users`=t2.`id`
                        LEFT JOIN `dss_staff_users`t3 ON t1.`user_pass`=t3.`id`
                        LEFT JOIN `dss_departments`t4 ON t1.`department_asignament`=t4.`id`
                        WHERE t1.`id` = ?';
        $params=[
            $id
        ];
        return ($rs=$this->sql->select($query,$params))? $rs[0]:null;
    }

    function add() {
        $query =   'INSERT INTO `dss_new_part_activities`(
                         `new_part_id`,
                         `secuence`,
                         `description`,
                         `department_asignament`,
                         `asignament_users`,
                         `data_start`
                         ) VALUES (?,?,?,?,?,?)';
        $params = [
            $this->new_part_id,
            $this->secuence,
            $this->description,
            $this->department_asignament,
            $this->asignament_users,
            $this->data_start
        ];

        return $this->sql->insert($query,$params);
    }

    function delete_all($id){
        $query='DELETE FROM `dss_new_part_activities` WHERE `new_part_id` = ? AND `status` IN (1,0) ';
        $params =[
            $id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }
    function delete_task($id){
        $query='DELETE FROM `dss_new_part_activities` WHERE `id` = ?';
        $params =[
            $id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }

   function finish_task(){
        $query='UPDATE
                `dss_new_part_activities` SET
                `comment`=?,
                `status`=1,
                `user_pass`=?,
                `date_pass`=NOW()
                WHERE `id`= ?';
        $params=[
            $this->comment,
            $this->user_pass,
            $this->id,
        ];
        return($this->sql->update($query,$params)) ? true : false ;
   }

   function update_task($task_id, $task) {

    $query = 'UPDATE `dss_new_part_activities` SET
                `description` = ?,
                `department_asignament` = ?,
                `asignament_users` = ?,
                `secuence` = ?
              WHERE `id` = ?';

    $params = [
        $task['description'],
        $task['department'],
        $task['user'],
        $task['secuence'],
        $task_id
    ];

    return ($this->sql->update($query, $params)) ? true : false;
}

   function cancel_task(){
        $query='UPDATE
                `dss_new_part_activities` SET
                `comment`=?,
                `status`=2
                WHERE `id`= ?';
        $params=[
            $this->comment,
            $this->id,
        ];
        return($this->sql->update($query,$params)) ? true : false ;
    }

    function comment_task(){
        $query='UPDATE
                `dss_new_part_activities` SET
                `comment`=?
                WHERE `id`= ?';
        $params=[
            $this->comment,
            $this->id,
        ];
        return($this->sql->update($query,$params)) ? true : false ;
    }
   function start_new($id){
        $query='UPDATE
                `dss_new_part_activities` SET
                `data_start`= NOW()
                WHERE `id`=?';
        $params=[
            $id
        ];
        return($this->sql->update($query,$params)) ? true : false ;
    }

    public function upload_master($id){
        $query = 'UPDATE `dss_new_part_activities` SET `master_desing` =1 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }


    public function get_date_last($id){
        $query = 'SELECT `date_pass` as `date_last`  FROM `dss_new_part_activities` Where `new_part_id` =?  ORDER BY `date_last` DESC LIMIT 1;';
        $params=[
            $id
        ];
        return ($rs= $this->sql->select($query,$params))?$rs[0]:false;
    }


    public function next_activity($secuence,$new_part_id){
        $query = 'SELECT
                    t1.*,
                    CONCAT(t2.`name`,\' \',t2.`last_name`) AS `asignament_user`,
                    CONCAT(t3.`name`,\' \',t3.`last_name`) AS `user_pass_name`,
                    t4.`department_name`,
                    t5.`id` AS `new_part_id`,
                    t5.`client`,
                    t5.`np_dos`
                    FROM `dss_new_part_activities`t1
                    LEFT JOIN `dss_staff_users`t2 ON t1.`asignament_users`=t2.`id`
                    LEFT JOIN `dss_staff_users`t3 ON t1.`user_pass`=t3.`id`
                    LEFT JOIN `dss_departments`t4 ON t1.`department_asignament`=t4.`id`
                    LEFT JOIN `dss_new_part`t5 ON t1.`new_part_id`=t5.`id`
                    WHERE t1.`status` IN (0,1,2) AND t1.`secuence`=? AND t1.`new_part_id` = ?';
        $params=[
            $secuence,
            $new_part_id
        ];
        return ($rs=$this->sql->select($query,$params))? $rs[0]:null;
    }


    public function open_in_sistem($new_part_id){
        $query = 'SELECT
                    t1.*,
                    CONCAT(t2.`name`,\' \',t2.`last_name`) AS `asignament_user`,
                    CONCAT(t3.`name`,\' \',t3.`last_name`) AS `user_pass_name`,
                    t4.`department_name`,
                    t5.`id` AS `new_part_id`,
                    t5.`client`,
                    t5.`np_dos`
                    FROM `dss_new_part_activities`t1
                    LEFT JOIN `dss_staff_users`t2 ON t1.`asignament_users`=t2.`id`
                    LEFT JOIN `dss_staff_users`t3 ON t1.`user_pass`=t3.`id`
                    LEFT JOIN `dss_departments`t4 ON t1.`department_asignament`=t4.`id`
                    LEFT JOIN `dss_new_part`t5 ON t1.`new_part_id`=t5.`id`
                    WHERE t1.`status` IN (0,1,2) AND t1.`description` = \'liberacion de numero de parte en sistema\' AND t1.`new_part_id` = ?';
        $params=[
            $new_part_id
        ];
        return ($rs=$this->sql->select($query,$params))? $rs:null;
    }

}