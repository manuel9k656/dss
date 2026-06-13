<?php
class FluteThicknessModel{
    public $id;
    public $flute;
    public $thickness;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query='SELECT * FROM `dss_flute_thickness`';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT * FROM `dss_flute_thickness` WHERE `id`= ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    function add(){
        $query='INSERT INTO `dss_flute_thickness`(`flute`,`thickness`) VALUES (?,?);';
         $params=[
            $this->flute,
            $this->thickness,
        ];
            return ($this->sql->insert($query,$params)) ? true : false ;
    }

    function update(){
        $query='UPDATE `dss_flute_thickness`
                SET
                `flute`=?,
                `thickness`=?
                WHERE `id`=?';
        $params=[
            $this->flute,
            $this->thickness,
            $this->id,
        ];
        return ($this->sql->UPDATE($query,$params)) ? true : false ;

    }

    function delete($id){
        $query='DELETE FROM `dss_flute_thickness` WHERE `id` = ?';
        $params =[
            $id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }




}
