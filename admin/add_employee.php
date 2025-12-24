<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "../connectDb.php"; 
		
		$sql="Select emp_username from employee Where emp_username='".$_POST["emp_username"]."' ";
		$rs=mysql_query($sql);
		if(mysql_num_rows($rs)>0){
?>
		<script>
			alert("Username : <?=$_POST["emp_username"];?> ได้บันทึกในระบบแล้ว กรุณาตรวจสอบ");
			window.history.back();
        </script>
<?
		}else{
		
				$strSQL = "INSERT INTO `employee` (`emp_id`, `emp_name`, `emp_mobile`, `emp_position`, `emp_address`, `emp_username`, `emp_password`, `emp_status`) VALUES (NULL, '".$_POST["emp_name"]."', '".$_POST["emp_mobile"]."', '".$_POST["emp_position"]."', '".$_POST["emp_address"]."', '".$_POST["emp_username"]."', '".$_POST["emp_password"]."', '".$_POST["emp_status"]."')";  							
				$objQuery = mysql_query($strSQL);	
				
?>
    	<script>
			alert("บันทึกข้อมูลเรียบร้อยแล้ว");
			//window.history.back();
			window.location.href = "list_employee.php";
        </script>
<?
		}
?>