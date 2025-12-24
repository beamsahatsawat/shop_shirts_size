<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "connectDb.php"; 
		
		/*$new_id =mysql_result(mysql_query("Select Max(substr(OrderID,-4))+1 as MaxID from  tb_orders"),0,"MaxID");
		 if($new_id==''){ // ถ้าได้เป็นค่าว่าง หรือ null ก็แสดงว่ายังไม่มีข้อมูลในฐานข้อมูล
			$std_id="ORDER0001";
		}else{
			$std_id="ORDER".sprintf("%04d",$new_id);//ถ้าไม่ใช่ค่าว่าง
		}*/
		
		
		$strSQL = "INSERT INTO `tb_member` (`id`, `email`, `pass`, `fname`, `lname`, `mobile`,  `address`, `districts`,  `amphures`, `provinces`, `zipcode`, `pic`, `status`, `date_member`) VALUES (NULL, '".$_POST["email"]."', '', '".$_POST["fname"]."', '".$_POST["lname"]."', '".$_POST["mobile"]."', '".$_POST["address"]."', '".$_POST["districts"]."', '".$_POST["amphures"]."', '".$_POST["provinces"]."', '".$_POST["zipcodes"]."', '".$_POST["pic"]."', 'MEMBER', NOW())";  							
		$objQuery = mysql_query($strSQL);	
		if (!$objQuery) {
			die('Invalid query: ');
		}
		
		$strSQL_mem = "SELECT MAX(id) AS max_mem FROM tb_member ";
		$objQuery_mem = mysql_query($strSQL_mem)  or die(mysql_error());
		$row_mem = mysql_fetch_array($objQuery_mem);
		
		
		$strSQL = "UPDATE tb_orders SET SID = '', id_member = '$row_mem[max_mem]', send_product = '1' WHERE SID = '".session_id()."'  ";
		$objQuery = mysql_query($strSQL);
		
		//session_destroy();
		
		$strSQL_Order2 = "SELECT OrderID FROM tb_orders ORDER BY id DESC  
LIMIT 0 , 1 ";
		$objQuery_Order2 = mysql_query($strSQL_Order2)  or die(mysql_error());
		$row_Order2 = mysql_fetch_array($objQuery_Order2);
		
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว ใบสั่งซื้อเลขที่ <?=$row_Order2[OrderID];?>");
			window.location.href = "s_list_send.php?search_type=0&OrderID=<?=$row_Order2[OrderID];?>";
        </script>
