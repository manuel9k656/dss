<?php
class NewPartRelationsModel{
    public $id;
    public $new_part_father_id;
    public $new_part_sun_id;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }



    function add($new_part_father_id,$new_part_sun_id){
        $query = 'INSERT INTO `dss_new_part_relations`(
                                `new_part_father_id`,
                                `new_part_sun_id`
                                )VALUES (?,?)';
        $params = [
            $new_part_father_id,
            $new_part_sun_id
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function get_elements($id){
        $query = 'SELECT
                    t1.new_part_father_id,
                    t1.`new_part_sun_id`,
                    t2.`number_part`,
                    t2.`client`,
                    t2.`client_type`,
                    t2.`is_fsc`,
                    CASE t2.is_fsc
                        WHEN 0 THEN \'STD\'
                        WHEN 1 THEN \'FSC\'
                    END AS `fsc`,
                    t2.`cost_mp`,
                    t2.`Internal_measures_width`,
                    t2.`Internal_measures_length`,
                    t2.`Internal_measures_high`,
                    t2.`assemble`,
                    t2.`print`,
                    CASE t2.print
                        WHEN 1 THEN \'Si\'
                        WHEN 2 THEN \'NO\'
                        WHEN 3 THEN \'EMBOSS\'
                        ELSE \'\'
                    END AS `print_state`,
                    t2.`ink`,
                    t2.`cavity`,
                    t2.`resistance`,
                    t2.`flute`,
                    t2.`special`,
                    t2.`volume`,
                    t2.`volumen_mounth`,
                    t2.`route`,
                    t2.`std_pack`,
                    t2.`pallet_height`,
                    t2.`pallet_size`,
                    t2.`pallet_type`,
                    t2.`pallet_columns`,
                    t2.`tied_up`,
                    t2.`protection_bell`,
                    t2.`movie_plastic`,
                    t2.`belt`,
                    t2.`tooling`,
                    t2.`style`,
                    t2.`comments`,
                    t2.`description`,
                    t2.`date_promise`,
                    t2.`date_finish`,
                    t2.`date_canceled`,
                    t2.`date_added`,
                    t2.`active`,
                    t2.`master`,
                    t2.`np_dos`,
                    t2.`type`
                    FROM `dss_new_part_relations` t1
                    LEFT JOIN `dss_new_part` t2 ON t1.new_part_sun_id = t2.id
                    WHERE t1.`new_part_father_id` = ?;';
        $params = [
            $id,
        ];
        return ($rs= $this->sql->select($query,$params)) ? $rs : false;
    }



}