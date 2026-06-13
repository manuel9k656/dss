<?php
class HistoryModel {
    public $id;
    public $table_name;
    public $row;
    public $field;
    public $old;
    public $new;
    public $staff_user_id;
    public $comment;
    public $date_added;
    private $sql;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dss');
        $this->sql->Query("SET NAMES utf8");
    }

    // Obtiene todos los registros de la tabla dss_history
    function get_all_history() {
        $query = 'SELECT `id`, `table_name`, `row`, `field`, `old`, `new`, `staff_user_id`, `comment`, `date_added` 
                  FROM `dss_history`';
        return ($rs = $this->sql->select($query)) ? $rs : false;
    }

    // Obtiene un historial específico por ID
    function get_history($id) {
        $query = 'SELECT `id`, `table_name`, `row`, `field`, `old`, `new`, `staff_user_id`, `comment`, `date_added` 
                  FROM `dss_history` 
                  WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->select($query, $params)) ? $rs[0] : false;
    }

    // Inserta un nuevo registro de historial
    public function add_history($change) {
        $query = 'INSERT INTO `dss_history` (`table_name`, `row`, `field`, `old`, `new`, `staff_user_id`, `comment`, `date_added`) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW())';
        $params = [
            $change['table_name'],
            $change['row'],
            $change['field'],
            $change['old'],
            $change['new'],
            $change['staff_user_id'],
            $change['comment']
        ];
        return ($rs = $this->sql->insert($query, $params)) ? $rs : false;
    }

    // Actualiza un registro de historial
    public function update_history() {
        $query = 'UPDATE `dss_history` 
                  SET `table_name` = ?, `row` = ?, `field` = ?, `old` = ?, `new` = ?, `staff_user_id` = ?, `comment` = ? WHERE `id` = ?';
        $params = [
            $this->table_name,
            $this->row,
            $this->field,
            $this->old,
            $this->new,
            $this->staff_user_id,
            $this->comment,
            $this->id
        ];
        return ($rs = $this->sql->update($query, $params)) ? $rs : false;
    }

    // Elimina un registro de historial por ID
    public function delete_history($id) {
        $query = 'DELETE FROM `dss_history` WHERE `id` = ?';
        $params = [$id];
        return ($rs = $this->sql->update($query, $params)) ? $rs : false;
    }
}
?>