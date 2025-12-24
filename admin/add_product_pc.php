<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$sql="Select name_product from product_detail_pc Where name_product='".$_POST["name_product"]."'";
		$rs=mysql_query($sql);
		if(mysql_num_rows($rs)>0){
?>
		<script>
			alert("<?=$_POST["name_product"];?> มีในระบบแล้ว");
			window.location.href = "form_add_product_pc.php";
        </script>
<?
		}else{
		
			//กำหนดรหัสสินค้า
			$new_id =mysql_result(mysql_query("Select Max(substr(id,-4))+1 as MaxID from  product_detail_pc "),0,"MaxID");
			 if($new_id==''){ // ถ้าได้เป็นค่าว่าง หรือ null ก็แสดงว่ายังไม่มีข้อมูลในฐานข้อมูล
				$maxOrder="PC0001"; 
			}else{
				$maxOrder="PC".sprintf("%04d",$new_id);//ถ้าไม่ใช่ค่าว่าง
			}
			
			$sur = strrchr($_FILES['file_product']['name'], "."); 
			$newfilename = (date("dmy_His").$sur); //กำหนดชื่อไฟล์ภาพ
			copy($_FILES["file_product"]["tmp_name"], "product/".$newfilename); //ย้ายรูปไปในโฟร์เดอร์ product 
			$file_img = "product/".$newfilename; 
			
			//เพื่มข้อมูลสินค้าลงฐานข้อมูล
			$strSQL = "INSERT INTO product_detail_pc (id, name_product, detail_product, price_buy, price, protype_id, brand,pic, status, date_product) VALUES ('$maxOrder', '".$_POST["name_product"]."', '".$_POST["detail_product"]."', '".$_POST["price_buy"]."', '".$_POST["price_member"]."', '".$_POST["protype_id"]."', '".$_POST["brand"]."', '".$file_img."',  '', NOW())";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
			
			$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".เพิ่มรายการสินค้าชื่อ.$_POST["name_product"]."')";  							
			$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("บันทึกข้อมูลสินค้าเรียบร้อยแล้ว");
			window.location.href = "list_product_pc.php";
        </script>
<?	} ?>