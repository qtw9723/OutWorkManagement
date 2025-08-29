<?
//랜덤 문자 생성
function get_random_string($type='',$len = 10) { 
	$lowercase = 'abcdefghijklmnopqrstuvwxyz';
	$uppercase = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$numeric = '0123456789';
	$special = '~!@#$%^*-';
	$key = '';
	$token = '';
	if ($type == '') {
		$key = $lowercase.$uppercase.$numeric;
	}else{
		if (strpos($type,'09') > -1) $key .= $numeric; //숫자
		if (strpos($type,'az') > -1) $key .= $lowercase; //소문자
		if (strpos($type,'AZ') > -1) $key .= $uppercase; //대문자
		if (strpos($type,'$') > -1) $key .= $special; //특수문자
	}

	for($i = 0; $i < $len; $i++) {
		$token .= $key[mt_rand(0, strlen($key) - 1)];
	}
	return $token;
}

// 마이크로 타임을 얻어 계산 형식으로 만듦
function get_microtime()
{
	list($usec, $sec) = explode(" ",microtime());
	return ((float)$usec + (float)$sec);
}

function smtp_send($smtp="",$id="",$pw="",$body,$subject,$send_email,$send_name,$receive_email,$receive_name,$path="",$file_name="",$error=0){
	require_once(dirname(__FILE__).'/../plugin/PHPMailer/class.phpmailer.php');

	$mail = new PHPMailer();

	$mail->CharSet = "utf-8"; 
	$mail->Encoding = "base64"; 

	if($smtp){
		$mail->IsSMTP(); // telling the class to use SMTP
		
		$mail->Host       = $smtp; // SMTP server
		$mail->SMTPDebug  = $error;                     // enables SMTP debug information (for testing)
																   // 1 = errors and messages
																   // 2 = messages only
		$mail->SMTPAuth   = true;                  // enable SMTP authentication
		//$mail->Host       = $smtp; // sets the SMTP server
		$mail->Port       = 465;                    // set the SMTP port for the GMAIL server 587/465
		$mail->Username   = $id; // SMTP account username
		$mail->Password   = $pw;        // SMTP account password
		$mail->SMTPSecure = "ssl";                  // SSL을 사용함 tls/ssl
	}

	$mail->SetFrom($send_email, $send_name);

	$mail->AddReplyTo($send_email, $send_name);
	$mail->Subject    = $subject;

	//$mail->AltBody    = "To view the message, please use an HTML compatible email viewer!"; // optional, comment out and test

	$mail->MsgHTML($body);


	
	$receive_email_array = explode(",",$receive_email);

	if($path){//첨부파일
		$file_path_array = explode(",",$path);//첨부파일 경로
		$file_name_array = explode(",",$file_name);//첨부파일명
		for($i=0;$i<count($file_path_array);$i++){
			$mail->AddAttachment($file_path_array[$i],$file_name_array[$i]);      // attachment
		}
	}
	
	for($i=0;$i<count($receive_email_array);$i++){

		//$mail->ClearAttachments(); // 첨부파일 초기화
		$mail->ClearAddresses(); //주소초기화
		$mail->Subject    = $subject;
		$address = $receive_email_array[$i];
		$mail->AddAddress($address, $receive_name);
		//$mail->AddAttachment("images/phpmailer_mini.gif"); // attachment

		if(!$mail->Send()) {
		  echo "Mailer Error: " . $mail->ErrorInfo;
		  //alert("메일발송이 실패했습니다.");
		  exit;
		} else {
		   //alert("메일 발송이 완료되었습니다.","/shop/main/html.php?&&htmid=proc/Gifts_02.htm");
		   //exit;
		}
	}

}

