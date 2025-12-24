<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$sql = "UPDATE `tb_invoice` SET `detail` = '".$_POST['detail']."' WHERE id_invoice = '".$_POST['id_invoice']."' ";		
		$objQuery = mysql_query($sql);	
		if (!$objQuery) {
			die('Invalid query: ' . mysql_error());
		}

		if($_FILES["file_invoice"]["name"] != "")
		{
				//*** Delete Old File ***//			
				@unlink("invoice/".$_POST["hdnOldFile"]);
				
				$name_img = md5(uniqid(mt_rand(), true)).$_FILES["file_invoice"]["name"];
				$txt = move_uploaded_file($_FILES['file_invoice']['tmp_name'], "invoice/".$name_img);
				$file_img = "invoice/".$name_img;
				
				//*** Update New File ***//
				$strSQL = "UPDATE tb_invoice ";
				$strSQL .=" SET file_invoice = '".$file_img."' WHERE id_invoice = '".$_POST['id_invoice']."' ";
				$objQuery = mysql_query($strSQL);		
		}
		
		$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".แก้ไขเลขที่ใบเสร็จ.$_POST[id_invoice]."')";  							
		$obj_log = mysql_query($sql_log);
		
		
		if($_SESSION[status] == 'ADMIN' && $_SESSION[status] == 'USER'){
?>
    	<script>
			alert("บันทึกข้อมูลการชำระสินค้าเรียบร้อยแล้ว");
			window.location.href = "list_invoice.php";
        </script>
<?  	}else{	?>
		<script>
			alert("บันทึกข้อมูลการชำระสินค้าเรียบร้อยแล้ว");
			window.location.href = "order.php";
        </script>
<?		} ?>