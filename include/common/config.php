<?php
//============== 사용자 입력값 sql_injection 및 xss 방어 코드 ================
$param = $_REQUEST;
foreach($param as $key=>$val){
	if(is_array($val)){
		for($i=0;$i<count($val);$i++){
			$val[$i] = clean_xss_tags(str_replace('"','&quot;',$val[$i]));
			${$key}[$i] = $val[$i];
		}
	}else{
		$var = clean_xss_tags(str_replace('"','&quot;',$val));
		${$key} = $var;
	}
}
//==========================================================

//--페이지---------------------------------------------
If ($_GET["page"]!=""){
	$page=$_GET["page"];
} else {
	$page=1;
}
//--페이지---------------------------------------------

//-- 환경 변수 ----------------------------------------
$admin_img = "/images/admode/";
$common_img = "/images/common/";

$referer_url = $_SERVER['HTTP_REFERER'];
$default_ip = $_SERVER['REMOTE_ADDR'];

$homepage_title = "BLUENIX";
if($_SERVER['HTTPS'] == 'on'){
    $httpProtocol = 'https';
}else{
    $httpProtocol = 'http';
}
$homepage_url = $httpProtocol.'://'.$_SERVER['HTTP_HOST'];
$bqstring= $_SERVER["QUERY_STRING"];
$admin_dir = "/admode";
//-- 환경 변수 ----------------------------------------

//--------- 로그인 세션 ------------------------------
$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];
$admin_nick = $_SESSION['admin_nick'];
$admin_level = $_SESSION['admin_level'];
$admin_super = $_SESSION['admin_super'];
$admin_auth = $_SESSION['admin_auth'];
$user_idx = $_SESSION['user_idx'];
$user_id = $_SESSION['user_id'];
$user_type = $_SESSION['user_type'];
$user_name = $_SESSION['user_name'];
$user_level = $_SESSION['user_level'];
//--------- 로그인 세션 ------------------------------

$today = date("Y-m-d");
$gh['charset'] = "UTF-8";
$gh['kcaptcha'] = true;
$gh['today_date'] = date("Y-m-d");

$root_path = str_replace('\\', '/', dirname(__FILE__));
$root_path = str_replace("/include/common","",$root_path);


define('GH_COOKIE_DOMAIN',  '');
define('GH_ESCAPE_FUNCTION', 'sql_escape_string');
define('GH_SERVER_TIME',    time());
define('GH_TIME_YMDHIS',    date('Y-m-d H:i:s', GH_SERVER_TIME));
define('GH_TIME_YMD',       substr(GH_TIME_YMDHIS, 0, 10));
define('GH_TIME_HIS',       substr(GH_TIME_YMDHIS, 11, 8));
define('_GHBOARD_', true);
define('GH_PATH',$root_path);
define('GH_URL',$homepage_url);


$gh['admin_img'] = "/images/admin";
$config['cf_write_pages'] = 4;
$config['cf_write_pages_mobile'] = 5;
$ghpath = "";


//허용확장자
$_config['upfile_ext'] = "jpg,jpeg,gif,bmp,png,wmv,mov,avi,mpg,mpeg,asf,mp3,wma,ppt,pptx,xls,xlsx,doc,docx,hwp,alz,zip,rar,rtf,flv,pdf,mp4,dwg";

$_mapCategory1 = array(
    1=> "서울",
    2=> "경기",
    3=> "강원",
    4=> "경상",
    5=> "전라",
    6=> "충청",
);

$_mobile = array(
	""=>"선택",
	"010" => "010",
	"011" => "011",
	"016" => "016",
	"017" => "017",
	"018" => "018",
	"019" => "019",
);

$_email = array(
	""=>"직접입력",
	"naver.com" => "naver.com",
	"hanmail.net" => "hanmail.net",
	"nate.com" => "nate.com",
	"gmail.com" => "gmail.com",
);

$_week = array(
	0=>"일",
	1=>"월",
	2=>"화",
	3=>"수",
	4=>"목",
	5=>"금",
	6=>"토",
);

$_area = array(
	"서울"=>"서울",
	"경기"=>"경기",
	"강원"=>"강원",
	"충남"=>"충남",
	"충북"=>"충북",
	"인천"=>"인천",
	"전남"=>"전남",
	"전북"=>"전북",
	"울산"=>"울산",
	"대구"=>"대구",
	"대전"=>"대전",
	"경북"=>"경북",
	"경남"=>"경남",
	"부산"=>"부산",
	"제주"=>"제주",
	"세종"=>"세종",
	"광주"=>"광주",
);

$_month_en = array(
	"01" => "JAN",
	"02" => "FEB",
	"03" => "MAR",
	"04" => "APR",
	"05" => "MAY",
	"06" => "JUN",
	"07" => "JUL",
	"08" => "AUG",
	"09" => "SEP",
	"10" => "OCT",
	"11" => "NOV",
	"12" => "DEC",
);


$_pageNumber = array(// 게시판 페이지 넘버
	"catalogue"=>"21",
	"catalogue_en"=>"22",
	"museum"=>"23",
	"event"=>"24",
	"bodo"=>"25",
	"bodo_en"=>"26",
	"vod"=>"27",
	"vod_en"=>"28",
);
$_faqCategory = array(
    1 => "제품",
    2 => "구매",
    3 => "AS",
    4 => "기타",
);

