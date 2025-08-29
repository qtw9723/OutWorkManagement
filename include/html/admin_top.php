<?php
include_once($gh_path."include/common/common.php");
include_once($gh_path."include/common/permission.php");
?>
<!DOCTYPE>
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="ko" lang="ko">
<head>
<meta http-equiv="Content-Type" content="application/xhtml+xml; charset=utf-8" />
<title><?=$homepage_title?></title>
<link rel="stylesheet" href="<?=$gh_path?>include/css/css.css" type="text/css">
<script language="javascript" src="//code.jquery.com/jquery-1.11.1.min.js"></script>
<script src="//code.jquery.com/ui/1.11.1/jquery-ui.js"></script>
<script language="javascript" src="<?=$gh_path?>include/js/common.js"></script>
</head>
<body leftmargin="0" topmargin="0">
<script type="text/javascript">
$(function(){
	$("a > button").on('click', function() { 
		var go_link = $(this).closest("a").attr("href");
		if(go_link.indexOf("javascript") < 0){
			location.href = go_link; 
		}
	}); 
});
</script>
<div id="wrap">
	<div id="header">
		<div class="head">
			<ul>
				<li><img src="<?=$gh_path?>images/admin/main/admin_logo.png">&nbsp;&nbsp;&nbsp;<div>|&nbsp;&nbsp;&nbsp;웹 통합 관리 시스템 V3.0</div></li>
				<li><a href="/" target="_blank"><div><img src="<?=$gh_path?>images/admin/main/admin_icon1.png"><br>HOMEPAGE</div></a><a href="<?=$admin_dir?>/main.php"><div><img src="<?=$gh_path?>images/admin/main/admin_icon2.png"><br>MAIN</div></a></li>
			</ul>
		</div>
		<div class="admin_menu_depth1">
			<ul>
				<li><a href="<?=$admin_dir?>/login/logout_ok.php">로그아웃</a></li>
				<?php foreach($admin_menu_depth1 as $key =>$val){?>
				<li<?php if($key==$pn){?> class="on"<?php }?>><a href="<?=$admin_menu_depth2[$key][0][1]?>" onfocus="this.blur()"><?=$val?></a></li>
				<?php }?>
			</ul>
		</div>
	</div>
	<div id="left-gnb">
		<?php if($pn){?>
			<?php if($pn=="10"){?>
			<div class="depth1"><?php echo "제품관리"?></div>
			<div class="depth2">
				<ul>
					<?php
                    	$where_product = "where 1=1";
                    
                    	
                    	$orderby_product = "order by num desc, idx asc";
                    	$list_result_product  = get_list($where_product,$bindParam_product,"gh_main_cate_table",$orderby_product,1,1000);
                    	$number = 1;
                    	while($d_product=$list_result_product['result']->fetch(PDO::FETCH_ASSOC)) {
                    	    $regdate= substr($d_product['regdate'],0,10);
                    ?>	
						<li<?php if ($d_product["idx"]==$sn){?> class="on"<?php }?>><a href="<?php echo $admin_dir?>/product/product_list.php?pn=10&sn=<?php echo $d_product["idx"];?>&cate_group=<?php echo $d_product["idx"]?>&lang=kr" onfocus="this.blur()"><?=$d_product["title2"];?></a></li>
						
					<?php }?>
				</ul>
			</div>
			
			<?php }else{?>
			<div class="depth1"><?php echo $admin_menu_depth1[$pn];?></div>
			<div class="depth2">
				<ul>
					<?php for($j=0;$j<count($admin_menu_depth2[$pn]);$j++){//2뎁스?>
						<li<?php if ($j+1==$sn){?> class="on"<?php }?>><a href="<?=$admin_menu_depth2[$pn][$j][1]?>" onfocus="this.blur()"><?=$admin_menu_depth2[$pn][$j][0];?></a></li>
						<?php for($k=0;$k<count((array)$admin_menu_depth2[$pn][$j][4]);$k++){//3뎁스?>
							<li <?php if ($j+1==$sn&&$k+1==$sn2){?> class="on"<?php }?>>&nbsp;&nbsp;<a href="<?=$admin_menu_depth2[$pn][$j][4][$k][1]?>" onfocus="this.blur()"><?=$admin_menu_depth2[$pn][$j][4][$k][0];?></a></li>
						<?php }?>
					<?php }?>
				</ul>
			</div>
			<?php }?>
		<?php }?>
	</div>
	<div id="contents">
		<div class="contents">
		<div class="page-title"><?=$admin_menu_depth2[$pn][$sn-1][0]?><?if($sn2){?> <?=$admin_menu_depth2[$pn][$sn-1][4][$sn2-1][0]?><?}?></div>