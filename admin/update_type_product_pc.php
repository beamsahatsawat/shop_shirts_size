<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		$strSQL = "UPDATE product_type_pc SET protype_name = '".$_POST["protype_name"]."' WHERE protype_id = '".$_POST["protype_id"]."' ";
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขประเภทสินค้ารหัส.$_POST[protype_id]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขข้อมูลสินค้าเรียบร้อยแล้ว");
			window.location.href = "list_type_product_pc.php";
        </script>
