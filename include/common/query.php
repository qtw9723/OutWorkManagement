<?
function m64_cate($where, $table)
{
	global $conn;
	$d = mysqli_query($conn, "select * from $table $where");
	return $d;
}

function m64_cate2($where, $table)
{
	global $conn;
	$d = mysqli_query($conn, "select distinct(p_cate2) from $table $where");
	return $d;
}

function get_temp_data($col, $idx, $table)
{
	global $conn;

	$sql = "SELECT * FROM `$table` WHERE $col = :idx";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':idx', $idx);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}
function get_data($idx, $table)
{
	global $conn;

	$sql = "SELECT * FROM `$table` WHERE idx = :idx";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':idx', $idx);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}
function get_code_data($c_code, $table)
{
	global $conn;

	$sql = "SELECT * FROM `$table` WHERE c_code = :c_code";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':c_code', $c_code);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}
function get_group_cate_code_data($c_code, $table, $group)
{
	global $conn;

	$sql = "SELECT * FROM `$table` WHERE c_code = :c_code and category = :group ";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':c_code', $c_code);
	$stmt->bindParam(':group', $group);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}
function get_group_code_data($c_code, $cate_group, $depth, $table)
{
	global $conn;


	$sql = "SELECT * FROM `$table` WHERE c_code = :c_code and category =:cate_group and depth = :depth";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':c_code', $c_code);
	$stmt->bindParam(':cate_group', $cate_group);
	$stmt->bindParam(':depth', $depth);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}


function get_data2($where = "", $bindParam = "", $table)
{
	global $conn;
	$sql = "select * from $table $where order by idx desc limit 0,1";

	$stmt = $conn->prepare($sql);

	//============= ���� ���ε� ===============
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {
			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][1]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][1]});
			}
		}
	}
	//============= ���� ���ε� ===============
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);
	return $d;
}

function get_data3($where, $table)
{
	global $conn;
	$sql = "select * from $table $where order by idx desc limit 0,1 ";
	$d = mysqli_fetch_array(mysqli_query($conn, $sql));
	return $d;
}

function get_data_custom($table, $sort = "", $column = "", $where = "", $bindParam = "", $query_print = false)
{
	global $conn;
	if (!$sort) {
		$sort = "idx desc";
	}

	if (!$column) {
		$column = "*";
	}

	$sql = "select $column from $table $where order by $sort limit 0,1 ";

	$stmt = $conn->prepare($sql);

	//============= ���� ���ε� ===============
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {
			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][1]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][1]});
			}
		}
	}
	//============= ���� ���ε� ===============
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);




	return $d;
}


function get_data4($pname, $table)
{
	global $conn;
	$sql = "select file1 from $table where pname = '$pname' order by idx desc limit 0,1 ";
	$d = mysqli_fetch_array(mysqli_query($conn, $sql));
	return $d;
}

function get_data5($pname, $table)
{
	global $conn;
	$sql = "select color from $table where pname = '$pname' order by idx desc limit 0,1 ";
	$d = mysqli_fetch_array(mysqli_query($conn, $sql));
	return $d;
}



function data_total($where = "", $bindParam = "", $table, $count = "count(*) as total")
{
	global $conn;

	$sql = "SELECT $count FROM `$table` $where";
	$stmt = $conn->prepare($sql);

	//============= ���� ���ε� ===============
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {
			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][1]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][1]});
			}
		}
	}
	//============= ���� ���ε� ===============

	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);
	return $d['total'];
}
function data_in_set_total($where = "", $bindParam = "", $table, $count = "count(*) as total")
{
	global $conn;

	$sql = "SELECT $count FROM `$table` $where";
	$stmt = $conn->prepare($sql);

	//============= ���� ���ε� ===============
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {
			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][1]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][1]});
			}
		}
	}
	//============= ���� ���ε� ===============

	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);
	return $d['total'];
}


