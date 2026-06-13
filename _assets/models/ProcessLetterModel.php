<?php
class ProcessLetterModel{
    public $id;
    public $number_part_id ;
    public $machinery_id;
    public $comment;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add($number_part_id,$machinery_id,$comment) {
        $query = 'INSERT INTO
                    `dss_process_letter`(
                        `number_part_id`,
                        `machinery_id`,
                        `comment`
                        ) VALUES (?,?,?)';
        $params=[
            $number_part_id,
            $machinery_id,
            $comment
        ];
        return $this->sql->insert($query,$params);
    }
    function get_row($number_part_id,$machinery){
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`machinery_id`,
                    t1.comment,
                    t1.`date_added`,
                    t2.indicator_id,
                    t3.name,
                    t2.value
                    FROM `dss_process_letter` t1
                    LEFT JOIN `dss_process_letter_number_part` t2 ON t1.id =t2.letter_id
                    LEFT JOIN `dss_process_letter_indicator` t3 ON t2.indicator_id = t3.id
                    WHERE t1.number_part_id = ? and t1.machinery_id = ?;';
        $params=[$number_part_id,$machinery];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;

    }

    function exist_letter($number_part_id,$machinery){
        $query = 'SELECT
                    t1.`id`,
                    t1.`number_part_id`,
                    t1.`machinery_id`,
                    t1.comment,
                    t1.`date_added`
                    FROM `dss_process_letter` t1
                    WHERE t1.number_part_id = ? and t1.machinery_id = ?;';
        $params=[$number_part_id,$machinery];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;

    }
    function update($number_part_id,$machinery,$comment){
        $query = 'UPDATE `dss_process_letter` SET `comment`=? WHERE `number_part_id` = ? AND `machinery_id` = ?';
        $params=[$comment,$number_part_id,$machinery];
        return ($rs=$this->sql->update($query,$params)) ? $rs : false ;
    }

}