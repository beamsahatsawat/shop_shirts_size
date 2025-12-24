<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 

		if($_FILES["pic"]["name"] != "")
			{
				//*** Delete Old File ***//			
				@unlink("product/".$_POST["hidden_product_pic"]);
				
				$name_img = md5(uniqid(mt_rand(), true)).$_FILES["product_pic"]["name"];
				$txt = move_uploaded_file($_FILES['pic']['tmp_name'], "product/".$name_img);
				$file_img = "product/".$name_img;
				
				$strSQL = "UPDATE product_detail_pc SET pic = '".$file_img."' WHERE id = '".$_POST['id_product']."' ";
				$objQuery = mysql_query($strSQL);		
			}

		$strSQL = "UPDATE product_detail_pc SET name_product = '".$_POST["name_product"]."', brand = '".$_POST["brand"]."', detail_product = '".$_POST["detail_product"]."', price = '".$_POST["price"]."', protype_id = '".$_POST["protype_id"]."' WHERE id = '".$_POST["id_product"]."' ";
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขรายการสินค้ารหัส.$_POST[id_product]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขข้อมูลสินค้าเรียบร้อยแล้ว");
			window.location.href = "list_product_pc.php";
        </script>
