<?php
class MaintenanceTecnicalModel{
    public $id;
    public $asigned_id;
    public $description;
    public $date_added;
    public $comment;
    public $corrective_actions;
    public $status;
    public $priority;
    public $order_id;
    public $date_finish;
    public $time_out;
    public $sql;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_tecnicals_open(){
        $query = 'SELECT
                    t1.`asigned_id` ,
                    UPPER(t2.name) AS name,
                    UPPER(t2.last_name) AS last_name
                    FROM `dss_maintenance_tecnical` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.asigned_id = t2.id
                    where t1.status  IN (1,3)
                    GROUP BY t1.`asigned_id`';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_tecnicals_finish(){
        $query = 'SELECT
                    t1.`asigned_id` ,
                    UPPER(t2.name) AS name,
                    UPPER(t2.last_name) AS last_name
                    FROM `dss_maintenance_tecnical` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.asigned_id = t2.id
                    where t1.status = 4
                    GROUP BY t1.`asigned_id`';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_orders($id){
        $query ='SELECT
                    t1.`id`,
                    t1.`asigned_id`,
                    t1.`description`,
                    IFNULL(t1.`comment`,"") AS `comment`,
                    IFNULL(t1.`corrective_actions`,"") AS `corrective_actions`,
                    t1.`status`,
                    t1.`priority`,
                    t1.`order_id`,
                    t1.`date_finish`,
                    t1.`time_out`,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') AS `date_added`,
                    CASE
                        WHEN t1.`status` = 1 THEN \'Nueva\'
                        WHEN t1.`status` = 3 THEN \'Atendida\'
                        WHEN t1.`status` = 4 THEN \'Finalizada\'
                        ELSE \'Desconocida\'
                    END AS `status_name`,
                    CONCAT(
                        FLOOR(TIMESTAMPDIFF(DAY, t1.`date_added`, NOW())), \' días \',
                        FLOOR(MOD(TIMESTAMPDIFF(HOUR, t1.`date_added`, NOW()), 24)), \' horas \',
                        MOD(TIMESTAMPDIFF(MINUTE, t1.`date_added`, NOW()), 60), \' minutos\'
                    ) AS `time_lapset`,
                    t2.id as `upload_img_before`,
                    t3.id as `upload_img_after`,
                    t4.id as `upload_img_old`
                FROM `dss_maintenance_tecnical` t1
                LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_before` GROUP BY `order_id`) t2 ON t1.id = t2.order_id
                LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_after` GROUP BY `order_id`) t3 ON t1.id = t3.order_id
                LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_old` GROUP BY `order_id`) t4 ON t1.order_id = t4.order_id
                WHERE t1.`asigned_id` = ? and t1.`status` != 4 ORDER BY t1.`priority` ASC;';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_orders_finish($id){
        $query = 'SELECT
                    t1.`id`,
                    t1.`asigned_id`,
                    t1.`description`,
                    IFNULL(t1.`comment`,"") AS `comment`,
                    IFNULL(t1.`corrective_actions`,"") AS `corrective_actions`,
                    t1.`status`,
                    t1.`priority`,
                    t1.`order_id`,
                    t1.`date_finish`,
                    t1.`time_out`,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') AS `date_added`,
                    CASE
                        WHEN t1.`status` = 1 THEN \'Nueva\'
                        WHEN t1.`status` = 3 THEN \'Atendida\'
                        WHEN t1.`status` = 4 THEN \'Finalizada\'
                        ELSE \'Desconocida\'
                    END AS `status_name`,
                    CONCAT(
                        FLOOR(TIMESTAMPDIFF(DAY, t1.`date_added`, NOW())), \' días \',
                        FLOOR(MOD(TIMESTAMPDIFF(HOUR, t1.`date_added`, NOW()), 24)), \' horas \',
                        MOD(TIMESTAMPDIFF(MINUTE, t1.`date_added`, NOW()), 60), \' minutos\'
                    ) AS `time_lapset`,
                    t2.id as `upload_img_before`,
                    t3.id as `upload_img_after`
                FROM `dss_maintenance_tecnical` t1
                LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_before` GROUP BY `order_id`) t2 ON t1.id = t2.order_id
                LEFT JOIN (SELECT `id`, `order_id`, `name`, `status`, `date_added`, `staff_user_id` FROM `dss_maintenance_picture_after` GROUP BY `order_id`) t3 ON t1.id = t3.order_id
                WHERE t1.`asigned_id` = ? and t1.`status` = 4  ORDER BY `date_finish` DESC';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT
                    `id`,
                    `asigned_id`,
                    `description`,
                    IFNULL(`comment`,"") AS `comment`,
                    `status`,
                    `priority`,
                    `order_id`,
                    `date_finish`,
                    `corrective_actions`,
                    DATE_FORMAT(`date_added`, \'%Y-%m-%d\') AS `date_added`,
                    CONCAT(
                        FLOOR(TIMESTAMPDIFF(DAY, `date_added`, NOW())), \' días \',
                        FLOOR(MOD(TIMESTAMPDIFF(HOUR, `date_added`, NOW()), 24)), \' horas \',
                        MOD(TIMESTAMPDIFF(MINUTE, `date_added`, NOW()), 60), \' minutos\'
                    ) AS `time_lapset`
                    FROM `dss_maintenance_tecnical` WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    public function add_comment(){
        $query = 'UPDATE `dss_maintenance_tecnical` SET `comment` =? WHERE `id` =? ;';
        $params=[
            $this->comment,
            $this->id,
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function add_attend(){
        $query = 'UPDATE `dss_maintenance_tecnical` SET
                    `corrective_actions` =?,
                    `time_out` =?,
                    `date_finish` =NOW(),
                    `status` = 3
                    WHERE `id` =? ;';
        $params=[
            $this->corrective_actions,
            $this->time_out,
            $this->id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function CloseOrderTecnical($id){
        $query = 'UPDATE `dss_maintenance_tecnical` SET `status` =4 , `date_finish`= NOW() WHERE `id` =? ;';
        $params=[
            $id,
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function RefuseOrderTecnical($id){
        $query = 'UPDATE `dss_maintenance_tecnical` SET `status` =1  WHERE `id` =? ;';
        $params=[
            $id,
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function tecnical_priority(){
        $query = 'UPDATE `dss_maintenance_tecnical` SET `priority` =? WHERE `id` =? ;';
        $params=[
            $this->priority,
            $this->id,
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function add_new_order(){
        $query = 'INSERT INTO `dss_maintenance_tecnical`(
                    `asigned_id`,
                    `description`
                    ) VALUES(?,?)';
         $params=[
            $this->asigned_id,
            $this->description
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function add_new_order_2(){
        $query = 'INSERT INTO `dss_maintenance_tecnical`(
                    `asigned_id`,
                    `description`,
                    `order_id`
                    ) VALUES(?,?,?)';
         $params=[
            $this->asigned_id,
            $this->description,
            $this->order_id
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function update_name($name,$id){
        $query='UPDATE
                `dss_maintenance_tecnical` SET
                `upload_img`=?
                WHERE `id`= ?';
        $params=[
            $name,
            $id
        ];
        return($this->sql->update($query,$params)) ? true : false ;
    }



}
