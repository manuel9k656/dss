<?php
class TimeOutModel {
    public $id;
    public $machinery_id;
    public $date;
    public $start;
    public $finish;
    public $responsable_id;
    public $description;
    public $date_added;
    public $add_user_id;
    private $sql;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
    }

    // Obtiene todos los registros de tiempo de inactividad
    function get_all_time_outs() {
        $query = 'SELECT
                    t1.`id`,
                    t1.`machinery_id`,
                    t1.`date`,
                    t1.`start`,
                    t1.`finish`,
                    DATE_FORMAT(t1.`start`, \'%H:%i\') AS `start_time`,
                    DATE_FORMAT(t1.`finish`, \'%H:%i\') AS `finish_time`,
                    t1.`responsable_id`,
                    t1.`description`,
                    t1.`date_added`,
                    t1.`add_user_id` ,
                    t2.machinery_description,
                    CONCAT(t3.name,\' \',t3.last_name) as `responsable`,
                    CONCAT(t4.name,\' \',t4.last_name) as `register`,
                    TIMESTAMPDIFF(MINUTE, t1.`start`, t1.`finish`) AS `time_out`
                    FROM `dss_time_out` t1
                    LEFT JOIN `dss_machinery` t2 on t1.machinery_id =t2.`id`
                    LEFT JOIN `dss_staff_users` t3 on t1.responsable_id = t3.id
                    LEFT JOIN `dss_staff_users` t4 on t1.add_user_id = t4.id
                    where t1.active = 1 ;';
        return ($rs = $this->sql->select($query)) ? $rs : false;
    }

    function reporter_machin($from,$until,$machinery_id) {
        $query = 'SELECT
                    t1.`id`,
                    t1.`machinery_id`,
                    t1.`date`,
                    t1.`start`,
                    t1.`finish`,
                    DATE_FORMAT(t1.`start`, \'%H:%i\') AS `start_time`,
                    DATE_FORMAT(t1.`finish`, \'%H:%i\') AS `finish_time`,
                    t1.`responsable_id`,
                    t1.`description`,
                    t1.`date_added`,
                    t1.`add_user_id` ,
                    t2.machinery_description,
                    CONCAT(t3.name,\' \',t3.last_name) as `responsable`,
                    CONCAT(t4.name,\' \',t4.last_name) as `register`,
                    TIMESTAMPDIFF(MINUTE, t1.`start`, t1.`finish`) AS `time_out`
                    FROM `dss_time_out` t1
                    LEFT JOIN `dss_machinery` t2 on t1.machinery_id =t2.`id`
                    LEFT JOIN `dss_staff_users` t3 on t1.responsable_id = t3.id
                    LEFT JOIN `dss_staff_users` t4 on t1.add_user_id = t4.id
                    where 
                    t1.date between ? and ? and
                    t1.machinery_id =? and
                     t1.active = 1 ;';

            $params=[
                $from,
                $until,
                $machinery_id
            ];
        return ($rs = $this->sql->select($query,$params)) ? $rs : false;
    }


    // Obtiene un registro específico de tiempo de inactividad por ID
    function get_time_out($id) {
        $query = 'SELECT
                    t1.`id`,
                    t1.`machinery_id`,
                    t1.`date`,
                    t1.`start`,
                    t1.`finish`,
                    DATE_FORMAT(t1.`start`, \'%H:%i\') AS `start_time`,
                    DATE_FORMAT(t1.`finish`, \'%H:%i\') AS `finish_time`,
                    t1.`responsable_id`,
                    t1.`description`,
                    t1.`date_added`,
                    t1.`add_user_id` ,
                    t2.machinery_description,
                    CONCAT(t3.name,\' \',t3.last_name) as `responsable`,
                    CONCAT(t4.name,\' \',t4.last_name) as `register`,
                    TIMESTAMPDIFF(MINUTE, t1.`start`, t1.`finish`) AS `time_out`
                    FROM `dss_time_out` t1
                    LEFT JOIN `dss_machinery` t2 on t1.machinery_id =t2.`id`
                    LEFT JOIN `dss_staff_users` t3 on t1.responsable_id = t3.id
                    LEFT JOIN `dss_staff_users` t4 on t1.add_user_id = t4.id 
                    WHERE t1.`id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query, $params)) ? $rs[0] : false;
    }
    function get_row($id){
        $query = 'SELECT * FROM `dss_time_out`  WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query, $params)) ? $rs[0] : false;
    }

    // Inserta un nuevo registro de tiempo de inactividad
    public function add_time_out() {
        $query = 'INSERT INTO `dss_time_out`(
                                `machinery_id`,
                                `date`,
                                `start`,
                                `finish`,
                                `responsable_id`,
                                `description`,
                                `add_user_id`)
                  VALUES (?, ?, ?, ?, ?, ?, ?)';
        $params = [
            $this->machinery_id,
            $this->date,
            $this->start,
            $this->finish,
            $this->responsable_id,
            $this->description,
            $this->add_user_id
        ];
        return ($rs = $this->sql->insert($query, $params)) ? $rs : false;
    }

    public function update_time_out() {
        $query = 'UPDATE `dss_time_out`
                  SET `machinery_id` = ?,
                         `date` = ?,
                         `start` = ?,
                         `finish` = ?,
                         `responsable_id` = ?,
                         `description` = ?,
                         `add_user_id` = ?
                  WHERE `id` = ?';
        $params = [
            $this->machinery_id,
            $this->date,
            $this->start,
            $this->finish,
            $this->responsable_id,
            $this->description,
            $this->add_user_id,
            $this->id
        ];
        return ($rs = $this->sql->update($query, $params)) ? $rs : false;
    }

    public function delete_time_out($id) {
        $query = 'UPDATE  `dss_time_out` SET `active`=0 WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->update($query, $params)) ? $rs : false;
    }
}
?>