<?php
ob_start();
session_start();
	
if(!isset($_SESSION["intLine"]))
{
	if(isset($_POST["txtProductID"]))
	{
		 $_SESSION["intLine"] = 0;
		 $_SESSION["strProductID"][0] = $_POST["txtProductID"];
		 $_SESSION["strQty"][0] = $_POST["txtQty"];
		 $_SESSION["list_size"][0] = $_POST["list_size"];
		 $_SESSION["list_color"][0] = $_POST["list_color"];

		 header("location:show_cart.php");
	}
}
else
{
	
	$key = array_search($_POST["txtProductID"], $_SESSION["strProductID"]);
	$keysize = array_search($_POST["list_size"], $_SESSION["list_size"]);
	if((string)$key != "" && (string)$keysize != "")
	{
		 $_SESSION["strQty"][$key] = $_SESSION["strQty"][$key] + $_POST["txtQty"];
	}
	else
	{
		
		 $_SESSION["intLine"] = $_SESSION["intLine"] + 1;
		 $intNewLine = $_SESSION["intLine"];
		 $_SESSION["strProductID"][$intNewLine] = $_POST["txtProductID"];
		 $_SESSION["strQty"][$intNewLine] = $_POST["txtQty"];
		 $_SESSION["list_size"][$intNewLine] = $_POST["list_size"];
		 $_SESSION["list_color"][$intNewLine] = $_POST["list_color"];
	}
	
	header("location:show_cart.php");

}
?>
