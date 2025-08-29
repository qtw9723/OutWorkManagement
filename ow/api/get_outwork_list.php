<?php 
include "../../include/common/common.php";

header('Content-Type: application/json');

$list = get_outwork_list($_SESSION['user_id']);

// 날짜 포맷 필드 추가
foreach ($list as &$item) {
    if (!empty($item['start_date'])) {
        $start = new DateTime($item['start_date']);
        $item['start_date'] = $start->format('Y-m-d\TH:i'); 
        $item['formatted_start_date'] = $start->format('H시i분');
        $item['bt_start_date'] = $start->format('m월 d일');
    } else {
        $item['formatted_start_date'] = null;
    }
    
    if (!empty($item['end_date'])) {
        $end = new DateTime($item['end_date']);
        $item['end_date'] = $end->format('Y-m-d\TH:i');
        $item['formatted_end_date'] = $end->format('H시i분');
        $item['bt_end_date'] = $end->format('m월 d일');
    } else {
        $item['formatted_end_date'] = null;
    }
}
unset($item); // 참조 해제

echo json_encode($list);
?>