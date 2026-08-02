<?php
/**
 * Action Router using Config Constant
 */
require_once '../../includes/init.php'; 

if (defined('PHP_PROCESSES_PATH')) {
    require_once PHP_PROCESSES_PATH . 'process_add_members.php';
} else {
    die("Configuration Error: PHP_PROCESSES_PATH not defined.");
}
?>