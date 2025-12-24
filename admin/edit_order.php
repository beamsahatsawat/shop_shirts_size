<? 
session_start();
include '../connectDb.php';

 ?>
<!DOCTYPE html>
<html lang="en">
	<head>
		<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
		<meta charset="utf-8" />
		<title><?=$_SESSION["title"];?></title>

		<meta name="description" content="" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />

		<!-- bootstrap & fontawesome -->
		<link rel="stylesheet" href="assets/css/bootstrap.min.css" />
		<link rel="stylesheet" href="assets/font-awesome/4.2.0/css/font-awesome.min.css" />

		<!-- page specific plugin styles -->

		<!-- text fonts -->
		<link rel="stylesheet" href="assets/fonts/fonts.googleapis.com.css" />

		<!-- ace styles -->
		<link rel="stylesheet" href="assets/css/ace.min.css" class="ace-main-stylesheet" id="main-ace-style" />

		
		<script language="JavaScript">
			function chkNumber(ele)
			{
				var vchar = String.fromCharCode(event.keyCode);
				if ((vchar<'0' || vchar>'9')){
					 alert("กรอกเฉพาะตัวเลขเท่านั้น !!");
					 document.editOrder.mobile.focus();
					 return false;
				}else{
					ele.onKeyPress=vchar;
				}
			}
		</script>
    
		<script src="assets/js/ace-extra.min.js"></script>

		<script type="text/javascript"> 
            function printTable(tableprint) { 
                var printContents = document.getElementById(tableprint).innerHTML; 
                var originalContents = document.body.innerHTML; 
                document.body.innerHTML = printContents; 
                window.print(); 
                document.body.innerHTML = originalContents; 
            } 
        </script>
        <script>
function goBack() {
    window.history.back();
}
</script>

<script language="javascript">

	function CreateSelectOption(ele) {
		var objSelect = document.getElementById(ele);
		var Item = new Option("กรุณาเลือกรายการสินค้า", ""); 
		objSelect.options[objSelect.length] = Item;
		<?
			$strSQL2 = "SELECT * FROM product_detail_pc ";
			$stmt2  = mysql_query($strSQL2);
				while($row2 = mysql_fetch_array($stmt2)) {
		?>
				var Item = new Option("<?=$row2['name_product'];?>", "<?=$row2['id']; ?><?=$row2['price']; ?>"); 
				objSelect.options[objSelect.length] = Item;
		<? }  ?>
	}

	function CreateNewRow()
	{
		var intLine = parseInt(document.editOrder.hdnMaxLine.value);
		intLine++;
			
		var theTable = document.all.tbExp
		var newRow = theTable.insertRow(theTable.rows.length)
		newRow.id = newRow.uniqueID
		
		var item1 = 1
		var newCell
		
		//*** Column 1 ***//
		newCell = newRow.insertCell(0)
		newCell.id = newCell.uniqueID
		newCell.setAttribute("className", "css-name");
		newCell.innerHTML = "<center>"+intLine+"</center>"
		
		newCell = newRow.insertCell(1);
		newCell.id = newCell.uniqueID;
		newCell.setAttribute("className", "css-name");
		newCell.innerHTML = "<left><SELECT NAME='name_product"+intLine+"' ID=\"name_product"+intLine+"\" onchange='cal_price("+intLine+")' required=\"required\"></SELECT></left>";
		CreateSelectOption("name_product"+intLine)

		//*** Column 2 ***// //onKeyUp
		newCell = newRow.insertCell(2)
		newCell.id = newCell.uniqueID
		newCell.setAttribute("className", "css-name");
		newCell.innerHTML = "<left><INPUT TYPE=\"TEXT\" value=\"0\" SIZE=\"10\" NAME=\"Qty"+intLine+"\" ID='Qty"+intLine+"' onKeyUp='cal_price("+intLine+")' OnKeyPress=\"return chkNumber(this)\"  required=\"required\"></left>"	
		
		//*** Column 2 ***//
		newCell = newRow.insertCell(3)
		newCell.id = newCell.uniqueID
		newCell.setAttribute("className", "css-name");
		newCell.innerHTML = "<div style=\"text-align:right;\"><INPUT TYPE=\"TEXT\" SIZE=\"10\" NAME=\"sum"+intLine+"\" ID='sum"+intLine+"' value=\"0\" readonly></div>"	
		
		document.editOrder.hdnMaxLine.value = intLine;	

	}
	
	function RemoveRow()
	{
		intLine = parseInt(document.editOrder.hdnMaxLine.value);
		if(parseInt(intLine) > 0) {
				theTable = document.getElementById("tbExp");				
				//theTableBody = theTable.tBodies[0];
				theTable.deleteRow(intLine);
				intLine--;
				document.editOrder.hdnMaxLine.value = intLine;
		}	
	}	
	
	function cal_price(id) {
		var res;
		var Total = 0;
		if (document.getElementById('name_product'+id).value!='') {
			var text_price = document.getElementById('name_product'+id).value;
			var pro_price = text_price.substring(6);
			
			res = parseInt(document.getElementById('Qty'+id).value)*parseInt(pro_price);
			document.getElementById('sum'+id).value = res.toFixed(2);
		}
			for(i=1;i<=document.editOrder.hdnMaxLine.value;i++)
			{
				Total += parseFloat(document.getElementById('sum'+i).value);
			}
				document.getElementById('Total').value = Total.toFixed(2);
		
	}
