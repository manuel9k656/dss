<?php
class ProcessLetterHistoryModel{
    public $id;
    public $letter_id;
    public $number_part_id;
    public $indicator_id;
    public $value;
    public $staff_user_id;
    public $comment;
    public $date_added;
    public $number_history;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add() {
        $query = 'INSERT INTO
                    `dss_process_letter_history`(
                        `letter_id`,
                        `number_part_id`,
                        `indicator_id`,
                        `value`,
                        `staff_user_id`,
                        `comment`,
                        `number_history`
                        ) VALUES (?,?,?,?,?,?,?)';
        $params=[
            $this->letter_id,
            $this->number_part_id,
            $this->indicator_id,
            $this->value,
            $this->staff_user_id,
            $this->comment,
            $this->number_history
        ];
        return $this->sql->insert($query,$params);
    }
    function last_key($letter_id){
        $query = 'SELECT `letter_id`, MAX(`number_history`) as `last_key` FROM `dss_process_letter_history` WHERE `letter_id` = ? ORDER BY `id` DESC';
        $params=[$letter_id];
        return ($rs=$this->sql->select($query,$params)) ? $rs[0] : false ;

    }

    


}