<?
	@session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "connectDb.php"; 
	
	$query = "SELECT * FROM tb_member WHERE email = '".$_POST["email"]."' AND pass = '".$_POST["pass"]."' ";
				
		$objQuery = mysql_query($query) or die ("Error Query [".$query."]");
		$row = mysql_fetch_array($objQuery);
		$name = $row['full_name'];
		$strAdd = $row['status'];
			if($strAdd == ''){
		?>
				<script>
					alert("Username/Password Unknow !!");
					window.location.href = 'index.php';
				</script>
		<? 
			}else{
			$_SESSION["fname"] = $row['full_name'];
			$_SESSION["email"] = $row['email'];
			$_SESSION["id_member"] = $row['id'];
			$_SESSION["status"] = $row[status];
			$_SESSION["title"] = 'ร้านเสื้อผ้าออนไลน์';
		
		?>
				<script>
					window.location.href = 'index.php';
				</script>
		<?
	}
	mysql_close();
?>