$_typeCategory = array( /*카테고리*/
    1 => "언더카운터,카운터탑 제빙기",
    2 => "모듈러 제빙기",
    3 => "리모트 제빙기",
    4 => "필터",
    5 => "빈",
    6 => "GN 수직형",
    7 => "GN 테이블",
    8 => "수직형",
    9 => "테이블(Side)",
   10 => "테이블(서랍)",
   11 => "테이블(샐러드)",
   12 => "테이블(샐러드+서럽)",
   13 => "LBB, LBD",
   14 => "LPT(피자)",
   15 => "LGR",
   16 => "LCB",
   17 => "식기세척기",
);
$_typeCategory_0= array(/*디폴트*/
);
$_typeCategoryK_0= array(/*디폴트*/
);
$_typeCategory_1= array(/*언더카운터, 카운터탑 제빙기 영문*/
    0 => "Exterior Dimension\r\n(W x D x H)",                                          
    1 => "Packing Dimension\r\n(W x D x H)",                                           
    2 => "Net Weight",                                                                 
    3 => "Packing Weight",                                                             
    4 => "Ice Production / day\r\n115V/60Hz\r\nAT21, WT10 / AT32, WT21",               
    5 => "Ice Production / day\r\n220V/60Hz\r\nAT21, WT10 / AT32, WT21",               
    6 => "Ice Production / day\r\n220V-240V/50Hz\r\nAT21, WT10 / AT32, WT21",          
    7 => "Ice Storage",                                                                
    8 => "Ice Size",                                                                   
    9 => "Ice Shape",                                                                  
   10 => "Condenser",                                                                  
   11 => "No. of Legs",                                                                
   12 => "Compressor (hp)",                                                                 
   13 => "Refrigerant",                                                                
   14 => "Voltage / Frequency",                                                        
   15 => "Power consumption\r\n115V 60HZ",                                             
   16 => "Power consumption\r\n220V 50HZ",                                             
   17 => "Power consumption\r\n220V 60HZ",                                             
   18 => "Water consumption\r\n115V 60HZ",                                             
   19 => "Water consumption\r\n220V 50HZ",                                             
   20 => "Water consumption\r\n220V 60HZ",                                             
   21 => "Certification",                                                              
);
$_typeCategoryK_1= array(/*언더카운터, 카운터탑 제빙기 영문*/
    0 => "제품 SIZE\r\n(W x D x H)",                                    
    1 => "포장 후 SIZE\r\n(W x D x H)",                                  
    2 => "제품 무게",                                                    
    3 => "포장 후 무게",                                                  
    4 => "일일 얼음 생산량\r\n115V/60Hz\r\nAT21, WT10 / AT32, WT21",       
    5 => "일일 얼음 생산량\r\n220V/60Hz\r\nAT21, WT10 / AT32, WT21",       
    6 => "일일 얼음 생산량\r\n220V-240V/50Hz\r\nAT21, WT10 / AT32, WT21",  
    7 => "얼음 저장량",                                                   
    8 => "얼음 Size",                                                   
    9 => "얼음 모양",                                                    
   10 => "열 교환 방식",                                                  
   11 => "Leg 수량",                                                    
   12 => "Compressor (hp)",                                                 
   13 => "냉매",                                                        
   14 => "정격 전압",                                                    
   15 => "전력 소모량\r\n115V 60HZ",                                      
   16 => "전력 소모량\r\n220V 50HZ",                                      
   17 => "전력 소모량\r\n220V 60HZ",                                      
   18 => "물 소모량\r\n115V 60HZ",                                       
   19 => "물 소모량\r\n220V 50HZ",                                       
   20 => "물 소모량\r\n220V 60HZ",                                       
   21 => "인증",                                                        
);
$_typeCategory_2= array(/*모듈러제빙기*/
    0 => "Exterior Dimension\r\n(W x D x H)",                                
    1 => "Packing Dimension\r\n(W x D x H)",                                 
    2 => "Net Weight\r\n115V/60Hz",                                          
    3 => "Net Weight\r\n220V/60Hz",                                          
    4 => "Net Weight\r\n220V-240V/50Hz",                                     
    5 => "Packing Weight\r\n115V/60Hz",                                      
    6 => "Packing Weight\r\n220V/60Hz",                                      
    7 => "Packing Weight\r\n220-240V/50Hz",                                  
    8 => "Ice Production / day\r\n115V/60Hz\r\nAT21, WT10 / AT32, WT21",     
    9 => "Ice Production / day\r\n220V/60Hz\r\nAT21, WT10 / AT32, WT21",     
   10 => "Ice Production / day\r\n220V-240V/50Hz\r\nAT21, WT10 / AT32, WT21",
   11 => "Ice Size",                                                         
   12 => "Ice Shape",                                                        
   13 => "Condenser",                                                        
   14 => "Compressor (hp)",                                                       
   15 => "Refrigerant",                                                      
   16 => "Voltage / Frequency",                                              
   17 => "Power consumption\r\n115V 60HZ",                                   
   18 => "Power consumption\r\n220V 50HZ",                                   
   19 => "Power consumption\r\n220V 60HZ",                                   
   20 => "Water consumption\r\n115V 60HZ",                                   
   21 => "Water consumption\r\n220V 50HZ",                                   
   22 => "Water consumption\r\n220V 60HZ",                                   
   23 => "Certification",                                                    
);
$_typeCategoryK_2= array(/*모듈러제빙기*/
    0 => "제품 SIZE\r\n(W x D x H)",                                       
    1 => "포장 후 SIZE\r\n(W x D x H)",                                     
    2 => "제품 무게\r\n208-230V/60Hz",                                      
    3 => "제품 무게\r\n220V/60Hz",                                          
    4 => "제품 무게\r\n220V-240V/50Hz",                                     
    5 => "포장 후 무게\r\n208-230V/60Hz",                                    
    6 => "포장 후 무게\r\n220V/60Hz",                                        
    7 => "포장 후 무게\r\n220-240V/50Hz",                                    
    8 => "일일 얼음 생산량\r\n208-230V/60Hz\r\nAT21, WT10 / AT32, WT21",      
    9 => "일일 얼음 생산량\r\n220V/60Hz\r\nAT21, WT10 / AT32, WT21",          
   10 => "일일 얼음 생산량\r\n220V-240V/50Hz\r\nAT21, WT10 / AT32, WT21",     
   11 => "얼음 Size",                                                      
   12 => "얼음 모양",                                                       
   13 => "열 교환 방식",                                                     
   14 => "Compressor (hp)",                                                    
   15 => "냉매",                                                           
   16 => "정격 전압",                                                       
   17 => "전력 소모량\r\n208-230V / 60Hz",                                   
   18 => "전력 소모량\r\n230V 50HZ",                                         
   19 => "전력 소모량\r\n220V 60HZ",                                         
   20 => "물 소모량\r\n208-230V / 60Hz",                                    
   21 => "물 소모량\r\n220V 50HZ",                                          
   22 => "물 소모량\r\n220V 60HZ",                                          
   23 => "인증",                                                           
);
$_typeCategory_3= array(/*리모트제빙기*/
    0 => "Exterior Dimension\r\n(W x D x H)",                          
    1 => "Packing Dimension\r\n(W x D x H)",                           
    2 => "Net Weight",                                                 
    3 => "Packing Weight",                                             
    4 => "Exterior Dimension\r\n(W x D x H)\r\nCondensor",             
    5 => "Packing Dimension\r\n(W x D x H)\r\nCondensor",              
    6 => "Net Weight\r\nCondensor",                                    
    7 => "Packing Weight\r\nCondensor",                                
    8 => "Ice Production / day\r\n22V/60Hz\r\nAT21, WT10 / AT32, WT21",
    9 => "Ice Size",                                                   
   10 => "Ice Shape",                                                  
   11 => "Condenser",                                                  
   12 => "No. of Legs",                                                
   13 => "Compressor (hp)",                                                 
   14 => "Refrigerant",                                                
   15 => "Voltage / Frequency",                                        
   16 => "Power consumption\r\n220V 60HZ",                             
   17 => "Water consumption\r\n220V 60HZ",                             
   18 => "Certification",                                              
);
$_typeCategoryK_3= array(/*리모트제빙기*/
    0 => "제품 SIZE\r\n(W x D x H)",                                 
    1 => "포장 후 SIZE\r\n(W x D x H)",                               
    2 => "제품 무게",                                                 
    3 => "포장 후 무게",                                               
    4 => "제품 SIZE\r\n(W x D x H)\r\n실외기",                         
    5 => "포장 후 SIZE\r\n(W x D x H)\r\n실외기",                      
    6 => "제품 무게\r\n실외기",                                         
    7 => "포장 후 무게\r\n실외기",                                       
    8 => "일일 얼음 생산량\r\n22V/60Hz\r\nAT21, WT10 / AT32, WT21",     
    9 => "얼음 Size",                                                
   10 => "얼음 모양",                                                 
   11 => "열교환 방식",                                                
   12 => "Leg 수량",                                                 
   13 => "Compressor (hp)",                                              
   14 => "냉매",                                                     
   15 => "정격 전압",                                                 
   16 => "전력 소모량\r\n220V 60HZ",                                   
   17 => "물 소모량\r\n220V 60HZ",                                    
   18 => "인증",                                                     
);
$_typeCategory_4= array(/*필터*/
    0 => "Flow Rate",                 
    1 => "Pressure",                  
    2 => "Temperature",               
    3 => "Filtration",                
    4 => "Capacity",                  
    5 => "Function",                  
    6 => "Inlet & Outlet Size",       
    7 => "Flushing Time",             
    8 => "Certification",             
);
$_typeCategoryK_4= array(/*필터*/
    0 => "유량",                 
    1 => "사용 압력",             
    2 => "온도",                 
    3 => "미립자 제거 능력",        
    4 => "유효 정수량",            
    5 => "주요 기능",             
    6 => "입 & 출구 Size",        
    7 => "정수 시간",             
    8 => "인증",                 
);
$_typeCategory_5= array(/*빈*/
    0 => "Exterior Dimension\r\n(W x D x H)",       
    1 => "Packing Dimension\r\n(W x D x H)",        
    2 => "Net Weight",                              
    3 => "Packing Weight",                          
    4 => "Ice Storage",                             
    5 => "Certification",                           
);
$_typeCategoryK_5= array(/*빈*/
    0 => "제품 SIZE\r\n(W x D x H)",           
    1 => "포장 후 SIZE\r\n(W x D x H)",         
    2 => "제품 무게",                           
    3 => "포장 후 무게",                         
    4 => "얼음 저장량",                          
    5 => "인증",                               
);
$_typeCategory_6= array(/*GN수직형*/
    0 => "Capacity",                                    
    1 => "Exterior Dimension\r\n(W x D x H)",           
    2 => "Packing Dimension\r\n(W x D x H)",            
    3 => "Net Weight",                                  
    4 => "Packing Weight",                              
    5 => "No. of Casters",                              
    6 => "No. of Shelves",                              
    7 => "Door",                                        
    8 => "Pan Guide",                                   
    9 => "Pan",                                         
   10 => "Compressor (hp)",                                  
   11 => "Refrigerant",                                 
   12 => "Range of Temperature",                        
   13 => "Voltage / Frequency",                         
   14 => "Rated Input\r\n(A/W, 115V 60Hz)",             
   15 => "Rated Input\r\n(A/W, 220~240V 50Hz)",         
   16 => "Rated Input\r\n(A/W, 220~240V 60Hz)",         
   17 => "Defrosting",                                  
   18 => "Certification",                               
);
$_typeCategoryK_6= array(/*GN수직형*/
    0 => "용량",                                    
    1 => "제품 SIZE\r\n(W x D x H)",                
    2 => "포장 후 SIZE\r\n(W x D x H)",              
    3 => "제품 무게",                                
    4 => "포장 후 무게",                              
    5 => "Caster 수량",                             
    6 => "선반 수량",                                
    7 => "도어",                                    
    8 => "Pan Guide",                              
    9 => "팬(Pan)",                                
   10 => "Compressor (hp)",                             
   11 => "냉매",                                    
   12 => "온도 범위",                                
   13 => "정격전압",                                 
   14 => "정격 입력\r\n(A/W, 115V 60Hz)",            
   15 => "정격 입력\r\n(A/W, 220~240V 50Hz)",        
   16 => "정격 입력\r\n(A/W, 220~240V 60Hz)",        
   17 => "제상",                                    
   18 => "인증",                                    
);
$_typeCategory_7= array(/*GN테이블*/
    0 => "Capacity",                                   
    1 => "Exterior Dimension\r\n(W x D x H)",          
    2 => "Packing Dimension\r\n(W x D x H)",           
    3 => "Net Weight",                                 
    4 => "Packing Weight",                             
    5 => "No. of Legs",                                
    6 => "No. of Shelves",                             
    7 => "Door",                                       
    8 => "Pan Guide",                                  
    9 => "Pan",                                        
   10 => "Compressor\r\n(hp, 115V 60Hz)",              
   11 => "Compressor\r\n(hp, 220~240V 50Hz)",          
   12 => "Compressor\r\n(hp, 220~240V 60Hz)",          
   13 => "Refrigerant\r\n(115V 60Hz)",                 
   14 => "Refrigerant\r\n(220~240V 50Hz)",             
   15 => "Refrigerant\r\n(220~240V 60Hz)",             
   16 => "Range of Temperature",                       
   17 => "Voltage / Frequency",                        
   18 => "Rated Input\r\n(A/W, 115V 60Hz)",            
   19 => "Rated Input\r\n(A/W, 220~240V 50Hz)",        
   20 => "Rated Input\r\n(A/W, 220~240V 60Hz)",        
   21 => "Defrosting",                                 
   22 => "Certification",                              
);
$_typeCategoryK_7= array(/*GN테이블*/
    0 => "용량",                                
    1 => "제품 SIZE\r\n(W x D x H)",            
    2 => "포장 후 SIZE\r\n(W x D x H)",          
    3 => "제품 무게",                            
    4 => "포장 후 무게",                          
    5 => "Caster 수량",                         
    6 => "선반 수량",                            
    7 => "도어",                                
    8 => "팬(Pan) Guide",                      
    9 => "팬(Pan)",                            
   10 => "Compressor\r\n(hp, 115V 60Hz)",      
   11 => "Compressor\r\n(hp, 220~240V 50Hz)",  
   12 => "Compressor\r\n(hp, 220~240V 60Hz)",  
   13 => "냉매\r\n(115V 60Hz)",                 
   14 => "냉매\r\n(220~240V 50Hz)",             
   15 => "냉매\r\n(220~240V 60Hz)",             
   16 => "온도범위",                             
   17 => "정격전압",                             
   18 => "정격 입력\r\n(A/W, 115V 60Hz)",        
   19 => "정격 입력\r\n(A/W, 220~240V 50Hz)",    
   20 => "정격 입력\r\n(A/W, 220~240V 60Hz)",    
   21 => "제상",                                
   22 => "인증",                                
);
$_typeCategory_8= array(/*수직형*/
    0 => "Capacity",
    1 => "Exterior Dimension\r\n(W x D x H)",
    2 => "Packing Dimension\r\n(W x D x H)",
    3 => "Net Weight",
    4 => "Packing Weight",
    5 => "No. of Casters",
    6 => "No. of Shelves",
    7 => "Door",
    8 => "Compressor (hp)",
    9 => "Refrigerant",
   10 => "Range of Temperature",
   11 => "Voltage / Frequency",
   12 => "Rated Input\r\n(A/W, 115V 60Hz)",
   13 => "Rated Input\r\n(A/W, 220~240V 50Hz)",
   14 => "Rated Input\r\n(A/W, 220~240V 60Hz)",
   15 => "Defrosting",
   16 => "Certification",
);
$_typeCategoryK_8= array(/*수직형*/
    0 => "용량",
    1 => "제품 SIZE\r\n(W x D x H)",
    2 => "포장 후 SIZE\r\n(W x D x H)",
    3 => "제품 무게",
    4 => "포장 후 무게",
    5 => "Caster 수량",
    6 => "선반 수량",
    7 => "도어",
    8 => "Compressor (hp)",
    9 => "냉매",
   10 => "온도 범위",
   11 => "정격 전압",
   12 => "정격 입력\r\n(A/W, 115V 60Hz)",
   13 => "정격 입력\r\n(A/W, 220~240V 50Hz)",
   14 => "정격 입력\r\n(A/W, 220~240V 60Hz)",
   15 => "제상",
   16 => "인증",
);
$_typeCategory_9= array(/*테이블(Side)*/
    0 => "Capacity",                              
    1 => "Exterior Dimension\r\n(W x D x H)",     
    2 => "Packing Dimension\r\n(W x D x H)",      
    3 => "Net Weight",                            
    4 => "Packing Weight",                        
    5 => "No. of Legs",                           
    6 => "No. of Shelves",                        
    7 => "Door",                                  
    8 => "Compressor\r\n(hp, 115V 60Hz)",             
    9 => "Compressor\r\n(hp, 220~240V 50Hz)",         
   10 => "Compressor\r\n(hp, 220~240V 60Hz)",         
   11 => "Refrigerant\r\n(115V 60Hz)",            
   12 => "Refrigerant\r\n(220~240V 50Hz)",        
   13 => "Refrigerant\r\n(220~240V 60Hz)",        
   14 => "Range of Temperature",                  
   15 => "Voltage / Frequency",                   
   16 => "Rated Input\r\n(A/W, 115V 60Hz)",       
   17 => "Rated Input\r\n(A/W, 220~240V 50Hz)",   
   18 => "Rated Input\r\n(A/W, 220~240V 60Hz)",   
   19 => "Defrosting",                            
   20 => "Certification",                         
);
$_typeCategoryK_9= array(/*테이블(Side)*/
    0 => "용량",                               
    1 => "제품 SIZE\r\n(W x D x H)",           
    2 => "포장 후 SIZE\r\n(W x D x H)",         
    3 => "제품 무게",                           
    4 => "포장 후 무게",                         
    5 => "Leg 수량",                           
    6 => "선반 수량",                           
    7 => "도어",                               
    8 => "Compressor\r\n(hp, 115V 60Hz)",     
    9 => "Compressor\r\n(hp, 220~240V 50Hz)", 
   10 => "Compressor\r\n(hp, 220~240V 60Hz)", 
   11 => "냉매\r\n(115V 60Hz)",                
   12 => "냉매\r\n(220~240V 50Hz)",            
   13 => "냉매\r\n(220~240V 60Hz)",            
   14 => "온도 범위",                           
   15 => "정격 전압",                           
   16 => "정격 입력\r\n(A/W, 115V 60Hz)",       
   17 => "정격 입력\r\n(A/W, 220~240V 50Hz)",   
   18 => "정격 입력\r\n(A/W, 220~240V 60Hz)",   
   19 => "제상",                               
   20 => "인증",                                                             
);
$_typeCategory_10= array(/*테이블(서랍)*/
    0 => "Capacity",                             
    1 => "Exterior Dimension\r\n(W x D x H)",    
    2 => "Packing Dimension\r\n(W x D x H)",     
    3 => "Net Weight",                           
    4 => "Packing Weight",                       
    5 => "No. of Casters",                       
    6 => "No. of Shelves",                       
    7 => "No. of Drawers",                       
    8 => "Compressor (hp)",                           
    9 => "Refrigerant",                          
   10 => "Range of Temperature",                 
   11 => "Voltage / Frequency",                  
   12 => "Rated Input\r\n(A/W, 115V 60Hz)",      
   13 => "Rated Input\r\n(A/W, 220~240V 50Hz)",  
   14 => "Rated Input\r\n(A/W, 220~240V 60Hz)",  
   15 => "Defrosting",                           
   16 => "Certification",                        
);
$_typeCategoryK_10= array(/*테이블(서랍)*/
    0 => "용량",                                        
    1 => "제품 SIZE\r\n(W x D x H)",                    
    2 => "포장 후 SIZE\r\n(W x D x H)",                  
    3 => "제품 무게",                                    
    4 => "포장 후 무게",                                  
    5 => "Caster 수량",                                 
    6 => "선반 수량",                                    
    7 => "서랍 수량",                                    
    8 => "Compressor (hp)",                                 
    9 => "냉매",                                        
   10 => "온도 범위",                                    
   11 => "정격 전압",                                    
   12 => "정격 입력\r\n(A/W, 115V 60Hz)",                
   13 => "정격 입력\r\n(A/W, 220~240V 50Hz)",            
   14 => "정격 입력\r\n(A/W, 220~240V 60Hz)",            
   15 => "제상",                                        
   16 => "인증",                                        
);
$_typeCategory_11= array(/*테이블(샐러드)*/
    0 => "Capacity",                                 
    1 => "Exterior Dimension\r\n(W x D x H)",        
    2 => "Packing Dimension\r\n(W x D x H)",         
    3 => "Net Weight",                               
    4 => "Packing Weight",                           
    5 => "No. of Casters",                           
    6 => "No. of Shelves",                           
    7 => "Door",                                     
    8 => "Pan",                                      
    9 => "Compressor (hp)",                               
   10 => "Refrigerant",                              
   11 => "Range of Temperature",                     
   12 => "Voltage / Frequency",                      
   13 => "Rated Input\r\n(A/W, 115V 60Hz)",          
   14 => "Rated Input\r\n(A/W, 220~240V 50Hz)",      
   15 => "Rated Input\r\n(A/W, 220~240V 60Hz)",      
   16 => "Defrosting",                               
   17 => "Certification",                            
);
$_typeCategoryK_11= array(/*테이블(샐러드)*/
    0 => "용량",                                              
    1 => "제품 SIZE\r\n(W x D x H)",                          
    2 => "포장 후 SIZE\r\n(W x D x H)",                        
    3 => "제품 무게",                                          
    4 => "포장 후 무게",                                        
    5 => "Caster 수량",                                       
    6 => "선반 수량",                                          
    7 => "도어",                                              
    8 => "팬 (Pan)",                                         
    9 => "Compressor (hp)",                                       
   10 => "냉매",                                              
   11 => "온도 범위",                                          
   12 => "정격 전압",                                          
   13 => "정격 입력\r\n(A/W, 115V 60Hz)",                      
   14 => "정격 입력\r\n(A/W, 220~240V 50Hz)",                  
   15 => "정격 입력\r\n(A/W, 220~240V 60Hz)",                  
   16 => "제상",                                              
   17 => "인증",                                              
);
$_typeCategory_12= array(/*테이블(샐러드+서랍)*/
    0 => "Capacity",                                  
    1 => "Exterior Dimension\r\n(W x D x H)",         
    2 => "Packing Dimension\r\n(W x D x H)",          
    3 => "Net Weight",                                
    4 => "Packing Weight",                            
    5 => "No. of Casters",                            
    6 => "No. of Shelves",                            
    7 => "No. of Drawers",                            
    8 => "Pan",                                       
    9 => "Compressor (hp)",                                
   10 => "Refrigerant",                               
   11 => "Range of Temperature",                      
   12 => "Voltage / Frequency",                       
   13 => "Rated Input\r\n(A/W, 115V 60Hz)",           
   14 => "Rated Input\r\n(A/W, 220~240V 50Hz)",       
   15 => "Rated Input\r\n(A/W, 220~240V 60Hz)",       
   16 => "Defrosting",                                
   17 => "Certification",                             
);
$_typeCategoryK_12= array(/*테이블(샐러드+서랍)*/
    0 => "용량",                                          
    1 => "제품 SIZE\r\n(W x D x H)",                      
    2 => "포장 후 SIZE\r\n(W x D x H)",                    
    3 => "제품 무게",                                      
    4 => "포장 후 무게",                                    
    5 => "Caster 수량",                                   
    6 => "선반 수량",                                      
    7 => "서랍 수량",                                      
    8 => "팬 (Pan)",                                     
    9 => "Compressor (hp)",                                   
   10 => "냉매",                                          
   11 => "온도 범위",                                      
   12 => "정격 전압",                                      
   13 => "정격 입력\r\n(A/W, 115V 60Hz)",                  
   14 => "정격 입력\r\n(A/W, 220~240V 50Hz)",              
   15 => "정격 입력\r\n(A/W, 220~240V 60Hz)",              
   16 => "제상",                                          
   17 => "인증",                                          
);
$_typeCategory_13= array(/*LBB, LBD*/
    0 => "Capacity",                                               
    1 => "Exterior Dimension\r\n(W x D x H)",                      
    2 => "Packing Dimension\r\n(W x D x H)",                       
    3 => "Net Weight",                                             
    4 => "Packing Weight",                                         
    5 => "Door",                                                   
    6 => "Compressor (hp)",                                             
    7 => "Refrigerant",                                            
    8 => "Range of Temperature",                                   
    9 => "Voltage / Frequency",                                    
   10 => "Rated Input\r\n(A/W, 115V 60Hz)",                        
   11 => "Certification",                                          
);
$_typeCategoryK_13= array(/*LBB, LBD*/
    0 => "용량",                                         
    1 => "제품 SIZE\r\n(W x D x H)",                     
    2 => "포장 후 SIZE\r\n(W x D x H)",                    
    3 => "제품 무게",                                     
    4 => "포장 후 무게",                                   
    5 => "도어",                                         
    6 => "Compressor (hp)",                                  
    7 => "냉매",                                         
    8 => "온도 범위",                                     
    9 => "정격 전압",                                      
   10 => "정격 입력\r\n(A/W, 115V 60Hz)",                 
   11 => "인증",                                         
);
$_typeCategory_14= array(/*LPT(피자)*/
    0 => "Capacity",                                      
    1 => "Exterior Dimension\r\n(W x D x H)",             
    2 => "Packing Dimension\r\n(W x D x H)",              
    3 => "Net Weight",                                    
    4 => "Packing Weight",                                
    5 => "No. of Casters",                                
    6 => "No. of Shelves",                                
    7 => "Door",                                          
    8 => "Pan",                                           
    9 => "Compressor (hp)",                                    
   10 => "Refrigerant",                                   
   11 => "Range of Temperature",                          
   12 => "Voltage / Frequency",                           
   13 => "Rated Input\r\n(A/W, 115V 60Hz)",               
   14 => "Certification",                                 
);
$_typeCategoryK_14= array(/*LPT(피자)*/
    0 => "용량",                                
    1 => "제품 SIZE\r\n(W x D x H)",            
    2 => "포장 후 SIZE\r\n(W x D x H)",           
    3 => "제품 무게",                            
    4 => "포장 후 무게",                          
    5 => "Caster 수량",                         
    6 => "선반 수량",                            
    7 => "도어",                                
    8 => "팬(Pan)",                            
    9 => "Compressor (hp)",                          
   10 => "냉매",                                
   11 => "온도 범위",                            
   12 => "정격 전압",                            
   13 => "정격 입력\r\n(A/W, 115V 60Hz)",        
   14 => "인증",                                
);
$_typeCategory_15= array(/*LGR*/
    0 => "Capacity",                               
    1 => "Exterior Dimension\r\n(W x D x H)",      
    2 => "Packing Dimension\r\n(W x D x H)",       
    3 => "Net Weight",                             
    4 => "Packing Weight",                         
    5 => "No. of Casters",                         
    6 => "No. of Shelves",                         
    7 => "Vertical / Horizontal",                  
    8 => "Door",                                   
    9 => "Compressor (hp)",                             
   10 => "Refrigerant",                            
   11 => "Range of Temperature",                   
   12 => "Voltage / Frequency",                    
   13 => "Rated Input\r\n(A/W, 115V 60Hz)",        
   14 => "Rated Input\r\n(A/W, 220~240V 50Hz)",    
   15 => "Rated Input\r\n(A/W, 220~240V 60Hz)",    
   16 => "Defrosting",                             
   17 => "Certification",                          
);
$_typeCategoryK_15= array(/*LGR*/
    0 => "용량",                                 
    1 => "제품 SIZE\r\n(W x D x H)",             
    2 => "포장 후 SIZE\r\n(W x D x H)",           
    3 => "제품 무게",                             
    4 => "포장 후 무게",                           
    5 => "Caster 수량",                          
    6 => "선반 수량",                             
    7 => "수직형/수평형",                          
    8 => "도어",                                 
    9 => "Compressor (hp)",                      
   10 => "냉매",                                 
   11 => "온도범위",                              
   12 => "정격전압",                              
   13 => "정격 입력\r\n(A/W, 115V 60Hz)",         
   14 => "정격 입력\r\n(A/W, 220~240V 50Hz)",     
   15 => "정격 입력\r\n(A/W, 220~240V 60Hz)",     
   16 => "제상",                                 
   17 => "인증",                                 
);
$_typeCategory_16= array(/*LCB*/
    0 => "Capacity",                                
    1 => "Exterior Dimension\r\n(W x D x H)",       
    2 => "Packing Dimension\r\n(W x D x H)",        
    3 => "Net Weight",                              
    4 => "Packing Weight",                          
    5 => "No. of Casters",                          
    6 => "Drawer",                                  
    7 => "Pan",                                     
    8 => "Supportable Weight\r\nof the Top",        
    9 => "Compressor (hp)",                              
   10 => "Refrigerant",                             
   11 => "Range of Temperature",                    
   12 => "Voltage / Frequency",                     
   13 => "Rated Input\r\n(A/W, 115V 60Hz)",         
   14 => "Rated Input\r\n(A/W, 220~240V 50Hz)",     
   15 => "Rated Input\r\n(A/W, 220~240V 60Hz)",     
   16 => "Certification",                           
);
$_typeCategoryK_16= array(/*LCB*/
    0 => "용량",                                
    1 => "제품 SIZE\r\n(W x D x H)",            
    2 => "포장 후 SIZE\r\n(W x D x H)",          
    3 => "제품 무게",                            
    4 => "포장 후 무게",                          
    5 => "Caster 수량",                         
    6 => "서랍",                                
    7 => "팬 (Pan)",                                
    8 => "Supportable Weight\r\nof the Top",   
    9 => "Compressor (hp)",                         
   10 => "냉매",                                
   11 => "온도범위",                             
   12 => "정격전압",                             
   13 => "정격 입력\r\n(A/W, 115V 60Hz)",        
   14 => "정격 입력\r\n(A/W, 220~240V 50Hz)",    
   15 => "정격 입력\r\n(A/W, 220~240V 60Hz)",    
   16 => "인증",                                
);
$_typeCategory_17= array(/*식기세척기*/
    0 => "Exterior Dimension\r\n(W x D x H)",	
    1 => "Packing Dimension\r\n(W x D x H)",	
    2 => "Net Weight",				          
    3 => "Packing Weight",				      
    4 => "Washing Time",		 	              
    5 => "Washing Motor Capacity",			  
    6 => "Washing Tank Volume",			      
    7 => "Washing Temperature",			      
    8 => "Rinsing Time",			              
    9 => "Rinsing Motor Capacity",			     
   10 => "Rinsing Tank Volume",			      
   11 => "Rinsing Temperature",			      
   12 => "Voltage / Frequency",			      
   13 => "Max Power Consumption",			      
);
$_typeCategoryK_17= array(/*식기세척기*/
    0 => "제품 SIZE\r\n(W x D x H)",         
    1 => "포장 후 SIZE\r\n(W x D x H)",      
    2 => "제품 무게",	                      
    3 => "포장 후 무게",	                      
    4 => "세척 시간",                         
    5 => "세척 모터 사양",                     
    6 => "세척 탱크 용량",                     
    7 => "세척 온도",                         
    8 => "헹굼 시간",                         
    9 => "헹굼 모터 사양",                     
   10 => "헹굼 탱크 사양",                     
   11 => "헹굼 온도",                         
   12 => "정격 전압",                         
   13 => "최대 전략 소비량",                    
);





