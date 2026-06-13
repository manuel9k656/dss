<?php
class DicesModel{
    public $id;
    public $number_part;
    public $number_part_id;
    public $revision;
    public $type;
    public $client;
    public $location;
    public $owner;
    public $status;
    public $comments;
    public $date_acquisition;
    public $sql;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows($status){
        $query='SELECT
                    t1.`id`,
                    t1.`number_part`,
                    t1.`revision`,
                    t1.`type`,
                    t1.`client`,
                    t1.`location`,
                    t1.`owner`,
                    t1.`status`,
                    t1.`comments`,
                    t2.`number_part` as `number_part_dos`,
                    t2.`cavity`,
                    t3.`hits`,
                    t4.`number_part_id`,
                    t5.`date_acquisition`
                    FROM `dss_dices_tarps` t1
                    LEFT JOIN `dss_dices_tarps_relation`t4 on t1.`id` = t4.`dice_id`
                    LEFT JOIN (SELECT `dice_id`,MAX(`date_acquisition`) AS `date_acquisition` FROM `dss_dices_tarps_acquisition` GROUP BY `dice_id`)t5 on t1.`id` = t5.`dice_id`
                    LEFT JOIN dos.`dlc_parts`t2 ON t4.`number_part_id` = t2.`number_part_id`
                    LEFT JOIN (SELECT `number_part_id`, sum(`qty`) as `hits` FROM dos.`dlc_inventories_wip` WHERE `location_id` = 59 and `rejected` = 0 GROUP BY `number_part_id`) t3 ON t2.`number_part_id` = t3.`number_part_id`
                    WHERE t1.active = 1 AND t1.`status` IN '. $status .' ;';

        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT * FROM `dss_dices_tarps` WHERE `id`= ?';
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    function add(){
        $query='INSERT INTO `dss_dices_tarps`(`number_part`,`revision`, `type`, `client`, `location`,`owner`, `status`, `comments`, `date_added`)
                VALUES (?,?,?,?,?,?,?,?,NOW());';
        $params=[
            $this->number_part,
            $this->revision,
            $this->type,
            $this->client,
            $this->location,
            $this->owner,
            $this->status,
            $this->comments,
        ];
        return ($rs =$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function update(){
        $query='UPDATE
                `dss_dices_tarps`
                SET
                `number_part`=?,
                `revision`=?,
                `type`=?,
                `client`=?,
                `location`=?,
                `owner`=?,
                `comments`=?
                WHERE `id` =?;';
        $params=[
            $this->number_part,
            $this->revision,
            $this->type,
            $this->client,
            $this->location,
            $this->owner,
            $this->comments,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function delete_dice(){
        $query='UPDATE
                `dss_dices_tarps`
                SET
                `active`=0
                WHERE `id` =?;';
        $params=[
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function update_status_dice(){
        $query='UPDATE
                `dss_dices_tarps`
                SET
                `status`=?
                WHERE `id` =?;';
        $params=[
            $this->status,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function date_update(){
        $query='UPDATE
                `dss_dices_tarps`
                SET
                `date_acquisition`=?
                WHERE `id` =?;';
        $params=[
            $this->date_acquisition,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function status_rep(){
        $query='UPDATE
                `dss_dices_tarps`
                SET
                `status`="1"
                WHERE `id` =?;';
        $params=[
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }
    public function status_finish(){
        $query='UPDATE
                `dss_dices_tarps`
                SET
                `status`="3"
                WHERE `id` =?;';
        $params=[
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function get_descriptions($type){
        $query = 'SELECT * FROM `dss_dices_tarps` WHERE `type` = ? and active = 1;';
        $params = [
            $type
        ];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
}
