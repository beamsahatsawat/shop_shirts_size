<? 
session_start();
include 'connectDb.php';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">    
    <title><?=$_SESSION["title"];?></title>
    
    <!-- Font awesome -->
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

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
<script language="javascript">
	function show_table(id) {
		if(id == 0) { 
			document.getElementById("policy_id").style.display = "";
			document.getElementById("full_name").style.display = "none";
		} else if(id == 1) { 
			document.getElementById("policy_id").style.display = "none";
			document.getElementById("full_name").style.display = "";
		} 
	}
  </script>
  <script type="text/javascript"> 
            function printTable(tableprint) { 
                var printContents = document.getElementById(tableprint).innerHTML; 
                var originalContents = document.body.innerHTML; 
                document.body.innerHTML = printContents; 
                window.print(); 
                document.body.innerHTML = originalContents; 
            } 
        </script>
  </head>
  <body>
   
   <!-- wpf loader Two -->
    <div id="wpf-loader-two">          
      <div class="wpf-loader-two-inner">
        <span>Loading</span>
      </div>
    </div> 
    <!-- / wpf loader Two -->       
 <!-- SCROLL TOP BUTTON -->
    <a class="scrollToTop" href="#"><i class="fa fa-chevron-up"></i></a>
  <!-- END SCROLL TOP BUTTON -->


  <!-- Start header section -->
  <? include 'top_menu.php'; ?>
  <!-- / header section -->
  <!-- menu -->
  <? include 'bar_menu.php'; ?>
  <!-- / menu -->  
 

 <!-- Cart view section -->
 <section id="cart-view">
   <div class="container">
     <div class="row">
       <div class="col-md-12">
         <div class="cart-view-area">
           <div class="cart-view-table">
			<h2>ตรวจสอบอายุการรับประกัน</h2>
             <form action="<?=$_SERVER['SCRIPT_NAME'];?>" class="form-inline">
             		
               <div class="table-responsive">
               		<div class="col-md-12">
                	  <div class="form-group">
                          <label>ค้นหาจาก</label>
                          <select class="form-control" name="search_type" onChange="show_table(this.value);">
                            <option value="0">เลขที่ใบเสร็จ</option>
                            <option value="1">ชื่อ-นามสกุล</option>
                          </select>
                      </div>
                   	  <div class="form-group">
                          <input type="text" class="form-control" placeholder="เลขที่ใบเสร็จ" name="id_invoice" id="id_invoice" value="<?=$_GET["id_invoice"];?>" width="50">
                          <input type="text" class="form-control" placeholder="ชื่อ-นามสกุล" name="full_name" id="full_name" value="<?=$_GET["full_name"];?>" width="100" style="display:none;">
                      </div>
                      <div class="form-group">
                          <button class="btn btn-default btn-primary" type="submit">ค้นหา</button>
                      </div>
                   </div>
                   <br><br><br><br>
                   <?
				   		  if($_GET["Action"] == "Del")
						  {
							  $strSQL = "update policy set policy_status = 'C' WHERE policy_id = '".$_GET["policy_id"]."' ";
							  $stmt = mysql_query($strSQL);
						  }
						  
						  if($_GET["search_type"] == 0 ){
							$search = " AND tb_invoice.id_invoice = '".$_GET["id_invoice"]."' ";
						  }else if($_GET["search_type"] == 1){
							$search = " AND tb_member.full_name LIKE '%".$_GET["full_name"]."%' ";
						  }
                          
                          $sql_policy = "SELECT * FROM tb_orders 
						  	inner join tb_member on tb_member.id = tb_orders.id_member
						  	inner join tb_invoice on tb_invoice.id_order = tb_orders.OrderID
						  	WHERE tb_orders.status_pay != 'C' $search group by tb_orders.OrderID ";
                          $st_policy = mysql_query($sql_policy);
						  $numrow = mysql_num_rows($st_policy);
						  //echo $sql_policy;
						  if($numrow != ''){
				   ?>
                   
                  <table class="table table-striped table-bordered table-hover">
                      <thead>
                          <tr>
                              <th class="center" style="width:10%;">เลขที่ใบเสร็จ</th>
                              <th class="center" style="width:10%;">วันที่สั่งซื้อ</th>
                              <th class="center" style="width:20%;">ชื่อ-นามสกุล</th>
                              <th class="center" style="width:50%;">รายการสินค้า</th>
                              <th class="center" style="width:10%;">ส่งเคลม</th>
                          </tr>
                      </thead>

                      <tbody>
                          <? 
						  	  $num=1;
                              while($row_policy = mysql_fetch_array($st_policy)){ 
                      ?>

                          <tr>
                              <td class="center"><?=$row_policy[id_invoice];?></td>
                              <td class="center"><?=date('d/m', strtotime($row_policy[OrderDate]));?>/<?=date('Y', strtotime($row_policy[OrderDate]))+543; ?></td>
                              <td style="text-align:left;"><?=$row_policy[fname];?> <?=$row_policy[lname];?></td>
                              </td>

                              <td style="text-align:left;">
                              <ul>
							  <?
							  	$sql_order_list = "SELECT * FROM tb_orders WHERE OrderID = '".$row_policy[OrderID]."'  ";
								$st_order_list = mysql_query($sql_order_list);
								while($row_order_list = mysql_fetch_array($st_order_list)){
									
									if($row_order_list[pro_main] == 'SP'){
										$tb = 'product_detail';
									}else{
										$tb = 'product_detail_pc';
									}
									$sql_product = "SELECT id,name_product FROM  $tb WHERE id = '".$row_order_list[id_product]."' ";
									$st_product = mysql_query($sql_product);
									$row_product = mysql_fetch_array($st_product);
							  ?>
                              		- <?=$row_product[name_product];?><br>
                              <? } ?>
                              </ul>
                              </td>
                              
                              <td style="text-align:center;">
									<a href="send_policy.php?id_invoice=<?=$_GET[id_invoice];?>&id_order=<?=$row_order_list[OrderID];?>" class="btn btn-info btn-xs text-right"><i class="fa fa-cogs"></i> ส่งเคลมสินค้า</a><br>
                              </td>

                          </tr>
                          <? $num++; } ?>
                  </tbody>
              </table>
              <? }else{ ?>
              		<? if($_GET["search_type"] != ''){ ?>
              			<div align="center"><h3>-- ไม่มีรายการสั่งซื้อ --</h3></div>
                    <? } ?>
              <? } ?>
                </div>
             </form>
