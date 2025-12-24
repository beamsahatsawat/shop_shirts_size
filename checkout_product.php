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
    <script language=Javascript>
        function Inint_AJAX() {
           try { return new ActiveXObject("Msxml2.XMLHTTP");  } catch(e) {} //IE
           try { return new ActiveXObject("Microsoft.XMLHTTP"); } catch(e) {} //IE
           try { return new XMLHttpRequest();          } catch(e) {} //Native Javascript
           alert("XMLHttpRequest not supported");
           return null;
        };

        function dochange(src, val) {
             var req = Inint_AJAX();
             req.onreadystatechange = function () { 
                  if (req.readyState==4) {
                       if (req.status==200) {
                            document.getElementById(src).innerHTML=req.responseText; //รับค่ากลับมา
                       } 
                  }
             };
             req.open("GET", "localtion.php?data="+src+"&val="+val); //สร้าง connection
             req.setRequestHeader("Content-Type", "application/x-www-form-urlencoded;charset=utf-8"); // set Header
             req.send(null); //ส่งค่า
        }

        window.onLoad=dochange('provinces', -1);     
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
    <!--<a class="scrollToTop" href="#"><i class="fa fa-chevron-up"></i></a>-->
  <!-- END SCROLL TOP BUTTON -->


  <!-- Start header section -->
  <? include 'top_menu.php'; ?> 
    <!-- / header top  -->

    <!-- start header bottom  -->
    <!-- / header bottom  -->
  <!-- / header section -->
  <!-- menu -->
