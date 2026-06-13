<?php
class ContactsModel{
     private $sql;
    public $contact_id;
    public $dss_client_id;
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $position;
    public $notes;
    public $status;
    public $date_added;
   

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    public function addContact($contactData) {
        $query = 'INSERT INTO
                    `dss_clients_contacts`(
                        `dss_client_id`,
                        `first_name`,
                        `last_name`,
                        `email`,
                        `phone`,
                        `position`,
                        `notes`,
                        `date_added`
                    )
                VALUES (?,?,?,?,?,?,?,NOW());';
        $params = [
            $contactData['dss_client_id'],
            $contactData['first_name'],
            $contactData['last_name'],
            $contactData['email'],
            $contactData['phone'],
            $contactData['position'],
            $contactData['notes']
        ];
        return ($rs = $this->sql->insert($query, $params)) ? $rs : false;
    }
    public function updatecontact($contactData) {

        $query = 'UPDATE `dss_clients_contacts`
                    SET 
                        `first_name`=?,
                        `last_name`=?,
                        `email`=?,
                        `phone`=?,
                        `position`=?,
                        `notes`=?
                        WHERE `contact_id` = ?';
        $params = [
            $contactData['first_name'],
            $contactData['last_name'],
            $contactData['email'],
            $contactData['phone'],
            $contactData['position'],
            $contactData['notes'],
            $contactData['contact_id']
        ];

        return $this->sql->update($query,$params) ;
    }
    public function deleteContact($contactId) {
        $query = 'UPDATE `dss_clients_contacts` SET `status` = 0 WHERE `contact_id` = ?';
        $params = [
            $contactId
        ];
        return $this->sql->update($query, $params);
    }


    public function get_rows_by_client($id) {
        $query = 'SELECT `contact_id`, `dss_client_id`, `first_name`, `last_name`, `email`, `phone`, `position`, `notes`, `date_added` FROM `dss_clients_contacts` Where `status`= 1 and  `dss_client_id` = ?;';
        $params = [$id];
        return $this->sql->select($query,$params);
    }

}