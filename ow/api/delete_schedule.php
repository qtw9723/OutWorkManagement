<?php 

session_start(); // 반드시 최상단에
include "../../include/common/common.php";


$data = json_decode(file_get_contents("php://input"), true);

$schedule_id = $data['schedule_id'] ?? [];

try {
    $conn->beginTransaction();

    delete_schedule($schedule_id);

    $conn->commit();
    echo json_encode(["success" => true, "schedule_id" => $schedule_id]);
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>