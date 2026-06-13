<?php
class TypesModel{
    public $id;
    public $name;
    public $last_name;
    public $last_name2;
    public $email;
    public $password;
    public $departamen_id;
    public $clock;
    public $active;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }



}