function get_list($where = "", $bindParam = "", $table, $orderby = "", $page = "", $list_count = "", $query_print = false)
{
	global $conn;
	//$bindParam �迭 �� 0: �ʵ��, 1: �ʵ� ��, 2: �� ������(=,like,<>) 
	if (!$page) {
		$page = 1;
	}

	if (!$list_count) {
		$list_count = 10;
	}
	$list_start = ($page - 1) * $list_count; //���� ��ȣ


	$sql = "select * from $table $where";


	if (!$orderby) {
		$sql .= " order by idx desc";
	} else {
		$sql .= " " . $orderby;
	}

	$stmt = $conn->prepare($sql);
	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================
	$stmt->execute();
	$list_total = $stmt->rowCount(); //�� ����

	$sql .= " limit :list_start, :list_count ";
	$stmt = $conn->prepare($sql);

	$stmt->bindParam(':list_start', $list_start, PDO::PARAM_INT);
	$stmt->bindParam(':list_count', $list_count, PDO::PARAM_INT);

	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================

	$stmt->execute();

	$total_page = ceil($list_total / $list_count);
	$number = $list_total - $list_start;
	$result = $stmt;
	$list_result['result'] = $result;
	$list_result['total_page'] = $total_page;
	$list_result['list_total'] = $list_total;
	$list_result['number'] = $number;

	if ($query_print == true) {
		echo $sql;
	}

	return $list_result;
}
function get_union_list($where = "", $bindParam = "", $column = "", $table, $union_table, $orderby = "", $pg, $list_count, $query_print = false)
{
	global $conn;

	if (!$page) {
		$page = 1;
	}
	$list_start = ($page - 1) * $list_count;

	$sql = "(select $column, '$table' as tblName from $table $where)";
	if ($union_table != "") {
		foreach ($union_table as $key => $val) {
			$sql .= " union (select $column, '$val' as tblName from $val $where)";
		}
	}

	if (!$orderby) {
		$sql .= " order by regdate desc";
	} else {
		$sql .= " " . $orderby;
	}

	$stmt = $conn->prepare($sql);

	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================
	$stmt->execute();
	$list_total = $stmt->rowCount(); //�� ����

	$sql .= " limit :list_start, :list_count ";

	$stmt = $conn->prepare($sql);

	$stmt->bindParam(':list_start', $list_start, PDO::PARAM_INT);
	$stmt->bindParam(':list_count', $list_count, PDO::PARAM_INT);

	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================

	$stmt->execute();

	$total_page = ceil($list_total / $list_count);
	$number = $list_total - $list_start;
	$result = $stmt;
	$list_result['result'] = $result;
	$list_result['total_page'] = $total_page;
	$list_result['list_total'] = $list_total;
	$list_result['number'] = $number;

	if ($query_print == true) {
		echo $sql;
	}

	return $list_result;
}

function get_join_list($where = "", $bindParam = "", $column = "a.*,b.*", $table, $table2, $join_code = "a.idx = b.idx", $orderby = "", $page = "", $list_count = "", $query_print = false)
{

	global $conn;
	//$bindParam �迭 �� 0: �ʵ��, 1: �ʵ� ��, 2: �� ������(=,like,<>) 
	if (!$page) {
		$page = 1;
	}

	if (!$list_count) {
		$list_count = 10;
	}
	$list_start = ($page - 1) * $list_count; //���� ��ȣ

	$sql = "select $column from $table as a left join $table2 as b on ($join_code)  $where ";

	//$sql = "select * from $table $where";

	if (!$orderby) {
		$sql .= " order by idx desc";
	} else {
		$sql .= " " . $orderby;
	}
	$stmt = $conn->prepare($sql);
	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================
	$stmt->execute();
	$list_total = $stmt->rowCount(); //�� ����

	$sql .= " limit :list_start, :list_count ";

	$stmt = $conn->prepare($sql);

	$stmt->bindParam(':list_start', $list_start, PDO::PARAM_INT);
	$stmt->bindParam(':list_count', $list_count, PDO::PARAM_INT);

	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================

	$stmt->execute();

	$total_page = ceil($list_total / $list_count);
	$number = $list_total - $list_start;
	$result = $stmt;
	$list_result['result'] = $result;
	$list_result['total_page'] = $total_page;
	$list_result['list_total'] = $list_total;
	$list_result['number'] = $number;

	if ($query_print == true) {
		echo $sql;
	}

	return $list_result;
}


