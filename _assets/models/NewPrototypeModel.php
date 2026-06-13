<?php
class NewPrototypeModel{
    public $id;
    Public $number_part;
    Public $client;
    Public $priority;
    Public $Internal_measures_width;
    Public $Internal_measures_length;
    Public $Internal_measures_high;
    Public $assemble;
    Public $print;
    Public $ink;
    Public $resistance;
    Public $flute;
    Public $special;
    Public $volume;
    Public $comments;
    Public $date_promise;
    Public $date_finish;
    Public $date_canceled;
    Public $date_added;
    Public $active;
    Public $master;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function get_rows_active(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`priority`,
                    t1.`volume`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t5.`number_part_id` as  `master_exist`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    IFNULL(t3.activities_complete,0) + IFNULL(t4.activities_cancel,0) AS total_activities,
                    t6.`changes`,
                    t3.`date_last`
                    FROM `dss_new_prototype` t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_prototype_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT t10.`new_part_id` as `new_part_id`, COUNT(*) AS `activities_complete`, (SELECT MAX(`date_pass`) FROM `dss_new_prototype_activities` WHERE `new_part_id` = t10.`new_part_id`) AS `date_last` FROM `dss_new_prototype_activities` t10 WHERE 						t10.`status` = 1 GROUP BY t10.`new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_prototype_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN (SELECT `number_part_id` FROM `dss_new_prototype_master` GROUP by `number_part_id`) t5 ON t1.`id` = t5.`number_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_prototype_history` GROUP by `number_part_id`) t6 ON t1.`id` =t6.`number_part_id` 
                    WHERE t1.`active`=1 HAVING  (t2.activities > `total_activities` OR t2.activities IS NULL)';
        return $this->sql->select($query,array());
    }
    public function get_rows_finish(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`priority`,
                    t1.`volume`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t5.`number_part_id` as  `master_exist`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    IFNULL(t3.activities_complete,0) + IFNULL(t4.activities_cancel,0) AS total_activities,
                    t6.`changes`,
                    t3.`date_last`
                    FROM `dss_new_prototype` t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_prototype_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT t10.`new_part_id` as `new_part_id`, COUNT(*) AS `activities_complete`, (SELECT MAX(`date_pass`) FROM `dss_new_prototype_activities` WHERE `new_part_id` = t10.`new_part_id`) AS `date_last` FROM `dss_new_prototype_activities` t10 WHERE 						t10.`status` = 1 GROUP BY t10.`new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_prototype_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN (SELECT `number_part_id` FROM `dss_new_prototype_master` GROUP by `number_part_id`) t5 ON t1.`id` = t5.`number_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_prototype_history` GROUP by `number_part_id`) t6 ON t1.`id` =t6.`number_part_id` 
                    WHERE t1.`active`=1 HAVING  t2.activities = `total_activities`;';
        return $this->sql->select($query,array());
    }
    public function get_rows_canceled(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`priority`,
                    t1.`volume`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t5.`number_part_id` as  `master_exist`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    IFNULL(t3.activities_complete,0) + IFNULL(t4.activities_cancel,0) AS total_activities,
                    t6.`changes`,
                    t3.`date_last`
                    FROM `dss_new_prototype` t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_prototype_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT t10.`new_part_id` as `new_part_id`, COUNT(*) AS `activities_complete`, (SELECT MAX(`date_pass`) FROM `dss_new_prototype_activities` WHERE `new_part_id` = t10.`new_part_id`) AS `date_last` FROM `dss_new_prototype_activities` t10 WHERE 						t10.`status` = 1 GROUP BY t10.`new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_prototype_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN (SELECT `number_part_id` FROM `dss_new_prototype_master` GROUP by `number_part_id`) t5 ON t1.`id` = t5.`number_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_prototype_history` GROUP by `number_part_id`) t6 ON t1.`id` =t6.`number_part_id` 
                    WHERE t1.`active`=2';
        return $this->sql->select($query,array());
    }
    public function get_row($id){
        $query = 'SELECT
                    t1.*,
                    t5.`number_part_id` as  `master_exist`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`
                    FROM `dss_new_prototype` t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_prototype_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_prototype_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_prototype_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN (SELECT `number_part_id` FROM `dss_new_prototype_master` GROUP by `number_part_id`) t5 ON t1.`id` = t5.`number_part_id`
                    WHERE t1.`active`=1 and t1.`id`=?';
        $params=[$id];
        return ($rs= $this->sql->select($query,$params))?$rs[0]:false;
    }


    public function add(){
        $query = 'INSERT INTO `dss_new_prototype`(
                                `number_part`,
                                `client`,
                                `priority`,
                                `Internal_measures_width`,
                                `Internal_measures_length`,
                                `Internal_measures_high`,
                                `assemble`,
                                `resistance`,
                                `flute`,
                                `special`,
                                `volume`,
                                `comments`,
                                `date_promise`,
                                `date_added`
                                ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())';
        $params = [
            $this->number_part,
            $this->client,
            $this->priority,
            $this->Internal_measures_width,
            $this->Internal_measures_length,
            $this->Internal_measures_high,
            $this->assemble,
            $this->resistance,
            $this->flute,
            $this->special,
            $this->volume,
            $this->comments,
            $this->date_promise,
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function update($id,$key,$param){
        $query = 'UPDATE `dss_new_prototype` SET '.$key. ' =? WHERE `id` =? ;';
        $params=[
            $param,
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    public function form_priority(){
        $query = 'UPDATE `dss_new_prototype` SET `priority` =? WHERE `id` =? ;';
        $params=[
            $this->priority,
            $this->id,
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    public function cancel_part($id){
        $query = 'UPDATE `dss_new_prototype` SET `date_canceled`=NOW(),`active` =2 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }


}