// 파일 업로드
function upload_img($value,$img_ext="",$location="") {
	global $_FILES,$_config;
	$item_img = $_FILES[$value]['tmp_name'];
	$item_img_name = $_FILES[$value]['name'];
	$item_img_size = $_FILES[$value]['size'];
	$item_img_type = $_FILES[$value]['type'];
	$item_img_name=strtolower($item_img_name);

	if($item_img_size>0&&$item_img) {

		if(!is_uploaded_file($item_img)) alert("정상적인 방법으로 업로드 해주세요");

		if($item_img_size>0) {
			$s_item_img_name=$item_img_name;
			//확장자 검사
			$img_ext=($img_ext) ? $img_ext : $_config['upfile_ext'];
			if($img_ext) {
				$temp=explode(".",$s_item_img_name);
				$s_point=count($temp)-1;
				$upload_check=strtolower($temp[$s_point]);
				if(strpos($img_ext,$upload_check) === false) alert("업로드는 $img_ext 확장자만 가능합니다");

			}
			@mkdir($_SERVER["DOCUMENT_ROOT"]."/data/", 0707);
			@chmod($_SERVER["DOCUMENT_ROOT"]."/data/", 0707);
			$location=($location) ? $location : $_SERVER["DOCUMENT_ROOT"]."/data/";
			@mkdir($location, 0707);
			@chmod($location, 0707);

			$r_name = get_random_string("az09",10); //랜덤 파일명 생성
			$s_file_name=$value."_".time().$r_name.".".$upload_check;
			$FileCnt = 0;
			while(file_exists($location."/".$s_file_name)) // 화일명이 중복되지 않을때 까지 반복
			{
				$FileCnt++;
				$s_file_name = $value."_".time().$r_name."_".$FileCnt.".".$upload_check;
			}

			if(!move_uploaded_file($item_img,$location."/".$s_file_name)) {
				//echo $item_img." -> ".$location."/".$s_file_name;
				alert("파일업로드가 제대로 되지 않았습니다");
			}
			$file_name=$location."/".$s_file_name;
			@chmod($file_name,0707);
		}
		$inputdata['filename']=$s_file_name;
		$inputdata['o_filename']=$item_img_name;
		$inputdata['locate']=$file_name;
		$inputdata['img_type']=$item_img_type;
		$inputdata['img_size']=$item_img_size;
	}
	return $inputdata;
}

// 멀티 파일 업로드
function upload_multi_img($value,$img_ext="",$location="",$count="") {
	global $_FILES,$_config;
	$item_img = $_FILES[$value]['tmp_name'][$count];
	$item_img_name = $_FILES[$value]['name'][$count];
	$item_img_size = $_FILES[$value]['size'][$count];
	$item_img_type = $_FILES[$value]['type'][$count];
	$item_img_name=strtolower($item_img_name);

	if($item_img_size>0&&$item_img) {

		if(!is_uploaded_file($item_img)) alert("정상적인 방법으로 업로드 해주세요");

		if($item_img_size>0) {
			$s_item_img_name=$item_img_name;
			//확장자 검사
			$img_ext=($img_ext) ? $img_ext : $_config['upfile_ext'];
			if($img_ext) {
				$temp=explode(".",$s_item_img_name);
				$s_point=count($temp)-1;
				$upload_check=strtolower($temp[$s_point]);
				if(strpos($img_ext,$upload_check) === false) alert("업로드는 $img_ext 확장자만 가능합니다");

			}
			@mkdir($_SERVER["DOCUMENT_ROOT"]."/data/", 0707);
			@chmod($_SERVER["DOCUMENT_ROOT"]."/data/", 0707);
			$location=($location) ? $location : $_SERVER["DOCUMENT_ROOT"]."/data/";
			@mkdir($location, 0707);
			@chmod($location, 0707);

			$r_name = get_random_string("az09",10); //랜덤 파일명 생성
			$s_file_name=$value."_".time().$r_name.".".$upload_check;
			$FileCnt = 0;
			while(file_exists($location."/".$s_file_name)) // 화일명이 중복되지 않을때 까지 반복
			{
				$FileCnt++;
				$s_file_name = $value."_".time().$r_name."_".$FileCnt.".".$upload_check;
			}

			if(!move_uploaded_file($item_img,$location."/".$s_file_name)) {
				//echo $item_img." -> ".$location."/".$s_file_name;
				alert("파일업로드가 제대로 되지 않았습니다");
			}
			$file_name=$location."/".$s_file_name;
			@chmod($file_name,0707);
		}
		$inputdata['filename']=$s_file_name;
		$inputdata['o_filename']=$item_img_name;
		$inputdata['locate']=$file_name;
		$inputdata['img_type']=$item_img_type;
		$inputdata['img_size']=$item_img_size;
	}
	return $inputdata;
}


