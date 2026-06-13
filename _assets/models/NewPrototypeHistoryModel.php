<?php
class NewPrototypeHistoryModel{
    public $id;
    public $number_part_id;
    public $field;
    public $old;
    public $new;
    public $staff_user_id;
    public $comment;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function add($number_part_id,$field,$old,$new,$staff_user_id,$comment) {
        $query = 'INSERT INTO
                    `dss_new_prototype_history`(
                        `number_part_id`,
                        `field`,
                        `old`,
                        `new`,
                        `staff_user_id`,
                        `comment`
                    ) VALUES (?,?,?,?,?,?);';

        $params = [
            $number_part_id,
            $field,
            $old,
            $new,
            $staff_user_id,
            $comment
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }


    public function get_row_number_part($id){
        $query = 'SELECT `field` FROM `dss_new_prototype_history` WHERE `number_part_id` = ?';
        $params=[
            $id
        ];
        return $this->sql->select($query,$params);
    }
    public function get_rows(){
        $query = 'SELECT
                    t1.*,
                    t2.`number_part`,
                    CONCAT(t3.`name`, \' \', t3.`last_name`) `staff_user`
                    FROM `dss_new_prototype_history` t1
                    LEFT JOIN `dss_new_prototype` t2 ON t1.number_part_id = t2.id
                    LEFT JOIN `dss_staff_users` t3 ON t1.staff_user_id = t3.id
                    ';
        return $this->sql->select($query,array());
    }
}