<?php
class MaintenanceModel{
    public $id;
    public $requester_id;
    public $type;
    public $machinery_id;
    public $description;
    public $status;
    public $responsable_id;
    public $corrective_actions;
    public $repair_type;
    public $date_added;
    public $date_assignment;
    public $date_attention;
    public $date_rejection;
    public $date_finish;
    public $time_out;
    public $timeout;
    public $coments;
    public $active;
    public $alarm_status;
    public $user_alarm_id;
    public $sql;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                    t1.*,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') `date_added_format`,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`machinery_description`,
                    t5.`maintenance_type`,
                    t6.`status_name`,
                    t7.id as `order_tecnical`,
                    /* t8.id as `upload_img_before`,
                    t9.id as `upload_img_after`, */
                    t10.id as `upload_img_old`
                FROM
                    `dss_maintenance` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_machinery` t4 ON t1.`machinery_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                    LEFT JOIN (SELECT `id`, `order_id` FROM `dss_maintenance_tecnical` where `order_id` is NOT null GROUP by `order_id`) t7 ON t1.id = t7.order_id  
                    /* LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_before` GROUP BY `order_id`) t8 ON t7.id = t8.order_id
                	LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_after` GROUP BY `order_id`) t9 ON t7.id = t9.order_id */
                	LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_old` GROUP BY `order_id`) t10 ON t1.id = t10.order_id;';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_rows_order_ternical(){
        $query = 'SELECT
                    t1.*,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') `date_added_format`,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`machinery_description`,
                    t5.`maintenance_type`,
                    t6.`status_name`
                FROM
                    `dss_maintenance` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_machinery` t4 ON t1.`machinery_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                    WHERE t1.`type` != 1 and t1.`status` NOT IN(3,4) and t1.active = 1
                    ORDER BY t1.`id` ASC
                ;';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_rows_maintenance(){
        $query = 'SELECT
                    t1.*,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') `date_added_format`,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`machinery_description`,
                    t5.`maintenance_type`,
                    t6.`status_name`
                FROM
                    `dss_maintenance` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_machinery` t4 ON t1.`machinery_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                WHERE t1.`type`= 4
                ;';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT
                    t1.*,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') `date_added_format`,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`machinery_description`,
                    t5.`maintenance_type`,
                    t6.`status_name`,
                    t7.`repair_type_description`,
                    t8.`repair_type`
                FROM
                    `dss_maintenance` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_machinery` t4 ON t1.`machinery_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                    LEFT JOIN `dss_repair_type_description` t7 ON t1.`repair_type` = t7.`id`
                    LEFT JOIN `dss_repair_type` t8 ON t7.`repair_type_id` = t8.`id`
                WHERE
                    t1.`id` = ?
                LIMIT 1
                ;';
        return ($rs = $this->sql->select($query,array($id))) ? $rs[0] : false ;
    }

    function add(){
        $query = 'INSERT INTO
                    `dss_maintenance`(`requester_id`, `type`, `machinery_id`, `description`, `status`,`coments`)
                    VALUES
                    (?,?,?,?,?,?);';
        $params = [
            $this->requester_id,
            $this->type,
            $this->machinery_id,
            $this->description,
            $this->status,
            $this->coments
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }

    function assign_responsable(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `responsable_id` = ?,
                    `status` = ?,
                    `date_assignment` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->responsable_id,
            $this->status,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }


    function delete_order($id,$active){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `active` = ?
                    WHERE
                    `id` = ?
                    ;';
        $params = [
            $active,
            $id
        ];
        return ($this->sql->UPDATE($query,$params)) ? true : false ;
    }

    function attend_order(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `corrective_actions` = ?,
                    `status` = ?,
                    `repair_type` = ?,
                    `time_out` = ?,
                    `responsable_id` = ?,
                    `date_attention` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->corrective_actions,
            $this->status,
            $this->repair_type,
            $this->timeout,
            $this->responsable_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }
    function attend_order_tecnical(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `corrective_actions` = ?,
                    `status` = 3,
                    `repair_type` = 21,
                    `time_out` = ?,
                    `responsable_id` = ?,
                    `date_attention` = NOW()
                    WHERE
                    `id` = ?
                    ';
        $params = [
            $this->corrective_actions,
            $this->time_out,
            $this->responsable_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function end_order(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `status` = "4",
                    `date_finish` = NOW(),
                    `alarm_status` = "1"
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }
    function end_order_tecnical(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `status` = "4",
                    `date_finish` = NOW(),
                    `alarm_status` = "1"
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function refuse_order(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `status` = "5",
                    `date_rejection` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function change_type(){
        $query = 'UPDATE
                    `dss_maintenance`
                    SET
                    `type` = ?
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->type,
            $this->id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }


    function search_machinery($machinery_id){
        $query = 'SELECT
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    t3.`maintenance_type`,
                    t4.`status_name`
                    FROM
                    `dss_maintenance` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_maintenance_type` t3 ON t1.`type` = t3.`id`
                    LEFT JOIN `dss_status`t4 ON t1.`status` = t4.`id`
                     WHERE `machinery_id` = ? ;';

        return ($rs = $this->sql->select($query,array($machinery_id))) ? $rs : false ;
    }
    
    // public function where_time($where,$value){
    //     $query
    // }


    public function new_alert(){
        $query='SELECT * FROM `dss_maintenance` WHERE `alarm_status` = 0';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? true : false ;
    }


    public function dimiss_alert(){
        $query='UPDATE `dss_maintenance` SET `alarm_status`= 1 where `id` = ? ;';
        $params = [
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

}
