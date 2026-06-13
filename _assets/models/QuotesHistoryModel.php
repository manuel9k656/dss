<?php
class QuotesHistoryModel{
    public $id;
    public $quote_id;
    public $quote_item_id;
    public $field;
    public $old;
    public $new;
    public $staff_user_id;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add(){
        $query = 'INSERT INTO
                    `dss_quote_history`(
                     `quote_id`,
                     `field`,
                     `old`,
                     `new`,
                     `staff_user_id`
                     ) VALUES (?,?,?,?,?)';
        $params = [
            $this->quote_id,
            $this->field,
            $this->old,
            $this->new,
            $this->staff_user_id,
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }
    function add_element(){
        $query = 'INSERT INTO
                    `dss_quote_history`(
                     `quote_item_id`,
                     `field`,
                     `old`,
                     `new`,
                     `staff_user_id`
                     ) VALUES (?,?,?,?,?)';
        $params = [
            $this->quote_item_id,
            $this->field,
            $this->old,
            $this->new,
            $this->staff_user_id,
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }




}