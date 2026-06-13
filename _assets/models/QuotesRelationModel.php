<?php
class QuotesRelationModel{
    public $id;
    public $quote_id;
    public $quote_item_id;
    public $qty;
    public $price;
    public $date_added;
    public $status;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function update(){
        $query='UPDATE
                    `dss_quotes_relation`
                SET
                `qty`=?,
                `price`=?,
                `status`=?
                WHERE `id`=?
                ';
        $params=[
            $this->qty,
            $this->price,
            $this->status,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function delete_relation_quote($quote_id){
        $query='UPDATE
                    `dss_quotes_relation`
                SET
                `status`=0
                WHERE `quote_id`=?
                ';
        $params=[
            $quote_id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function add(){
        $query = 'INSERT INTO `dss_quotes_relation`(
                                `quote_id`,
                                `quote_item_id`,
                                `qty`,
                                `price`
                                )VALUES (?,?,?,?)';
        $params = [
            $this->quote_id,
            $this->quote_item_id,
            $this->qty,
            $this->price
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }
    function get_row($id){
        $query = 'SELECT
                    `id`,
                    `quote_id`,
                    `quote_item_id`,
                    `qty`,
                    `price`,
                    `date_added`,
                    `status`
                    FROM `dss_quotes_relation`
                    WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }
    function exist_in_quote($id){
        $query = 'SELECT
                    `id`,
                    `quote_id`,
                    `quote_item_id`,
                    `qty`,
                    `price`,
                    `date_added`,
                    `status`
                    FROM `dss_quotes_relation`
                    WHERE `status`= 1 AND `quote_item_id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_elements($id){
        $query = 'SELECT
                    t1.`id`,
                    t1.`quote_id`,
                    t1.`quote_item_id`,
                    t1.`qty`,
                    t1.`price`,
                    t1.`date_added`,
                    t1.`status`,
                    t2.`number_part`,
                    t2.`style`,
                    t2.`resistance`,
                    t2.`flute`,
                    t2.`dice`,
                    CASE
                        WHEN t2.`dice` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `dice_name`,
                    t2.`trap`,
                    CASE
                        WHEN t2.`trap` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `trap_name`,
                    t2.`comments`,
                    t2.`description`,
                    t2.`special`,
                    t2.`active`,
                    t2.`type`
                    FROM `dss_quotes_relation` t1
                    LEFT JOIN `dss_quotes_item`t2 ON t1.quote_item_id = t2.`id`
                    WHERE `quote_id` = ? and `status`=1;
                    ';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }


}