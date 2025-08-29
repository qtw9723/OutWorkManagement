<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/common.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/config.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/function.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/dbopen.php"; ?>
<?

if ($search_text) 
{

	$sql .= "select idx, m_cname, shop_name, m_addr1, m_addr2 from gh_member_table where (m_cname is not null and shop_name is not null and m_level in(3,4,2) AND m_type = 'C' and status='S') ";
	if($search_part == "shop"){
		$sql .= " and (shop_name like '%$search_text%' or m_cname like '%$search_text%')";
	}else{
		$sql .= " and (m_addr1 like '%$search_text%' or m_addr2 like '%$search_text%')";
	}
	$sql .= " or idx=430 ";
	$sql .= " order by shop_name ASC, m_addr1, m_addr2";
	
    $result = sql_query($sql);
    $search_count = 0;
    for ($i=0; $row=sql_fetch_array($result); $i++) 
    {
        $list[$i][midx] = $row[idx];
        $list[$i][mname] = $row[shop_name];
        $list[$i][m_addr1] = $row[m_addr1];
        $list[$i][m_addr2] = $row[m_addr2];
		$search_count++;
    }

    if (!$search_count) 
        alert("찾으시는 주소가 없습니다.");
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
<input type=hidden name=m_name  value='<?=$m_name?>'>
<input type=hidden name=m_idx  value='<?=$m_idx?>'>
<tr> 
    <td colspan="2">
        <table width="100%" height="50" border="0" cellpadding="0" cellspacing="0">
        <tr> 
            <td align="center" valign="middle" bgcolor="#EBEBEB">
                <table width="98%" height="40" border="0" cellspacing="0" cellpadding="0">
                <tr> 
                    <td width="5%" align="center" bgcolor="#FFFFFF" ><img src="/images/admin/icon_01.gif" width="5" height="5"></td>
                    <td width="35%" align="left" bgcolor="#FFFFFF" ><font color="#666666"><b>대리점 찾기</b></font></td>
                    <td width="60%" bgcolor="#FFFFFF" ></td>
                </tr>
                </table></td>
        </tr>
        </table></td>
</tr>
<tr> 
    <td align="center" height="70" colspan="2" valign="bottom">찾고자하는 대리점명 또든 주소를 입력하세요.<br><br>[예]자이언트, 자양동 </td>
</tr>
<tr> 
    <td height="20" colspan="2"></td>
</tr>
<tr> 
    <td width=130 align="right">
	   <select name="search_part">
	      <option value="shop" <?if($search_part=="shop"){?>selected<?}?>>대리점명</option>
	      <option value="addr" <?if($search_part=="addr"){?>selected<?}?>>주소</option>
	   </select>
	</td>
    <td>&nbsp;<input type=text name="search_text" value='<?=$search_text?>' required minlength=2 size=35> <input type=image src='/images/admin/btn_post_search.gif' border=0 align=absmiddle></td>
</tr>
<tr> 
    <td height="20" colspan="2"></td>
</tr>
</table>
<!-- 검색결과 여기서부터 -->

<script type='text/javascript'>
document.fzip.search_text.focus();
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
            <td height=23 valign=top>총 <?=$search_count?>건 가나다순</td>
        </tr>
        <?
        for ($i=0; $i<count($list); $i++) 
        {
            echo "<tr><td><a href='javascript:;' onclick=\"find_mname('{$list[$i][mname]}','{$list[$i][midx]}');\">{$list[$i][mname]}</a></td><td height=19>{$list[$i][m_addr1]} {$list[$i][m_addr2]}</td></tr>\n";
        }
        ?>
        <tr>
            <td height=23>[끝]</td>
        </tr>
        </table>
</tr>
</table>

<script type="text/javascript">
function find_mname(mname,midx)
{
    var of = opener.document.<?=$frm_name?>;

    of.<?=$m_name?>.value  = mname;
    of.<?=$m_idx?>.value  = midx;
    of.<?=$m_name?>.focus();
    window.close();
    return false;
}
</script>
<? } ?>

</body>
</html>