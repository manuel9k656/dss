<?php
class NewClientsModel{
    private $sql;
    public $client_id;
    public $name;
    public $razon_social;
    public $telephone;
    public $address;
    public $address2;
    public $city;
    public $state;
    public $zip_code;
    public $email;
    public $active;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows() {
        $query = 'SELECT `client_id`,
                         `name`,
                         `razon_social`,
                         `telephone`,
                         `address`,
                         `address2`,
                         `city`,
                         `state`,
                         `zip_code`,
                         `email`,
                         `active`,
                         `date_added` FROM `dss_clients`';
        return $this->sql->select($query,array());
    }

    
    function get_row($id) {
        $query = 'SELECT `client_id`,
                         `name`,
                         `razon_social`,
                         `telephone`,
                         `address`,
                         `address2`,
                         `city`,
                         `state`,
                         `zip_code`,
                         `email`,
                         `active`,
                         `date_added` FROM `dss_clients`
                         Where `client_id` = ?;';
        return $this->sql->select($query,array($id))[0];
    }

    function activate($id) {
        $query = 'UPDATE `dlc_clients` SET `active`= 1 WHERE `client_id` = ?;';
        return ($this->sql->update($query,array($id))) ? true : false ;
    }

    function deactivate($id) {
        $query = 'UPDATE `dlc_clients` SET `active`= 0 WHERE `client_id` = ?;';
        return ($this->sql->update($query,array($id))) ? true : false ;
    }

    function add() {
        $query = 'INSERT INTO
                    `dss_clients`(
                        `name`, `razon_social`, `telephone`, `address`, `address2`, `city`, `state`, `zip_code`, `email`)
                VALUES (?,?,?,?,?,?,?,?,?);';

        $params = [
            $this->name,
            $this->razon_social,
            $this->telephone,
            $this->address,
            $this->address2,
            $this->city,
            $this->state,
            $this->zip_code,
            $this->email
        ];

        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function update() {
        $query = 'UPDATE
                    `dss_clients`
                SET
                    `name`=?,
                    `razon_social`=?,
                    `telephone`=?,
                    `address`=?,
                    `address2`=?,
                    `city`=?,
                    `state`=?,
                    `zip_code`=?,
                    `email`=?
                WHERE
                    `client_id` = ?
                ;';

        $params = [
            $this->name,
            $this->razon_social,
            $this->telephone,
            $this->address,
            $this->address2,
            $this->city,
            $this->state,
            $this->zip_code,
            $this->email,
            $this->client_id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }


    

}