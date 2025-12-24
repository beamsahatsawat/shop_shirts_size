<?php
	$strTo = "is_php@hotmail.com";	
	$strSubject = "Test Send Mail";
	$strMessage = "My Body & <b>My Description</b>";

	//*** Uniqid Session ***//
	$strSid = md5(uniqid(time()));

	$strHeader = "";
	$strHeader .= "From: Mr.Weerachai Nukitram<webmaster@thaicreate.com>\nReply-To: webmaster@thaicreate.com\n";
	$strHeader .= "Cc: Mr.Surachai Sirisart<surachai@thaicreate.com>";
	$strHeader .= "Bcc: webmaster@thaicreate.com";

	$strHeader .= "MIME-Version: 1.0\n";
	$strHeader .= "Content-Type: multipart/mixed; boundary=\"".$strSid."\"\n\n";
	$strHeader .= "This is a multi-part message in MIME format.\n";

	$strHeader .= "--".$strSid."\n";
	$strHeader .= "Content-type: text/html; charset=windows-874\n"; // or UTF-8 //
	$strHeader .= "Content-Transfer-Encoding: 7bit\n\n";
	$strHeader .= $strMessage."\n\n";
	
	//*** Files 1 ***//
	$strFilesName1 = "thaicreate1.txt";
	$strContent1 = chunk_split(base64_encode(file_get_contents($strFilesName1))); 
	$strHeader .= "--".$strSid."\n";
	$strHeader .= "Content-Type: application/octet-stream; name=\"".$strFilesName1."\"\n"; 
	$strHeader .= "Content-Transfer-Encoding: base64\n";
	$strHeader .= "Content-Disposition: attachment; filename=\"".$strFilesName1."\"\n\n";
	$strHeader .= $strContent1."\n\n";
	
	//*** Files 2 ***//
	$strFilesName2 = "thaicreate2.txt";
	$strContent2 = chunk_split(base64_encode(file_get_contents($strFilesName2))); 
	$strHeader .= "--".$strSid."\n";
	$strHeader .= "Content-Type: application/octet-stream; name=\"".$strFilesName2."\"\n"; 
	$strHeader .= "Content-Transfer-Encoding: base64\n";
	$strHeader .= "Content-Disposition: attachment; filename=\"".$strFilesName2."\"\n\n";
	$strHeader .= $strContent2."\n\n";

	$flgSend = @mail($strTo,$strSubject,null,$strHeader);  // @ = No Show Error //
	if($flgSend)
	{
		echo "Email Sending.";
	}
	else
	{
		echo "Email Can Not Send.";
	}
?>