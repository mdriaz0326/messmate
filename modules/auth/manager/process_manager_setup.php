<?php
require_once '../../../includes/init.php'; 

if (defined('PHP_PROCESSES_PATH')) {
    require_once PHP_PROCESSES_PATH . 'process_manager_setup.php';
} else {
    die("Configuration Error: PHP_PROCESSES_PATH not defined.");
}
?>