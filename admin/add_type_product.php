<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$sql="Select * from product_type Where protype_name='".$_POST["protype_name"]."'";
		$rs=mysql_query($sql);
		if(mysql_num_rows($rs)>0){
?>
		<script>
			alert("<?=$_POST["protype_name"];?> มีในระบบแล้ว");
			window.location.href = "form_type_product.php";
        </script>
<?
		}else{
		
			$strSQL = "INSERT INTO `product_type` (`protype_id`, `protype_name`) VALUES (NULL, '".$_POST["protype_name"]."')";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
			
			$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".เพิ่มประเภทสินค้าสั่งประกอบชื่อ.$_POST["protype_name"]."')";  							
			$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว");
			window.location.href = "list_type_product.php";
        </script>
<?	} ?>