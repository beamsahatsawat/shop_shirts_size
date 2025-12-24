<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$sql = "UPDATE `tb_member` SET `fname` = '".$_POST['fname']."', `lname` = '".$_POST['lname']."', `mobile` = '".$_POST['mobile']."', `address` = '".$_POST['address']."', `provinces` = '".$_POST['provinces']."', `amphures` = '".$_POST['amphures']."', `districts` = '".$_POST['districts']."', `zipcode` = '".$_POST['zipcodes']."', `date_member` = NOW() WHERE id = '".$_POST['id']."' ";		
		$objQuery = mysql_query($sql);
		
		$strSQL_or = "DELETE FROM tb_orders WHERE OrderID = '".$_POST["OrderID"]."' ";
		$objQuery_or = mysql_query($strSQL_or);
		
		for($i=1;$i<=$_POST['hdnMaxLine'];$i++){
			$name_product = substr($_POST["name_product".$i],0,6);
			$strSQL2 = "INSERT INTO tb_orders (id,SID,OrderID,OrderDate,id_member,pro_main,id_product,Qty,price,status_pay) VALUES (NULL, '', '".$_POST["OrderID"]."', NOW(), '".$_POST['id']."', '".$_POST["pro_main"]."', '".$name_product."','".$_POST["Qty".$i]."', '".$_POST[sum.$i]."', 'W')";
			$objQuery2 = mysql_query($strSQL2);
		}
		
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขรายการสั่งซื้อเลขที่.$_POST[OrderID]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขการสั่งซื้อเรียบร้อยแล้ว");
			window.location.href = "order_admin.php";
        </script>
