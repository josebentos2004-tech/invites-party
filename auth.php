<?php
// auth.php
session_start();

if (!isset($_SESSION['dono_evento_id'])) {
    header("Location: login.php");
    exit;
}

$dono_evento_id = $_SESSION['dono_evento_id'];
?>