<?php 

session_start(); // 반드시 최상단에
include "../../include/common/common.php";


$data = json_decode(file_get_contents("php://input"), true);

$start = $data['start_time'] ?? null;
$end = $data['end_time'] ?? null;
$destinations = $data['destinations'] ?? [];
$user_id = $_SESSION['user_id']; 
$type_id = $data['type'] ?? [];          

try {
    $conn->beginTransaction();
    
    $schedule_id = insert_schedule($type_id, $user_id, $start, $end);

    if(!empty($destinations)) {
        insert_locations($schedule_id, $destinations);
    }

    $conn->commit();
    echo json_encode(["success" => true, "schedule_id" => $schedule_id]);
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>