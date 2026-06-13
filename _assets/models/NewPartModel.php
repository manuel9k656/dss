<?php
class NewPartModel{
    public $id;
    public $number_part;
    public $client;
    public $client_type;
    public $is_fsc;
    public $cost_mp;
    public $Internal_measures_width;
    public $Internal_measures_length;
    public $Internal_measures_high;
    public $assemble;
    public $print;
    public $ink;
    public $cavity;
    public $resistance;
    public $flute;
    public $special;
    public $volume;
    public $volumen_mounth;
    public $route;
    public $std_pack;
    public $pallet_height;
    public $pallet_size	;
    public $pallet_type;
    public $pallet_columns;
    public $tied_up;
    public $protection_bell;
    public $movie_plastic;
    public $belt;
    public $tooling;
    public $style;
    public $speed_first;
    public $person_first;
    public $speed_second;
    public $person_second;
    public $comments;
    public $description;
    public $date_promise;
    public $date_added;
    public $date_finish;
    public $date_canceled;
    public $master;
    public $np_dos;
    public $type;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    public function get_rows(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    t5.`changes`
                    FROM `dss_new_part`t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_part_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_part_history` GROUP by `number_part_id`) t5 ON t1.`id` =t5.`number_part_id` 
                    WHERE t1.`active`=1;';
        return $this->sql->select($query,array());
    }
    public function get_rows_active(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`volume`,
                    t1.`cost_mp`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    DATEDIFF(t1.`date_promise`, NOW()) AS `days_to_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t1.`is_fsc`,
                    t1.`type`,
                    IFNULL(t2.`activities`,0) AS `activities` ,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    t5.`changes`,
                    FORMAT((t1.`cost_mp` * t1.`volume`), 2, \'en_US\') AS `sale_possible`,
                    (IFNULL(t2.`activities`, 0) - IFNULL(t4.`activities_cancel`, 0)) `total_activities`,
                    IF( (IFNULL(t2.`activities`, 0) - IFNULL(t4.`activities_cancel`, 0)) = 0, \'0\', ROUND( ((IFNULL(t3.`activities_complete`,0) * 100)/ (IFNULL(t2.`activities`, 0) - IFNULL(t4.`activities_cancel`, 0))),0)) AS `porcent`
                    FROM `dss_new_part`t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,IFNULL(COUNT(*),0) AS `activities_cancel` FROM `dss_new_part_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_part_history` GROUP by `number_part_id`) t5 ON t1.`id` =t5.`number_part_id`
                    WHERE t1.`active`=1 and t1.`type` IN (0,1,2)  HAVING `porcent` != 100';
        return $this->sql->select($query,array());
    }
    public function get_rows_deliver(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`volume`,
                    t1.`cost_mp`,
                    DATE_FORMAT(t1.`date_added`, \'%Y-%m-%d\') `date_added`,
                    t1.`date_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t1.`is_fsc`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    t5.`changes`
                    FROM `dss_new_part`t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_part_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_part_history` GROUP by `number_part_id`) t5 ON t1.`id` =t5.`number_part_id`
                    WHERE t1.`active`=1 HAVING (t2.`activities` = (`complete`+`cancel`))';
        return $this->sql->select($query,array());
    }
    public function get_rows_canceled(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    t1.`date_canceled`,
                    t1.`number_part`,
                    t1.`master`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    t5.`changes`
                    FROM `dss_new_part`t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_part_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_part_history` GROUP by `number_part_id`) t5 ON t1.`id` =t5.`number_part_id` 
                    WHERE t1.`active`=2;';
        return $this->sql->select($query,array());
    }

    public function get_rows_on_hold(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    t1.`date_canceled`,
                    t1.`number_part`,
                    t1.`master`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    t5.`changes`
                    FROM `dss_new_part`t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_cancel` FROM `dss_new_part_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN  (SELECT count(*) as `changes`,`number_part_id` FROM `dss_new_part_history` GROUP by `number_part_id`) t5 ON t1.`id` =t5.`number_part_id` 
                    WHERE t1.`active`=3;';
        return $this->sql->select($query,array());
    }


    public function get_rows_finish(){
        $query = 'SELECT 
                    t1.`id`,
                    t1.`client`,
                    t1.`date_added`,
                    t1.`date_finish`,
                    t1.`date_promise`,
                    t1.`number_part`,
                    t1.`master`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`
                    FROM `dss_new_part`t1 
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    WHERE t1.`active`=0;';
        return $this->sql->select($query,array());
    }

    public function get_row($id){
        $query = 'SELECT 
                    t1.`id`,
                    t1.`number_part`,
                    t1.`client`,
                    t1.`client_type`,
                    t1.`is_fsc`,
                    CASE t1.is_fsc
                        WHEN 0 THEN \'STD\'
                        WHEN 1 THEN \'FSC\'
                    END AS `fsc`,
                    t1.`cost_mp`,
                    t1.`Internal_measures_width`,
                    t1.`Internal_measures_length`,
                    t1.`Internal_measures_high`,
                    t1.`assemble`,
                    t1.`print`,
                    CASE t1.print
                        WHEN 1 THEN \'Si\'
                        WHEN 2 THEN \'NO\'
                        WHEN 3 THEN \'EMBOSS\'
                        ELSE \'\'
                    END AS `print_state`,
                    t1.`ink`,
                    t1.`cavity`,
                    t1.`resistance`,
                    t1.`flute`,
                    t1.`special`,
                    t1.`volume`,
                    t1.`volumen_mounth`,
                    t1.`route`,
                    t1.`std_pack`,
                    t1.`pallet_height`,
                    t1.`pallet_size`,
                    t1.`pallet_type`,
                    t1.`pallet_columns`,
                    t1.`tied_up`,
                    t1.`protection_bell`,
                    t1.`movie_plastic`,
                    t1.`belt`,
                    t1.`tooling`,
                    t1.`style`,
                    t1.`speed_first`,
                    t1.`person_first`,
                    t1.`speed_second`,
                    t1.`person_second`,
                    t1.`comments`,
                    t1.`description`,
                    t1.`date_promise`,
                    t1.`date_finish`,
                    t1.`date_canceled`,
                    t1.`date_added`,
                    t1.`active`,
                    t1.`master`,
                    t1.`np_dos`,
                    t1.`type`,
                    t2.`activities`,
                    IFNULL(t3.`activities_complete`,0)AS `complete`
                    FROM `dss_new_part`t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    WHERE t1.`id`=?;';
        $params=[
            $id
        ];
        return ($rs= $this->sql->select($query,$params))?$rs[0]:false;
    }
    public function folloup_check($id,$station){
        $query = 'UPDATE `dss_new_part` SET '.$station.' =1 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    function save_design() {
        $query =   'INSERT INTO `dss_new_part`(
                    `number_part`,
                    `client`,
                    `client_type`,
                    `is_fsc`,
                    `cost_mp`,
                    `Internal_measures_width`,
                    `Internal_measures_length`,
                    `Internal_measures_high`,
                    `assemble`,
                    `print`,
                    `ink`,
                    `cavity`,
                    `resistance`,
                    `flute`,
                    `special`,
                    `volume`,
                    `volumen_mounth`,
                    `route`,
                    `std_pack`,
                    `pallet_height`,
                    `pallet_size`,
                    `pallet_type`,
                    `pallet_columns`,
                    `tied_up`,
                    `protection_bell`,
                    `movie_plastic`,
                    `belt`,
                    `tooling`,
                    `style`,
                    `speed_first`,
                    `person_first`,
                    `speed_second`,
                    `person_second`,
                    `comments`,
                    `date_promise`
                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->number_part,
            $this->client,
            $this->client_type,
            $this->is_fsc,
            $this->cost_mp,
            $this->Internal_measures_width,
            $this->Internal_measures_length,
            $this->Internal_measures_high,
            $this->assemble,
            $this->print,
            $this->ink,
            $this->cavity,
            $this->resistance,
            $this->flute,
            $this->special,
            $this->volume,
            $this->volumen_mounth,
            $this->route,
            $this->std_pack,
            $this->pallet_height,
            $this->pallet_size,
            $this->pallet_type,
            $this->pallet_columns,
            $this->tied_up,
            $this->protection_bell,
            $this->movie_plastic,
            $this->belt,
            $this->tooling,
            $this->style,
            $this->speed_first,
            $this->person_first,
            $this->speed_second,
            $this->person_second,
            $this->comments,
            $this->date_promise
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function save_design3() {
        $query =   'INSERT INTO `dss_new_part`(
                    `number_part`,
                    `client`,
                    `client_type`,
                    `is_fsc`,
                    `Internal_measures_width`,
                    `Internal_measures_length`,
                    `Internal_measures_high`,
                    `assemble`,
                    `print`,
                    `ink`,
                    `cavity`,
                    `resistance`,
                    `flute`,
                    `special`,
                    `route`,
                    `tooling`,
                    `style`,
                    `comments`,
                    `description`,
                    `type`
                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->number_part,
            $this->client,
            $this->client_type,
            $this->is_fsc,
            $this->Internal_measures_width,
            $this->Internal_measures_length,
            $this->Internal_measures_high,
            $this->assemble,
            $this->print,
            $this->ink,
            $this->cavity,
            $this->resistance,
            $this->flute,
            $this->special,
            $this->route,
            $this->tooling,
            $this->style,
            $this->comments,
            $this->description,
            $this->type
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }


    function save_design2() {
        $query =   'INSERT INTO `dss_new_part`(
                    `number_part`,
                    `client`,
                    `client_type`,
                    `cost_mp`,
                    `volume`,
                    `volumen_mounth`,
                    `std_pack`,
                    `style`,
                    `comments`,
                    `date_promise`,
                    `type`
                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->number_part,
            $this->client,
            $this->client_type,
            $this->cost_mp,
            $this->volume,
            $this->volumen_mounth,
            $this->std_pack,
            $this->style,
            $this->comments,
            $this->date_promise,
            $this->type
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }



    function save_design0() {
        $query =   'INSERT INTO `dss_new_part`(
                    `number_part`,
                    `client`,
                    `client_type`,
                    `is_fsc`,
                    `cost_mp`,
                    `Internal_measures_width`,
                    `Internal_measures_length`,
                    `Internal_measures_high`,
                    `assemble`,
                    `print`,
                    `ink`,
                    `cavity`,
                    `resistance`,
                    `flute`,
                    `special`,
                    `volume`,
                    `volumen_mounth`,
                    `route`,
                    `std_pack`,
                    `pallet_height`,
                    `pallet_size`,
                    `pallet_type`,
                    `pallet_columns`,
                    `tied_up`,
                    `protection_bell`,
                    `movie_plastic`,
                    `belt`,
                    `tooling`,
                    `style`,
                    `comments`,
                    `description`,
                    `date_promise`,
                    `type`
                    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->number_part,
            $this->client,
            $this->client_type,
            $this->is_fsc,
            $this->cost_mp,
            $this->Internal_measures_width,
            $this->Internal_measures_length,
            $this->Internal_measures_high,
            $this->assemble,
            $this->print,
            $this->ink,
            $this->cavity,
            $this->resistance,
            $this->flute,
            $this->special,
            $this->volume,
            $this->volumen_mounth,
            $this->route,
            $this->std_pack,
            $this->pallet_height,
            $this->pallet_size,
            $this->pallet_type,
            $this->pallet_columns,
            $this->tied_up,
            $this->protection_bell,
            $this->movie_plastic,
            $this->belt,
            $this->tooling,
            $this->style,
            $this->comments,
            $this->description,
            $this->date_promise,
            $this->type
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function upload_master($id){
        $query = 'UPDATE `dss_new_part` SET `master` =1 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    public function cancel_part($id){
        $query = 'UPDATE `dss_new_part` SET `date_canceled`=NOW(),`active` =2 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function reopen_part($id){
        $query = 'UPDATE `dss_new_part` SET `active`=1 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function on_hold_part($id){
        $query = 'UPDATE `dss_new_part` SET `date_canceled`=NOW(),`active` =3 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function open_part($id){
        $query = 'UPDATE `dss_new_part` SET `date_canceled`=NOW(),`active` =1 WHERE `id` =? ;';
        $params=[
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }
    
    public function update($id,$key,$param){
        $query = 'UPDATE `dss_new_part` SET '.$key. ' =? WHERE `id` =? ;';
        $params=[
            $param,
            $id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function joint_number(){
        $query = 'UPDATE `dss_new_part` SET `np_dos` =? WHERE `id` =? ;';
        $params=[
            $this->np_dos,
            $this->id
        ];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

    public function get_rows_active_activities(){
        $query = 'SELECT
                    t1.`id`,
                    t1.`client`,
                    t1.`date_added`,
                    t1.`date_promise`,
                    DATEDIFF(t1.`date_promise`, NOW()) AS `days_to_promise`,
                    t1.`number_part`,
                    IFNULL(t2.`activities`,0) AS `activities` ,
                    IFNULL(t3.`activities_complete`,0)AS `complete`,
                    IFNULL(t4.`activities_cancel`,0)AS `cancel`,
                    (IFNULL(t2.`activities`, 0) - IFNULL(t4.`activities_cancel`, 0)) `total_activities`,
                    IF( (IFNULL(t2.`activities`, 0) - IFNULL(t4.`activities_cancel`, 0)) = 0, \'0\', ROUND( ((IFNULL(t3.`activities_complete`,0) * 100)/ (IFNULL(t2.`activities`, 0) - IFNULL(t4.`activities_cancel`, 0))),0)) AS `porcent`,
                    t5.secuence,
                    t5.description,
                    t5.status
                    FROM `dss_new_part` t1
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities` FROM `dss_new_part_activities` GROUP by `new_part_id`)t2 ON t1.`id` = t2.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,COUNT(*) AS `activities_complete` FROM `dss_new_part_activities` WHERE `status` = 1 GROUP by `new_part_id`)t3 ON t1.`id` = t3.`new_part_id`
                    LEFT JOIN(SELECT `new_part_id`,IFNULL(COUNT(*),0) AS `activities_cancel` FROM `dss_new_part_activities` WHERE `status` = 2 GROUP by `new_part_id`)t4 ON t1.`id` = t4.`new_part_id`
                    LEFT JOIN `dss_new_part_activities` t5 on t1.id = t5.new_part_id
                    WHERE t1.`active`=1 and t1.`type` IN (0,1,2) HAVING `porcent` != 100
                    ORDER BY `total_activities` DESC, t5.`secuence`  ASC';
        return $this->sql->select($query,array());
    }


}