<?php
class DicesFailModel{
    public $id;
    public $type;
    public $description;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function get_rows(){
        $query='SELECT * FROM `dss_dices_fail`';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_descriptions($type){
        $query = 'SELECT * FROM `dss_dices_fail` WHERE `type` = ?;';
        $params = [
            $type
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }






   }
