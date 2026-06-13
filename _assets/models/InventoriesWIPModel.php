<?php
class InventoriesWIPModel{
    public $id;
    public $purchase_order_id;
    public $mo;
    public $barcode_id;
    public $number_part_id;
    public $batch_id;
    public $staff_user_id;
    public $qty;
    public $location_id;
    public $binnacle;
    public $rejected;
    public $scrap_id;
    public $active;
    public $date_added;
    public $state;
    public $binnacle_id;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dos');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }

    function get_hits($np){
        $query='SELECT `number_part_id`,
                        sum(`qty`) as `qty_hits`
                        FROM `dlc_inventories_wip`
                        WHERE `number_part_id` = ? and `location_id` = 59 and `rejected` = 0';
        $params=[
            $np
            ];
            return ($rs=$this->sql->select($query,$params)) ? $rs[0] : false ;
        
    }
}