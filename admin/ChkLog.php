<?
	@session_start();
	@header('Content-Type: text/html; charset=UTF-8');
	include "../connectDb.php"; 
	
	if($_POST["icard"] == 'admin' && $_POST["pass"] == '1234'){
		$_SESSION["fname"] = 'ADMIN';
		$_SESSION["email"] = '';
		$_SESSION["id_member"] = '0';
		$_SESSION["status"] = 'ADMIN';
		$_SESSION["title"] = "ร้านเสื้อผ้าออนไลน์";
		
		//echo 'ddd';
	?>
			<script>
            		window.location.href = 'order_admin.php';
        	</script>
	<?
	}else{
	
		$query = "SELECT * FROM employee WHERE emp_username = '".$_POST["user"]."' AND emp_password = '".$_POST["pass"]."' and emp_status != 'C' ";
			
		$objQuery = mysql_query($query) or die ("Error Query [".$query."]");
		$row = mysql_fetch_array($objQuery);
		$name = $row['emp_name'];
		$strAdd = $row['emp_position'];
			if($strAdd == ''){
		?>
				<script>
					alert("Username/Password Unkrow !!");
					window.location.href = 'index.php';
				</script>
		<? 
			}else{

			$_SESSION["fname"] = $row['emp_name'];
			$_SESSION["emp_name"] = $row['emp_name'];
			$_SESSION["emp_id"] = $row['emp_id'];
			$_SESSION["emp_position"] = $row[emp_position];
			$_SESSION["title"] = "ร้านเสื้อผ้าออนไลน์";
			
		
		?>
				<script>
					
					window.location.href = 'order_admin.php';
				</script>
		<?
			}
	}
	//mysql_close();
?>