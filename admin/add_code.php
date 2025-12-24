<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 

		$strSQL = "INSERT INTO code_discount (code_id, code_name, code_price, code_start, code_end) VALUES (NULL, '".$_POST["code_name"]."', '".$_POST["code_price"]."', '".$_POST["code_start"]."', '".$_POST["code_end"]."')";  			
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}

		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".เพิ่มข้อมูลโค้ดส่วนลด.$_POST["code_name"]."')";  							
		$obj_log = mysql_query($sql_log);
		
		
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว");
			window.location.href = "list_code.php";
        </script>
