<?php
    require_once('../classes/common/MySqlPdoHandler.class.php');

    $MySqlHandler = MySqlPdoHandler::getInstance();
    $MySqlHandler->connect('dss');
    $MySqlHandler->Query("SET NAMES utf8");

    $email = $_POST['email'];
    $pass = $_POST['password'];

    if ($info_usuario = $MySqlHandler->select('SELECT t1.*, t2.`department_name` FROM `dss_staff_users` t1 LEFT JOIN `dss_departments` t2 ON t1.`department_id` = t2.`id` WHERE t1.`email` = ? AND t1.`password` = ? AND t1.`active` = 1;', array($email, md5($pass)))) {
        session_start();
        //Guardamos todos los permisos en una variable de sesion
       foreach ($MySqlHandler->select('SELECT `permission_id` FROM `dss_permissions_users` WHERE `staff_user_id` = ?;', array($info_usuario[0]['id'])) as $key => $p) { $privileges[] = $p['permission_id']; }

        $_SESSION['privileges_dss'] = $privileges;
        $_SESSION['dss_user'] = $info_usuario;

        $dss_user = $_SESSION['dss_user'];
        header('Location: /dss/home/index');
        die();
    }else{
        header('Location: /dss/?error=bad_user');
        die();
    }