
<?php
include 'connectDb.php';
$OrderID = $_POST["id"];
     $strSQL = "SELECT * FROM tb_invoice WHERE id_order LIKE '%".$OrderID."%' ";
	$id="";
	$objQuery = mysql_query($strSQL) or die ("Error Query [".$strSQL."]");
	while($objResult = mysql_fetch_array($objQuery)){
	$id =	$objResult["id_member"];
     }
	 
	  $strSQL = "SELECT * FROM tb_member WHERE id LIKE '%".$id."%' ";
	
	$objQuery = mysql_query($strSQL) or die ("Error Query [".$strSQL."]");
	while($objResult = mysql_fetch_array($objQuery)){
	$Sendmail = 	$objResult["email"];
     }
     mysql_close($objConnect);
     $name = "ผู้จัดการบริษัท";
	 $Formmail = "voyz07@gmail.com";
	
	//$Sendmail =  $_POST["email"];
	$Invoice =  $_POST["Invoice"];
	$strMessage = '
        <html>
        <head>
          <title>ใบสั่งซื้อ</title>
		  <link href="css/font-awesome.css" rel="stylesheet">
    <!-- Bootstrap -->
    <link href="css/bootstrap.css" rel="stylesheet">   
    <!-- SmartMenus jQuery Bootstrap Addon CSS -->
    <link href="css/jquery.smartmenus.bootstrap.css" rel="stylesheet">
    <!-- Product view slider -->
    <link rel="stylesheet" type="text/css" href="css/jquery.simpleLens.css">    
    <!-- slick slider -->
    <link rel="stylesheet" type="text/css" href="css/slick.css">
    <!-- price picker slider -->
    <link rel="stylesheet" type="text/css" href="css/nouislider.css">
    <!-- Theme color -->
    <link id="switcher" href="css/theme-color/dark-red-theme.css" rel="stylesheet">
    

    <!-- Main style sheet -->
    <link href="css/style.css" rel="stylesheet">    

    <!-- Google Font -->
    <link href="css/fontcss.css" rel="stylesheet">
        </head>
        <body>
           
          
            '. $Invoice.'
         
        </body>
        </html>
        ';	
	$strSubject="ใบสั่งซื้อ";
	$strHeader  = 'MIME-Version: 1.0' . "\r\n";
	$strHeader .= 'Content-type: text/html; charset=utf-8' . "\r\n";
	$strHeader .= "From: voyz07@gmail.com";

	
	

	$flgSend = @mail($Sendmail,$strSubject,$strMessage,$strHeader);  // @ = No Show Error //
	if($flgSend)
	{
		echo "Email Sending.";
	}
	else
	{
		echo "Email Can Not Send.";
	}
	
     mysql_close($objConnect);
	//$strSQL = "SELECT * FROM tb_invoice WHERE id_order LIKE '%".$OrderID."%' ";
	
	//$objQuery = mysql_query($strSQL) or die ("Error Query [".$strSQL."]");
	//while($objResult = mysql_fetch_array($objQuery)){}
//mysql_close($objConnect);
?>




 
