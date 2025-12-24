<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "connectDb.php"; 
		
		$sql_order = "SELECT * FROM tb_orders WHERE OrderID = '".$_POST["id_order"]."'   ";
		$st_order = mysql_query($sql_order);
		$numrow = mysql_num_rows($st_order);
		if($numrow == ''){
		?>
        	<script>
				alert("ไม่มีเลขที่สั่งซื้อ <?=$_POST["id_order"];?>");
				window.location.href = "form_add_invoice.php";
			</script>
        <?
		}else{
		
			$strSQL_invoice = "SELECT date_save FROM tb_invoice ORDER BY  date_save DESC ";
			$objQuery_invoice = mysql_query($strSQL_invoice)  or die(mysql_error());
			$row_invoice = mysql_fetch_array($objQuery_invoice);
			$yy = date('Y', strtotime($row_invoice[date_save]));
			$mm = date('m', strtotime($row_invoice[date_save]));
			
			/*$strSQL_max = "SELECT MAX(id) AS maxinvoice FROM tb_invoice ";
			$objQuery_max = mysql_query($strSQL_max)  or die(mysql_error());
			$row_max = mysql_fetch_array($objQuery_max);
			
			if($yy == date('Y') && $mm == date('m')){
				$maxid = $row_max[maxinvoice]+1;
				$max_voice = sprintf("%04d",$maxid);
				$maxinvoice = date('Y').date('m').$max_voice;
			}else{
				$maxinvoice = date('Y').date('m').'0001';
			}*/
			
			function random_char($len){
			  $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
			  $ret_char = "";
			  $num = strlen($chars);
			  for($i = 0; $i < $len; $i++) {
				  $ret_char.= $chars[rand()%$num];
				  $ret_char.=""; 
			  }
			  return $ret_char; 
			}
			$maxinvoice = 'BL'.random_char(8); 
			
			if($_FILES['file_invoice']['name']){
				$sur = strrchr($_FILES['file_invoice']['name'], ".");
				$newfilename = (Date("dmy_His").$sur); 
				copy($_FILES["file_invoice"]["tmp_name"],"admin/invoice/".$newfilename); 
				$file_img = "invoice/".$newfilename;
			}
			
			$strSQL = "INSERT INTO `tb_invoice` (`id`, `id_invoice`, `type_pay`, `date_invoice`, `id_order`, `id_member`, `file_invoice`, `detail`, `user`, `date_save`, `bank`) VALUES (NULL, '".$maxinvoice."', '".$_POST["type_pay"]."',  '".$_POST["date_invoice"]."', '".$_POST["id_order"]."', '".$_POST["id_member"]."', '".$file_img."', '".$_POST["detail"]."', '".$_POST["user"]."', NOW(), '".$_POST["bank"]."')";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
			
			$strSQL = "UPDATE tb_orders SET status_pay = 'S' WHERE OrderID = '".$_POST["id_order"]."' ";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error());
			}
			if($_SESSION[status] == 'ADMIN' || $_SESSION[status] == 'USER'){
	?>
			<script>
				alert("บันทึกข้อมูลการชำระสินค้าเรียบร้อยแล้ว");
				window.location.href = "order_admin.php";
			</script>
	<?  	}else{	?>
			<script>
				alert("บันทึกข้อมูลการชำระสินค้าเรียบร้อยแล้ว");
				window.location.href = "s_order.php?search_type=0&OrderID=<?=$_POST["id_order"];?>";
			</script>
	<?		}
	
		}
	 ?>