<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 

	for ($i=1;$i<=$_POST['hdnMaxLine'];$i++) {
			$amt=0; $ac=0;
			
			$sql_list = "SELECT * FROM  product_list where pro_id = '".$_POST['pro_id']."' and list_size = '".$_POST['pro_size'.$i]."' and list_color = '".$_POST['pro_color'.$i]."' ";
			$st_list = mysql_query($sql_list);
			$row_list = mysql_fetch_array($st_list);
			$num_list = mysql_num_rows($st_list);
			if($num_list != ''){
				
				$list_amount = $row_list['list_amount']+$_POST['qty'.$i];
					
				$strSQL = "update product_list set list_size = '".$_POST['pro_size'.$i]."', list_color = '".$_POST['pro_color'.$i]."', list_amount = '".$list_amount."' where list_id = '".$row_list['list_id']."' ";  
				//echo $strSQL;
				$objQuery = mysql_query($strSQL);	
			}else{
				$strSQL = "INSERT INTO product_list (list_id, pro_id, list_size, list_color, list_amount) VALUES ('', '".$_POST['pro_id']."', '".$_POST['pro_size'.$i]."', '".$_POST['pro_color'.$i]."', '".$_POST['qty'.$i]."')";  							
				$objQuery = mysql_query($strSQL);	
					if (!$objQuery) {
						die('Invalid query: ' . mysql_error());
					}
				$sum+=$_POST['price'.$i];
			}
			
			

		}
?>
    	<script>
			alert("บันทึกเรียบร้อยแล้ว");
			window.location.href = "list_product_pc.php";
        </script>