// 쿠키변수 생성
function set_cookie($cookie_name, $value, $expire)
{
	global $gh;

	setcookie(md5($cookie_name), base64_encode($value), GH_SERVER_TIME + $expire, '/', GH_COOKIE_DOMAIN);
}

// 쿠키변수값 얻음
function get_cookie($cookie_name)
{
	$cookie = md5($cookie_name);
	if (array_key_exists($cookie, $_COOKIE))
		return base64_decode($_COOKIE[$cookie]);
	else
		return "";
}

function escape_trim($field)
{
	$str = call_user_func(GH_ESCAPE_FUNCTION, $field);
	return $str;
}

// XSS 관련 태그 제거
function clean_xss_tags($str)
{
	$str = preg_replace('#</*(?:applet|b(?:ase|gsound|link)|embed|frame(?:set)?|l(?:ayer|ink)|meta|object|s(?:cript|tyle)|title|xml)[^>]*+>#i', '', $str);
	return $str;
}

//쿠키저장
function here_setcookie($name, $value, $expire, $path='/'){
	if (headers_sent()) {
		$cookie = $name.'='.urlencode($value).';';
		if ($expire) $cookie .= ' expires='.gmdate('D, d M Y H:i:s', $expire).' GMT';
		if ($expire==1) $cookie .= ' expires='.date('D, d M Y H:i:s', strtotime("+30 day")).' GMT';
		echo '<script language="javascript">parent.document.cookie="'.$cookie.'";</script>';
	} else {
		setcookie($name, $value, $expire, $path);
	}
}

// 한글 한글자(2byte, 유니코드 3byte)는 길이 2, 공란.영숫자.특수문자는 길이 1
function cut_str($str="", $len="", $suffix="…")
{
    global $gh;
    $str = strip_tags(str_replace("&nbsp;","",$str));
    
    
    if (strtoupper($gh['charset']) == 'UTF-8') {
        $c = mb_substr(str_pad(decbin(ord($str[$len])),8,'0',STR_PAD_LEFT),0,2);
        if ($c == '10')
            for (;$c != '11' && $c[0] == 1;$c = mb_substr(str_pad(decbin(ord($str[--$len])),8,'0',STR_PAD_LEFT),0,2));
            return mb_substr($str,0,$len) . (mb_strlen($str)-mb_strlen($suffix) >= $len ? $suffix : '');
    } else {
        $s = substr($str, 0, $len);
        $cnt = 0;
        for ($i=0; $i<strlen($s); $i++)
            if (ord($s[$i]) > 127)
                $cnt++;
                $s = substr($s, 0, $len - ($cnt % 2));
                if (strlen($s) >= strlen($str))
                    $suffix = "";
                    return $s . $suffix;
    }
}

function goto_url($url)
{
	echo "<script type='text/javascript'> location.replace('$url'); </script>";
	exit;
}

// 경고메세지를 경고창으로
function alert($msg='', $url='')
{
	global $g4;

    if (!$msg) $msg = '올바른 방법으로 이용해 주십시오.';

	//header("Content-Type: text/html; charset=$g4[charset]");
	echo "<meta http-equiv=\"content-type\" content=\"text/html; charset=utf-8\">";
	echo "<script type='text/javascript'>alert('$msg');";
    if (!$url)
        echo "history.go(-1);";
    echo "</script>";
    if ($url)
        // 4.06.00 : 불여우의 경우 아래의 코드를 제대로 인식하지 못함
        //echo "<meta http-equiv='refresh' content='0;url=$url'>";
        goto_url($url);
    exit;
}