<? include 'bar_menu.php'; ?>  <!-- / menu -->  
 
  <!-- catg header banner section -->
  <section id="aa-catg-head-banner">
    
    <div class="aa-catg-head-banner-area">
     <div class="container">
      <div class="aa-catg-head-banner-content">
      </div>
     </div>
   </div>
  </section>
  <!-- / catg header banner section -->

 <!-- Cart view section -->
 <section id="checkout">
   <div class="container">
     <div class="row">
       <div class="col-md-12">
        <div class="checkout-area">
        <?
			if($_SESSION["status"] == ''){
		?>
				<script>
                    alert("กรุณาเข้าสู่ระบบ");
                    window.location.href = "login.php";
                </script>
        <?
            }
				$sql = "SELECT * FROM tb_member WHERE id = '".$_SESSION[id_member]."' ";
				$smt = mysql_query($sql) or die ("Error Query [".$sql."]");
				$row = mysql_fetch_array($smt);
				//echo $sql;
		?>

		  <form action="save_checkout_cart.php" name="show_cart" method="post" enctype="multipart/form-data" onSubmit="return fncSubmit(this);">
          <input type="hidden" name="id_member" value="<?=$_SESSION[id_member];?>">
            <div class="row">
              <div class="col-md-12">
                <div class="checkout-left">
                  <div class="panel-group" id="accordion">

                    <!-- Shipping Address -->
                    <div class="panel panel-default aa-checkout-billaddress">
                      <div class="panel-heading">
                        <h4 class="panel-title">
                          <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                            <strong>ที่อยู่ในการจัดส่ง</strong>
                          </a>
                        </h4>
                      </div>
                      <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body">

                         	<div class="row">
                            	<div class="col-md-12">
                                <?
									
									
									$sql_count = "SELECT count(id_member) as count_user FROM member_add where id_member = '".$_SESSION["id_member"]."' ";
									$smt_count = mysql_query($sql_count) or die ("Error Query [".$sql_count."]");
									$row_count = mysql_fetch_array($smt_count);
								?>
                                <? if($row_count[count_user] < 3){ ?>
                                <a href="form_member_add.php?id_member=<?=$_SESSION["id_member"];?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> เพิ่มที่อยู่ในการจัดส่ง</a><br><br>
                                <? } ?>
                                	<table width="100%" class="table table-bordered">
                                      <tr>
                                        <th style="text-align:center;">เลือก</th>
                                        <th style="text-align:center;">ที่อยู่</th>
                                        <th style="text-align:center;">แก้ไข</th>
                                      </tr>
                                      
                                      <?
											$sql_mem = "SELECT * FROM member_add 
												inner join provinces on provinces.PROVINCE_ID = member_add.provinces
												inner join districts on districts.DISTRICT_CODE = member_add.districts
												inner join amphures on amphures.AMPHUR_ID = member_add.amphures
												WHERE member_add.id_member = '".$_SESSION[id_member]."' ";
											$smt_mem = mysql_query($sql_mem) or die ("Error Query [".$sql_mem."]");
											//echo $sql_mem;
											while($row_mem = mysql_fetch_array($smt_mem)){
									  ?>
                                      		<tr>
                                                <td style="text-align:center;"><input name="id_add" type="radio" value="<?=$row_mem[id];?>" <? if($_GET[id_mem] == $row_mem[id]){ echo 'checked'; } ?> required></td>
                                                <td>
                                                    <?=$row_mem[address];?><br>
                                                    <?
														if($row_mem[PROVINCE_ID] == 1){
															$text_d = "แขวง";
															$text_a = "เขต";
														}else{
															$text_d = "ตำบล";
															$text_a = "อำเภอ";
														}
													?>
                                                    <? echo $text_d.$row_mem[DISTRICT_NAME].'<br>'.$text_a.$row_mem[AMPHUR_NAME].' '.$row_mem[PROVINCE_NAME].' '.$row_mem['zipcode']; ?>
                                                </td>
                                                <td style="text-align:center;"><a href="edit_member_add.php?id_mem=<?=$row_mem[id];?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i> แก้ไข</a></td>
                                           </tr>
                                     <?
											}
									 ?>
                                    </table>

                                    <br>
                                </div>
                            </div>
                        </div>
                      </div>
                   </div>

                       
                  </div>
                </div>
              </div>
              <div class="col-md-12">
                <div class="checkout-right">
                  <h4>รายการสินค้าที่สั่งซื้อ</h4>
                  <div class="aa-order-summary-area">
                    <table class="table table-responsive">
                      <thead>
                        <tr>
                          <th width="20%">รูป</th>
                          <th width="20%">สินค้า</th>
                          <th width="10%">ไซค์</th>
                          <th width="10%">สี</th>
                          <th width="10%">จำนวน</th>
                          <th width="15%">ราคา</th>
                        </tr>
                      </thead>
                      <?

						  $Total = 0;
						  $SumTotal = 0;
						  $_SESSION["numProduct"]=0;
						  for($i=0;$i<=(int)$_SESSION["intLine"];$i++)
						  {
							  
							  if($_SESSION["strProductID"][$i] != "")
							  {
								$_SESSION["numProduct"] = $_SESSION["numProduct"]+1;
								$strSQL = "SELECT * FROM product_detail_pc WHERE id = '".$_SESSION["strProductID"][$i]."' ";
								$objQuery = mysql_query($strSQL)  or die(mysql_error());
								$objResult = mysql_fetch_array($objQuery);
								
								$Total = $_SESSION["strQty"][$i]*$objResult["price"];
								$SumTotal = $SumTotal + $Total;
					?>
                      
                      <tbody>
                        <tr>
                          <td><div align="center"><img src="admin/<?=$objResult[pic];?>" width="80"></div></td>
                          <td><div align="left"><?=$objResult[name_product];?></div></td>
                          <td style="text-align:center;"><?=$_SESSION["list_size"][$i];?></td>
                          <td style="text-align:center;"><?=$_SESSION["list_color"][$i];?></td>
                          <td><?=$_SESSION["strQty"][$i];?></td>
                          <td><div align="right"><?=number_format($Total);?><input type="hidden" name="price<?=$i;?>" value="<?=$Total;?>"></div></td>
                        </tr>
                        <? 
							  }
						  }
					  ?>
                      </tbody>
                      <tfoot>
                         <tr>
                          <th colspan="5"><div align="right">รวมทั้งหมด</div></th>
                          <td><div align="right"><b>
							  
							  <input type="hidden" value="<?=$SumTotal;?>" style="text-align:right; border:none;" id="net" readonly>
						  <?=number_format($SumTotal);?></b></div></td>
							  
                        </tr>
						<tr>
                          <th colspan="5"><div align="right">คูปองส่วนลด
                          <select name="score" id="score" onChange="send(this.value);" style="width:100px;" required>
                            	<option value="">-เลือก-</option>
                                <option value="0">ไม่ใช้</option>
                                <?
									$sql_co = "SELECT * FROM  code_discount WHERE code_start >= '".date('Y-m-d')."' or code_end >= '".date('Y-m-d')."' ORDER by code_start ASC ";
									$st_co = mysql_query($sql_co);
									while($row_co = mysql_fetch_array($st_co)){ 
								?>
                                <option value="<?=$row_co[code_price];?>"><?=$row_co[code_price];?>฿</option>
                                <?
									}
								?>
                            </select>
                          </div></th>
                          <td>
							  
							  
                          <div align="right"><b>
                          
						  <input name="discount" id="discount" value="0.00" style="text-align:right; border:none; width:100px;" readonly>	
                          </b></div>
                          </td>
                         </tr>
                         <tr>
                          <th colspan="5"><div align="right">ยอดสุทธิ</div></th>
                          <td><div align="right"><b>
                          <input type="hidden" value="<?=$SumTotal;?>" style="text-align:right; border:none;" id="SumTotal" readonly>
                          <input type="text" value="<?=number_format($SumTotal);?>" style="text-align:right; border:none; width:100px;" id="total_net" readonly>
						  </b></div>
                          </td>
                         </tr>
                      </tfoot>
						
						<script type="text/javascript">
								function send(send_value)
								{
								  if(document.show_cart.score.value != 0){
									  document.show_cart.discount.value = document.show_cart.score.value;
									  document.show_cart.total_net.value = document.show_cart.SumTotal.value-document.show_cart.score.value;
								  }
								}
						  </script> 
                    </table>
                  </div>
                    <input type="submit" value="ยืนยันการสั่งซื้อ" class="aa-browse-btn">
                    <a href="show_cart.php" class="aa-browse-btn">ย้อนกลับ</a>            
                  </div>
                </div>
              </div>
            </div>
          </form>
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