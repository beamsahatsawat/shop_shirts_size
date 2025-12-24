<?
	session_start();
	header('Content-Type: text/html; charset=UTF-8');
	include "../connectDb.php"; 

		$sql = "UPDATE employee SET emp_name = '".$_POST['emp_name']."', emp_mobile = '".$_POST['emp_mobile']."', emp_address = '".$_POST['emp_address']."', emp_position = '".$_POST['emp_position']."' WHERE emp_id = '".$_POST['emp_id']."' ";		
		$objQuery = mysql_query($sql);
		if($_SESSION["emp_position"] == 0){
?>
    	<script>
			alert("แก้ไขข้อมูลเรียบร้อยเรียบร้อยแล้ว");
			window.location.href = "list_employee.php";
        </script>
<?
		}else{
?>
		<script>
			alert("แก้ไขข้อมูลเรียบร้อยเรียบร้อยแล้ว");
			window.location.href = "profile_emp.php";
        </script>
<?
		}
?>
