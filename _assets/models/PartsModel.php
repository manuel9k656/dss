<?php
class PartsModel{
    public $number_part_id;
    public $client_id;
    public $number_part;
    public $part_hierarchy;
    public $drawing;
    public $drawing_url;
    public $cavity;
    public $resistance;
    public $flute;
    public $wall;
    public $special;
    public $scores;
    public $order_type;
    public $route;
    public $min_pt;
    public $max_pt;
    public $reorder_point;
    public $purchase;
    public $cost_additional;
    public $cost_mp;
    public $style;
    public $description;
    public $tariff_fraction;
    public $weight_kg;
    public $ss_width;
    public $ss_height;
    public $bs_width;
    public $bs_height;
    public $effective_area;
    public $trim_area;
    public $surplus_area;
    public $scrap_area;
    public $s1;
    public $s2;
    public $s3;
    public $s4;
    public $s5;
    public $s6;
    public $s7;
    public $s8;
    public $canvas;
    public $mold;
    public $ink;
    public $provider_id;
    public $standar_pack;
    public $standar_pack_image;
    public $master_approved;
    public $intern_validation;
    public $comments;
    public $is_fsc;
    public $origen;
    public $active;
    public $deactivate_by;
    public $deactivate_comment;
    public $rev_cost;
    public $rev_design;
    public $has_versions;
    public $scrap_factor;
    public $cost_sale;
    public $moq;
    public $staff_user_id;
    public $date_sale;
    public $comment_sales;
    public $img_1;
    public $img_2;
    public $img_3;
    public $status;
    public $date_added;

    function __construct() {
        $this->sql = MySqlPdoHandler::getInstance();
        $this->sql->connect('dos');
        $this->sql->Query("SET NAMES utf8");
        $this->sql->Query("SET GLOBAL group_concat_max_len=15000");
    }
    function get_parts() {
        $query = 'SELECT 
                    t1.`number_part_id`,
                    t3.`name` `customer`,
                    t1.`number_part`,
                    t4.id AS `letter`
                    FROM `dlc_parts` t1
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN (SELECT * FROM dss.`dss_process_letter_number_part` GROUP by `number_part_id`) t4 ON t1.number_part_id = t4.number_part_id ORDER BY `letter` DESC';
        return $this->sql->select($query,array());
    }