$_requestCategory = array(
	1 => "고객문의",
	2 => "제휴문의",
	3 => "기타문의",
);
$_inquiryCategory = array(
    1 => "제품",
    2 => "구매",
    3 => "AS",
    4 => "대리점",
    5 => "기타",
);
$_productCategory = array(
    1 => "수직형",
    2 => "테이블",
    3 => "샐러드 테이블",
    4 => "쇼케이스",
    5 => "쉐프베이스(낮은 서랍형)",
    6 => "바(bar) 냉장고",
    7 => "제빙기",
    8 => "농상물건조기",
    9 => "식시세척기",
);

$_requestCategory = array(
    1 => "제품문의",
    2 => "영업문의",
    3 => "기술문의",
    4 => "기타",
);

//--------------------  관리자 메뉴 ---------------------------------------
$_level_txt = array(
	10=> "메인관리자",
	2=> "서브관리자",
);

$admin_menu_depth1 = array(
	1 => "관리자관리",
	//2 => "회원관리",
    4 => "비쥬얼 관리",
 
	//3 => "제품카테고리 관리",
    10 => "제품관리",
    8 => "CUSTOMER",
    13 => "제품 CATEGORY",
    12 => "DATA ROOM",
    9 => "팝업관리",
   // 11 => "대리점문의",
   // 13 => "제품카테고리 등록",
	
);

