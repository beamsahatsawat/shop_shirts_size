<?
		session_start();
		header('Content-Type: text/html; charset=UTF-8');
		include "connectDb.php"; 

		
		/*$sur = strrchr($_FILES['applicant_files']['name'], ".");
		$newfilename = (Date("dmy_His").$sur); 
		copy($_FILES["applicant_files"]["tmp_name"],"profile/".$newfilename); 
		$file_img = "profile/".$newfilename;*/
		
		if($_POST[address] != ''){
			$strSQL = "UPDATE tb_member SET address = '".$_POST[address]."', districts = '".$_POST[districts]."', amphures = '".$_POST[amphures]."', provinces = '".$_POST[provinces]."', zipcode = '".$_POST[zipcodes]."' WHERE id = '".$_POST[id_member]."' ";  							
			$objQuery = mysql_query($strSQL);	
			if (!$objQuery) {
				die('Invalid query: ' . mysql_error($strSQL));
			}
		}
		
		$strSQL_Order = "SELECT * FROM orders ORDER BY OrderID DESC ";
		$objQuery_Order = mysql_query($strSQL_Order)  or die(mysql_error());
		$row_Order = mysql_fetch_array($objQuery_Order);
		if($row_Order['OrderID'] != ''){
			$std_id = substr($row_Order['OrderID'],-4)+1;
			$maxOrder= sprintf("%04d",$std_id);
		}else{
			$maxOrder = '0001';
		}

		$Total = 0;
  		$SumTotal = 0;

		$strSQL_or = "INSERT INTO orders (id,OrderID,OrderDate,id_member, id_add, discount, status_pay) VALUES (NULL, '".date('Ym').$maxOrder."', NOW(), '".$_POST['id_member']."', '".$_POST['id_add']."', '".$_POST['discount']."', 'W')";
		$objQuery_or = mysql_query($strSQL_or);	
		
		 for($i=0;$i<=(int)$_SESSION["intLine"];$i++)
		  {
			  if($_SESSION["strProductID"][$i] != "")
			  {
					  $strSQL2 = "INSERT INTO tb_orders (id,OrderID,id_product,list_size,list_color,Qty,price) VALUES (NULL, '".date('Ym').$maxOrder."', '".$_SESSION["strProductID"][$i]."', '".$_SESSION["list_size"][$i]."', '".$_SESSION["list_color"][$i]."','".$_SESSION["strQty"][$i]."', '".$_POST[price.$i]."')";
					  $objQuery2 = mysql_query($strSQL2);	
			  }
			  //echo $strSQL2;
		  }
		
		//echo $strSQL2;
		
		$_SESSION["intLine"]='';
		$_SESSION["strProductID"]='';
		$_SESSION["strQty"]='';
		$_SESSION["list_size"]='';
		$_SESSION["list_color"]='';
		$_SESSION["numProduct"] = 0;
?>		
    	<script>
			alert("ยืนยันการสั่งซื้อเรียบร้อย");
			window.location.href = "admin/order.php";
        </script>
