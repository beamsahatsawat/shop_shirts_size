<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "../connectDb.php"; 
	
	$query = "SELECT * FROM tb_member WHERE email = '".$_POST["email"]."' AND pass = '".$_POST["pass"]."' ";
			
	$objQuery = mysql_query($query) or die ("Error Query [".$query."]");
	$row = mysql_fetch_array($objQuery);
	$name = $row['fname']." ".$row['lname'];
	$strAdd = $row['status'];
		if($strAdd == ''){
	?>
			<script>
            	alert("Username/Password Unkrow !!");
            	window.location.href = 'login.php';
            </script>
	<? 
		}else{
		$_SESSION["fname"] = $row['fname']." ".$row['lname'];
		$_SESSION["email"] = $row['email'];
		$_SESSION["id_member"] = $row['id'];
		$_SESSION["status"] = $row[status];

		setcookie("cookie_status", $row[status]);

	?>
    		<script>
				window.location.href = 'list_article.php';
			</script>
    <?

		}
	
	mysql_close();
?>