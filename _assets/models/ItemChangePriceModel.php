<?php
class ItemChangePriceModel{
    public $id;
    public $id_item;
    public $old_price;
    public $new_price;
    public $staff_user_id;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add($id_item,$old_price,$new_price,$staff_user_id) {
        $query = 'INSERT INTO
                    `dss_items_change_price`(
                        `id_item`,
                        `old_price`,
                        `new_price`,
                        `staff_user_id`
                    ) VALUES (?,?,?,?);';

        $params = [
            $id_item,
            $old_price,
            $new_price,
            $staff_user_id
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function get_price($id) {
        $query = 'SELECT 
                        t1.* ,
                        CONCAT(t2.`name`, \' \', t2.`last_name`) AS `user`
                        FROM `dss_items_change_price` t1
                        LEFT JOIN `dss_staff_users` t2 ON t1.staff_user_id = t2.id
                        WHERE `id_item` = ?;';
        return $this->sql->select($query,array($id));
    }
}