function get_list2($where = "", $bindParam = "", $table, $orderby = "", $page = "", $list_start = "", $list_count = "", $query_print = false)
{
	global $conn;
	//$bindParam �迭 �� 0: �ʵ��, 1: �ʵ� ��, 2: �� ������(=,like,<>) 
	if (!$page) {
		$page = 1;
	}

	if (!$list_count) {
		$list_count = 10;
	}
	if (!$list_start) {
		$list_start = ($page - 1) * $list_count; //���� ��ȣ
	}


	$sql = "select * from $table $where";

	if (!$orderby) {
		$sql .= " order by idx desc";
	} else {
		$sql .= " " . $orderby;
	}

	$stmt = $conn->prepare($sql);
	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================
	$stmt->execute();
	$list_total = $stmt->rowCount(); //�� ����

	$sql .= " limit :list_start, :list_count ";
	$stmt = $conn->prepare($sql);

	$stmt->bindParam(':list_start', $list_start, PDO::PARAM_INT);
	$stmt->bindParam(':list_count', $list_count, PDO::PARAM_INT);

	//============= ������ ���ε� ====================
	if ($bindParam) {
		for ($i = 0; $i < count($bindParam); $i++) {

			if ($bindParam[$i][2] == "like") {
				$stmt->bindValue(':' . $bindParam[$i][0], '%' . $bindParam[$i][1] . '%');
			} else {
				${$bindParam[$i][0]} = $bindParam[$i][1];
				$stmt->bindParam(':' . $bindParam[$i][0], ${$bindParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================

	$stmt->execute();

	$total_page = ceil($list_total / $list_count);
	$number = $list_total - $list_start;
	$result = $stmt;
	$list_result['result'] = $result;
	$list_result['total_page'] = $total_page;
	$list_result['list_total'] = $list_total;
	$list_result['number'] = $number;

	if ($query_print == true) {
		echo $sql;
	}

	return $list_result;
}

function admin_list()
{
	global $conn;
	$query = "select * from gh_admin where display=1";

	$query = $query . " order by idx asc";

	return mysqli_query($conn, $query);
	//	return $query;
}


function admin_total()
{
	global $conn;
	$query = "select count(*) from gh_admin where display=1";
	$result = mysqli_query($conn, $query) or die(mysqli_error());
	$row = mysqli_fetch_row($result);
	return $row[0];
}


function get_board_info($bo_table)
{
	global $conn;

	$sql = "SELECT * FROM `gh_board` WHERE bo_table = :bo_table";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':bo_table', $bo_table);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);
	return $d;
}

function board_count_up($idx, $bo_table)
{
	global $conn;
	$sql = "update gh_board_$bo_table set b_count=b_count+1 where idx=:idx";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':idx', $idx);
	$stmt->execute();
	//	return $sql;
}

function count_up($idx, $table_name)
{
	global $conn;
	$sql = "update $table_name set hit = hit+1 where idx=:idx";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':idx', $idx);
	$stmt->execute();
	//	return $sql;
}


function prev_post($table_name, $post_idx, $column = "idx", $where = "", $pnParam = "")
{ //������
	global $conn;

	$sql = "select $column from $table_name where idx > :post_idx $where order by idx asc limit 1";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':post_idx', $post_idx);
	//============= ������ ���ε� ====================
	if ($pnParam) {
		for ($i = 0; $i < count($pnParam); $i++) {
			if ($pnParam[$i][2] == "like") {
				$stmt->bindValue(':' . $pnParam[$i][0], '%' . $pnParam[$i][1] . '%');
			} else {
				${$pnParam[$i][0]} = $pnParam[$i][1];
				$stmt->bindParam(':' . $pnParam[$i][0], ${$pnParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================

	$stmt->execute();
	$prev_row = $stmt->rowCount();
	if ($prev_row > 0) {
		$prev = $stmt->fetch(PDO::FETCH_ASSOC);
		$prev = array_map('stripslashes', $prev);
		$column = explode(",", $column);
		$prev_data = [];
		for ($i = 0; $i < count($column); $i++) {
			$prev_data[$column[$i]] = $prev[$column[$i]];
		}
	} else {
		$prev_data = "";
	}
	return $prev_data;
}

function next_post($table_name, $post_idx, $column = "idx", $where = "", $pnParam = "")
{ //������
	global $conn;

	$sql = "select $column from $table_name where idx < :post_idx $where order by idx desc limit 1";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':post_idx', $post_idx);
	//============= ������ ���ε� ====================
	if ($pnParam) {
		for ($i = 0; $i < count($pnParam); $i++) {
			if ($pnParam[$i][2] == "like") {
				$stmt->bindValue(':' . $pnParam[$i][0], '%' . $pnParam[$i][1] . '%');
			} else {
				${$pnParam[$i][0]} = $pnParam[$i][1];
				$stmt->bindParam(':' . $pnParam[$i][0], ${$pnParam[$i][0]});
			}
		}
	}
	//============= ������ ���ε� ====================

	$stmt->execute();
	$next_row = $stmt->rowCount();
	if ($next_row > 0) {
		$next = $stmt->fetch(PDO::FETCH_ASSOC);
		$next = array_map('stripslashes', $next);
		$column = explode(",", $column);
		$next_data = [];
		for ($i = 0; $i < count($column); $i++) {
			$next_data[$column[$i]] = $next[$column[$i]];
		}
	} else {
		$next_data = "";
	}
	return $next_data;
}

function get_member_data($id)
{
	global $conn;

	$sql = "SELECT * FROM `OW_USERS` WHERE user_id = :id and use_yn = 'Y'";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':id', $id);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}

function check_schedule_date($userId, $start_time, $end_time, $schedule_id)
{
	global $conn;
	$flag = false;
	$sql = "
			SELECT COUNT(*) as cnt
			FROM OW_SCHEDULE
			WHERE user_id = :user_id
			AND (
					(start_date <= :end_time AND end_date >= :start_time)
				)
			AND SCHEDULE_ID != :schedule_id
			";

	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':user_id' => $userId,
		':start_time' => $start_time,
		':end_time' => $end_time,
		':schedule_id' => $schedule_id
	]);

	$row = $stmt->fetch(PDO::FETCH_ASSOC);

	if ($row['cnt'] > 0) {
		$flag = true;
	}
	return $flag;
}

function insert_schedule($type_id, $user_id, $start, $end)
{
	if (check_schedule_date($user_id, $start, $end, 0)) { //겹치는 기간 체크
		echo json_encode(['success' => false, 'message' => '이미 등록된 기간과 겹칩니다.']);
		exit;
	}

	global $conn;
	$sql = "INSERT INTO OW_SCHEDULE (TYPE_ID, USER_ID, START_DATE, END_DATE)
            VALUES (:type_id, :user_id, :start, :end)";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':type_id' => $type_id,
		':user_id' => $user_id,
		':start' => $start,
		':end' => $end
	]);
	return $conn->lastInsertId();
}

