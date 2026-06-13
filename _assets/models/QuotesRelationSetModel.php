<?php
class QuotesRelationSetModel{
    public $id;
    public $quote_item_father;
    public $quote_item_son;
    public $qty;
    public $date_added;
    public $status;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function add(){
        $query = 'INSERT INTO `dss_quotes_relation_set`(
                                `quote_item_father`,
                                `quote_item_son`,
                                `qty`
                                )VALUES (?,?,?)';
        $params = [
            $this->quote_item_father,
            $this->quote_item_son,
            $this->qty
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }
    function exist_in_set($id){
        $query = 'SELECT * FROM `dss_quotes_relation_set` WHERE `status` = 1 and  `quote_item_son` = ?;' ;
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_elements($id){
        $query = 'SELECT
                    t1.`id`,
                    t2.`id` as `element_id`,
                    t1.`quote_item_father`,
                    t1.`quote_item_son`,
                    t1.`qty`,
                    t1.`date_added`,
                    t1.`status`,
                    t2.`number_part`,
                    t2.`price`,
                    t2.`type`,
                    CASE
                        WHEN t2.`type` = 0 THEN \'Parte\'
                        WHEN t2.`type` = 1 THEN \'Comodity\'
                        WHEN t2.`type` = 2 THEN \'Set\'
                        END AS `type_name`
                    FROM `dss_quotes_relation_set` t1
                    LEFT JOIN `dss_quotes_item` t2 on t1.quote_item_son = t2.id
                    WHERE `quote_item_father` = ? and t1.`status` = "1";' ;
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_elements_pdf($id){
        $query = 'SELECT
                    t1.`id`,
                    t2.`id` as `element_id`,
                    t1.`quote_item_father`,
                    t1.`quote_item_son` as `quote_item_id`,
                    t1.`qty`,
                    t1.`date_added`,
                    t1.`status`,
                    t2.`number_part`,
                    t2.`price`,
                    t2.`type`,
                    t2.`description`,
                    t2.`special`,
                    t2.`style`,
                    t2.`resistance`,
                    t2.`flute`,
                    CASE
                        WHEN t2.`type` = 0 THEN \'Parte\'
                        WHEN t2.`type` = 1 THEN \'Comodity\'
                        WHEN t2.`type` = 2 THEN \'Set\'
                        END AS `type_name`
                    FROM `dss_quotes_relation_set` t1
                    LEFT JOIN `dss_quotes_item` t2 on t1.quote_item_son = t2.id
                    WHERE `quote_item_father` = ? and t1.`status` = "1";' ;
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function inactive_relation($id){
        $query = 'UPDATE `dss_quotes_relation_set` SET `status` = \'0\' WHERE `id` = ?;';
        $params = [$id];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false;
    }
    function inactive_relation_delete_set($id){
        $query = 'UPDATE `dss_quotes_relation_set` SET `status` = \'0\' WHERE `quote_item_father` = ?;';
        $params = [$id];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false;
    }
    function update_qty($id,$qty){
        $query = 'UPDATE `dss_quotes_relation_set` SET `qty` = ? WHERE `id` = ?;';
        $params = [$qty,$id];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false;
    }





}