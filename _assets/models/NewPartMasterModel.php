<?php
class NewPartMasterModel{
    public $id;
    public $number_part;
    public $name;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    public function get_rows($id){
        $query = 'SELECT * FROM `dss_new_part_master` WHERE `number_part_id` = ? AND `status` = 1;';
        $params=[
            $id
        ];
        return ($rs= $this->sql->select($query,$params)) ? $rs : false;
    }

    public function add($id){
        $query = 'INSERT INTO `dss_new_part_master`( `number_part_id`) VALUES (?)';
        $params=[
            $id
        ];
        return($rs =$this->sql->insert($query,$params)) ? $rs : null;
    }
    function change_status($id){
        $query='UPDATE
                `dss_new_part_master` SET
                `status`=0
                WHERE `id`= ?';
        $params=[
            $id
        ];
        return($this->sql->update($query,$params)) ? true : false ;
   }
   function update_name($name,$id){
        $query='UPDATE
                `dss_new_part_master` SET
                `name`=?
                WHERE `id`= ?';
        $params=[
            $name,
            $id
        ];
        return($this->sql->update($query,$params)) ? true : false ;
    }


}