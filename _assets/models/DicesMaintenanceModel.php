<?php
class DicesMaintenanceModel{
    public $id;
    public $requester_id;
    public $dice_id;
    public $fail_id;
    public $description;
    public $corrective_actions;
    public $date_added;
    public $time_out;
    public $date_finish;
    public $coments;
    public $responsable_id;
    public $active;
    public $sql;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function get_rows(){
        $query = 'SELECT * FROM view_dss_dices_maintenances
                    ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    public function get_row($id){
        $query = 'SELECT
                        t1.*,
                        CONCAT(t2.`name`, \' \', t2.`last_name`) `requester`,
                        t3.`number_part`,
                        t3.type,
                        CONCAT(t4.`name`, \' \', t4.`last_name`) `reponsable`
                    FROM
                        `dss_dices_maintenances` t1
                        LEFT JOIN `dss_staff_users` t2 ON t1.`requester_id` = t2.`id`
                        LEFT JOIN `dss_dices_tarps` t3 ON t1.`dice_id` = t3.`id`
                        LEFT JOIN `dss_staff_users` t4 ON t1.`responsable_id` = t4.`id`
                    WHERE
                    t1.`id` = ?
                     LIMIT 1
                    ;';
        return ($rs = $this->sql->select($query,array($id))) ? $rs[0] : false ;
    }

    public function add(){
        $query = 'INSERT INTO
                    `dss_dices_maintenances`(
                        `requester_id`,
                        `dice_id`,
                        `fail_id`,
                        `description`,
                        `date_added`,
                        `coments`)
                        VALUES (?,?,?,?,NOW(),?)';
        $params = [
        $this->requester_id,
        $this->dice_id,
        $this->fail_id,
        $this->description,
        $this->coments
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function add_repair_dice(){
        $query = 'UPDATE `dss_dices_maintenances`
                SET
                    `corrective_actions`=?,
                    `coments`=?,
                    `responsable_id`=?
                WHERE
                `id`=?;';
        $params = [
            $this->corrective_actions,
            $this->coments,
            $this->responsable_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function finish_order_dice(){
        $query = 'UPDATE `dss_dices_maintenances`
                SET
                `time_out`= ?,
                `date_finish`=NOW(),
                `active` = "2"
                WHERE
                `id`=?;';
        $params = [
            $this->time_out,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function delete_order_dice(){
        $query = 'UPDATE `dss_dices_maintenances`
                SET
                    `active` = "0"
                WHERE
                `id`=?;';
        $params = [
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }




}