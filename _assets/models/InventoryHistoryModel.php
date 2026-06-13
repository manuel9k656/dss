<?php
class InventoryHistoryModel{
    public $id;
    public $item_id;
    public $qty;
    public $qty_old;
    public $qty_new;
    public $provider_id;
    public $cost_unitary;
    public $porcent_iva;
    public $subtotal;
    public $cost;
    public $invoice;
    public $payment_type;
    public $type;
    public $deliver_name;
    public $deliver_area;
    public $deliver_machine;
    public $deliver_proyect;
    public $comments;
    public $staff_user_id;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function get_rows(){

        $query = 'SELECT
                    t1.*,
                    t2.np as item_name,
                    t2.udm as item_udm,
                    t2.type as item_type,
                    t2.description as item_description,
                    t3.name as provider_name,
                    CONCAT(t4.name," ",t4.last_name) as staff_name,
                    t5.`machinery_description` AS machinery
                    FROM `dss_inventory_history`t1
                    LEFT JOIN `dss_items`t2 ON t1.`item_id` = t2.`id`
                    LEFT JOIN `dss_providers`t3 ON t1.`provider_id` = t3.`provider_id`
                    LEFT JOIN `dss_staff_users`t4 ON t1.`staff_user_id` = t4.`id`
                    LEFT JOIN `dss_machinery`t5 ON t1.`deliver_machine` = t5.`id`
                   ';

        return $this->sql->select($query,array());
    }

    function add(){
        $query = 'INSERT INTO `dss_inventory_history`(`item_id`,`qty`, `qty_old`, `qty_new`, `provider_id`, `cost_unitary`,`subtotal`,`cost`,`invoice`,`payment_type`,`porcent_iva`, `type`, `deliver_name`,`deliver_area`,`deliver_machine`,`deliver_proyect`,`comments`,`staff_user_id`, `date_added`)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW());';
        $params = [
            $this->item_id,
            $this->qty,
            $this->qty_old,
            $this->qty_new,
            $this->provider_id,
            $this->cost_unitary,
            $this->subtotal,
            $this->cost,
            $this->invoice,
            $this->payment_type,
            $this->porcent_iva,
            $this->type,
            $this->deliver_name,
            $this->deliver_area,
            $this->deliver_machine,
            $this->deliver_proyect,
            $this->comments,
            $this->staff_user_id
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }



}