<?php

require_once $_SERVER['DOCUMENT_ROOT'] . '/controllers/CalendarController.php';

$type = $_GET['type'] ?? '';
$controller = new CalendarController();
$controller->list($type);
?>