// 현재페이지, 총페이지수, 한페이지에 보여줄 행, URL
function get_paging($write_pages, $cur_page, $total_page, $url, $add="")
{
	$str = "";
	if ($cur_page > 1) {
		$str .= "<a href='" . $url . "1{$add}'>처음</a>";
		//$str .= "[<a href='" . $url . ($cur_page-1) . "'>이전</a>]";
	}

	$start_page = ( ( (int)( ($cur_page - 1 ) / $write_pages ) ) * $write_pages ) + 1;
	$end_page = $start_page + $write_pages - 1;

	if ($end_page >= $total_page) $end_page = $total_page;

	if ($start_page > 1) $str .= " &nbsp;<a href='" . $url . ($start_page-1) . "{$add}'>이전</a>";

	if ($total_page > 1) {
		for ($k=$start_page;$k<=$end_page;$k++) {
			if ($cur_page != $k)
				$str .= " &nbsp;<a href='$url$k{$add}'><span>$k</span></a>";
			else
				$str .= " &nbsp;<b>$k</b> ";
		}
	}

	if ($total_page > $end_page) $str .= " &nbsp;<a href='" . $url . ($end_page+1) . "{$add}'>다음</a>";

	if ($cur_page < $total_page) {
		//$str .= "[<a href='$url" . ($cur_page+1) . "'>다음</a>]";
		$str .= " &nbsp;<a href='$url$total_page{$add}'>맨끝</a>";
	}
	$str .= "";

	return $str;
}

// 현재페이지, 총페이지수, 한페이지에 보여줄 행, URL
function get_user_paging($write_pages, $cur_page, $total_page, $url, $add="")
{
    $str = "";
    
    if ($cur_page > 1) {
        $str .= '<a class="page_begin" href="'. $url . "1" .$add.'"></a> ';
    }else{
        $str .= '<a class="page_begin" style="pointer-events: none; cursor: default;"></a> ';
    }
    $start_page = ( ( (int)( ($cur_page - 1 ) / $write_pages ) ) * $write_pages ) + 1;
    $end_page = $start_page + $write_pages - 1;
    
    if ($end_page >= $total_page) $end_page = $total_page;
    
    if ($cur_page > 1) {
        $str .= '<a class="page_prev" href="'. $url . ($cur_page-1) .$add.'"></a> ';
    }else{
        $str .= '<a class="page_prev" style="pointer-events: none; cursor: default;"></a> ';
    }
    
    if ($total_page > 1) {
        for ($k=$start_page;$k<=$end_page;$k++) {
            if ($cur_page != $k)
                $str .= '<a href="'.$url.$k.$add.'" >'.$k.'</a> ';
                else
                    $str .= '<strong>'.$k.'</strong> ';
        }
    }else{
        $str .= '<strong>1</strong>';
    }
    
    if ($cur_page < $total_page){
        $str .= ' <a class="page_next" href="' . $url . ($cur_page+1) .$add.'"></a>';
    }else{
        $str .= ' <a class="page_next" style="pointer-events: none; cursor: default;"></a>';
    }
    
    if ($cur_page < $total_page) {
        $str .= ' <a class="page_end" href="'.$url.$total_page.$add.'"></a> ';
    }else{
        $str .= ' <a class="page_end" style="pointer-events: none; cursor: default;"></a>';
    }
    
    $str .= "";
    
    return $str;
}



