<?php
class QuotesModel{
    public $id;   
    public $staff_user_id;
    public $client;
    public $address;
    public $city;
    public $zip_code;
    public $email;
    public $contac;
    public $tel;
    public $business_name;
    public $client_id;
    public $project_name;
    public $requisitioner;
    public $status;////1-en proceso,2-ganadas,3-perdidas,4-anuladas,-5 eliminada
    public $date_created;
    public $date_validity;
    public $comment;
    public $internal_note;
    public $date_authorization;
    public $date_added;
    public $secuence;



    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function secuense_daily(){
        $query = 'SELECT COUNT(`id`) as `secuence` FROM `dss_quotes` WHERE DATE(date_added) = CURDATE()';
        return ($rs = $this->sql->select($query,array())) ? $rs[0] : false ;
    }

    function get_rows($status){
        $query = 'SELECT
                    t1.`id`,
                    t1.staff_user_id ,
                    t1.client ,
                    t1.client_id ,
                    t1.requisitioner,
                    t1.status,
                    CASE t1.status
                        WHEN 1 THEN \'En Proceso\'
                        WHEN 2 THEN \'Ganada\'
                        WHEN 3 THEN \'Perdida\'
                        WHEN 4 THEN \'Anulada\'
                        WHEN 5 THEN \'Eliminada\'
                        ELSE \'\'
                    END AS `status_name`,
                    t1.`date_created`,
                    t1.date_validity ,
                    t1.comment ,
                    t1.internal_note ,
                    t1.date_authorization ,
                    t1.date_added ,
                    CONCAT(t2.`name`, \' \', t2.`last_name` ) as `name`,
                    t3.name as `client_dos`,
                    FORMAT(t4.total_quote, 2, \'en_US\') AS `total_quote`,
                    t5.`number_parts`,
                    t5.`type_item`,
                    t6.type as `tooling`
                    FROM `dss_quotes` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`staff_user_id`=t2.`id`
                    LEFT JOIN `dos`.`dlc_clients`t3 ON t1.client_id = t3.client_id
                    LEFT JOIN (SELECT `quote_id`, SUM(`qty`*`price`) as `total_quote` FROM `dss_quotes_relation` GROUP BY `quote_id`) t4 ON t1.`id` = t4.`quote_id`
                    LEFT JOIN(SELECT t1.`quote_id`, GROUP_CONCAT(t2.`number_part` SEPARATOR \',\') AS `number_parts`, GROUP_CONCAT(t2.`type` SEPARATOR \',\') AS `type_item` FROM `dss_quotes_relation` t1 LEFT join `dss_quotes_item` t2 on t1.`quote_item_id` = t2.`id` WHERE t1.status =1 GROUP by t1.`quote_id`)t5 ON t1.`id`= t5.`quote_id`
                    LEFT JOIN (SELECT t1.`quote_id`, t2.type FROM `dss_quotes_relation` t1 LEFT join `dss_quotes_item` t2 on t1.`quote_item_id` = t2.`id` WHERE t2.type = 3 GROUP by t1.`quote_id`) t6 on t1.id = t6.`quote_id`
                    WHERE t1.`status` = ?
                    ORDER BY t1.`id` DESC';
        $params = [$status];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }

    function get_rows_filtered($status, $where){
        $query = 'SELECT
                t1.`id`,
                t1.staff_user_id ,
                t1.client ,
                t1.client_id ,
                t1.requisitioner,
                t1.status,
                CASE t1.status
                    WHEN 1 THEN \'En Proceso\'
                    WHEN 2 THEN \'Ganada\'
                    WHEN 3 THEN \'Perdida\'
                    WHEN 4 THEN \'Anulada\'
                    WHEN 5 THEN \'Eliminada\'
                    ELSE \'\'
                END AS `status_name`,
                t1.`date_created`,
                t1.date_validity ,
                t1.comment ,
                t1.internal_note ,
                t1.date_authorization ,
                t1.date_added ,
                CONCAT(t2.`name`, \' \', t2.`last_name` ) as `name`,
                t3.name as `client_dos`,
                FORMAT(t4.total_quote, 2, \'en_US\') AS `total_quote`,
                t5.`number_parts`,
                t5.`type_item`,
                t6.type as `tooling`
                FROM `dss_quotes` t1
                LEFT JOIN `dss_staff_users` t2 ON t1.`staff_user_id`=t2.`id`
                LEFT JOIN `dos`.`dlc_clients`t3 ON t1.client_id = t3.client_id
                LEFT JOIN (SELECT `quote_id`, SUM(`qty`*`price`) as `total_quote` FROM `dss_quotes_relation` GROUP BY `quote_id`) t4 ON t1.`id` = t4.`quote_id`
                LEFT JOIN(SELECT t1.`quote_id`, GROUP_CONCAT(t2.`number_part` SEPARATOR \',\') AS `number_parts`, GROUP_CONCAT(t2.`type` SEPARATOR \',\') AS `type_item` FROM `dss_quotes_relation` t1 LEFT join `dss_quotes_item` t2 on t1.`quote_item_id` = t2.`id` WHERE t1.status =1 GROUP by t1.`quote_id`)t5 ON t1.`id`= t5.`quote_id`
                LEFT JOIN (SELECT t1.`quote_id`, t2.type FROM `dss_quotes_relation` t1 LEFT join `dss_quotes_item` t2 on t1.`quote_item_id` = t2.`id` WHERE t2.type = 3 GROUP by t1.`quote_id`) t6 on t1.id = t6.`quote_id`
                WHERE t1.status = ? AND ' . $where . ' ORDER BY t1.id DESC';
    $params = [$status];
    // echo '<pre>';
    // var_dump($query);
    // die();
    return ($rs = $this->sql->select($query,$params)) ? $rs : false ;
    }
    
    
    function get_row($id){
        $query = 'SELECT
                    t1.`id`,
                    t1.staff_user_id,
                    t1.client,
                    t1.client_id,
                    t1.address,
                    t1.city,
                    t1.zip_code,
                    t1.email,
                    t1.contac,
                    t1.tel,
                    t1.business_name,
                    t1.project_name,
                    t1.requisitioner,
                    t1.status,
                    CASE t1.status
                        WHEN 1 THEN \'En Proceso\'
                        WHEN 2 THEN \'Ganada\'
                        WHEN 3 THEN \'Perdida\'
                        WHEN 4 THEN \'Anulada\'
                        WHEN 5 THEN \'Eliminada\'
                        ELSE \'\'
                    END AS `status_name`,
                    DATE_FORMAT(t1.`date_created`, \'%Y-%m-%d\') `date_created`,
                    t1.date_validity,
                    t1.comment,
                    t1.internal_note,
                    t1.date_authorization,
                    t1.date_added,
                    t1.secuence,
                    CONCAT(t2.`name`, \' \', t2.`last_name` ) as `name`,
                    t3.name as `client_dos`,
                    FORMAT(t4.total_quote, 2, \'en_US\') AS `total_quote`
                    FROM `dss_quotes` t1
                    LEFT JOIN `dss_staff_users` t2 ON t1.`staff_user_id`=t2.`id`
                    LEFT JOIN `dos`.`dlc_clients`t3 ON t1.client_id = t3.client_id
                    LEFT JOIN (SELECT `quote_id`, SUM(`qty`*`price`) as `total_quote` FROM `dss_quotes_relation` GROUP BY `quote_id`) t4 ON t1.`id` = t4.`quote_id`
                    WHERE t1.id = ?' ;
        $params = [$id];
        return ($rs = $this->sql->select($query,$params)) ? $rs[0] : false ;
    }


    function add(){
        $query = 'INSERT INTO `dss_quotes`(
                                `staff_user_id`,
                                `client`,
                                `address`,
                                `city`,
                                `zip_code`,
                                `email`,
                                `tel`,
                                `contac`,
                                `business_name`,
                                `client_id`,
                                `project_name`,
                                `requisitioner`,
                                `date_created`,
                                `date_validity`,
                                `comment`,
                                `internal_note`,
                                `secuence`
                                )VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)';
        $params = [
            $this->staff_user_id,
            $this->client,
            $this->address,
            $this->city,
            $this->zip_code,
            $this->email,
            $this->tel,
            $this->contac,
            $this->business_name,
            $this->client_id,
            $this->project_name,
            $this->requisitioner,
            $this->date_created,
            $this->date_validity,
            $this->comment,
            $this->internal_note,
            $this->secuence
        ];
        return ($rs=$this->sql->insert($query,$params)) ? $rs : false ;
    }


    public function update(){
        $query='UPDATE
                    `dss_quotes`
                SET
                `requisitioner`=?,
                `address`=?,
                `contac`=?,
                `tel`=?,
                `business_name`=?,
                `project_name`=?,
                `date_created`=?,
                `comment`=?,
                `internal_note`=?
                WHERE `id` = ?;';
        $params=[
            $this->requisitioner,
            $this->address,
            $this->contac,
            $this->tel,
            $this->business_name,
            $this->project_name,
            $this->date_created,
            $this->comment,
            $this->internal_note,
            $this->id,
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function update_status(){
        $query='UPDATE
                `dss_quotes`
                SET
                `status`=?,
                `date_authorization`=NOW()
                WHERE `id`=?;
                ';
        $params=[
            $this->status,
            $this->id,
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }




}