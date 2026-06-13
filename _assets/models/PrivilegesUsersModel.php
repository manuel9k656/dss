<?php
class PrivilegesUsersModel{
    public $id;
    public $permission_id;
    public $staff_user_id;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                 * FROM `dss_permissions_users`
        ';
        $params = [];
        
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function delete_user_permissions() {
        $query = 'DELETE FROM `dss_permissions_users` WHERE `staff_user_id` = ?;';
        $params = [
            $this->staff_user_id
        ];
        return ($this->sql->delete($query,$params)) ? true : false ;
    }

    function add() {
        $query = 'INSERT INTO `dss_permissions_users`(`permission_id`, `staff_user_id`, `date_added`) VALUES (?,?,NOW());';
        $params = [
            $this->permission_id,
            $this->staff_user_id
        ];
        
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }


    function check_privileges() {
        $query = 'SELECT
                    t1.*
                FROM
                    `dss_permissions_users` t1
                    LEFT JOIN `dss_permissions` t2 ON t1.`permission_id` = t2.`id`
                WHERE
                    t1.`permission_id` = ? AND
                    t1.`staff_user_id` = ? AND
                    t2.`status` = 1
                LIMIT 1;';
        $params = [
            $this->permission_id,
            $this->staff_user_id
        ];

        
        return ($this->sql->select($query,$params)) ? true : false ;
    }
}