// 현재페이지, 총페이지수, 한페이지에 보여줄 행, URL
function get_mobile_user_paging($write_pages, $cur_page, $total_page, $url, $add="")
{
	$str = "";

	if ($cur_page > 1) {
		$str .= '<a href="'. $url . "1" .$add.'" class="u-pagination__link u-pagination__link--first"></a> ';
	}else{
		$str .= '<a class="u-pagination__link u-pagination__link--first"></a> ';
	}

	$start_page = ( ( (int)( ($cur_page - 1 ) / $write_pages ) ) * $write_pages ) + 1;
	$end_page = $start_page + $write_pages - 1;

	if ($end_page >= $total_page) $end_page = $total_page;

	if ($start_page > 1) {
		$str .= '<a href="'. $url . ($start_page-1) .$add.'" class="u-pagination__link u-pagination__link--prev"></a> ';
	}else{
		$str .= '<a class="u-pagination__link u-pagination__link--prev"></a> ';
	}

	if ($total_page > 1) {
		for ($k=$start_page;$k<=$end_page;$k++) {
			if ($cur_page != $k)
				$str .= '<a class="u-pagination__link" href="'.$url.$k.$add.'" >'.$k.'</a> ';
			else
				$str .= '<a class="u-pagination__link is-on">'.$k.'</a> ';
		}
	}else{
				$str .= '<a class="u-pagination__link is-on">1</a>';
	}

	if ($total_page > $end_page){
		$str .= ' <a href="' . $url . ($end_page+1) .$add.'" class="u-pagination__link u-pagination__link--next"></a>';
	}else{
		$str .= ' <a class="u-pagination__link u-pagination__link--next"></a>';
	}
	
	if ($cur_page < $total_page) {
		$str .= ' <a href="'.$url.$total_page.$add.'" class="u-pagination__link u-pagination__link--last"></a> ';
	}else{
		$str .= ' <a class="u-pagination__link u-pagination__link--last"></a>';
	}

	$str .= "";

	return $str;
}

// 3.31
// HTML SYMBOL 변환
// &nbsp; &amp; &middot; 등을 정상으로 출력
function html_symbol($str)
{
	return preg_replace("/\&([a-z0-9]{1,20}|\#[0-9]{0,3});/i", "&#038;\\1;", $str);
}


// TEXT 형식으로 변환
function get_text($str, $html=0)
{
	/* 3.22 막음 (HTML 체크 줄바꿈시 출력 오류때문)
	$source[] = "/  /";
	$target[] = " &nbsp;";
	*/

	// 3.31
	// TEXT 출력일 경우 &amp; &nbsp; 등의 코드를 정상으로 출력해 주기 위함
	if ($html == 0) {
		$str = html_symbol($str);
	}

	$source[] = "/</";
	$target[] = "&lt;";
	$source[] = "/>/";
	$target[] = "&gt;";
	//$source[] = "/\"/";
	//$target[] = "&#034;";
	$source[] = "/\'/";
	$target[] = "&#039;";
	//$source[] = "/}/"; $target[] = "&#125;";
	if ($html) {
		$source[] = "/\n/";
		$target[] = "<br/>";
	}

	return preg_replace($source, $target, $str);
}

// CHARSET 변경 : euc-kr -> utf-8
function iconv_utf8($str)
{
	return iconv('euc-kr', 'utf-8', $str);
}


// CHARSET 변경 : utf-8 -> euc-kr
function iconv_euckr($str)
{
	return iconv('utf-8', 'euc-kr', $str);
}

//관리자 페이지 접근 권한 체크
function author_chk($basic_author,$level,$page_number="",$admin_auth=""){
	global $pn,$admin_super;
	if(!$admin_super){//슈퍼관리자는 모든 페이지 접근 허용
		if($level < 10){//서브 관리자는 페이지 접근 권한 체크
			$basic_author = explode(",",$basic_author);
			for($i=0;$i<count($basic_author);$i++){
				if($basic_author[$i] == $level){
					$pass = "Y";
					break;
				}
			}

			if($pass != "Y"){
				alert("해당 메뉴에 접근하실 권한이 없습니다.","../main.php?pn=$pn");
			}
		}
			
		if($page_number){
			$admin_auth = explode("|",$admin_auth);
			if(!in_array($page_number,$admin_auth)){
				alert("해당 메뉴에 접근하실 권한이 없습니다.","../main.php?pn=$pn");
			}
		}
	}
}

function q_string($exception=""){//쿼리스트링에서 특정 값 제거
	$param = $_REQUEST;
	$qstring = "";
	if($exception)$exception = explode(",",$exception);
	
	foreach($param as $key=>$val){
		if($exception){
			if(in_array($key,$exception)){
				continue;
			}
		}
		$qstring .= "$key=$val&";
	}

	return $qstring;

}

