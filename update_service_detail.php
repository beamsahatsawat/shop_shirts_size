<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "connectDb.php"; 

		$sql = "UPDATE service_detail SET serviec_name = '".$_POST['serviec_name']."', service_detail = '".$_POST['service_detail']."' WHERE serdetail_id = '".$_POST['serdetail_id']."' ";		
		$objQuery = mysql_query($sql);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}

?>
    	<script>
			alert("แก้ไขข้อมูลเรียบร้อยเรียบร้อยแล้ว");
			window.location.href = "form_service_detail.php?service_id=<?=$_POST['service_id'];?>";
        </script>
