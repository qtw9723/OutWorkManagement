<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/common.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/config.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/function.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/dbopen.php"; ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ko" lang="ko">
<head>
<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=UTF-8" />
<title>자이언트 코리아</title>
<meta name="Robots" content="all" />
<meta name="Keywords" content="" />
<meta name="Description" content="" />
<meta name="Author" content="DESIGNPIXEL" />
<meta name="Copyright" content="(c)DESIGNPIXEL" />
<meta name="reply-to" content="" />
<meta name="date" content="" />
<link rel="stylesheet" type="text/css" href="/css/style.css" />
<script type="text/javascript" src="/js/jquery.js"></script>
</head>
<body>


<table width="600" border="0" cellspacing="0" cellpadding="0">
<form name="fzip" method="get" autocomplete="off">
<input type=hidden name=frm_name  value='<?=$frm_name?>'>
<input type=hidden name=pname  value='<?=$pname?>'>
<input type=hidden name=pname_h  value='<?=$pname_h?>'>
<input type=hidden name=pidx  value='<?=$pidx?>'>
<tr> 
    <td colspan="2">
        <table width="100%" height="50" border="0" cellpadding="0" cellspacing="0">
        <tr> 
            <td align="center" valign="middle" bgcolor="#EBEBEB">
                <table width="98%" height="40" border="0" cellspacing="0" cellpadding="0">
                <tr> 
                    <td width="5%" align="center" bgcolor="#FFFFFF" ><img src="/images/admin/icon_01.gif" width="5" height="5"></td>
                    <td width="35%" align="left" bgcolor="#FFFFFF" ><font color="#666666"><b>제품 찾기</b></font></td>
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
    <td width=130 align="right">
		<select name="key_type">
		   <option value="pname" <?if($key_type=="pname"){?>selected<?}?>>제품명</option>
		</select>
	</td>
    <td>&nbsp;<input type=text name="key_word" value='<?=$key_word?>' required minlength=2 size=35> <input type=image src='/images/admin/btn_post_search.gif' border=0 align=absmiddle></td>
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
<?if($key_word){?>
<?


	$where = " where p_status = 'Y' ";

	if($key_type || $key_word){
		$where = $where."  and (pname like '%$key_word%' or pname_h like '%$key_word%') ";
	}

	$list_result  = get_list($where,"gh_product_table",$orderby,$pg,10);
	$number = $list_result[number];
?>
<? if ($list_result[list_total] > 0) { ?>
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
            <td height=23 valign=top>총 <?=$list_result[list_total]?>건 </td>
        </tr>
		<?

			while($d=mysql_fetch_array($list_result[result])) {
			$regdate= substr($d[regdate],0,10);
		?>
			<tr><td height=50><a href='javascript:;' onclick="find_pname('<?=$d[idx]?>','<?=$d[pname]?>','<?=$d[pname_h]?>');"><img src="../data/product/<?=$d['file1']?>" width="40" height="40"> <?=$d[pname]?></a></td></tr>
		<?}?>
        </table>
</tr>
<tr>
	<td align=center colspan="2">
		<div class="paging">
		<? echo get_user_paging($config[cf_write_pages], $pg, $list_result[total_page], "$_SERVER[PHP_SELF]?p_type=$p_type&cate_idx=$cate_idx&$key_type&key_word=$key_word&pg=")?>
		</div>
	</td>
</tr>

</table>
<? }else{?>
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

<script type="text/javascript">
function find_pname(num,pname,pname_h)
{
    var of = opener.document.<?=$frm_name?>;
    of.<?=$pname?>.value  = pname;
    of.<?=$pname_h?>.value  = pname_h;
    of.<?=$pidx?>.value  = num;
    of.<?=$pname?>.focus();
    window.close();
    return false;
}
</script>
<?}?>

</body>
</html>