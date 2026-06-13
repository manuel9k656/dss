<?php
class ProvidersModel{
    public $provider_id;
    public $name;
    public $razon_social;
    public $phone;
    public $phone_2;
    public $contact;
    public $contact_2;
    public $email;
    public $email_2;
    public $address;
    public $zip_code;
    public $city;
    public $state;
    public $active;
    public $date_added;


    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows() {
        $query = 'SELECT * FROM `dss_providers`';
        return $this->sql->select($query,array());
    }
    function get_rows_active() {
        $query = 'SELECT * FROM `dss_providers` WHERE `active` = 1';
        return $this->sql->select($query,array());
    }

    function get_row($id) {
        $query = 'SELECT * FROM `dss_providers` WHERE `provider_id` = ? LIMIT 1;';
        return $this->sql->select($query,array($id))[0];
    }



    function add(){
        $query = 'INSERT INTO
                    `dss_providers`(
                        `name`,
                        `razon_social`,
                        `phone`,
                        `phone_2`,
                        `contact`,
                        `contact_2`,
                        `email`,
                        `email_2`,
                        `address`,
                        `zip_code`,
                        `city`,
                        `state`,
                        `date_added`
                        ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,NOW())';
        $params = [
            $this->name,
            $this->razon_social,
            $this->phone,
            $this->phone_2,
            $this->contact,
            $this->contact_2,
            $this->email,
            $this->email_2,
            $this->address,
            $this->zip_code,
            $this->city,
            $this->state,
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    function update(){
        $query = 'UPDATE `dss_providers`
                    SET
                        `name` = ?,
                        `razon_social` = ?,
                        `phone` = ?,
                        `phone_2` = ?,
                        `contact` = ?,
                        `contact_2` = ?,
                        `email` = ?,
                        `email_2` = ?,
                        `address` = ?,
                        `zip_code` = ?,
                        `city` = ?,
                        `state` = ?
                    WHERE `provider_id` = ?';
         $params = [
            $this->name,
            $this->razon_social,
            $this->phone,
            $this->phone_2,
            $this->contact,
            $this->contact_2,
            $this->email,
            $this->email_2,
            $this->address,
            $this->zip_code,
            $this->city,
            $this->state,
            $this->provider_id,
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function disable($provider_id){
        $query = 'UPDATE `dss_providers` SET `active` = \'0\' WHERE `provider_id` = ?;';
        $params = [ $provider_id ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function enable($provider_id){
        $query = 'UPDATE `dss_providers` SET `active` = \'1\' WHERE `provider_id` = ?;';
        $params = [ $provider_id ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

}