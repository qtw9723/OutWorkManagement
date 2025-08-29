<?
$gh_path = "";
include_once($gh_path."common/common.php");
include_once($gh_path."common/permission.php");
?>
<!DOCTYPE>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ko" lang="ko">
<head>
<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
<title>제주포럼</title>
<meta name="Robots" content="none" />
<meta name="Keywords" content="" />
<meta name="Description" content="" />
<meta name="Author" content="DESIGNPIXEL" />
<meta name="Copyright" content="(c)DESIGNPIXEL" />
<meta name="reply-to" content="" />
<meta name="date" content="" />
<link rel="stylesheet" type="text/css" href="/css/style.css" />
<script type="text/javascript" src="/js/jquery.js"></script>
<style>
	button{padding:5px;}
</style>
</head>
<body>

<table width="600" border="0" cellspacing="0" cellpadding="0">
<form name="fzip" method="get" autocomplete="off">
<input type=hidden name=frm_name  value='<?=$frm_name?>'>
<input type=hidden name=re_name  value='<?=$re_name?>'>
<tr> 
    <td colspan="2">
        <table width="100%" height="50" border="0" cellpadding="0" cellspacing="0">
        <tr> 
            <td align="center" valign="middle" bgcolor="#EBEBEB">
                <table width="98%" height="40" border="0" cellspacing="0" cellpadding="0">
                <tr> 
                    <td width="5%" align="center" bgcolor="#FFFFFF" ><img src="/images/admin/icon_01.gif" width="5" height="5"></td>
                    <td width="35%" align="left" bgcolor="#FFFFFF" ><font color="#666666"><b>SPEAKERS SEARCH</b></font></td>
                    <td width="60%" bgcolor="#FFFFFF" ></td>
                </tr>
                </table></td>
        </tr>
        </table></td>
</tr>
<tr> 
    <td height="20" colspan="2"></td>
</tr>
<tr> 
    <td width=220 align="right">

		<select name=year class=cssfl>
			<option value="">연도 선택</option>
			<?
				$orderby = "order by year desc";
				$list_result  = get_list($where,"gh_year_table",$orderby,1,30);
				while($yd=mysql_fetch_array($list_result[result])) {
				if($year == $yd['year']){
					$selected = "selected";
				}else{
					$selected = "";
				}
			?>
			<option value="<?=$yd['year']?>" <?=$selected?>><?=$yd['year']?></option>
			<?}?>
		</select>
	
		<select name="key_type">
		   <option value="title" <?if($key_type=="title"){?>selected<?}?>>이름</option>
		</select>
	</td>
    <td>&nbsp;<input type=text name="key_word" value="<?=$key_word?>" size=35> <input type=image src='/images/admin/btn_post_search.gif' border=0 align=absmiddle></td>
</tr>
<tr> 
    <td height="20" colspan="2"></td>
</tr>
</table>
</form>
<!-- 검색결과 여기서부터 -->

<script type='text/javascript'>
document.fzip.key_word.focus();
</script>
<?if($key_word || $year){?>
<?
	$where = " where 1 = 1 ";

	if($year){
		$where = $where." and year = '$year' ";
	}

	if($key_type || $key_word){
		$where = $where." and $key_type like '%$key_word%' ";
	}

	$orderby = "order by year desc,idx desc";
	$list_result  = get_list($where,"gh_speakers_table",$orderby,$pg,20);
?>		
<table width="600" border="0" cellspacing="0" cellpadding="0">
<tr> 
    <td height="1" colspan="2" background="/images/admin/post_dot_bg.gif"></td>
</tr>
<tr> 
    <td height="50" colspan="2"><img src="/images/admin/zip_img_03.gif" width="99" height="13"></td>
</tr>
<tr> 
    <td width="10%"></td>
    <td width="90%">
        <table width=100% cellpadding=0 cellspacing=0>
        <tr>
            <td height=50 valign=top>총 <?=$list_result['list_total']?>건 </td>
        </tr>
		<?
			while($d=mysql_fetch_array($list_result[result])) {
		?>
			<tr><td height=20><a href='javascript:;' onclick="find_pname('<?=$d['title']?>');"><?=$d['title']?></a></td></tr>
		<?}?>
        </table>
</tr>
<tr>
	<td align=center colspan="2">
		<? echo get_paging($config['cf_write_pages'], $pg, $list_result['total_page'], "$_SERVER[PHP_SELF]?re_name=$re_name&frm_name=$frm_name&year=$year&key_type=$key_type&key_word=$key_word$qstring&pg=")?>
	</td>
</tr>

</table>
<? if ($list_result['list_total'] == 0) { ?>
<table width="600" border="0" cellspacing="0" cellpadding="0">
<tr> 
    <td height="1" colspan="2" background="/images/admin/post_dot_bg.gif"></td>
</tr>
<tr> 
    <td height="50" colspan="2"><img src="/images/admin/zip_img_03.gif" width="99" height="13"></td>
</tr>
<tr> 
    <td width="10%"></td>
    <td width="90%">
        <table width=100% cellpadding=0 cellspacing=0>
			<tr><td height=19>검색결과가 없습니다.</td></tr>
        </table>
</tr>
</table>
<?}?>
</br>
<table width="600" border="0" cellspacing="0" cellpadding="0">
<tr> 
	<td align="center"><button type="button" onclick="reset_form();">리셋</button>&nbsp;&nbsp;&nbsp;<button type="button" onclick="javascript:window.close();">닫기</button></td>
</tr>
</table>
<?}?>


<script type="text/javascript">
function find_pname(num)
{
	var of = opener.document.<?=$frm_name?>;
	
	if(of.<?=$re_name?>.value == ""){
		of.<?=$re_name?>.value  = num;
	}else{
		of.<?=$re_name?>.value  = of.<?=$re_name?>.value+"|"+num;
	}
	
	//of.<?=$re_name?>.focus();
	//window.close();
	return false;
}

function reset_form(){
	var of = opener.document.<?=$frm_name?>;

	of.<?=$re_name?>.value  = "";
	return false;
}

</script>

</body>
</html>