    function get_rows() {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    IFNULL(t1.`bs_width`, \'0.0000\') `bs_width`,
                    IFNULL(t1.`bs_height`, \'0.0000\') `bs_height`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t4.`name`, \' \', t4.`paternal_surname`) `designer`,
                    CONCAT(\'REV \', t5.`description`, \' \', t5.`date_validation`) `revision`,
                    IFNULL(t6.`total`,0) `hits`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    CONCAT(t11.`name`, \' \', t11.`paternal_surname`) `rev_by`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t4 ON t1.`rev_design` = t4.`staff_user_id`
                    LEFT JOIN (SELECT `id`,`number_part_id`, `description`, `date_validation` FROM `dlc_parts_revisions` GROUP BY `number_part_id` ORDER BY `dlc_parts_revisions`.`id` DESC) t5 ON t1.`number_part_id` = t5.`number_part_id`
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN `dlc_staff_users` t11 ON t1.`rev_cost` = t11.`staff_user_id`
                ';
        return $this->sql->select($query,array());
    }
    function get_rows_active() {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    IFNULL(t1.`bs_width`, \'0.0000\') `bs_width`,
                    IFNULL(t1.`bs_height`, \'0.0000\') `bs_height`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    t10.`location_name`,
                    t4. `url`,
                    t4.`drawing_name`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, GROUP_CONCAT(t2.`name` ORDER BY t1.`secuence` ASC SEPARATOR \'/\') as `location_name` FROM `dlc_parts_routes`t1 LEFT JOIN `dlc_locations`t2 ON t1.`location_id`=t2.`id` GROUP by t1.`number_part_id`) t10 ON t1.`number_part_id` = t10.`number_part_id`
                    LEFT JOIN(SELECT
                                * ,
                                GROUP_CONCAT(`drawing_url` SEPARATOR \',\' ) AS `url`,
                                GROUP_CONCAT(`drawing` SEPARATOR \',\') AS `drawing_name`
                                FROM `dlc_parts_master` 
                                WHERE `status` = 1  GROUP BY `number_part_id`)t4 ON t1.`number_part_id` = t4.`number_part_id`
                    Where t1.`active` = 1
                ';
        return $this->sql->select($query,array());
    }
    function get_rows_inactive() {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t4.`name`, \' \', t4.`paternal_surname`) `designer`,
                    CONCAT(\'REV \', t5.`description`, \' \', t5.`date_validation`) `revision`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    CONCAT(t11.`name`, \' \', t11.`paternal_surname`) `rev_by`,
                    t12.`id` `aut_new`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t4 ON t1.`rev_design` = t4.`staff_user_id`
                    LEFT JOIN (SELECT `id`,`number_part_id`, `description`, `date_validation` FROM `dlc_parts_revisions` GROUP BY `number_part_id` ORDER BY `dlc_parts_revisions`.`id` DESC) t5 ON t1.`number_part_id` = t5.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN `dlc_staff_users` t11 ON t1.`rev_cost` = t11.`staff_user_id`
                    LEFT JOIN `dlc_parts_auths` t12 ON t1.`number_part_id` = t12.`number_part_id`
                    Where t1.`active` = 0
                ';
        return $this->sql->select($query,array());
    }
    function get_rows_inactive_desig() {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    t12.`id` `aut_new`,
                    t13.`id` `aut_old`,
                    t11.`location_name`,
                    t4. `url`,
                    t4.`drawing_name`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN `dlc_parts_auths` t12 ON t1.`number_part_id` = t12.`number_part_id` AND t12.`active`=1
                    LEFT JOIN `dlc_parts_auths_desactivated` t13 ON t1.`number_part_id` = t13.`number_part_id` AND t13.`active`=1
                    LEFT JOIN (SELECT t1.`number_part_id`, GROUP_CONCAT(t2.`name` ORDER BY t1.`secuence` ASC SEPARATOR \'/\') as `location_name` FROM `dlc_parts_routes`t1 LEFT JOIN `dlc_locations`t2 ON t1.`location_id`=t2.`id` GROUP by t1.`number_part_id`) t11 ON t1.`number_part_id` = t11.`number_part_id`
                    LEFT JOIN(SELECT
                                * ,
                                GROUP_CONCAT(`drawing_url` SEPARATOR \',\' ) AS `url`,
                                GROUP_CONCAT(`drawing` SEPARATOR \',\') AS `drawing_name`
                                FROM `dlc_parts_master` 
                                WHERE `status` = 1  GROUP BY `number_part_id`)t4 ON t1.`number_part_id` = t4.`number_part_id`
                    Where t1.`active` = 0
                ';
        return $this->sql->select($query,array());
    }

    function get_rows_inactive_csr() {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    t12.`id` `aut_new`,
                    t13.`id` `aut_old`,
                    t11.`location_name`,
                    t4. `url`,
                    t4.`drawing_name`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_auths` t12 ON t1.`number_part_id` = t12.`number_part_id` AND t12.`active`=1
                    LEFT JOIN `dlc_parts_auths_desactivated` t13 ON t1.`number_part_id` = t13.`number_part_id` AND t13.`active`=1
                    LEFT JOIN (SELECT t1.`number_part_id`, GROUP_CONCAT(t2.`name` ORDER BY t1.`secuence` ASC SEPARATOR \'/\') as `location_name` FROM `dlc_parts_routes`t1 LEFT JOIN `dlc_locations`t2 ON t1.`location_id`=t2.`id` GROUP by t1.`number_part_id`) t11 ON t1.`number_part_id` = t11.`number_part_id`
                    LEFT JOIN(SELECT
                                * ,
                                GROUP_CONCAT(`drawing_url` SEPARATOR \',\' ) AS `url`,
                                GROUP_CONCAT(`drawing` SEPARATOR \',\') AS `drawing_name`
                                FROM `dlc_parts_master` 
                                WHERE `status` = 1  GROUP BY `number_part_id`)t4 ON t1.`number_part_id` = t4.`number_part_id`
                    Where t1.`active` = 0
                ';
        return $this->sql->select($query,array());
    }

    function item_list($active){
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    IFNULL(t1.`bs_width`, \'0.0000\') `bs_width`,
                    IFNULL(t1.`bs_height`, \'0.0000\') `bs_height`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    IFNULL(t6.`total`,0) `hits`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    t12.`location_name`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN (SELECT t1.`number_part_id`, GROUP_CONCAT(t2.`name` ORDER BY t1.`secuence` ASC SEPARATOR \'/\') as `location_name` FROM `dlc_parts_routes`t1 LEFT JOIN `dlc_locations`t2 ON t1.`location_id`=t2.`id` GROUP by t1.`number_part_id`) t12 ON t1.`number_part_id` = t12.`number_part_id`

                WHERE
                    t1.`number_part` != \'\' AND
                    t1.`active` = ?
                ;';
        return $this->sql->select($query,array($active));
    }

    function get_row($id) {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    IFNULL(t1.`bs_width`, \'0.0000\') `bs_width`,
                    IFNULL(t1.`bs_height`, \'0.0000\') `bs_height`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t4.`name`, \' \', t4.`paternal_surname`) `designer`,
                    IFNULL(t6.`total`,0) `hits`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    CONCAT(t11.`name`, \' \', t11.`paternal_surname`) `rev_by`,
                    t13.`price` AS `msf_1`,
                    CONCAT(t14.`name`, \' \', t14.`paternal_surname`) `sales_man`,
                    t15.`url`,
                    t15.`drawing_name`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t4 ON t1.`rev_design` = t4.`staff_user_id`
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN `dlc_staff_users` t11 ON t1.`rev_cost` = t11.`staff_user_id`
                    LEFT JOIN `dlc_raw_material_price` t13 ON t1.`resistance`= t13.`resistance` and  t13.provider_id = 8
                    LEFT JOIN `dlc_staff_users` t14 ON t1.`staff_user_id` = t14.`staff_user_id`
                    LEFT JOIN(SELECT
                                * ,
                                GROUP_CONCAT(`drawing_url` SEPARATOR \',\' ) AS `url`,
                                GROUP_CONCAT(`drawing` SEPARATOR \',\') AS `drawing_name`
                                FROM `dlc_parts_master` 
                                WHERE `status` = 1  GROUP BY `number_part_id`)t15 ON t1.`number_part_id` = t15.`number_part_id` 
                    WHERE t1.`number_part_id` = ?
                LIMIT 1;';
        $params = [$id];
        return ($rs=$this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    function get_row_new_order($id) {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    IFNULL(t1.`bs_width`, \'0.0000\') `bs_width`,
                    IFNULL(t1.`bs_height`, \'0.0000\') `bs_height`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t4.`name`, \' \', t4.`paternal_surname`) `designer`,
                    CONCAT(\'REV \', t5.`description`, \' \', t5.`date_validation`) `revision`,
                    IFNULL(t6.`total`,0) `hits`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    CONCAT(t11.`name`, \' \', t11.`paternal_surname`) `rev_by`,
                    t13.`price` AS `msf_1`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t4 ON t1.`rev_design` = t4.`staff_user_id`
                    LEFT JOIN (SELECT `id`,`number_part_id`, `description`, `date_validation` FROM `dlc_parts_revisions` GROUP BY `number_part_id` ORDER BY `dlc_parts_revisions`.`id` DESC) t5 ON t1.`number_part_id` = t5.`number_part_id`
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN `dlc_staff_users` t11 ON t1.`rev_cost` = t11.`staff_user_id`
                    LEFT JOIN `dlc_raw_material_price` t13 ON t1.`resistance`= t13.`resistance` and t13.provider_id = 8
                WHERE
                    t1.`number_part_id` = ?
                LIMIT 1;';
        $params = [$id];
        return ($rs=$this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    function where($where,$value) {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    IFNULL(t1.`bs_width`, \'0.0000\') `bs_width`,
                    IFNULL(t1.`bs_height`, \'0.0000\') `bs_height`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    CONCAT(t4.`name`, \' \', t4.`paternal_surname`) `designer`,
                    CONCAT(\'REV \', t5.`description`, \' \', t5.`date_validation`) `revision`,
                    IFNULL(t6.`total`,0) `hits`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    IFNULL(t10.`required_id`,0) `required`,
                    CONCAT(t11.`name`, \' \', t11.`paternal_surname`) `rev_by`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN `dlc_staff_users` t4 ON t1.`rev_design` = t4.`staff_user_id`
                    LEFT JOIN (SELECT `id`,`number_part_id`, `description`, `date_validation` FROM `dlc_parts_revisions` GROUP BY `number_part_id` ORDER BY `dlc_parts_revisions`.`id` DESC) t5 ON t1.`number_part_id` = t5.`number_part_id`
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN `dlc_parts_required` t10 ON t1.`number_part_id` = t10.`number_part_required`
                    LEFT JOIN `dlc_staff_users` t11 ON t1.`rev_cost` = t11.`staff_user_id`
                WHERE
                    '. $where .' = ?
                ';
        $params = [
            $value
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }


    function where_csr($where,$value) {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `provider`,
                    t3.`name` `customer`,
                    t3.`currency_type`,
                    t3.`client_type`,
                    IFNULL(t6.`total`,0) `hits`,
                    CONCAT(t9.`name`, \' \', t9.`paternal_surname`) `deactivate_by_name`,
                    t10.`location_name`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_providers` t2 USING (`provider_id`)
                    LEFT JOIN `dlc_clients` t3 ON t1.`client_id` = t3.`client_id`
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN `dlc_staff_users` t9 ON t1.`deactivate_by` = t9.`staff_user_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, GROUP_CONCAT(t2.`name` ORDER BY t1.`secuence` ASC SEPARATOR \'/\') as `location_name` FROM `dlc_parts_routes`t1 LEFT JOIN `dlc_locations`t2 ON t1.`location_id`=t2.`id` GROUP by t1.`number_part_id`) t10 ON t1.`number_part_id` = t10.`number_part_id`
                WHERE
                    '. $where .' = ?
                ';
        $params = [
            $value
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    function save_design() {
        $query =   'INSERT INTO `dlc_parts`(
                        `client_id`,
                        `number_part`,
                        `drawing`,
                        `cavity`,
                        `resistance`,
                        `flute`,
                        `wall`,
                        `special`,
                        `style`,
                        `description`,
                        `weight_kg`,
                        `ss_width`,
                        `ss_height`,
                        `bs_width`,
                        `bs_height`,
                        `effective_area`,
                        `trim_area`,
                        `surplus_area`,
                        `scrap_area`,
                        `s1`,
                        `s2`,
                        `s3`,
                        `s4`,
                        `s5`,
                        `s6`,
                        `s7`,
                        `s8`,
                        `canvas`,
                        `mold`,
                        `ink`,
                        `standar_pack`,
                        `is_fsc`,
                        `active`,
                        `deactivate_by`,
                        `deactivate_comment`,
                        `scrap_factor`,
                        `date_added`
                        )
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW()
                    )';
        $params = array($this->client_id,
                        $this->number_part,
                        $this->drawing,
                        $this->cavity,
                        $this->resistance,
                        $this->flute,
                        $this->wall,
                        $this->special,
                        $this->style,
                        $this->description,
                        $this->weight_kg,
                        $this->ss_width,
                        $this->ss_height,
                        $this->bs_width,
                        $this->bs_height,
                        $this->effective_area,
                        $this->trim_area,
                        $this->surplus_area,
                        $this->scrap_area,
                        $this->s1,
                        $this->s2,
                        $this->s3,
                        $this->s4,
                        $this->s5,
                        $this->s6,
                        $this->s7,
                        $this->s8,
                        $this->canvas,
                        $this->mold,
                        $this->ink,
                        $this->standar_pack,
                        $this->is_fsc,0,
                        $_SESSION['matuser'][0]['staff_user_id'],
                        'Parte nueva',
                        $this->scrap_factor
        );
        return $this->sql->insert($query,$params);
    }

    function disablePart() {
        $query = 'UPDATE `dlc_parts` SET `active` = 0, `deactivate_by` = ?, `deactivate_comment` = ? WHERE `number_part_id` = ?;';
        $params = [
            $this->deactivate_by,
            $this->deactivate_comment,
            $this->number_part_id
        ];
        return $this->sql->update($query,$params);
    }

    function enablePart() {
        $query = 'UPDATE `dlc_parts` SET `active` = 1, `deactivate_by` = ?, `deactivate_comment` = ? WHERE `number_part_id` = ?;';
        $params = [
            $this->deactivate_by,
            $this->deactivate_comment,
            $this->number_part_id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function get_rows_to_transform($npi) {
        $data = $this->sql->select('SELECT `resistance`, `flute` FROM `dlc_parts` WHERE `number_part_id` = ? LIMIT 1;', array($npi));
        return ($parts = $this->sql->select('SELECT * FROM `dlc_parts` WHERE `resistance` = ? AND `flute` = ?;',array($data[0]['resistance'], $data[0]['flute']))) ? $parts : false ;
    }

    public function save_customs_form() {
        $query = 'UPDATE `dlc_parts` SET `tariff_fraction`=?,`comments`=? WHERE `number_part_id` = ?;';
        $params = [
            $this->tariff_fraction,
            $this->comments,
            $this->number_part_id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function start_select() {
        $query = 'SELECT `number_part_id`, `number_part`, IF(`is_fsc` = 1, \'FSC\', \'STD\') `fsc` FROM `dlc_parts` WHERE `client_id` = ? AND `active` = ?;';
        $params = [
            $this->client_id,
            $this->active
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    public function getOTypes() {
        $query = 'SELECT `order_type` FROM `dlc_parts` GROUP BY `order_type`;';
        return ($rs=$this->sql->select($query,array())) ? $rs : false ;
    }

    function updateMinMax() {
        $query = 'UPDATE
                    `dlc_parts`
                SET
                    `min_pt`=?,
                    `max_pt`=?,
                    `reorder_point`=?,
                    `purchase`=?
                WHERE
                    `number_part_id` = ?;';
        $params = [
            $this->min_pt,
            $this->max_pt,
            $this->reorder_point,
            $this->purchase,
            $this->number_part_id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    function get_analysis_items_filter($from,$until) {
        $query = 'SELECT
                    t1.*,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `customer`,
                    t2.`currency_type`,
                    IFNULL(t3.`total`,0) `hits`,
                    t4.`R1`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_clients` t2 USING( `client_id`)
                    LEFT JOIN (SELECT `number_part_id`, COUNT(*) `total` FROM `dlc_work_orders` WHERE `date_added` BETWEEN ? AND ? GROUP BY `number_part_id`) t3 ON t1.`number_part_id` = t3.`number_part_id`
                    LEFT JOIN (SELECT `resistance`, `R1` FROM `dlc_quotations_provider` WHERE `provider` = \'Universal Sheets\') t4 ON t1.`resistance` = t4.`resistance`
                WHERE
                    t1.`active` = 1
                ORDER BY
                    t1.`number_part_id` DESC;';
        $params = [
            $from,
            $until
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    public function rev_design() {
        $query = 'UPDATE `dlc_parts` SET `rev_design` = ? WHERE `number_part_id` = ?;';
        $params = [
            $this->rev_design,
            $this->number_part_id
        ];
        return ($this->sql->update($query,$params)) ? true : false ;
    }

    public function update_father() {
        $query = 'UPDATE `dlc_parts` SET `part_hierarchy` = \'father\' WHERE `number_part_id` = ?;';
        $params = [
            $this->number_part_id
        ];
        return ($this->sql->update($query, $params)) ? true : false ;
    }
    public function update_comp() {
        $query = 'UPDATE `dlc_parts` SET `part_hierarchy` = \'component\' WHERE `number_part_id` = ?;';
        $params = [
            $this->number_part_id
        ];
        return ($this->sql->update($query, $params)) ? true : false ;
    }

    public function get_minmax() {
        $query = 'SELECT
                    t1.`number_part_id`,
                    t1.`number_part`,
                    t1.`drawing`,
                    t1.`cavity`,
                    t1.`reorder_point`,
                    t1.`min_pt`,
                    t1.`max_pt`,
                    t1.`purchase`,
                    t1.`cost_mp`,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `customer`,
                    t2.`client_id`,
                    IFNULL(t3.`qty_transit`, 0) `qty_transit`, -- Sin tomar en cuenta las cavidades
                    IFNULL(t3.`total_transit`, 0) `total_transit`, -- Tomando en cuenta las cavidades
                    IFNULL(t4.`total_received`, 0) `total_incoming`,
                    IFNULL(t5.`qty_raw_material`, 0) `qty_raw_material`,
                    IFNULL(t6.`qty_fg`, 0) `qty_fg`,
                    IFNULL(t7.`qty_precaptured`,0) `qty_precaptured`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_clients` t2 ON t1.`client_id` = t2.`client_id`
                    LEFT JOIN (SELECT t2.`number_part_id`, SUM(t1.`qty_purchase`) `qty_transit`, t3.`cavity`, (SUM(t1.`qty_purchase`) * t3.`cavity`) `total_transit` FROM `dlc_purchase_of_material` t1 LEFT JOIN `dlc_work_orders` t2 ON t1.`purchase_order_id` = t2.`id` LEFT JOIN `dlc_parts` t3 ON t2.`number_part_id` = t3.`number_part_id` WHERE t2.`total_received` = 0 AND t2.`active` = 1 AND t2.`closed_order` = 0 GROUP BY t2.`number_part_id`) t3 ON t1.`number_part_id` = t3.`number_part_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, SUM(t1.`qty_received`) `total_received` FROM `dlc_material_receipt` t1 LEFT JOIN `dlc_work_orders` t2 ON t1.`purchase_order_id` = t2.`id` WHERE t1.`number_part_id` != 0 AND t2.`active` = 1 AND t2.`closed_order` = 0 AND t1.`active` = 1 AND t1.`is_scrap` = 0 GROUP BY t1.`number_part_id`) t4 ON t1.`number_part_id` = t4.`number_part_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, SUM(t1.`qty`) `qty_raw_material` FROM `dlc_inventories_raw_material` t1 GROUP BY t1.`number_part_id`) t5 ON t1.`number_part_id` = t5.`number_part_id`
                    LEFT JOIN (SELECT `number_part_id`, SUM(`qty`) `qty_fg` FROM `dlc_inventories_finished_good` WHERE `active` = 1 GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, SUM(t1.`qty_manifested`) `qty_precaptured` FROM `dlc_material_receipt` t1 LEFT JOIN `dlc_work_orders` t2 ON t1.`purchase_order_id` = t2.`id` WHERE t1.`qty_received` = 0 AND t1.`number_part_id` != 0 AND t2.`active` = 1 AND t2.`closed_order` = 0 AND t1.`active` = 1 AND t1.`is_scrap` = 0 GROUP BY t1.`number_part_id` ORDER BY `t1`.`number_part_id` ASC) t7 ON t1.`number_part_id` = t7.`number_part_id`
                WHERE
                    t1.`order_type` IN (\'MH\',\'MH_FO\') AND
                    t1.`active` = 1
                ;';
        return $this->sql->select($query,array());
    }


    public function mo_consume() {
        $query = 'SELECT
                    t1.`number_part_id`,
                    t1.`number_part`,
                    t1.`drawing`,
                    t1.`cavity`,
                    t1.`reorder_point`,
                    t1.`min_pt`,
                    t1.`max_pt`,
                    t1.`purchase`,
                    t1.`cost_mp`,
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t2.`name` `customer`,
                    t2.`client_id`,
                    IFNULL(t3.`qty_transit`, 0) `qty_transit`, -- Sin tomar en cuenta las cavidades
                    IFNULL(t3.`total_transit`, 0) `total_transit`, -- Tomando en cuenta las cavidades
                    IFNULL(t4.`total_received`, 0) `total_incoming`,
                    IFNULL(t5.`qty_raw_material`, 0) `qty_raw_material`,
                    IFNULL(t6.`qty_fg`, 0) `qty_fg`,
                    IFNULL(t7.`qty_precaptured`,0) `qty_precaptured`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_clients` t2 ON t1.`client_id` = t2.`client_id`
                    LEFT JOIN (SELECT t2.`number_part_id`, SUM(t1.`qty_purchase`) `qty_transit`, t3.`cavity`, (SUM(t1.`qty_purchase`) * t3.`cavity`) `total_transit` FROM `dlc_purchase_of_material` t1 LEFT JOIN `dlc_work_orders` t2 ON t1.`purchase_order_id` = t2.`id` LEFT JOIN `dlc_parts` t3 ON t2.`number_part_id` = t3.`number_part_id` WHERE t2.`total_received` = 0 AND t2.`active` = 1 AND t2.`closed_order` = 0 GROUP BY t2.`number_part_id`) t3 ON t1.`number_part_id` = t3.`number_part_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, SUM(t1.`qty_received`) `total_received` FROM `dlc_material_receipt` t1 LEFT JOIN `dlc_work_orders` t2 ON t1.`purchase_order_id` = t2.`id` WHERE t1.`number_part_id` != 0 AND t2.`active` = 1 AND t2.`closed_order` = 0 AND t1.`active` = 1 AND t1.`is_scrap` = 0 GROUP BY t1.`number_part_id`) t4 ON t1.`number_part_id` = t4.`number_part_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, SUM(t1.`qty`) `qty_raw_material` FROM `dlc_inventories_raw_material` t1 GROUP BY t1.`number_part_id`) t5 ON t1.`number_part_id` = t5.`number_part_id`
                    LEFT JOIN (SELECT `number_part_id`, SUM(`qty`) `qty_fg` FROM `dlc_inventories_finished_good` WHERE `active` = 1 GROUP BY `number_part_id`) t6 ON t1.`number_part_id` = t6.`number_part_id`
                    LEFT JOIN (SELECT t1.`number_part_id`, SUM(t1.`qty_manifested`) `qty_precaptured` FROM `dlc_material_receipt` t1 LEFT JOIN `dlc_work_orders` t2 ON t1.`purchase_order_id` = t2.`id` WHERE t1.`qty_received` = 0 AND t1.`number_part_id` != 0 AND t2.`active` = 1 AND t2.`closed_order` = 0 AND t1.`active` = 1 AND t1.`is_scrap` = 0 GROUP BY t1.`number_part_id` ORDER BY `t1`.`number_part_id` ASC) t7 ON t1.`number_part_id` = t7.`number_part_id`
                WHERE
                    t1.`order_type` IN (\'FO\',\'FO_CE\',\'MO\',\'MS\') AND
                    t1.`active` = 1
                ;';
        return $this->sql->select($query,array());
    }

    public function get_pizzas(){
        $query = 'SELECT
                    ((((t1.`ss_width` * t1.`ss_height`)/144))/t1.`cavity`) `sqf`,
                    t1.`number_part_id`,
                    t1.`number_part`,
                    t2.`name` `customer`
                FROM
                    `dlc_parts` t1
                    LEFT JOIN `dlc_clients` t2 ON t1.`client_id` = t2.`client_id`
                WHERE
                    t1.`number_part_id` IN (412,451,452,458,1238,1482,1575,1601,1621,1634,1636,1637,1667,1668,1728,1729,1730,1740,1806)';
        $params = [];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }

    public function number_exists($number_part){
        $query = 'SELECT `number_part` FROM `dlc_parts` WHERE `number_part` = ? LIMIT 1;';
        $params = [$number_part];
        return ($this->sql->select($query,$params)) ? true : false ;
    }

    public function saveSurplus($client_id,$ss_width,$ss_height,$number_part,$resistance,$flute){

        $query = 'INSERT INTO
                    `dlc_parts`(
                        `client_id`,
                        `number_part`,
                        `cavity`,
                        `resistance`,
                        `flute`,
                        `special`,
                        `order_type`,
                        `description`,
                        `ss_width`,
                        `ss_height`,
                        `active`,
                        `date_added`
                    )
                VALUES (?,?,?,?,?,?,?,?,?,?,?,NOW());';
        $params = [
            $client_id,
            $number_part,
            1,
            $resistance,
            $flute,
            'sobrante',
            'MO',
            'sobrante',
            $ss_width,
            $ss_height,
            '1'
        ];
        if ($number_part_id = $this->sql->insert($query,$params)) {
            return $number_part_id;
        } else {
            return false;
        }
    }

    public function update_part($number_part_id){
        $query = 'UPDATE
                    `dlc_parts`
                SET
                    `client_id`=?,
                    `number_part`=?,
                    `part_hierarchy`=?,
                    `drawing`=?,
                    `cavity`=?,
                    `resistance`=?,
                    `flute`=?,
                    `wall`=?,
                    `special`=?,
                    `order_type`=?,
                    `min_pt`=?,
                    `max_pt`=?,
                    `reorder_point`=?,
                    `purchase`=?,
                    `cost_additional`=?,
                    `style`=?,
                    `description`=?,
                    `tariff_fraction`=?,
                    `weight_kg`=?,
                    `ss_width`=?,
                    `ss_height`=?,
                    `bs_width`=?,
                    `bs_height`=?,
                    `effective_area`=?,
                    `trim_area`=?,
                    `surplus_area`=?,
                    `scrap_area`=?,
                    `s1`=?,
                    `s2`=?,
                    `s3`=?,
                    `s4`=?,
                    `s5`=?,
                    `s6`=?,
                    `s7`=?,
                    `s8`=?,
                    `canvas`=?,
                    `mold`=?,
                    `ink`=?,
                    `provider_id`=?,
                    `standar_pack`=?,
                    `comments`=?,
                    `is_fsc`=?,
                    `origen`=?,
                    `has_versions`=?,
                    `scrap_factor`=?,
                    `cost_sale`=?,
                    `moq`=?,
                    `staff_user_id`=?,
                    `date_sale`=?,
                    `comment_sales`=?,
                    `status`=?
                WHERE
                    `number_part_id`= ?
                ;';
        $params = [
            $this->client_id,
            $this->number_part,
            $this->part_hierarchy,
            $this->drawing,
            $this->cavity,
            $this->resistance,
            $this->flute,
            $this->wall,
            $this->special,
            $this->order_type,
            $this->min_pt,
            $this->max_pt,
            $this->reorder_point,
            $this->purchase,
            $this->cost_additional,
            $this->style,
            $this->description,
            $this->tariff_fraction,
            $this->weight_kg,
            $this->ss_width,
            $this->ss_height,
            $this->bs_width,
            $this->bs_height,
            $this->effective_area,
            $this->trim_area,
            $this->surplus_area,
            $this->scrap_area,
            $this->s1,
            $this->s2,
            $this->s3,
            $this->s4,
            $this->s5,
            $this->s6,
            $this->s7,
            $this->s8,
            $this->canvas,
            $this->mold,
            $this->ink,
            $this->provider_id,
            $this->standar_pack,
            $this->comments,
            $this->is_fsc,
            $this->origen,
            $this->has_versions,
            $this->scrap_factor,
            $this->cost_sale,
            $this->moq,
            $this->staff_user_id,
            $this->date_sale,
            $this->comment_sales,
            $this->status,
            $number_part_id
        ];

        if ($this->sql->update($query,$params)) {
            return true;
        } else {
            return false;
        }
    }

    public function get_prices() {
        $query = 'SELECT t1.`number_part_id`, t1.`cost_mp` FROM `dlc_parts` t1;';
        $params = [];
        return ($rs=$this->sql->select($query,$params)) ? $rs : false ;
    }
    public function get_price($npi) {
        $query = 'SELECT t1.`number_part_id`,t1.`number_part`, t1.`cost_mp` FROM `dlc_parts` t1 WHERE t1.`number_part_id` = ?;';
        $params = [
            $npi
        ];
        return ($rs=$this->sql->select($query,$params)) ? $rs[0] : false ;
    }

    function get_active_parts(){
        $query = 'SELECT `number_part_id`,`number_part` FROM `dlc_parts` WHERE `active` = 1
                ';
        return $this->sql->select($query,array());
    }
    function add_price($npi,$cost_mp){
        $query = 'UPDATE `dlc_parts` SET `cost_mp` = ? WHERE `number_part_id` = ?;';
        $params = [
            $cost_mp,
            $npi
        ];
        return $this->sql->update($query,$params);
    }

    function updateImg1($number_part_id,$img){
        $query = "UPDATE `dlc_parts` SET ".$img." = 1 WHERE `number_part_id` = ?;";
        $params = [
            $number_part_id
        ];
        return $this->sql->update($query,$params);
    }
}