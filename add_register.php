<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "connectDb.php"; 
		
		$sql="Select email from tb_member Where email='".$_POST["email"]."'";
		$rs=mysql_query($sql);
		if(mysql_num_rows($rs)>0){
?>
		<script>
			alert("อีเมล์นี้ได้สมัครไว้แล้ว กรุณาตรวจสอบข้อมูล");
			window.location.href = "register.php";
        </script>
<?
		}else{
		
		
			$strSQL = "INSERT INTO `tb_member` (`id`, `email`, `pass`, `full_name`, `mobile`, `line`, `address`, `districts`, `amphures`, `provinces`, `zipcode`, `status`, `date_member`) VALUES  (NULL, '".$_POST["email"]."', '".$_POST["pass"]."', '".$_POST["full_name"]."', '".$_POST["mobile"]."', '".$_POST["line"]."', '".$_POST["address"]."', '".$_POST["districts"]."', '".$_POST["amphures"]."', '".$_POST["provinces"]."', '".$_POST["zipcodes"]."', 'MEMBER', NOW())";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error($strSQL));
			}
			
			$sqlmem = "SELECT * FROM tb_member ORDER BY id DESC  ";
			$smtmem = mysql_query($sqlmem) or die ("Error Query [".$sqlmem."]");
			$rowmem = mysql_fetch_array($smtmem);
			
			$strSQL_mem = "INSERT INTO member_add (id, id_member, address, districts, amphures, provinces, zipcode) VALUES  (NULL, '".$rowmem["id"]."', '".$_POST["address"]."', '".$_POST["districts"]."', '".$_POST["amphures"]."', '".$_POST["provinces"]."', '".$_POST["zipcodes"]."')";  							
			$objQuery_mem = mysql_query($strSQL_mem);
		}
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว กรุณาเข้าสู่ระบบ");
			window.location.href = "login.php";
        </script>
