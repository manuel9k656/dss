<?php
class TruckOrdesModel{
    public $id;
    public $requester_id;
    public $type;
    public $machinery_id;
    public $description;
    public $status;
    public $responsable_id;
    public $corrective_actions;
    public $comments_rep;
    public $repair_type;
    public $date_added;
    public $date_attention;
    public $date_rejection;
    public $date_finish;
    public $time_out;
    public $coments;
    public $active;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query ='SELECT
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`id_local`,
                    t4.`description` `machin_desc`,
                    t5.`maintenance_type`,
                    t6.`status_name`,
                    t7.`truck_type`,
                    t4.`active` AS `active_truck`
                    FROM `dss_order_trucks` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_trucks` t4 ON t1.`truck_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                    LEFT JOIN `dss_truck_type` t7 ON t4.type = t7.`id`
                    WHERE t1.`active` = 1 ';
        $params=[];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }


    function get_rows_finish(){
        $query ='SELECT
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`id_local`,
                    t4.`description` `machin_desc`,
                    t5.`maintenance_type`,
                    t6.`status_name`,
                    t7.`truck_type`,
                    t8.`repair_type_description`,
                    t9.`repair_type`as `repair_type_name`
                    FROM `dss_order_trucks` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_trucks` t4 ON t1.`truck_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                    LEFT JOIN `dss_truck_type` t7 ON t4.type = t7.`id`
                    LEFT JOIN `dss_repair_truck_description` t8 ON t1.repair_type = t8.`id`
                    LEFT JOIN `dss_repair_type` t9 ON t8.repair_type_id = t9.`id`
                    WHERE t1.`active` = 1 and t1.`status` = 4';
        $params=[];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_row($id){
        $query ='SELECT
                    t1.*,
                    CONCAT(t2.`name`, \' \', t2.`last_name`) `responsable`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `requester`,
                    t4.`id_local`,
                    t4.`type` `type_truck`,
                    t5.`maintenance_type`,
                    t6.`status_name`
                    FROM `dss_order_trucks` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`responsable_id` = t2.`id`
                    LEFT JOIN `dss_staff_users` t3 ON t1.`requester_id` = t3.`id`
                    LEFT JOIN `dss_trucks` t4 ON t1.`truck_id` = t4.`id`
                    LEFT JOIN `dss_maintenance_type` t5 ON t1.`type` = t5.`id`
                    LEFT JOIN `dss_status`t6 ON t1.`status` = t6.`id`
                    WHERE t1.`id` = ?';
        return ($rs = $this->sql->select($query,array($id))) ? $rs[0] : false ;
    }


    function add(){
        $query = 'INSERT INTO
                    `dss_order_trucks`(`requester_id`, `type`, `truck_id`, `description`, `status`,`responsable_id`,`date_added`,`coments`)
                    VALUES
                    (?,?,?,?,?,?,NOW(),?);';
        $params = [
            $this->requester_id,
            $this->type,
            $this->truck_id,
            $this->description,
            $this->status,
            $this->responsable_id,
            $this->coments
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }


    public function attendTruck_order(){
        $query='UPDATE `dss_order_trucks`
                    SET
                    `status`=?,
                    `corrective_actions`=?,
                    `comments_rep`=?,
                    `repair_type`=?,
                    `date_attention`=NOW(),
                    `time_out`=?
                     WHERE
                     `id`=?;
                     ';
        $params = [
            $this->status,
            $this->corrective_actions,
            $this->comments_rep,
            $this->repair_type,
            $this->timeout,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;

    }


    public function comment_rep(){
        $query='UPDATE `dss_order_trucks`
                    SET
                    `comments_rep`=?
                     WHERE
                     `id`=?;
                     ';
        $params = [
            $this->comments_rep,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;

    }


    public function assign_truck_order(){
        $query='UPDATE `dss_order_trucks`
                    SET
                    `responsable_id`=?
                     WHERE
                     `id`=?;
                     ';
        $params = [
            $this->responsable_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;

    }



    function end_order(){
        $query = 'UPDATE
                    `dss_order_trucks`
                    SET
                    `status` = "4",
                    `date_finish` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }


    function refuseTruckOrder(){
        $query = 'UPDATE
                    `dss_order_trucks`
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

}


