<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/config/db_config.php';
class CalendarModel
{
    public function getEvents(string $type)
    {
        try {
            $conn = getDbConnection();
        } catch (Exception $e) {
            echo $e->getMessage();
            exit;
        }
        if (!$conn) {
            $e = oci_error();
            $events[] = [
                'error' => $e['message']
            ];
            echo $events;
            exit;
        }
/*CONVERT(NAME, 'AL32UTF8') AS*/

        // 2. SQL 실행
        switch ($type) {
            case 'usr':
        $sql = "SELECT  NAME, NOTES , start_date,
               end_date
        FROM FIELDTRACK_LOG
        where ID = '20240002'";
              break;
            case 'admin':
        $sql = "SELECT  NAME, NOTES , start_date,
               end_date
        FROM FIELDTRACK_LOG";
              break;
            default:
        $sql = "SELECT  NAME, NOTES , start_date,
               end_date
        FROM FIELDTRACK_LOG";
          }

        $stid = oci_parse($conn, $sql);
        oci_execute($stid);

        // 3. 결과 추출 및 배열로 변환
        $events = [];

        while ($row = oci_fetch_assoc($stid)) {
 
            $events[] = [
                'title' =>  $row['NAME'].'|' .$row['NOTES'],
                'start' => $row['START_DATE'],
                'end'   => $row['END_DATE']
            ];
        }

        // 5. 리소스 정리
        oci_free_statement($stid);
        oci_close($conn);
        echo json_encode($events, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
?>