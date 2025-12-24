<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		$strSQL = "UPDATE code_discount SET code_name = '".$_POST["code_name"]."', code_price = '".$_POST["code_price"]."', code_start = '".$_POST["code_start"]."', code_end = '".$_POST["code_end"]."' WHERE code_id = '".$_POST["code_id"]."' ";
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขข้อมูลโค้ดส่วนลดรหัส.$_POST[code_id]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขข้อมูลเรียบร้อยแล้ว");
			window.location.href = "list_code.php";
        </script>