function insert_locations($schedule_id, $destinations)
{
	global $conn;
	$seq = 1; // 기본값

	foreach ($destinations as $dest) {
		$stmt = $conn->prepare("INSERT INTO OW_LOCATION (SCHEDULE_ID, SEQUENCE, LOCATION, REMARKS) VALUES (:schedule_id, :seq, :location, :remarks)");
		$stmt->execute([
			':schedule_id' => $schedule_id,
			':seq' => $seq,
			':location' => $dest['location'],
			':remarks' => $dest['notes']
		]);
		$seq++; // 다음 순번
	}
}

function delete_schedule($schedule_id)
{
	global $conn;

	// $sql = "DELETE FROM OW_LOCATION
	// 		WHERE SCHEDULE_ID = :schedule_id;";
	// $stmt = $conn->prepare($sql);
	// $stmt->execute([
	// 	':schedule_id' => (int)$schedule_id
	// ]);

	$sql = "DELETE FROM OW_SCHEDULE
			WHERE SCHEDULE_ID = :schedule_id;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':schedule_id' => (int)$schedule_id
	]);
}

function update_schedule($start, $end, $schedule_id, $type_id, $user_id)
{
	if (check_schedule_date($user_id, $start, $end, $schedule_id)) { //겹치는 기간 체크
		echo json_encode(['success' => false, 'message' => '이미 등록된 기간과 겹칩니다.']);
		exit;
	}

	global $conn;

	$sql = "DELETE FROM OW_LOCATION
			WHERE SCHEDULE_ID = :schedule_id;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':schedule_id' => $schedule_id
	]);

	$sql = "UPDATE OW_SCHEDULE
				SET START_DATE = :start_date,
    			END_DATE = :end_date,
    			UPDATE_AT = NOW(),
				type_id = :type
			WHERE SCHEDULE_ID = :schedule_id;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':start_date' => $start,
		':end_date' => $end,
		':schedule_id' => $schedule_id,
		':type' => $type_id
	]);
}
//일반정보 변경
function update_profile($name, $position, $user_id)
{
	global $conn;

	$sql = "UPDATE OW_USERS
				SET 
    			USER_NAME = :name,
    			POSITION = :position,
				UPDATE_AT = NOW()
			WHERE USER_ID = :user_id;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':name' => $name,
		':position' => $position,
		':user_id' => $user_id
	]);
	if ($stmt->rowCount() == 0) {
		$conn->rollBack();
		echo json_encode(['success' => false, 'message' => '이미 등록된 값과 같습니다.']);
		exit;
	} else if (($stmt->rowCount() > 1)) {
		$conn->rollBack();
		echo json_encode(['success' => false, 'message' => '같은 아이디가 여러개 있습니다. 정보팀에 문의해 주세요.']);
		exit;
	}
}
//비밀번호 변경
function update_profile_pass($pass, $name, $position, $user_id)
{
	global $conn;

	$sql = "UPDATE OW_USERS
				SET PASSWORD = :pass,
    			USER_NAME = :name,
    			POSITION = :position,
				UPDATE_AT = NOW()
			WHERE USER_ID = :user_id;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':pass' => $pass,
		':name' => $name,
		':position' => $position,
		':user_id' => $user_id
	]);
	if ($stmt->rowCount() == 0) {
		$conn->rollBack();
		echo json_encode(['success' => false, 'message' => '이미 등록된 값과 같습니다.']);
		exit;
	} else if (($stmt->rowCount() > 1)) {
		$conn->rollBack();
		echo json_encode(['success' => false, 'message' => '같은 아이디가 여러개 있습니다. 정보팀에 문의해 주세요.']);
		exit;
	}
}

