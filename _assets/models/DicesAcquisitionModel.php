<?php
class DicesAcquisitionModel{
    public $id;
    public $dice_id;
    public $date_acquisition;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add($dice_id,$date_acquisition){
        $query='INSERT INTO `dss_dices_tarps_acquisition`(`dice_id`,`date_acquisition`)
                VALUES (?,?);';
        $params=[
            $dice_id,
            $date_acquisition
        ];
        return ($rs =$this->sql->insert($query,$params)) ? $rs : false ;
    }
    function get_row($dice_id){
        $query = 'SELECT `date_acquisition` FROM `dss_dices_tarps_acquisition` WHERE `dice_id` =?';
        $params = [$dice_id];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function delete($id) {
        $query = 'DELETE FROM `dss_dices_tarps_acquisition` WHERE `dice_id` = ?;';
        $params = [
            $id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }
}
