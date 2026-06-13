<?php
class PurchaseItemMroModel{
    public $purchase_order_id;
    public $supplier;
    public $description;
    public $part_number;
    public $qty;
    public $unit_price;
    public $udm;
    public $comments;
    public $total;
    public $rev_g;
    public $approval_user_id;
    public $date_aprove_g;
    public $rev_1;
    public $approval_r1_user_id;
    public $date_aprove_r1;
    public $delivered;
    public $delivered_date;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add(){
        $query = 'INSERT INTO
                    `dss_purchase_item_mro`(
                        `purchase_order_id`,
                        `supplier`,
                        `description`,
                        `part_number`,
                        `qty`,
                        `unit_price`,
                        `udm`,
                        `comments`,
                        `total`,
                        `date_added`)
                         VALUES (?,?,?,?,?,?,?,?,?,NOW())';
        $params = [
            $this->purchase_order_id,
            $this->supplier,
            $this->description,
            $this->part_number,
            $this->qty,
            $this->unit_price,
            $this->udm,
            $this->comments,
            $this->total
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }


    function add_aprove(){
        $query = 'INSERT INTO
                    `dss_purchase_item_mro`(
                        `purchase_order_id`,
                        `supplier`,
                        `description`,
                        `part_number`,
                        `qty`,
                        `unit_price`,
                        `udm`,
                        `comments`,
                        `total`,
                        `rev_1`,
                        `date_aprove_r1`,
                        `date_added`
                        )VALUES (?,?,?,?,?,?,?,?,?,2,NOW(),NOW())';
        $params = [
            $this->purchase_order_id,
            $this->supplier,
            $this->description,
            $this->part_number,
            $this->qty,
            $this->unit_price,
            $this->udm,
            $this->comments,
            $this->total
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }

    function get_row($id){
        $query = 'SELECT * FROM `dss_purchase_item_mro` WHERE `purchase_order_id` = ?;
        ';
        return ($rs = $this->sql->select($query,array($id))) ? $rs : false ;
    }
    function get_item($id){
        $query = 'SELECT * FROM `dss_purchase_item_mro` WHERE `id` = ?;
        ';
        return ($rs = $this->sql->select($query,array($id))) ? $rs : false ;
    }


    function approve_g_item(){
        $query = 'UPDATE
                    `dss_purchase_item_mro`
                    SET
                    `rev_g` = 2,
                    `approval_user_id` = ?,
                    `date_aprove_g` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->approval_user_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }



    function refuse_g_item(){
        $query = 'UPDATE
                    `dss_purchase_item_mro`
                    SET
                    `rev_g` = 3,
                    `approval_user_id` = ?,
                    `date_aprove_g` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->approval_user_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }




    function aprovee_r(){
        $query = 'UPDATE
                    `dss_purchase_item_mro`
                    SET
                    `rev_1` = 2,
                    `approval_r1_user_id` = ?,
                    `date_aprove_r1` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->approval_r1_user_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function refuse_r(){
        $query = 'UPDATE
                    `dss_purchase_item_mro`
                    SET
                    `rev_1` = 3,
                    `approval_r1_user_id` = ?,
                    `date_aprove_r1` = NOW()
                    WHERE
                    `id` = ?;
                    ';
        $params = [
            $this->approval_r1_user_id,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }




}