function get_outwork_list($user_id)
{
	global $conn;

	$sql = "SELECT 
			    S.SCHEDULE_ID,
				S.start_date,
				S.end_date,
				S.type_id,
    			L.LOCATION,
    			L.REMARKS
			FROM OW_SCHEDULE S
			LEFT JOIN OW_LOCATION L ON L.SCHEDULE_ID = S.SCHEDULE_ID
			WHERE S.user_id = :id
			AND (
				(S.end_date + INTERVAL 2 DAY) > NOW()
				OR NOW() BETWEEN S.start_date AND S.end_date
			)
			ORDER BY S.start_date asc ,L.SEQUENCE;";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':id', $user_id);
	$stmt->execute();
	$d = $stmt->fetchAll(PDO::FETCH_ASSOC);

	return $d;
}

function start_now($user_id,$schedule_id,$end_date)
{
	// 지금시간 시작
	$start = date('Y-m-d H:i:s');

	if (check_schedule_date($user_id, $start, $end_date, $schedule_id)) { //겹치는 기간 체크
		echo json_encode(['success' => false, 'message' => '해당 기간엔 다른 일정이 있습니다.']);
		exit;
	}

	global $conn;
	$sql = "UPDATE OW_SCHEDULE
			SET START_DATE = NOW(),
				UPDATE_AT  = NOW()
			WHERE SCHEDULE_ID = :SID;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':SID' => $schedule_id
	]);
}

function end_now($user_id,$schedule_id,$start_date)
{
	// 지금시간 종료
	$end = date('Y-m-d H:i:s');
	if (check_schedule_date($user_id, $start_date, $end, $schedule_id)) { //겹치는 기간 체크
		echo json_encode(['success' => false, 'message' => '해당 기간엔 다른 일정이 있습니다.']);
		exit;
	}

	global $conn;
	$sql = "UPDATE OW_SCHEDULE
			SET END_DATE = NOW(),
				UPDATE_AT  = NOW()
			WHERE SCHEDULE_ID = :SID;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':SID' => $schedule_id
	]);
}

function get_dashboard_list()
{
	global $conn;

	// 모든 사용자 + 현재 시간 포함 스케줄
	$sql = "
		SELECT 
			U.user_id,
			U.user_name,
			U.position,
			U.EMP_NO,
			S.schedule_id,
			S.start_date,
			S.end_date,
			S.type_id,
			L.location,
			U.sequence
		FROM OW_USERS U
		LEFT JOIN OW_SCHEDULE S 
			ON U.user_id = S.user_id
			AND NOW() BETWEEN S.start_date AND S.end_date
		LEFT JOIN OW_LOCATION L 
			ON S.schedule_id = L.schedule_id
		WHERE U.USE_YN = 'Y' and U.sequence > 0
		ORDER BY U.sequence, S.start_date, L.sequence
		";

	$stmt = $conn->prepare($sql);
	$stmt->execute();
	$d = $stmt->fetchAll(PDO::FETCH_ASSOC);

	return $d;
}

function delete_tokens($user_id)
{
	global $conn;

	$sql = "DELETE FROM OW_LOGIN_TOKENS
	WHERE user_id = :user_id;";
	$stmt = $conn->prepare($sql);
	$stmt->execute([
		':user_id' => $user_id
	]);
}

function get_admin_data($id)
{
	global $conn;

	$sql = "SELECT * FROM `OW_ADMINS` WHERE admin_id = :id";
	$stmt = $conn->prepare($sql);
	$stmt->bindParam(':id', $id);
	$stmt->execute();
	$d = $stmt->fetch(PDO::FETCH_ASSOC);

	return $d;
}
