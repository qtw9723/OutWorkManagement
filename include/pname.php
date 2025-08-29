<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/common.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/config.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/function.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/dbopen.php"; ?>
<?

if ($s_name) 
{
    //$sql = " select * from $g4[zip_table] where zp_dong like '%$addr1%' order by zp_id ";
    $sql = " select idx,pname,pname_h,p_year from gh_product_table where p_type <> 'gear' and (pname like '%$s_name%' or pname_h like '%$s_name%') ";
    $result = sql_query($sql);
    $search_count = 0;
    for ($i=0; $row=sql_fetch_array($result); $i++) 
    {
        $list[$i][pyear] = $row[p_year];
        $list[$i][pcode] = $row[idx];
        $list[$i][pname] = $row[pname];
        $list[$i][pname_h] = $row[pname_h];
        $search_count++;
    }

    if (!$search_count) 
        alert("찾으시는 제품이 없습니다.");
}
?>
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
<link rel="stylesheet" type="text/css" href="/css/index.css" />
<script type="text/javascript" src="/js/jquery.js"></script>
</head>
<body>


<table width="600" border="0" cellspacing="0" cellpadding="0">
<form name="fzip" method="get" autocomplete="off">
<input type=hidden name=frm_name  value='<?=$frm_name?>'>
<input type=hidden name=p_name  value='<?=$p_name?>'>
<input type=hidden name=p_code  value='<?=$p_code?>'>
<tr> 
    <td colspan="2">
        <table width="100%" height="50" border="0" cellpadding="0" cellspacing="0">
        <tr> 
            <td align="center" valign="middle" bgcolor="#EBEBEB">
                <table width="98%" height="40" border="0" cellspacing="0" cellpadding="0">
                <tr> 
                    <td width="5%" align="center" bgcolor="#FFFFFF" ><img src="/images/admin/icon_01.gif" width="5" height="5"></td>
                    <td width="35%" align="left" bgcolor="#FFFFFF" ><font color="#666666"><b>제품명 찾기</b></font></td>
                    <td width="60%" bgcolor="#FFFFFF" ></td>
                </tr>
                </table></td>
        </tr>
        </table></td>
</tr>
<tr> 
    <td align="center" height="70" colspan="2" valign="bottom">찾고자하는 제품명을 입력하세요.<br><br>[예] tcr, adv, xtc </td>
</tr>
<tr> 
    <td height="20" colspan="2"></td>
</tr>
<tr> 
    <td width=130 align="right">제품명 : </td>
    <td>&nbsp;<input type=text name="s_name" value='<?=$s_name?>' required minlength=2 size=35> <input type=image src='/images/admin/btn_post_search.gif' border=0 align=absmiddle></td>
</tr>
<tr> 
    <td height="20" colspan="2"></td>
</tr>
</table>
<!-- 검색결과 여기서부터 -->

<script type='text/javascript'>
document.fzip.s_name.focus();
</script>


<? if ($search_count > 0) { ?>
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
            <td height=23 valign=top>총 <?=$search_count?>건 </td>
        </tr>
        <?
        for ($i=0; $i<count($list); $i++) 
        {
            echo "<tr><td height=19><a href='javascript:;' onclick=\"find_pname('{$list[$i][pname]}','{$list[$i][pcode]}');\">[{$list[$i][pyear]}] {$list[$i][pname]} {$list[$i][pname_h]}</a></td></tr>\n";
        }
        ?>
        <tr>
            <td height=23>[끝]</td>
        </tr>
        </table>
</tr>
</table>

<script type="text/javascript">
function find_pname(pname,pcode)
{
    var of = opener.document.<?=$frm_name?>;

    of.<?=$p_name?>.value  = pname;
	<?if($p_code!="none"){?>
    of.<?=$p_code?>.value  = pcode;
	<?}?>
    of.<?=$p_name?>.focus();
    window.close();
    return false;
}
</script>
<? } ?>

</body>
</html>