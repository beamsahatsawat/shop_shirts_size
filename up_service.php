<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "connectDb.php"; 

		$sql = "UPDATE service_detail SET service_status = 'S' WHERE service_id = '".$_GET['service_id']."' and service_status != 'C' ";		
		$objQuery = mysql_query($sql);	
		
		$sql2 = "UPDATE service SET service_status = 'S' WHERE service_id = '".$_GET['service_id']."' ";		
		$objQuery2 = mysql_query($sql2);
?>
    	<script>
			alert("ยืนยันรายการซ่อมแล้ว");
			window.location.href = "s_list_service.php?search_type=0&service_id=<?=$_GET['service_id'];?>";
        </script>
