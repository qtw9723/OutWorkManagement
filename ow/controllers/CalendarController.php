<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/models/CalendarModel.php';


class CalendarController {
    public function list(string $type) {
        $model = new CalendarModel();
        $events = $model->getEvents($type);

        // JSON으로 응답
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($events, JSON_UNESCAPED_UNICODE);
    }
}
?>