</script>

	</head>

	<body class="no-skin">
		<div id="navbar" class="navbar navbar-default">
			<script type="text/javascript">
				try{ace.settings.check('navbar' , 'fixed')}catch(e){}
			</script>

			<div class="navbar-container" id="navbar-container">
				<button type="button" class="navbar-toggle menu-toggler pull-left" id="menu-toggler" data-target="#sidebar">
					<span class="sr-only">Toggle sidebar</span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>

					<span class="icon-bar"></span>
				</button>

				<? include 'top_menu.php'; ?>
			</div><!-- /.navbar-container -->
		</div>

		<div class="main-container" id="main-container">
			<script type="text/javascript">
				try{ace.settings.check('main-container' , 'fixed')}catch(e){}
			</script>

			<div id="sidebar" class="sidebar                  responsive">
				<script type="text/javascript">
					try{ace.settings.check('sidebar' , 'fixed')}catch(e){}
				</script>

				<? include 'left_menu.php'; ?>

				<div class="sidebar-toggle sidebar-collapse" id="sidebar-collapse">
					<i class="ace-icon fa fa-angle-double-left" data-icon1="ace-icon fa fa-angle-double-left" data-icon2="ace-icon fa fa-angle-double-right"></i>
				</div>

				<script type="text/javascript">
					try{ace.settings.check('sidebar' , 'collapsed')}catch(e){}
				</script>
			</div>

			<div class="main-content">
				<div class="main-content-inner">
					<div class="breadcrumbs" id="breadcrumbs">
						<script type="text/javascript">
							try{ace.settings.check('breadcrumbs' , 'fixed')}catch(e){}
						</script>

					</div>
                    
                    <div id="print_table">

					<div class="page-content">
						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<div class="space-6"></div>
                                <?
									$sql_order = "SELECT * FROM tb_orders WHERE OrderID = '".$_GET[OrderID]."'  ";
									$st_order = mysql_query($sql_order);
									$row_order = mysql_fetch_assoc($st_order);
														
									$sql_member = "SELECT * FROM tb_member WHERE id = '".$row_order[id_member]."' ";
									$st_member = mysql_query($sql_member);
									$row_member = mysql_fetch_array($st_member);
								?>


