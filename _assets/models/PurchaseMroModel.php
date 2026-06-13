<?php
class PurchaseMroModel{
    public $id;
    public $description;
    public $department_id;
    public $status;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function get_rows(){
        $query='SELECT
                t1. *,
                DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') `date_added_format`,
                LOWER(CONCAT(t2.`name`, \' \', t2.`last_name`)) `requester`,
                t3. `department_name`,
                t4.`total`,
                t5. `apro_ger`,
                t8. `refuse_ger`,
                t6. `apro_r`,
                t7. `refuse_r`
                FROM
                `dss_purchase_mro` t1
                LEFT JOIN `dss_staff_users` t2 ON t1.`requester_id` = t2.`id`
                LEFT JOIN `dss_departments` t3 ON t1. `department_id` = t3.`id`
                LEFT JOin (SELECT `purchase_order_id`, COUNT(*) `total` FROM `dss_purchase_item_mro` GROUP by `purchase_order_id`)t4 ON t1.`id`=t4.`purchase_order_id`
                LEFT JOin (SELECT `purchase_order_id`, COUNT(*) `apro_ger` FROM `dss_purchase_item_mro` where `rev_g` = 2 GROUP by `purchase_order_id`)t5 ON t1.`id`=t5.`purchase_order_id`
                LEFT JOin (SELECT `purchase_order_id`, COUNT(*) `refuse_ger` FROM `dss_purchase_item_mro` where `rev_g` = 3 GROUP by `purchase_order_id`)t8 ON t1.`id`=t8.`purchase_order_id`
                LEFT JOin (SELECT `purchase_order_id`, COUNT(*) `apro_r` FROM `dss_purchase_item_mro` where `rev_1` = 2 GROUP by `purchase_order_id`)t6 ON t1.`id`=t6.`purchase_order_id`
                LEFT JOin (SELECT `purchase_order_id`, COUNT(*) `refuse_r` FROM `dss_purchase_item_mro` where `rev_1` = 3 GROUP by `purchase_order_id`)t7 ON t1.`id`=t7.`purchase_order_id`
                ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }




    public function add(){
        $query ='INSERT INTO
                    `dss_purchase_mro`(`requester_id`, `department_id`, `priority`, `status`, `due_date`, `date_added`)
                    VALUES
                    (?,?,?,?,?,NOW());';
        $params = [
            $this->requester_id,
            $this->department_id,
            $this->priority,
            $this->status,
            $this->due_date
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }


    public function next_approve($id){
        $query='UPDATE `dss_purchase_mro` SET `status`= 2  WHERE `id` = ?';
        $params=[
            $id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }
}