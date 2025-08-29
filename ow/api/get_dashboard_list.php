<?php
error_reporting(0); // 모든 경고 숨김
ini_set('display_errors', 0); // 화면에 에러 표시 X
include "../../include/common/common.php";
header('Content-Type: application/json');


$list = get_dashboard_list();

// 스케줄별로 그룹핑 locations 배열 구성
$users = [];
foreach ($list as $row) {
    $userId = $row['user_id'];
    if (!isset($users[$userId])) {
        $users[$userId] = [
            'user_id' => $userId,
            'emp_no' => $row['EMP_NO'],
            'user_name' => $row['user_name'],
            'position' => $row['position'],
            'schedule' => null, // 스케줄 없으면 null
            'sequence' => $row['sequence'],
            'type_id' => $row['type_id'],
            'wcode' => null, // 근태 코드 기본 null
        ];
    }

    if ($row['schedule_id']) {
        if (!$users[$userId]['schedule']) {
            $users[$userId]['schedule'] = [
                'schedule_id' => $row['schedule_id'],
                'start_date' => $row['start_date'],
                'end_date' => $row['end_date'],
                'locations' => [],
            ];
        }
        $users[$userId]['schedule']['locations'][] = [
            'location' => $row['location'],
        ];
    }
}

require_once $_SERVER['DOCUMENT_ROOT'] . '/ow/config/db_config.php';

try {
    $conn = getDbConnection();
} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
    exit;
}
if (!$conn) {
    $e = oci_error();
    echo json_encode(['error' => $e['message']], JSON_UNESCAPED_UNICODE);
    exit;
}
/*CONVERT(NAME, 'AL32UTF8') AS*/

// 2. SQL 실행
$sql = "SELECT A.NO_EMP, A.CD_WCODE||':'||B.NM_WCODE CD_WCODE                                               
           FROM NEOE.HR_WTMCALC A                                                                                                                
           , (SELECT CD_WCODE, NM_WCODE FROM NEOE.HR_WCODE WHERE CD_COMPANY ='8000') B                                                   
      WHERE A.CD_WCODE = B.CD_WCODE(+)                                                                                                         
       AND A.DT_WORK like to_char(sysdate,'yyyymmdd') and a.cd_wcode = 'G05'";

$stid = oci_parse($conn, $sql);
oci_execute($stid);

// 3. 결과 추출 및 배열로 변환

$wcodeData = [];
while ($row = oci_fetch_assoc($stid)) {
    $wcodeData[$row['NO_EMP']] = $row['CD_WCODE'];
}

// wcode 데이터를 users에 매칭
foreach ($users as &$user) {
    if (isset($wcodeData[$user['emp_no']])) {
        $user['wcode'] = $wcodeData[$user['emp_no']];
    }
}

// 5. 리소스 정리
oci_free_statement($stid);
oci_close($conn);

echo json_encode(array_values($users), JSON_UNESCAPED_UNICODE);
