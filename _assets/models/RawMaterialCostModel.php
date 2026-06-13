<?php
class RawMaterialCostModel{
    public $id;
    public $provider_id;
    public $wall;
    public $resistance;
    public $msf_1;
    public $msf_2;
    public $msf_3;
    public $date_added;


    function __construct() {

    }

    function all_resistences(){
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dos');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
        $query = 'SELECT `resistance` FROM `dlc_raw_material_cost` GROUP By `resistance`
        ';
        return $rs= $this->sql->select($query,array());
    }

    function get_rows_gp() {
        $query = 'SELECT 
                    t1.* ,
                    t2.name
                    FROM `dlc_raw_material_cost` t1
                    LEFT JOIN `dlc_providers` t2 ON t1.`provider_id`= t2.provider_id
                    WHERE t1.`provider_id` = 1';
        return $this->sql->select($query,array());
    }


    public function get_row($id){
        $query='SELECT * FROM `dlc_raw_material_cost` WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }


    public function update(){
        $query='UPDATE
                    `dlc_raw_material_cost`
                SET
                `msf_1`=?,
                `msf_2`=?,
                `msf_3`=?
                WHERE `id` = ?;
                ';
        $params=[
            $this->msf_1,
            $this->msf_2,
            $this->msf_3,
            $this->id,
        ];
        return ($this->sql->update($query,$params)) ? true : false ;

    }

}