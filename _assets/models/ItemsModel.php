<?php
class ItemsModel{
    public $id;
    public $np;
    public $description;
    public $marca;
    public $comments;
    public $type;
    public $min;
    public $max;
    public $udm;
    public $provider_id_1;
    public $provider_id_2;
    public $cost;
    public $devilery_time;
    public $active;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows_consumable() {
        $query = 'SELECT * FROM `dss_items` WHERE `type` = 1';
        return $this->sql->select($query,array());
    }
    function get_rows() {
        $query = 'SELECT 
                    t1.*,
                    t2.name as provider_name_1,
                    t3.name as provider_name_2,
                    t4.`id_item`
                    FROM `dss_items`t1
                    LEFT JOIN `dss_providers`t2 ON t1.provider_id_1 = t2.provider_id
                    LEFT JOIN `dss_providers`t3 ON t1.provider_id_2 = t3.provider_id
                    LEFT JOIN `dss_items_change_price` t4 ON t1.id = t4.id_item
                    GROUP BY t1.`id`;
                    ';
        return $this->sql->select($query,array());
    }
    function get_rows_active() {
        $query = 'SELECT 
                    t1.*,
                    t2.name as provider_name_1,
                    t3.name as provider_name_2,
                    t4.`id_item`
                    FROM `dss_items`t1
                    LEFT JOIN `dss_providers`t2 ON t1.provider_id_1 = t2.provider_id
                    LEFT JOIN `dss_providers`t3 ON t1.provider_id_2 = t3.provider_id
                    LEFT JOIN `dss_items_change_price` t4 ON t1.id = t4.id_item
                    WHERE t1.`active`=1
                    GROUP BY t1.`id` ;
                    ';
        return $this->sql->select($query,array());
    }

    function get_rows_inventory() {
        $query = 'SELECT
                    t1.`id`,
                    t1.`np`,
                    t1.`description`,
                    t1.`marca`,
                    t1.`comments`,
                    t1.`type`,
                        CASE t1.`type`
                            WHEN 1 THEN \'Consumible\'
                            WHEN 2 THEN \'Herramienta\'
                            WHEN 3 THEN \'Refaccion\'
                            ELSE \'Desconocido\'
                        END AS `type_name`,
                    t1.`min`,
                    t1.`max`,
                    t1.`udm`,
                    t1.`provider_id_1`,
                    t1.`provider_id_2`,
                    t1.`cost`,
                    t1.`devilery_time`,
                    t1.`active`,
                    t1.`date_added`,
                    t2.name as provider_name_1,
                    t3.name as provider_name_2,
                    t4.`id_item`,
                    IFNULL(t5.qty, 0) AS `qty`,
                    t5.`id` AS `inventory_id`
                    FROM `dss_items`t1
                    LEFT JOIN `dss_providers`t2 ON t1.provider_id_1 = t2.provider_id
                    LEFT JOIN `dss_providers`t3 ON t1.provider_id_2 = t3.provider_id
                    LEFT JOIN `dss_items_change_price` t4 ON t1.id = t4.id_item
                    LEFT JOIN `dss_inventory_items` t5 ON t1.`id` = t5.`item_id`
                    WHERE t1.`active`=1 AND t1.`type`=1 OR t1.`type`=3
                    GROUP BY t1.`id` ;
                    ';
        return $this->sql->select($query,array());
    }
    function get_rows_active_consumable() {
        $query = 'SELECT 
                    t1.*,
                    t2.name as provider_name_1,
                    t3.name as provider_name_2,
                    t4.`id_item`
                    FROM `dss_items`t1
                    LEFT JOIN `dss_providers`t2 ON t1.provider_id_1 = t2.provider_id
                    LEFT JOIN `dss_providers`t3 ON t1.provider_id_2 = t3.provider_id
                    LEFT JOIN `dss_items_change_price` t4 ON t1.id = t4.id_item
                    WHERE t1.`active`=1 AND t1.`type`=1 OR t1.`type`=3
                    GROUP BY t1.`id` ;
                    ';
        return $this->sql->select($query,array());
    }
    function get_rows_inactive() {
        $query = 'SELECT 
                    t1.*,
                    t2.name as provider_name_1,
                    t3.name as provider_name_2,
                    t4.`id_item`
                    FROM `dss_items`t1
                    LEFT JOIN `dss_providers`t2 ON t1.provider_id_1 = t2.provider_id
                    LEFT JOIN `dss_providers`t3 ON t1.provider_id_2 = t3.provider_id
                    LEFT JOIN `dss_items_change_price` t4 ON t1.id = t4.id_item
                    WHERE t1.`active`=0
                    GROUP BY t1.`id` ;
                    ';
        return $this->sql->select($query,array());
    }
    function get_row($id) {
        $query = 'SELECT * FROM `dss_items` WHERE `id` = ? LIMIT 1;';
        return $this->sql->select($query,array($id))[0];
    }

    function edit(){
        $query = 'UPDATE `dss_items`
                SET
                    `np`=?,
                    `description`=?,
                    `marca`=?,
                    `comments`=?,
                    `type`=?,
                    `min`=?,
                    `max`=?,
                    `udm`=?,
                    `provider_id_1`=?,
                    `provider_id_2`=?,
                    `cost`=?,
                    `devilery_time`=?
                WHERE
                    `id`=?;';
        $params = [
            $this->np,
            $this->description,
            $this->marca,
            $this->comments,
            $this->type,
            $this->min,
            $this->max,
            $this->udm,
            $this->provider_id_1,
            $this->provider_id_2,
            $this->cost,
            $this->devilery_time,
            $this->id
        ];

        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    function add(){
        $query = 'INSERT INTO
                    `dss_items`(
                        `np`,
                        `description`,
                        `marca`,
                        `comments`,
                        `type`,
                        `min`,
                        `max`,
                        `udm`,
                        `provider_id_1`,
                        `provider_id_2`,
                        `cost`,
                        `devilery_time`,
                        `date_added`)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,NOW());';
        $params = [
            $this->np,
            $this->description,
            $this->marca,
            $this->comments,
            $this->type,
            $this->min,
            $this->max,
            $this->udm,
            $this->provider_id_1,
            $this->provider_id_2,
            $this->cost,
            $this->devilery_time
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function item_get_udm($id){
        $query = 'SELECT `udm` FROM `dss_items` WHERE `id` = ? LIMIT 1;';
        return $this->sql->select($query,array($id))[0]['udm'];
    }
    function active_item($id){
        $query = 'UPDATE `dss_items` SET `active` = \'1\' WHERE `id` = ?;';
        $params = [ $id ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }
    function inactive_item($id){
        $query = 'UPDATE `dss_items` SET `active` = \'0\' WHERE `id` = ?;';
        $params = [ $id ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }
}