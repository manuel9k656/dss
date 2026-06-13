<?php
class ClientsModel{
    private $sql;
    public $client_id;
    public $name;
    public $razon_social;
    public $telephone;
    public $address;
    public $address2;
    public $city;
    public $state;
    public $tax_rfc;
    public $zip_code;
    public $payment_conditions;
    public $contact;
    public $email;
    public $client_type;
    public $active;
    public $sent_porcent;
    public $currency_type;
    public $suplier_code;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dos');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_rows() {
        $query = 'SELECT
                    t1.*,
                    t1.`name` `customer`,
                    IFNULL(t1.`contact`, 0) `contact`,
                    IFNULL(t1.`email`, 0) `email`,
                    IFNULL(t1.`telephone`, 0) `telephone`
                FROM
                    `dlc_clients` t1
                ;';
        return $this->sql->select($query,array());
    }

    function get_actives() {
        $query = 'SELECT
                    t1.*,
                    t1.`name` `customer`,
                    IFNULL(t1.`contact`, 0) `contact`,
                    IFNULL(t1.`email`, 0) `email`,
                    IFNULL(t1.`telephone`, 0) `telephone`,
                    IFNULL(t2.`hits`,0) `hits`
                FROM
                    `dlc_clients` t1
                    LEFT JOIN (SELECT `client_id`, COUNT(*) `hits` FROM `dlc_work_orders` WHERE `date_added` >= DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY `client_id`) t2 ON t1.`client_id` = t2.`client_id`
                WHERE
                    t1.`active` = 1
                ORDER BY `customer` ASC;';
        return ($rs=$this->sql->select($query,array())) ? $rs : false ;
    }

    function petition() {
        $query = 'SELECT
                    *
                FROM
                    `dlc_clients`
                WHERE
                    `active` = 1 AND `client_type` != \'Diproin\'
                    ORDER BY `name`;
                ';
        return ($rs=$this->sql->select($query,array())) ? $rs : false ;
    }

    function get_inactives() {
        $query = 'SELECT
                    t1.*,
                    t1.`name` `customer`,
                    IFNULL(t1.`contact`, 0) `contact`,
                    IFNULL(t1.`email`, 0) `email`,
                    IFNULL(t1.`telephone`, 0) `telephone`,
                    IFNULL(t2.`hits`,0) `hits`
                FROM
                    `dlc_clients` t1
                    LEFT JOIN (SELECT `client_id`, COUNT(*) `hits` FROM `dlc_work_orders` WHERE `date_added` >= DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY `client_id`) t2 ON t1.`client_id` = t2.`client_id`
                WHERE
                    t1.`active` = 0
                ORDER BY `customer` ASC;';
        return ($rs=$this->sql->select($query,array())) ? $rs : false ;
    }

    function get_row($id) {
        $query = 'SELECT
                    t1.*,
                    t1.`name` `customer`,
                    IFNULL(t1.`contact`, 0) `contact`,
                    IFNULL(t1.`email`, 0) `email`,
                    IFNULL(t1.`telephone`, 0) `telephone`,
                    IFNULL(t2.`hits`,0) `hits`
                FROM
                    `dlc_clients` t1
                    LEFT JOIN (SELECT `client_id`, COUNT(*) `hits` FROM `dlc_work_orders` WHERE `date_added` >= DATE_SUB(NOW(),INTERVAL 1 YEAR) GROUP BY `client_id`) t2 ON t1.`client_id` = t2.`client_id`
                WHERE
                    t1.`client_id` = ?
                LIMIT 1
                ;';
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
                    `dlc_clients`(
                        `name`,
                        `razon_social`,
                        `telephone`,
                        `address`,
                        `city`,
                        `state`,
                        `tax_rfc`,
                        `zip_code`,
                        `payment_conditions`,
                        `contact`,
                        `email`,
                        `client_type`,
                        `sent_porcent`,
                        `currency_type`,
                        `suplier_code`,
                        `date_added`
                    )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW());';
        $params = [
            $this->name,
            $this->razon_social,
            $this->telephone,
            $this->address,
            $this->city,
            $this->state,
            $this->tax_rfc,
            $this->zip_code,
            $this->payment_conditions,
            $this->contact,
            $this->email,
            $this->client_type,
            $this->sent_porcent,
            $this->currency_type,
            $this->suplier_code
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }

    public function update() {
        $query = 'UPDATE
                    `dlc_clients`
                SET
                    `name`=?,
                    `razon_social`=?,
                    `telephone`=?,
                    `address`=?,
                    `city`=?,
                    `state`=?,
                    `tax_rfc`=?,
                    `zip_code`=?,
                    `payment_conditions`=?,
                    `contact`=?,
                    `email`=?,
                    `client_type`=?,
                    `sent_porcent`=?,
                    `currency_type`=?,
                    `suplier_code`=?
                WHERE
                    `client_id` = ?
                ;';

        $params = [
            $this->name,
            $this->razon_social,
            $this->telephone,
            $this->address,
            $this->city,
            $this->state,
            $this->tax_rfc,
            $this->zip_code,
            $this->payment_conditions,
            $this->contact,
            $this->email,
            $this->client_type,
            $this->sent_porcent,
            $this->currency_type,
            $this->suplier_code,
            $this->client_id
        ];

        return ($this->sql->update($query,$params)) ? true : false ;
    }


    public function get_rows_by_client($id) {
        $query = 'SELECT `contact_id`, `client_id`, `first_name`, `last_name`, `email`, `phone`, `position`, `notes`, `date_added` FROM `dlc_contacts` Where `status`= 1 and  `client_id` = ?;';
        $params = [$id];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;

    }

}