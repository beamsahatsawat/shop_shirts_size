<?php
    header('Content-Type: text/html; charset=UTF-8');
    header ("Expires: Wed, 21 Aug 2013 13:13:13 GMT");
    header ("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
    header ("Cache-Control: no-cache, must-revalidate");
    header ("Pragma: no-cache");

    include "../connectDb.php";
   // conndb();

    $select_id2 = $_GET['select_id2'];
    $result2 = $_GET['result2'];
	$point_id2 = $_GET['point_id2'];
	//echo $select_id2;
if($result2=='amphures2'){ 
	$rstTemp2=mysql_query("select * from amphures Where PROVINCE_ID ='".$select_id2."'  Order By AMPHUR_NAME ASC");
?>
	<option value="" selected="selected">--เลือกอำเภอ--</option>
<?
	while($arr2=mysql_fetch_array($rstTemp2)){
?>
	
	<option value="<?=$arr2['AMPHUR_ID']?>" <? if($arr2['AMPHUR_ID']==$point_id2){ echo "selected"; } ?>><?=$arr2['AMPHUR_NAME']?></option>
<? 
	}
}else if($result2=='districts2'){ ?>
<select name='districts2' id='districts2'>
	<?
	$rstTemp2=mysql_query("select * from districts Where AMPHUR_ID ='".$select_id2."'  Order By DISTRICT_NAME ASC");
?>
	<option value="" selected="selected">--เลือกตำบล--</option>
<?
	while($arr2=mysql_fetch_array($rstTemp2)){
	?>
	<option value="<?=$arr2['DISTRICT_CODE']?>" <? if($arr2['DISTRICT_CODE']==$point_id2){ echo "selected"; } ?>><?=$arr2['DISTRICT_NAME']?></option>
	<? }?>
</select>
<? }else if($result2=='zipcodes2'){ ?>
<select name='zipcodes2' id='zipcodes2'>
	<?
	$rstTemp2=mysql_query("select * from zipcodes Where district_code ='".$select_id2."' ");
?>
<?
	while($arr2=mysql_fetch_array($rstTemp2)){
	?>
	<option value="<?=$arr2['zipcode']?>" <? if($arr2['zipcode']==$point_id2){ echo "selected"; } ?>><?=$arr2['zipcode']?></option>
	<? }?>
</select>
<? }?>
	