<div id="print_table" style="display:none;">

					<div class="page-content">
						<div class="row">
							<div class="col-xs-12">
								<!-- PAGE CONTENT BEGINS -->
								<div class="space-6"></div>
                                <?
									$sql_order = "SELECT * FROM tb_orders inner join tb_member on (tb_member.id = tb_orders.id_member)
						  	WHERE tb_orders.id != '' $search GROUP by tb_orders.OrderID  ";
									$st_order = mysql_query($sql_order);
									$row_order = mysql_fetch_assoc($st_order);
														
									$sql_member = "SELECT * FROM tb_member WHERE id = '".$row_order[id_member]."' ";
									$st_member = mysql_query($sql_member);
									$row_member = mysql_fetch_array($st_member);
								?>

								<div class="row">
									<div class="col-sm-10 col-sm-offset-1">
										<div class="widget-box transparent">
											<div class="widget-header widget-header-large">
												<h3 class="widget-title grey lighter">
													<!--<a href="#"><i class="ace-icon fa fa-print"></i></a>-->
													หมายเลขคำสั่งซื้อ <?=$row_order[OrderID];?>
												</h3>

												<div class="widget-toolbar no-border invoice-info">
													<br>
                                                    <span class="invoice-info-label">วันที่:</span>
													<span class="red"><?=date('d/m', strtotime($row_order[OrderDate]));?>/<?=date('Y', strtotime($row_order[OrderDate]))+543; ?></span>
												</div>
											</div>

											<div class="widget-body">
												<div class="widget-main padding-24">
													<div class="row">
														<div class="col-sm-8">

															<div>
																<ul class="list-unstyled spaced">
																	<li>
																		ชื่อลูกค้า : <?=$row_member[fname].' '.$row_member[lname];?>
																	</li>

																	<li>
																		
                                                                        <?
																			$sql_1 = "SELECT * FROM provinces WHERE PROVINCE_ID = '".$row_member['provinces']."' ";
																			$result_1 = mysql_query($sql_1);
																			$row_1 = mysql_fetch_array($result_1);
																			$province_name = $row_1['PROVINCE_NAME'];
																		
																			$sql_2 = "SELECT * FROM amphures WHERE AMPHUR_ID =  '".$row_member['amphures']."'  ";
																			$result_2 = mysql_query($sql_2);
																			$row_2 = mysql_fetch_array($result_2);
																			$amphur_name = $row_2['AMPHUR_NAME'];
																		
																			$sql_3 = "SELECT * FROM districts WHERE DISTRICT_CODE =  '".$row_member['districts']."'  ";
																			$result_3 = mysql_query($sql_3);
																			$row_3 = mysql_fetch_array($result_3);
																			$district_name = $row_3['DISTRICT_NAME'];
																			
																			echo 'ที่อยู่ : '.$row_member[address].' ต.'.$district_name.' อ.'.$amphur_name.' จ.'.$province_name.' '.$row_member['zipcode'];
																		?>
																	</li>

																</ul>
															</div>
														</div><!-- /.col -->

														<div class="col-sm-4">
															<div>
																<ul class="list-unstyled  spaced">
																	<li>
																		เบอร์มือถือ : <?=$row_member[mobile];?>
																	</li>
																</ul>
															</div>
														</div><!-- /.col -->
													</div><!-- /.row -->

													<div class="space"></div>

													<div>
														<table class="table table-bordered">
															<thead>
																<tr>
																	<td style="text-align:center;">ลำดับ</td>
																	<td style="text-align:center;">รายการสินค้า</td>
                                                                    <td style="text-align:center;">จำนวน</td>
																	<td style="text-align:center;">ราคารวม</td>
																</tr>
															</thead>

															<tbody>
                                                            <?
																$num=1;
																$sumtotal = 0;
																$total = 0 ;
																$sql_order_list = "SELECT * FROM tb_orders 
																	inner join tb_member on (tb_member.id = tb_orders.id_member)
						  											WHERE tb_orders.id != '' $search  ";
																$st_order_list = mysql_query($sql_order_list);
																while($row_order_list = mysql_fetch_array($st_order_list)){
																	if($row_order_list[pro_main] == 'SP'){
																		$tb = 'product_detail';
																	}else{
																		$tb = 'product_detail_pc';
																	}
																	$sql_product = "SELECT id,name_product FROM  $tb WHERE id = '".$row_order_list[id_product]."' ";
																	$st_product = mysql_query($sql_product);
																	$row_product = mysql_fetch_array($st_product);
																	
																	$sumtotal = $row_order_list[price]*$row_order_list[Qty];
																	$total = $total+$sumtotal;
															?>
																<tr>
																	<td style="text-align:center;"><?=$num ;?></td>
                                                                    <td>
																		<?=$row_product[name_product];?>
                                                                    </td>
                                                                    <td style="text-align:center;"><?=$row_order_list[Qty];?></td>
																	<td><div align="right"><?=number_format($sumtotal,2);?></div></td>
																</tr>
                                                             <?
																$num++; }
															 ?>
															</tbody>
														</table>
													</div>

													<div class="hr hr8 hr-double hr-dotted"></div>

													<div class="row">
														<div class="col-sm-6 pull-right">
															<h4 class="pull-right">
																ราคาสุทธิ (รวม VAT) :
																<span class="red"><?=number_format($total,2);?></span>
															</h4>
														</div>
													</div>

													<div class="space-6"></div>
                                                    
													<!--<div class="well">
														Thank you for choosing Ace Company products.
				We believe you will be satisfied by our policys.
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
            
            
            
            
            
           </div>
         </div>
       </div>
     </div>
   </div>
 </section>
 <!-- / Cart view section -->



  <!-- footer -->  
  <? include 'footer.php'; ?>
  <!-- / footer -->
  <!-- Login Modal -->  
  <div class="modal fade" id="login-modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">                      
        <div class="modal-body">
        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4>Login or Register</h4>
          <form class="aa-login-form" action="">
            <label for="">Username or Email address<span>*</span></label>
            <input type="text" placeholder="Username or email">
            <label for="">Password<span>*</span></label>
            <input type="password" placeholder="Password">
            <button class="aa-browse-btn" type="submit">Login</button>
            <label for="rememberme" class="rememberme"><input type="checkbox" id="rememberme"> Remember me </label>
            <p class="aa-lost-password"><a href="#">Lost your password?</a></p>
            <div class="aa-register-now">
              Don't have an account?<a href="account.html">Register now!</a>
            </div>
          </form>
        </div>                        
      </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
  </div>


    
	<!-- jQuery library -->
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
	<!-- Include all compiled plugins (below), or include individual files as needed -->
	<script src="js/bootstrap.js"></script>  
	<!-- SmartMenus jQuery plugin -->
	<script type="text/javascript" src="js/jquery.smartmenus.js"></script>
	<!-- SmartMenus jQuery Bootstrap Addon -->
	<script type="text/javascript" src="js/jquery.smartmenus.bootstrap.js"></script>  
	<!-- Product view slider -->
	<script type="text/javascript" src="js/jquery.simpleGallery.js"></script>
	<script type="text/javascript" src="js/jquery.simpleLens.js"></script>
	<!-- slick slider -->
	<script type="text/javascript" src="js/slick.js"></script>
	<!-- Price picker slider -->
	<script type="text/javascript" src="js/nouislider.js"></script>
	
	<!-- Custom js -->
	<script src="js/custom.js"></script> 

  </body>
</html>