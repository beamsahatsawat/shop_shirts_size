<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "connectDb.php"; 

		$sql = "UPDATE `service` SET `serviec_name` = '".$_POST['serviec_name']."', `service_detail` = '".$_POST['service_detail']."',  `full_name` = '".$_POST['full_name']."',  `address` = '".$_POST['address']."',  `mobile` = '".$_POST['mobile']."' WHERE service_id = '".$_POST['service_id']."' ";		
		$objQuery = mysql_query($sql);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}

?>
    	<script>
			alert("แก้ไขข้อมูลเรียบร้อยเรียบร้อยแล้ว");
			window.location.href = "s_list_service.php?search_type=0&service_id=<?=$_POST['service_id'];?>";
        </script>
