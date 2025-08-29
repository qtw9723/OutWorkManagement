<? include "../include/common/common.php"; ?>
<?
$SQL = "select * from gh_popup_table where idx = $idx";
$RESULT = mysql_query($SQL);
$ROW = mysql_fetch_array($RESULT);


$pop_subject 	= $ROW[pop_subject];
$pop_size_d 	= $ROW[pop_size_d];
$pop_size_w 	= $ROW[pop_size_w];
$pop_size_h 	= $ROW[pop_size_h];
$pop_location_left 	= $ROW[pop_location_left];
$pop_location_top 	= $ROW[pop_location_top];
$pop_link_url	= $ROW[pop_link_url];
$popup_file		= $ROW[popup_file];
$pop_content 	= $ROW[pop_content];

$pop_size_h_img = $pop_size_h-30;

if($pop_link_url == "")
{
	$a_link_open = "";
	$a_link_close = "";
} else {
	$a_link_open = "<a href=javascript:goto_url('http://$pop_link_url');>";
	$a_table_link=" onclick=goto_url('http://$pop_link_url'); ";
	$a_link_close = "</a>";
}

$IMG_SQL = "select * from gh_popup_table where idx = '$ROW[idx]' ";
$IMG_RESULT = mysql_query($IMG_SQL);
$IMG_ROW = mysql_fetch_array($IMG_RESULT);

//이미지 유무 처리
	if($IMG_ROW[file1]) {
		$image = "$a_link_open<img src='/data/popup/".urldecode($IMG_ROW[file1])."'  border='0'>$a_link_close";
	} else {
		$image = "$a_link_open";	
	}

?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
<title><?=$pop_subject?></title>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<LINK href="/bg.css" type=text/css rel=stylesheet>
<script language="JavaScript" type="text/JavaScript">
function goto_url(url) {

	opener.location= url;
	self.document.focus();
	window.close();
}
// 쿠키채크
function getCookie( name ){ 
	var nameOfCookie = name + "="; 
	var x = 0; 
	while ( x <= document.cookie.length ) { 
		var y = (x+nameOfCookie.length); 
		if ( document.cookie.substring( x, y ) == nameOfCookie ) { 
			if ( (endOfCookie=document.cookie.indexOf( ";", y )) == -1 ) endOfCookie = document.cookie.length; 
			return unescape( document.cookie.substring( y, endOfCookie ) ); 
		} 

		x = document.cookie.indexOf( " ", x ) + 1; 

		if ( x == 0 ) break; 
	} 
	return ""; 
}


function pop_check(pophtml,popname,width,height) {
	if ( getCookie( popname ) != "done" ) { 		
		window.open( pophtml, popname, 'width='+width+',height='+height+',left=50,top=50');
	} 
}
<!--
function MM_reloadPage(init) {  //reloads the window if Nav4 resized
  if (init==true) with (navigator) {if ((appName=="Netscape")&&(parseInt(appVersion)==4)) {
    document.MM_pgW=innerWidth; document.MM_pgH=innerHeight; onresize=MM_reloadPage; }}
  else if (innerWidth!=document.MM_pgW || innerHeight!=document.MM_pgH) location.reload();
}
MM_reloadPage(true);
//-->
//window.resizeTo(<?=$pop_size_w+10?>,<?=$pop_size_h+57?>);
window.moveTo(<?=$pop_location_left?>,<?=$pop_location_top?>);
</script>
<SCRIPT language="JavaScript"> 
	<!-- 
	function setCookie( name, value, expiredays ){ 
	var todayDate = new Date(); 
	todayDate.setDate( todayDate.getDate() + expiredays ); 
	document.cookie = name + "=" + escape( value ) + "; path=/; expires=" + todayDate.toGMTString() + ";"
	} 
	function cookieCheck(){ 
		if ( document.form1.notice.checked ) 
		setCookie( "toin_pop_<?=$ROW[idx]?>", "done" , 1);
		window.close();
	} 
	function closeWin() {
		self.close();
	}
	
// --> 
</script> 

</head>

<body leftmargin="0" topmargin="0">
<div id="Layer1" style="cursor:hand; position:absolute; left:5; top:5;width:100%; height:90%; z-index:1;" <?=$a_table_link?>> 
  <span style="font-size:9pt;"><?=$pop_content?>
</div>
<table border="0" width="<?=$pop_size_w?>" height="<?=$pop_size_h?>" cellspacing=0 cellpadding=0>
  <form name="form1" method="post">
  <tr>
    <td width="<?=$pop_size_w?>" height="<?=$pop_size_h?>" ><?=$image?></td>
  </tr>
  <tr height="25">
  <td>
<table border="0" cellspacing=0 cellpadding=0 width=100% bgcolor="#000000">
    <td width="278" height="28" background="/images/popup01_bottom.gif" style="background-repeat:no-repeat;">&nbsp;&nbsp;<input name="notice" type="checkbox" value="" onClick="cookieCheck()">
    <td width="72" bgcolor="#000000"><div class="position:absolute;z-index:999;"><a href="javascript:window.close();"><img src="/images/btn_close.gif" width="63" height="18" align="absmiddle" border="0"></a></div></td>
  </tr>
  </table>
	</td>
  </tr>
  </table>
  </form>
</table>

</body>
</html>
