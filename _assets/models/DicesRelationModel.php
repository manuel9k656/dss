<?php
class DicesRelationModel{
    public $id;
    public $dice_id;
    public $number_part_id;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add($dice_id,$number_part_id){
        $query='INSERT INTO `dss_dices_tarps_relation`(`dice_id`,`number_part_id`)
                VALUES (?,?);';
        $params=[
            $dice_id,
            $number_part_id
        ];
        return ($rs =$this->sql->insert($query,$params)) ? $rs : false ;
    }
    function get_row($id){
        $query = 'SELECT * FROM `dss_dices_tarps_relation` WHERE `dice_id`= ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function delete($id) {
        $query = 'DELETE FROM `dss_dices_tarps_relation` WHERE `dice_id` = ?;';
        $params = [
            $id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }
}