$admin_menu_depth2[1] = array( 
	array("관리자관리", $admin_dir."/member/manager_list.php?pn=1&sn=1"),
);

$admin_menu_depth2[2] = array( 
	array("회원관리", $admin_dir."/member/member_list.php?pn=2&sn=1"),
    
);
$admin_menu_depth2[11] = array(
    array("대리점 문의", $admin_dir."/map/map_list.php?pn=11&sn=1"),
    
);

$admin_menu_depth2[3] = array(
	//array("제품관리", $admin_dir."/product/product_list.php?pn=3&sn=1&lang=kr"),
    //array("제품관리[영문]", $admin_dir."/product/product_list.php?pn=3&sn=2&lang=en"),
	//array("제품순서관리", $admin_dir."/product/product_sort.php?pn=3&sn=2"),
    array("카테고리 [수직형]", $admin_dir."/category/category_list.php?cate=1&pn=3&sn=1"),
    array("카테고리 [테이블]", $admin_dir."/category/category_list.php?cate=2&pn=3&sn=2"),
    array("카테고리 [샐러드 테이블]", $admin_dir."/category/category_list.php?cate=3&pn=3&sn=3"),
    array("카테고리 [쇼케이스]", $admin_dir."/category/category_list.php?cate=4&pn=3&sn=4"),
    array("카테고리 [쉐프베이스(낮은 서랍형)]", $admin_dir."/category/category_list.php?cate=5&pn=3&sn=5"),
    array("카테고리 [바(bar) 냉장고]", $admin_dir."/category/category_list.php?cate=6&pn=3&sn=6"),
    array("카테고리 [제빙기]", $admin_dir."/category/category_list.php?cate=7&pn=3&sn=7"),
    array("카테고리 [농상물건조기]", $admin_dir."/category/category_list.php?cate=8&pn=3&sn=8"),
    array("카테고리 [식기세척기]", $admin_dir."/category/category_list.php?cate=8&pn=3&sn=8"),
);
$admin_menu_depth2[10] = array(
    
    array("제품관리 [수직형]", $admin_dir."/product/product_list.php?pn=10&sn=1&cate_group=1&lang=kr"),
    array("제품관리 [테이블]", $admin_dir."/product/product_list.php?pn=10&sn=2&cate_group=2&lang=kr"),
    array("제품관리 [샐러드 테이블]", $admin_dir."/product/product_list.php?pn=10&sn=3&cate_group=3&lang=kr"),
    array("제품관리 [쇼케이스]", $admin_dir."/product/product_list.php?pn=10&sn=4&cate_group=4&lang=kr"),
    array("제품관리 [쉐프베이스(낮은 서랍형)]", $admin_dir."/product/product_list.php?pn=10&sn=5&cate_group=5&lang=kr"),
    array("제품관리 [바(bar) 냉장고]", $admin_dir."/product/product_list.php?pn=10&sn=6&cate_group=6&lang=kr"),
    array("제품관리 [제빙기]", $admin_dir."/product/product_list.php?pn=10&sn=7&cate_group=7&lang=kr"),
    array("제품관리 [농상물건조기]", $admin_dir."/product/product_list.php?pn=10&sn=8&cate_group=8&lang=kr"),
    array("제품관리 [식시세척기]", $admin_dir."/product/product_list.php?pn=10&sn=9&cate_group=9&lang=kr"),
);

