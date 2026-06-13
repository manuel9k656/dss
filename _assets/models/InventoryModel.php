<?php
class InventoryModel{
    public $id;
    public $item_id;
    public $qty;
    public $name_inventory;
    public $status;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    public function get_rows() {
        $query = 'SELECT
                    t1.`id`,
                    t1.`item_id`,
                    t1.`qty`,
                    t2.np as item_name,
                    t2.min,
                    t2.max,
                    t2.udm as item_udm,
                    t2.type as item_type,
                    t2.`description`
                    FROM `dss_inventory_items`t1
                    LEFT JOIN `dss_items`t2 ON t1.`item_id` = t2.`id`';
        return $this->sql->select($query,array());
    }
    public function get_rows_consumable() {
        $query = 'SELECT
                    t1.`id`,
                    t1.`item_id`,
                    t1.`qty`,
                    t2.np as `item_name`,
                    t2.min,
                    t2.max,
                    t2.udm as `item_udm`,
                    t2.type as `item_type`,
                    t2.`description`
                    FROM `dss_inventory_items`t1
                    LEFT JOIN `dss_items`t2 ON t1.`item_id` = t2.`id`
                    WHERE t2.`type` = 1 OR t2.`type` = 3 ';
        return $this->sql->select($query,array());
    }

    public function get_rows_tool() {
        $query = 'SELECT
                    t1.`id`,
                    t1.`item_id`,
                    t1.`qty`,
                    t1.`name_inventory`,
                    t1.`status`,
                    t2.np as `item_name`,
                    t2.udm as `item_udm`,
                    t2.`description`
                    FROM `dss_inventory_items`t1
                    LEFT JOIN `dss_items`t2 ON t1.`item_id` = t2.`id`
                    WHERE t2.`type` = 2 ';
        return $this->sql->select($query,array());
    }
    public function get_row($id){
        $query = 'SELECT
                    t1.*,
                    t2.np as item_name,
                    t2.description,
                    t2.comments,
                    t2.min,
                    t2.max,
                    t2.udm as item_udm,
                    t2.type as item_type
                    FROM `dss_inventory_items`t1
                    LEFT JOIN `dss_items`t2 ON t1.`item_id` = t2.`id`
                    WHERE t1.`id` = ? ;';
        $params=[
            $id
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
        
    }
    public function get_row_by_item_id($item_id){
        $query = 'SELECT
                    t1.*,
                    t2.np as item_name,
                    t2.description,
                    t2.comments,
                    t2.min,
                    t2.max,
                    t2.udm as item_udm,
                    t2.type as item_type
                    FROM `dss_inventory_items`t1
                    LEFT JOIN `dss_items`t2 ON t1.`item_id` = t2.`id`
                    WHERE t1.`item_id` = ? ;';
        $params=[
            $item_id
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    public function update_qty(){
        $query = 'UPDATE `dss_inventory_items`
                    SET
                        `qty`=?
                    WHERE
                        `id`=?;';
        $params = [
            $this->qty,
            $this->id
        ];

        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function delete(){
        $query = 'DELETE FROM `dss_inventory_items` WHERE `id` = ?;';
        $params = [
            $this->id
        ];
        return ($rs=$this->sql->delete($query,$params)) ? $rs : false ;
    }

    public function add(){
        $query = 'INSERT INTO `dss_inventory_items`(`item_id`, `qty`, `date_added`)
        VALUES (?,?,NOW());';
        $params = [
            $this->item_id,
            $this->qty
        ];

        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }



}