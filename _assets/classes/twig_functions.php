<?php

$has_privileges = new \Twig\TwigFunction('has_privileges', function ($permission_id) {
  $MySqlHandler = MySqlPdoHandler::getInstance();
  $MySqlHandler->connect('dss');
  $MySqlHandler->Query("SET NAMES utf8");
  $MySqlHandler->Query("SET GLOBAL group_concat_max_len=15000");
  if ($MySqlHandler->select('SELECT t1.* FROM `dss_permissions_users` t1 LEFT JOIN `dss_permissions` t2 ON t1.`permission_id` = t2.`id` WHERE t1.`permission_id` = ? AND t1.`staff_user_id` = ? AND t2.`status` = 1 LIMIT 1;',array($permission_id,$_SESSION['dss_user'][0]['id']))) {
    return true;
  } else {
    return false;
  }
});
$has_notifications = new \Twig\TwigFunction('has_notifications', function ($department_id) {
  $MySqlHandler = MySqlPdoHandler::getInstance();
  $MySqlHandler->connect('dss');
  $MySqlHandler->Query("SET NAMES utf8");
  $MySqlHandler->Query("SET GLOBAL group_concat_max_len=15000");
 

  if($_SESSION['dss_user'][0]['id'] == 13){
    return ($rs=$MySqlHandler->select('SELECT
                                      COUNT(*) AS `notifications`
                                      FROM `dss_new_part_activities`
                                      WHERE `status` = 0 and `data_start` IS NOT NULL;',
                                      array())) ? $rs[0] : false ;
  }elseif ($_SESSION['dss_user'][0]['id'] == 30) {
    return ($rs=$MySqlHandler->select('SELECT
                                      COUNT(*) AS `notifications`
                                      FROM `dss_new_part_activities`
                                      WHERE  `department_asignament` IN (1,3,5,8,13) AND `status` = 0 and `data_start` IS NOT NULL;',
                                      array())) ? $rs[0] : false ;
  }elseif ($_SESSION['dss_user'][0]['id'] == 59) {
    return ($rs=$MySqlHandler->select('SELECT
                                      COUNT(*) AS `notifications`
                                      FROM `dss_new_part_activities`
                                      WHERE  `department_asignament` IN (2,4,7,10) AND `status` = 0 and `data_start` IS NOT NULL;',
                                      array())) ? $rs[0] : false ;
  }else{
    return ($rs=$MySqlHandler->select('SELECT
                                        COUNT(*) AS `notifications`
                                        FROM `dss_new_part_activities`
                                        WHERE `department_asignament` = ? AND `status` = 0 and `data_start` IS NOT NULL;',
                                        array($department_id)))? $rs[0] : false ;
  }
  
});

// Función global para calcular la diferencia entre dos fechas
$datetimeDiffDays = new \Twig\TwigFunction('datetimeDiffDays', function ($dt1, $dt2=false) {
    if (!is_null($dt1) OR $dt1 != '') {
        $t1 = strtotime($dt1);
        $t2 = ($dt2==false) ? strtotime("now") : strtotime($dt2) ;

        if ($t1 > $t2) {
          $dtd = new stdClass();
          $dtd->day = 0;
          $dtd->hour = 0;
          $dtd->min = 0;
          $dtd->sec = 0;
        }else{
          $dtd = new stdClass();
          $dtd->interval = $t2 - $t1;
          $dtd->total_sec = abs($t2-$t1);
          $dtd->total_min = floor($dtd->total_sec/60);
          $dtd->total_hour = floor($dtd->total_min/60);
          $dtd->total_day = floor($dtd->total_hour/24);

          $dtd->day = $dtd->total_day;
          $dtd->hour = $dtd->total_hour -($dtd->total_day*24);
          $dtd->min = $dtd->total_min -($dtd->total_hour*60);
          $dtd->sec = $dtd->total_sec -($dtd->total_min*60);
        }
        return [
          $dtd->day,
          $dtd->hour,
          $dtd->min,
          $dtd->sec
        ];

      }else{
        return 'N/A';
      }
});





$twig->addFunction($has_privileges);
$twig->addFunction($datetimeDiffDays);
$twig->addFunction($has_notifications);