function get_first_day($year, $month){//해당 월의 첫번째 요일
	$day = 1;
	$spacer = array(0, 3, 2, 5, 0, 3, 5, 1, 4, 6, 2, 4);
	$year = $year - ($month < 3);
	$result = ($year + (int) ($year/4) - (int) ($year/100) + (int) ($year/400) + $spacer[$month-1] + $day) % 7;
	return $result;
}



//============= 이미지 리사이즈 =========================
function resize_imagejpg($file, $w, $h, $finaldst) {

	list($width, $height) = getimagesize($file);
	$src = imagecreatefromjpeg($file);
	$ir = $width/$height;
	$fir = $w/$h;
	if($ir >= $fir){
	   $newheight = $h; 
	   $newwidth = $w * ($width / $height);
	}
	else {
	   $newheight = $w / ($width/$height);
	   $newwidth = $w;
	}   
	$xcor = 0 - ($newwidth - $w) / 2;
	$ycor = 0 - ($newheight - $h) / 2;


	$dst = imagecreatetruecolor($w, $h);
	imagecopyresampled($dst, $src, $xcor, $ycor, 0, 0, $newwidth, $newheight, 
	$width, $height);
	imagejpeg($dst, $finaldst);
	imagedestroy($dst);
	return $file;


}

function resize_imagegif($file, $w, $h, $finaldst) {

	list($width, $height) = getimagesize($file);
	$src = imagecreatefromgif($file);
	$ir = $width/$height;
	$fir = $w/$h;
	if($ir >= $fir){
	   $newheight = $h; 
	   $newwidth = $w * ($width / $height);
	}
	else {
	   $newheight = $w / ($width/$height);
	   $newwidth = $w;
	}   
	$xcor = 0 - ($newwidth - $w) / 2;
	$ycor = 0 - ($newheight - $h) / 2;


	$dst = imagecreatetruecolor($w, $h);
	$background = imagecolorallocatealpha($dst, 0, 0, 0, 127);
	imagecolortransparent($dst, $background);
	imagealphablending($dst, false);
	imagesavealpha($dst, true);
	imagecopyresampled($dst, $src, $xcor, $ycor, 0, 0, $newwidth, $newheight, 
	$width, $height);
	imagegif($dst, $finaldst);
	imagedestroy($dst);
	return $file;


}

function resize_imagepng($file, $w, $h, $finaldst) {

	list($width, $height) = getimagesize($file);
	$src = imagecreatefrompng($file);
	$ir = $width/$height;
	$fir = $w/$h;
	if($ir >= $fir){
	   $newheight = $h; 
	   $newwidth = $w * ($width / $height);
	}
	else {
		$newheight = $w / ($width/$height);
	$newwidth = $w;
	}   
	$xcor = 0 - ($newwidth - $w) / 2;
	$ycor = 0 - ($newheight - $h) / 2;


	$dst = imagecreatetruecolor($w, $h);
	$background = imagecolorallocate($dst, 0, 0, 0);
	imagecolortransparent($dst, $background);
	imagealphablending($dst, false);
	imagesavealpha($dst, true);

	imagecopyresampled($dst, $src, $xcor, $ycor, 0, 0, $newwidth, 
	$newheight,$width, $height);

	imagepng($dst, $finaldst);
	imagedestroy($dst);
	return $file;


}

function ImageResize($file, $w, $h, $finaldst) {
	$getsize = getimagesize($file);
	$image_type = $getsize[2];

	if( $image_type == IMAGETYPE_JPEG) {
	 resize_imagejpg($file, $w, $h, $finaldst);
	} elseif( $image_type == IMAGETYPE_GIF ) {
	 resize_imagegif($file, $w, $h, $finaldst);
	} elseif( $image_type == IMAGETYPE_PNG ) {
	 resize_imagepng($file, $w, $h, $finaldst);
	}
}
//============= 이미지 리사이즈 끝 =========================
?>