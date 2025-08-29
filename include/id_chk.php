<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/common.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/config.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/function.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/dbopen.php"; ?>
<?
    $email = $email1."@".$email2;
    $sql = " select * from gh_member_table where m_id= '$email' ";
	$result=mysql_query($sql);
	$total = mysql_num_rows($result);

	if($total > 0){
	  echo "used";
	}else{
	  echo "ok"; 
	}
?>