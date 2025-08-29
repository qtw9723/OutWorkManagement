<?php 

session_start(); // 반드시 최상단에
include "../../include/common/common.php";

$data = json_decode(file_get_contents("php://input"), true);

$pass = $data['pass'] ?? null;
$name = $data['name'] ?? null;
$position = $data['position'] ?? null;
$user_id = $_SESSION['user_id']; 

try {
    $conn->beginTransaction();
    if($pass){
        $pass = password_hash($pass, PASSWORD_DEFAULT);
        update_profile_pass($pass,$name,$position,$user_id);
    }else{
        update_profile($name,$position,$user_id);
    }

    $conn->commit();
    echo json_encode(["success" => true, "schedule_id" => $schedule_id]);
} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>