<?php
class QuotesItemsModel{
    public $id;
    public $number_part;
    public $qty;
    public $style;
    public $resistance;
    public $flute;
    public $dice;
    public $trap;
    public $price;
    public $comments;
    public $description;
    public $special;
    public $active;
    public $type;
    public $client;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                    `id`,
                    `number_part`,
                    FORMAT(qty, \'en_US\') AS `qty`,
                    `style`,
                    `resistance`,
                    UPPER(`flute`) as `flute`,
                    CASE
                        WHEN `dice` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `dice`,
                    CASE
                        WHEN `trap` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `trap`,
                    `price`,
                    `comments`,
                    `description`,
                    `special`,
                    `type`,
                    `client`,
                    CASE
                        WHEN `type` = 0 THEN \'Parte\'
                        WHEN `type` = 1 THEN \'Comodity\'
                        WHEN `type` = 2 THEN \'Set\'
                        WHEN `type` = 3 THEN \'Tooling\'
                        END AS `type_name`,
                    `date_added`
                    FROM `dss_quotes_item` Where `active` = 1
                    ORDER BY `id`  DESC';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_rows_inactives(){
        $query = 'SELECT
                    `id`,
                    `number_part`,
                    FORMAT(qty, \'en_US\') AS `qty`,
                    `style`,
                    `resistance`,
                    UPPER(`flute`) as `flute`,
                    CASE
                        WHEN `dice` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `dice`,
                    CASE
                        WHEN `trap` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `trap`,
                    FORMAT(price, 2, \'en_US\') AS `price`,
                    `comments`,
                    `description`,
                    `special`,
                    CASE
                        WHEN `type` = 0 THEN \'Parte\'
                        WHEN `type` = 1 THEN \'Comodity\'
                        WHEN `type` = 2 THEN \'Set\'
                        END AS `type`,
                    `date_added`
                    FROM `dss_quotes_item` Where `active` = 0';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_rows_form_set(){
        $query = 'SELECT * FROM `dss_quotes_item` WHERE type != 3 and `active` =  1';
        return ($rs = $this->sql->select($query,array())) ? $rs : false ;
    }
    function get_row($id){
        $query = 'SELECT
                    `id`,
                    `number_part`,
                    FORMAT(qty, \'en_US\') AS `qty`,
                    `style`,
                    `resistance`,
                    UPPER(`flute`) as `flute`,
                    `dice`,
                    CASE
                        WHEN `dice` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `dice_name`,
                    `trap`,
                    CASE
                        WHEN `trap` = 1 THEN \'Si\'
                        Else \'No\' END
                        AS `trap_name`,
                    `price`,
                    `comments`,
                    `description`,
                    `special`,
                    `active`,
                    CASE WHEN `active` = 1 THEN \'Activo\' Else \'Inactivo\' END AS `active_name`,
                    `type`,
                    `client`,
                    CASE
                        WHEN `type` = 0 THEN \'Parte\'
                        WHEN `type` = 1 THEN \'Comodity\'
                        WHEN `type` = 2 THEN \'Set\'
                        WHEN `type` = 3 THEN \'Tooling\'
                        END AS `type_name`,
                    `date_added`
                    FROM `dss_quotes_item` WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }
    function get_row_compare($id){
        $query = 'SELECT
                    `id`,
                    `number_part`,
                    `qty`,
                    `style`,
                    `resistance`,
                    `flute`,
                    `dice`,
                    `trap`,
                    `price`,
                    `comments`,
                    `description`,
                    `special`,
                    `active`,
                    `type`,
                    `client`,
                    `date_added`
                    FROM `dss_quotes_item` WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }
    function name_number_part($number_part){
        $query = 'SELECT
                    *,
                    CASE
                    WHEN `type` = 0 THEN \'Parte\'
                    WHEN `type` = 1 THEN \'Comodity\'
                    WHEN `type` = 2 THEN \'Set\'
                    WHEN `type` = 3 THEN \'Tooling\'
                    END AS `type_name`
                     FROM `dss_quotes_item` WHERE `number_part` LIKE ? and `active` = 1 ORDER BY `id` DESC limit 10';
        $params = [$number_part];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
   


    function add(){
        $query = 'INSERT INTO
                    `dss_quotes_item`(
                        `number_part`,
                        `style`,
                        `resistance`,
                        `flute`,
                        `dice`,
                        `trap`,
                        `price`,
                        `comments`,
                        `description`,
                        `special`,
                        `type`,
                        `client`
                        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->number_part,
            $this->style,
            $this->resistance,
            $this->flute,
            $this->dice,
            $this->trap,
            $this->price,
            $this->comments,
            $this->description,
            $this->special,
            $this->type,
            $this->client
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function update(){
        $query='UPDATE `dss_quotes_item`
                        SET
                        `number_part`=?,
                        `style`=?,
                        `resistance`=?,
                        `flute`=?,
                        `dice`=?,
                        `trap`=?,
                        `price`=?,
                        `comments`=?,
                        `description`=?,
                        `special`=?,
                        `type`=?,
                        `client`=?
                        WHERE
                        `id`=?';
        $params=[
            $this->number_part,
            $this->style,
            $this->resistance,
            $this->flute,
            $this->dice,
            $this->trap,
            $this->price,
            $this->comments,
            $this->description,
            $this->special,
            $this->type,
            $this->client,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;

    }
    public function update_status(){
        $query='UPDATE
                `dss_quotes_item`
                SET
                `active`=?
                WHERE `id`=?;
                ';
        $params=[
            $this->active,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }




}