$admin_menu_depth2[4] = array(
    //array("CATEGORY 비쥬얼", $admin_dir."/main_cate/main_cate_list.php?cate=1&pn=4&sn=1"),
    array("MAIN 비쥬얼", $admin_dir."/main/visual_list.php?cate=1&pn=4&sn=1"),
 );


$admin_menu_depth2[8] = array( 
    array("NEWS&NOTICE[국문]", $admin_dir."/board/board_list.php?bo_table=news&cate=kr&pn=8&sn=1"),
    array("NEWS&NOTICE[영문]", $admin_dir."/board/board_list.php?bo_table=news_en&pn=8&sn=2"),
    array("홍보자료[국문]", $admin_dir."/data/data_list.php?cate=pr&lang=kr&pn=8&sn=3"),
    array("홍보자료[영문]", $admin_dir."/data/data_list.php?cate=pr&lang=en&pn=8&sn=4"),
    array("FAQ [국문]", $admin_dir."/faq/faq_list.php?cate=kr&pn=8&sn=5"),
    array("FAQ [영문]", $admin_dir."/faq/faq_list.php?cate=en&pn=8&sn=6"),
    array("온라인 문의", $admin_dir."/request/request_list.php?pn=8&sn=7"),
    //array("담당 부서 문의", $admin_dir."/request/inquiry_list.php?pn=8&sn=5"),
);

