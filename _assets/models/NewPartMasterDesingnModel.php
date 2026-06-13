<?php
class NewPartMasterDesingnModel{
    public $id;
    public $id_new_part_activity;
    public $new_part_id;
    public $name;
    public $staff_user_id;
    public $date_added;
    public $status;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    public function get_rows($id){
        $query = 'SELECT * FROM `dss_new_part_master_desingn` WHERE `id_new_part_activity` = ? AND `status` = 1;';
        $params=[
            $id
        ];
        return ($rs= $this->sql->select($query,$params)) ? $rs : false;
    }

    public function add($id,$staff_user_id){
        $query = 'INSERT INTO `dss_new_part_master_desingn`( `id_new_part_activity`,`staff_user_id`) VALUES (?,?)';
        $params=[
            $id,
            $staff_user_id
        ];
        return($rs =$this->sql->insert($query,$params)) ? $rs : null;
    }
    function change_status($id){
        $query='UPDATE
                `dss_new_part_master_desingn` SET
                `status`=0
                WHERE `id`= ?';
        $params=[
            $id
        ];
        return($this->sql->update($query,$params)) ? true : false ;
   }
   function update_name($name,$id){
    $query='UPDATE
            `dss_new_part_master_desingn` SET
            `name`=?
            WHERE `id`= ?';
    $params=[
        $name,
        $id
    ];
    return($this->sql->update($query,$params)) ? true : false ;
}


}