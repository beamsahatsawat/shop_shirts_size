<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$sql="Select proband_name from product_band Where proband_name='".$_POST["proband_name"]."'";
		$rs=mysql_query($sql);
		if(mysql_num_rows($rs)>0){
?>
		<script>
			alert("ชื่อยี่ห้อ <?=$_POST["proband_name"];?> มีในระบบแล้ว");
			window.location.href = "form_band_product.php";
        </script>
<?
		}else{
		
			$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".เพิ่มยี่ห้อสินค้า.$_GET["proband_name"]."')";  							
			$obj_log = mysql_query($sql_log);
			
			$strSQL = "INSERT INTO `product_band` (`proband_id`, `proband_name`) VALUES (NULL, '".$_POST["proband_name"]."')";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว");
			window.location.href = "list_band_product.php";
        </script>
<?	} ?>