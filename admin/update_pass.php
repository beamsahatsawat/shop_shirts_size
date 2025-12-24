<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "../connectDb.php"; 
	
	if($_POST[password] != $_POST[password2]){
?>
		<script>
			alert("คุณยืนยันรหัสผ่านไม่ถูกต้อง กรุณากรอกรหัสผ่านอีกครั้ง");
			window.location.href = "edit_pass.php?member=<?=$_POST['id'];?>";
        </script>
<?
		}else{
			$sql = "UPDATE tb_user SET pass = '".$_POST['password']."' WHERE id = '".$_POST['id']."' ";		
			$objQuery = mysql_query($sql);	
			
	session_start();
	session_destroy();
	setcookie("cookie_status", '');
	
	$sql_log = "INSERT INTO log (id, name_member, date_log, detail_log) VALUES (NULL, '".$_SESSION["fname"]."', NOW(), '".ResetPassword.$_POST[id]."')";  							
		$obj_log = mysql_query($sql_log);
?>
    	<script>
			alert("แก้ไขรหัสผ่านเรียบร้อย กรุณาเข้าสู่ระบบอีกครั้ง");
			window.location.href = "../login.php";
        </script>
<?	 } ?>