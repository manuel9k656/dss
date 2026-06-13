<?php
    session_start();
    session_destroy();
    unset($_SESSION['dss_user']);
    header('location: /dss/index.php');
?>