$admin_menu_depth2[14] = array(
    array("COLLECTION", $admin_dir."/main/collection_list.php?pn=14&sn=1"),
);
$admin_menu_depth2[9] = array(
	array("팝업관리[국문]", $admin_dir."/popup/popup_list.php?cate=kr&pn=9&sn=1"),
    array("팝업관리[영문]", $admin_dir."/popup/popup_list.php?cate=en&pn=9&sn=2"),
   
);

$admin_menu_depth2[12] = array(
    
   
    array("서비스 매뉴얼[국문]", $admin_dir."/data/data_list.php?pn=12&sn=1&cate=service&lang=kr"),
    array("서비스 매뉴얼[영문]", $admin_dir."/data/data_list.php?pn=12&sn=2&cate=service&lang=en"),
    array("제품 매뉴얼 등록[국문]", $admin_dir."/data/data_list.php?pn=12&sn=3&cate=prd&lang=kr"),
    array("제품 매뉴얼 등록[영문]", $admin_dir."/data/data_list.php?pn=12&sn=4&cate=prd&lang=en"),
    array("카달로그 [국문]", $admin_dir."/catalog/catalog_list.php?cate=kr&pn=12&sn=5"),
    array("카달로그 [영문]", $admin_dir."/catalog/catalog_list.php?cate=en&pn=12&sn=6"),
    array("메인 카달로그[국문]", $admin_dir."/catalog/main_catalog_list.php?cate=kr&pn=12&sn=7"),
    array("메인 카달로그[영문]", $admin_dir."/catalog/main_catalog_list.php?cate=en&pn=12&sn=8"),
);
$admin_menu_depth2[13] = array(
    
    array("제품 CATEGORY 등록", $admin_dir."/main_cate/main_cate_list.php?pn=13&sn=1"),
 
);
//---------------------------------------------------------------------------


//------------  자주쓰는 쿼리스트링 모음 및 변수 초기화 ------------
$qstring = "";
if ($_REQUEST["pn"]!=""){
	$pn = $_REQUEST["pn"];
	$qstring=$qstring."&pn=".$pn;
}

if ($_REQUEST["sn"]!=""){
	$sn = $_REQUEST["sn"];
	$qstring=$qstring."&sn=".$sn;
}

if ($_REQUEST["sn2"]!=""){
	$sn2 = $_REQUEST["sn2"];
	$qstring=$qstring."&sn2=".$sn2;
}

if(!$_REQUEST["pg"]){
	$pg = 1;
}

$inputs = array();
$where = array();
$bindParam = array();
//-------------------------------------------------------
?>