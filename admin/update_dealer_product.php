<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$strSQL = "update dealer_product set dealer_proname = '".$_POST["dealer_proname"]."', dealer_price = '".$_POST["dealer_price"]."' where dealer_proid = '".$_POST["dealer_proid"]."'";  							
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}
		
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขสินค้าของตัวแทนจำหน่ายรหัส.$_POST[dealer_proid]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว");
			window.location.href = "list_dealer_product.php?dealer_id=<?=$_POST["dealer_id"];?>";
        </script>
