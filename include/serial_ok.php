<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/common.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/config.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/function.php"; ?>
<? include $_SERVER["DOCUMENT_ROOT"]."/include/common/dbopen.php"; ?>
<?
	$sql = " select * from gh_mybike_table where msno='$msno' ";
	$result=mysql_query($sql);
	$total = mysql_num_rows($result);

	if($total > 0){
	  echo "used";
	}else{
	  echo "ok"; 
	}

   /*
	$sql = " select * from gh_serial_table where serial_number='$msno' and used = 'N' ";
	$result=mysql_query($sql);
	$total = mysql_num_rows($result);

	if($total > 0){
	  echo "ok";
	}else{
	  echo "used"; 
	}
	*/
?>