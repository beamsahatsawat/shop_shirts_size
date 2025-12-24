<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		$strSQL = "UPDATE product_band SET proband_name = '".$_POST["proband_name"]."' WHERE proband_id = '".$_POST["proband_id"]."' ";
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขยี่ห้อสินค้ารหัส.$_POST[proband_id]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขข้อมูลสินค้าเรียบร้อยแล้ว");
			window.location.href = "list_band_product.php";
        </script>
