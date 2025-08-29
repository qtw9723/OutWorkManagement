<?php
session_start(); // 반드시 최상단에
include "../../include/common/common.php";


$data = json_decode(file_get_contents("php://input"), true);

$schedule_id = $data['schedule_id'] ?? null;
$user_id = $_SESSION['user_id'];
$start_date = $data['start_date'] ?? null;

try {
    $conn->beginTransaction();
    
    end_now($user_id,$schedule_id,$start_date);

    $conn->commit();
    echo json_encode(["success" => true, "schedule_id" => $schedule_id]);
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>