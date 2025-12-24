<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		$strSQL = "UPDATE product_detail SET name_product = '".$_POST["name_product"]."', brand = '".$_POST["brand"]."', detail_product = '".$_POST["detail_product"]."', price = '".$_POST["price"]."', protype_id = '".$_POST["main_menu"]."',  insur_year = '".$_POST["insur_year"]."', insur_mm = '".$_POST["insur_mm"]."' WHERE id = '".$_POST["id_product"]."' ";
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		
		
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขรายการสินค้ารหัส.$_POST[id_product]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขข้อมูลสินค้าเรียบร้อยแล้ว");
			window.location.href = "list_product.php";
        </script>
