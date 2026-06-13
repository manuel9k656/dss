<?php
class UsersModel{
    public $id;
    public $name;
    public $last_name;
    public $last_name2;
    public $email;
    public $password;
    public $departamen_id;
    public $clock;
    public $active;
    public $department_id;
    public $sql;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                t1.`id`,
                t1.`name`,
                t1.`last_name`,
                t1.`last_name2`,
                CONCAT_WS(\' \',
                CONCAT(UPPER(SUBSTRING(t1.`name`, 1, 1)), LOWER(SUBSTRING(t1.`name`, 2))),
                CONCAT(UPPER(SUBSTRING(t1.`last_name`, 1, 1)), LOWER(SUBSTRING(t1.`last_name`, 2))),
                CONCAT(UPPER(SUBSTRING(t1.`last_name2`, 1, 1)), LOWER(SUBSTRING(t1.`last_name2`, 2)))
                ) AS `full_name`,
                t1.`email`,
                t1.`password`,
                t1.`department_id`,
                t1.`clock`,
                t1.`active`,
                t1.`outsorsing`,
                t1.`date_added`,
                t1.*,
                t2.`department_name`
                 FROM
                  `dss_staff_users` t1
                  LEFT JOIN `dss_departments` t2 ON t1.`department_id` = t2.`id`
                  WHERE t1.`active`= 1
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    function get_tecnicals(){
        $query = 'SELECT
                    t1.`id` AS asigned_id,
                    UPPER(t1.name) AS name,
                    UPPER(t1.last_name) AS last_name,
                    t2.`department_name`
                 FROM
                  `dss_staff_users` t1
                  LEFT JOIN `dss_departments` t2 ON t1.`department_id` = t2.`id`
                  WHERE t1.`active`= 1 and t2.`id` = 1
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_tecnicals_design(){
        $query = 'SELECT
                    t1.`id` AS asigned_id,
                    UPPER(t1.name) AS name,
                    UPPER(t1.last_name) AS last_name,
                    t2.`department_name`
                 FROM
                  `dss_staff_users` t1
                  LEFT JOIN `dss_departments` t2 ON t1.`department_id` = t2.`id`
                  WHERE t1.`active`= 1 and t2.`id` = 3
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id){
        $query = 'SELECT
                 t1.*,
                 t2.`department_name`
                 FROM
                  `dss_staff_users` t1
                  LEFT JOIN `dss_departments` t2 ON t1.`department_id` = t2.`id`
                WHERE t1.`id` = ?
        ';
        $params = [$id];
        // echo '<pre>';
        //     var_dump($query);
        // die();
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }


    function add(){
        $query = 'INSERT INTO `dss_staff_users`(`name`, `last_name`, `last_name2`, `email`, `password`, `department_id`, `clock`,`date_added`) VALUES (?,?,?,?,?,?,?,NOW());';
        $params = [
            $this->name,
            $this->last_name,
            $this->last_name2,
            $this->email,
            $this->password,
            $this->department_id,
            $this->clock
        ];
        return ($this->sql->insert($query,$params)) ? true : false ;
    }

    function delete(){
        $query = 'DELETE FROM `dss_staff_users` WHERE `id`= ?;';
        $params = [
            $this->id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }

    function where_depart($department_id){
        $query = 'SELECT * FROM `dss_staff_users` WHERE `department_id` = ?';
        $params=[
            $department_id
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    function edit(){
        $query = 'UPDATE
                    `dss_staff_users`
                SET `name`=?,`last_name`=?,`last_name2`=?,`email`=?,`department_id`=?,`clock`=?,`active`=?
                WHERE `id` = ?;';
        $params = [
            $this->name,
            $this->last_name,
            $this->last_name2,
            $this->email,
            $this->department_id,
            $this->clock,
            $this->active,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function update_password(){
       $query = 'UPDATE `dss_staff_users`
                    SET `password`= ?
                    WHERE `id` = ?';
        $params = [
            $this->password,
            $this->id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }


}