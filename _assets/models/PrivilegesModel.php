<?php
class PrivilegesModel{
    public $id;
    public $description;
    public $department_id;
    public $status;
    public $date_added;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows(){
        $query = 'SELECT
                 t1.*,
                 t2.`department_name`
                 FROM `dss_permissions` t1
                 LEFT JOIN `dss_departments` t2 ON t1.department_id=t2.id
        ';
        $params = [];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_row($id) {
        $query = 'SELECT
                    t1.*,
                    t2.`department_name`
                FROM
                    `dss_permissions` t1
                    LEFT JOIN `dss_departments` t2 ON t1.`department_id` = t2.`id`
                WHERE
                    t1.`id` = ?
                LIMIT 1;';

        
        return ($rs=$this->sql->select($query,array($id))) ? $rs[0] : false ;
    }

    function getPermissionsUsers($staff_user_id) {
        $query = 'SELECT
                    t1.*,
                    t2.`permission_id`,
                    t3.`department_name`
                FROM
                    `dss_permissions` t1
                    LEFT JOIN (SELECT `permission_id` FROM `dss_permissions_users` WHERE `staff_user_id` = ?) t2 ON t1.`id` = t2.`permission_id`
                    LEFT JOIN `dss_departments` t3 ON t1.`department_id` = t3.`id`;';
        $params = [
            $staff_user_id
        ];
        
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    function add() {
        $query = 'INSERT INTO
                    `dss_permissions`(
                        `description`,
                        `department_id`,
                        `status`,
                        `date_added`
                    ) VALUES (?,?,?,NOW())';
        $params = [
            $this->description,
            $this->department_id,
            $this->status
        ];
        
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function update() {
        $query = 'UPDATE `dss_permissions` SET `description`=?,`department_id`=?,`status`=? WHERE `id` = ?;';
        $params = [
            $this->description,
            $this->department_id,
            $this->status,
            $this->id
        ];
        
        return ($this->sql->update($query,$params)) ? true : false ;
    }
}