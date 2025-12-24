<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		/*for ($i=1;$i<=$_POST['hdnMaxLine'];$i++) {
			$amt=0; $ac=0;
			$sql="Select dealer_proname from dealer_product Where dealer_proname='".$_POST['dealer_proname'.$i]."'";
			$rs=mysql_query($sql);
			if(mysql_num_rows($rs)==0){
				$strSQL = "INSERT INTO dealer_product (dealer_proid, dealer_id, dealer_proname, dealer_price) VALUES (NULL, '".$_POST['dealer_id']."', '".$_POST['dealer_proname'.$i]."', '".$_POST['dealer_price'.$i]."')";  							
				$objQuery = mysql_query($strSQL);	
					if (!$objQuery) {
						die('Invalid query: ' . mysql_error());
					}
			}
		}*/
		$sql="Select dealer_proname from dealer_product Where dealer_proname='".$_POST["dealer_proname"]."'";
		$rs=mysql_query($sql);
		if(mysql_num_rows($rs)>0){
?>
		<script>
			alert("สินค้ามีในระบบแล้ว กรุณาตรวจสอบ");
			window.location.href = "list_dealer_product.php?dealer_id=<?=$_POST['dealer_id'];?>";
        </script>
<?
		}else{
		
			$strSQL = "INSERT INTO dealer_product (dealer_proid, dealer_id, dealer_proname, dealer_price) VALUES (NULL, '".$_POST['dealer_id']."', '".$_POST['dealer_proname']."', '".$_POST['dealer_price']."')";  							
			$objQuery = mysql_query($strSQL);	
				if (!$objQuery) {
					die('Invalid query: ' . mysql_error());
				}
		
		
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อย");
			window.location.href = "list_dealer_product.php?dealer_id=<?=$_POST['dealer_id'];?>";
        </script>
<?
		}
?>