<script language="javascript">
		// Start XmlHttp Object
		function uzXmlHttp(){
			var xmlhttp = false;
			try{
				xmlhttp = new ActiveXObject("Msxml2.XMLHTTP");
			}catch(e){
				try{
					xmlhttp = new ActiveXObject("Microsoft.XMLHTTP");
				}catch(e){
					xmlhttp = false;
				}
			}
		 
			if(!xmlhttp && document.createElement){
				xmlhttp = new XMLHttpRequest();
			}
			return xmlhttp;
		}
		// End XmlHttp Object
		
		function data_show(select_id,result,point_id){
			var url = 'data_edit.php?select_id='+select_id+'&result='+result+'&point_id='+point_id;
			//alert(url);
			
			xmlhttp = uzXmlHttp();
			xmlhttp.open("GET", url, false);
			xmlhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded;charset=utf-8"); // set Header
			xmlhttp.send(null);
			document.getElementById(result).innerHTML =  xmlhttp.responseText;
		}
		window.onLoad=data_show('<?=$row_member[provinces]?>','amphures','<?=$row_member[amphures]?>'); 
		window.onLoad=data_show('<?=$row_member[amphures]?>','districts','<?=$row_member[districts]?>'); 
		window.onLoad=data_show('<?=$row_member[districts]?>','zipcodes','<?=$row_member[zipcode]?>'); 
		</script>
		<form action="update_order.php" name="editOrder" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?=$row_member['id'];?>">
        <input type="hidden" name="OrderID" value="<?=$_GET[OrderID];?>">
        <input type="hidden" name="pro_main" value="<?=$row_order[pro_main];?>">
								<div class="row">
									<div class="col-sm-10 col-sm-offset-1">
										<div class="widget-box transparent">
											<div class="widget-header widget-header-large">
												<h3 class="widget-title grey lighter">
													<!--<a href="#"><i class="ace-icon fa fa-print"></i></a>-->
													หมายเลขคำสั่งซื้อ <?=$_GET[OrderID];?>
												</h3>

												<div class="widget-toolbar no-border invoice-info">
													<br>
                                                    <span class="invoice-info-label">วันที่:</span>
													<span class="red"><?=date('d/m', strtotime($row_order[OrderDate]));?>/<?=date('Y', strtotime($row_order[OrderDate]))+543; ?></span>
												</div>
											</div>

													<div class="space"></div>
                                                    
                                                    
                                                    <div class="row no-border">
														<div class="col-xs-12 no-border">
														
                                
								<div>
									
													<div class="profile-info-name no-border"> ชื่อลูกค้า </div>

													<div class="profile-info-value no-border">
                                                    	<input type="text" name="fname" value="<?=$row_member[fname];?>" class="col-xs-6 col-sm-6" placeholder="ชื่อ" required ><input type="text" name="lname" value="<?=$row_member[lname];?>" class="col-xs-6 col-sm-6" placeholder="นามสกุล" required >
													</div>

												<div class="profile-info-row">
													<div class="profile-info-name"> ที่อยู่ </div>

													<div class="profile-info-value">
                                                    	<textarea name="address" class="col-xs-12 col-sm-12" required><?=$row_member[address];?></textarea>
													</div>
												</div>
                                                <div class="profile-info-row">
													<div class="profile-info-name">  </div>

													<div class="profile-info-value">
                                                    	<select id="provinces" name="provinces" required onchange="data_show(this.value,'amphures','');document.getElementById('districts').innerHTML = '<option value=>-- เลือกตำบล --</option>';">
														  <?php
                                                          $strSQLg = "SELECT * FROM provinces ORDER BY PROVINCE_NAME ASC ";
                                                          $objQueryg = mysql_query($strSQLg) or die ("Error Query [".$strSQLg."]");
                                                          while($objResultg = mysql_fetch_array($objQueryg))
                                                          {
                                                          ?>
                                                          <option value="<?php echo $objResultg["PROVINCE_ID"];?>" <? if($objResultg[PROVINCE_ID] == $row_member[provinces]){echo 'selected'; } ?> ><?php echo $objResultg["PROVINCE_NAME"];?></option>
                                                          <?php
                                                          }
                                                          ?>
                                                      </select>
                                                      <select name='amphures' id='amphures' onchange="data_show(this.value,'districts');" required>
                                                            <?php
															  $strSQLa = "SELECT * FROM amphures where AMPHUR_ID = '".$row_member[amphures]."' ";
															  $objQuerya = mysql_query($strSQLa) or die ("Error Query [".$strSQLg."]");
															  $objResulta = mysql_fetch_array($objQuerya);
															  ?>
															  <option value="<?php echo $objResulta["AMPHUR_ID"];?>" <? if($objResulta[AMPHUR_ID] == $row_member[amphures]){echo 'selected'; } ?> ><?php echo $objResulta["AMPHUR_NAME"];?></option>
                                                        </select>
                                                      <select name='districts' id='districts' onchange="data_show(this.value,'zipcodes');" required>
                                                            <?php
															  $strSQLd = "SELECT * FROM districts where DISTRICT_CODE = '".$row_member[districts]."' ";
															  $objQueryd = mysql_query($strSQLd) or die ("Error Query [".$strSQLg."]");
															  $objResultd = mysql_fetch_array($objQueryd);
															  ?>
															  <option value="<?php echo $objResultd["DISTRICT_CODE"];?>" <? if($objResultd[DISTRICT_CODE] == $row_member[districts]){echo 'selected'; } ?> ><?php echo $objResultd["DISTRICT_NAME"];?></option>
                                                        </select>
                                                        
                                                        <select name='zipcodes' id='zipcodes' required>
                                                            <?php
															  $strSQLz = "SELECT * FROM zipcodes where zipcode = '".$row_member[zipcode]."' ";
															  $objQueryz = mysql_query($strSQLz) or die ("Error Query [".$strSQLz."]");
															  $objResultz = mysql_fetch_array($objQueryz);
															  ?>
															  <option value="<?php echo $objResultz["zipcode"];?>" <? if($objResultz[zipcode] == $row_member[zipcode]){echo 'selected'; } ?> ><?php echo $objResultz["zipcode"];?></option>
                                                        </select>
													</div>
												</div>

												<div class="profile-info-row">
													<div class="profile-info-name"> เบอร์โทรศัพท์ </div>

													<div class="profile-info-value">
                                                    	<input type="text" name="mobile" value="<?=$row_member[mobile];?>" class="col-xs-5 col-sm-5" placeholder="เบอร์โทรศัพท์" OnKeyPress="return chkNumber(this)" maxlength="10" required >
													</div>
												</div>
                                                
                                                <div class="profile-info-row">
													<div class="profile-info-name"> อีเมลล์ </div>

													<div class="profile-info-value">
                                                    	<input type="email" name="email" value="<?=$row_member[email];?>" class="col-xs-8 col-sm-8" placeholder="Email" required >
													</div>
												</div>
                                                
                                                <div style="height:50px;"></div>

											
								</div>
                                </div>
													
													<div>
                                                    <input name="btnAdd" type="button" id="btnAdd" value="+ เพิ่มรายการสั่งซื้อ" class="btn btn-success btn-sm" onClick="CreateNewRow();">
        											<input name="btnDel" type="button" id="btnDel" value="- ลบรายการสั่งซื้อ" class="btn btn-danger btn-sm" onClick="RemoveRow();">
                                                    <div style="height:20px;"></div>
														<table class="table table-striped table-bordered" id="tbExp">
															<thead>
																<tr>
																	<th class="center">#</th>
																	<th class="center">รายการสินค้า</th>
                                                                    <th class="center">จำนวน</th>
																	<th class="center">ราคารวม</th>
																</tr>
															</thead>

															<tbody>
                                                            <?
																$num=1;
																$sumtotal = 0;
																$sql_order_list = "SELECT * FROM tb_orders WHERE OrderID = '".$_GET[OrderID]."'  ";
																$st_order_list = mysql_query($sql_order_list);
																$numrow = mysql_num_rows($st_order_list);
																while($row_order_list = mysql_fetch_array($st_order_list)){
																	
																	if($row_order_list[pro_main] == 'SP'){
																		$tb = 'product_detail';
																	}else{
																		$tb = 'product_detail_pc';
																	}
																	$sql_product = "SELECT id,name_product FROM  $tb WHERE id = '".$row_order_list[id_product]."' ";
																	$st_product = mysql_query($sql_product);
																	$row_product = mysql_fetch_array($st_product);
																	
																	$sumtotal = number_format($row_order_list[price]*$row_order_list[Qty], 2, '.', '');
															?>
																<tr>
                                                                	<td class="center"><?=$num;?></td>
                                                                    <td>
                                                                    	<select name="name_product<?=$num;?>" id="name_product<?=$num;?>" onKeyUp="cal_price(<?=$num;?>)">
                                                                    	<?
																			$strSQL_show = "SELECT * FROM product_detail_pc ";
																			$stmt_show  = mysql_query($strSQL_show);
																				while($row_show = mysql_fetch_array($stmt_show)){
																	 	?>
                                                                        	<option value="<?=$row_show['id']; ?><?=$row_show['price']; ?>" <? if($row_show[id] == $row_product[id]){echo "selected"; } ?>><?=$row_show[name_product];?></option>
                                                                        <? } ?>
                                                                        </select>
                                                                    </td>
                                                                    <td><input type="text" OnKeyPress="return chkNumber(this)" name="Qty<?=$num;?>" id="Qty<?=$num;?>" onKeyUp="cal_price(<?=$num;?>)" value="<?=$row_order_list[Qty];?>" size="10" required  /></td>
                                                                    <td style="text-align:right;"><input type="text" id="sum<?=$num;?>" name="sum<?=$num;?>" value="<?=$sumtotal;?>" size="10" readonly /></td>
																</tr>
                                                             <?
																$num++; }
															 ?>
															</tbody>
														</table>
                                                        	<input type="hidden" name="hdnMaxLine" id="hdnMaxLine" value="<?=$numrow;?>">
													</div>

													<div class="hr hr8 hr-double hr-dotted"></div>

													<div class="row">
														<div class="col-sm-6 pull-right">
															<h4 class="pull-right">
																ราคาสุทธิ (รวม VAT) :
																<span class="red"><input type="text" name="Total" id="Total" value="<?=$sumtotal;?>" size="10" required  /></span>
															</h4>
														</div>
													</div>

													<div class="space-6"></div>
                                                    
													<!--<div class="well">
														Thank you for choosing Ace Company products.
				We believe you will be satisfied by our services.
													</div>-->
												</div>
											</div>
										</div>
									</div>
								</div>
								<!-- PAGE CONTENT ENDS -->
							</div><!-- /.col -->
						</div><!-- /.row -->
					</div><!-- /.page-content -->
                    </div>
                    <p style="text-align:center;">
                    						<div class="space-20"></div>
                                            <div align="center">
                                            <button class="btn btn-success" type="submit">
												<i class="ace-icon fa fa-check bigger-110"></i>
												บันทึก
											</button>
                                </form>
                    
                    </p>
				</div>
			</div><!-- /.main-content -->

			<? include 'footer.php'; ?>
			<a href="#" id="btn-scroll-up" class="btn-scroll-up btn btn-sm btn-inverse">
				<i class="ace-icon fa fa-angle-double-up icon-only bigger-110"></i>
			</a>
		</div><!-- /.main-container -->

		<!-- basic scripts -->

		<!--[if !IE]> -->
		<script src="assets/js/jquery.2.1.1.min.js"></script>

		<!-- <![endif]-->

		<!--[if IE]>
<script src="assets/js/jquery.1.11.1.min.js"></script>
<![endif]-->

		<!--[if !IE]> -->
		<script type="text/javascript">
			window.jQuery || document.write("<script src='assets/js/jquery.min.js'>"+"<"+"/script>");
		</script>

		<!-- <![endif]-->

		<!--[if IE]>
<script type="text/javascript">
 window.jQuery || document.write("<script src='assets/js/jquery1x.min.js'>"+"<"+"/script>");
</script>
<![endif]-->
		<script type="text/javascript">
			if('ontouchstart' in document.documentElement) document.write("<script src='assets/js/jquery.mobile.custom.min.js'>"+"<"+"/script>");
		</script>
		<script src="assets/js/bootstrap.min.js"></script>

		<!-- page specific plugin scripts -->

		<!-- ace scripts -->
		<script src="assets/js/ace-elements.min.js"></script>
		<script src="assets/js/ace.min.js"></script>

		<!-- inline scripts related to this page -->
	</body>
</html>
