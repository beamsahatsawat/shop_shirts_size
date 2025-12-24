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
    <script language="javascript">
	function show_table(id) {
	if(id == 1) { // ถ้าเลือก radio button 1 ให้โชว์ table 1 และ ซ่อน table 2 
		document.getElementById("table_1").style.display = "";
		document.getElementById("table_2").style.display = "none";
	} else if(id == 2) { // ถ้าเลือก radio button 2 ให้โชว์ table 2 และ ซ่อน table 1 
		document.getElementById("table_1").style.display = "none";
		document.getElementById("table_2").style.display = "";
	}else{
		document.getElementById("table_3").style.display = "none";
	}
	}
	</script>
    
    <script language="javascript">
	function fncSubmit()
	{
		if(document.show_cart.type_send1.checked == false && document.show_cart.type_send2.checked == false )
		{
			alert('กรุณาเลือกช่องทางการรับสินค้า');
			return false;	
		} 

		var txtForJs2=document.show_cart.mobile.value;
		  if(txtForJs2.length < 9){
			  alert("กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง");
			  document.show_cart.mobile.focus();
			  return false;
		  } 
		document.show_cart.submit();
	}
	</script>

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
             req.open("GET", "localtionbuy.php?data="+src+"&val="+val); //สร้าง connection
             req.setRequestHeader("Content-Type", "application/x-www-form-urlencoded;charset=utf-8"); // set Header
             req.send(null); //ส่งค่า
        }

        window.onLoad=dochange('provinces', -1);     
    </script>
    
    <script language="JavaScript">
		function chkNumber(ele)
		{
			var vchar = String.fromCharCode(event.keyCode);
			if ((vchar<'0' || vchar>'9')){
				 alert("กรอกเฉพาะตัวเลขเท่านั้น !!");
				 document.show_cart.mobile.focus();
				 return false;
			}else{
				ele.onKeyPress=vchar;
			}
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
          <form action="save_checkout_cart.php" name="show_cart" method="post" enctype="multipart/form-data" onSubmit="JavaScript:return fncSubmit();">
            <div class="row">
              <div class="col-md-6">
                <div class="checkout-left">
                  <div class="panel-group" id="accordion">
                   
                   <div class="panel panel-default aa-checkout-billaddress"> 
                      <div class="panel-heading">
                        <h4 class="panel-title">
                          <a data-toggle="collapse" data-parent="#accordion" href="#collapseTwo">
                            <strong>กรอกที่อยู่ในการจัดส่ง</strong>
                          </a>
                        </h4>
                      </div>
                      <div id="collapseTwo" class="panel-collapse collapse in">
                        <div class="panel-body">

                         	<div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="fname" value="<?=$row[fname];?>" placeholder="ชื่อ" required >
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="lname" value="<?=$row[lname];?>" placeholder="นามสกุล" required >
                              </div>
                            </div>
                          </div> 

                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="address" id="address" placeholder="ที่อยู่" required>
                              </div>                             
                            </div>                            
                          
                          
                           <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="road" id="road" placeholder="ถนน" required>
                              </div>                             
                            </div>                            
                           </div>
                           
                          
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="provinces">
                                <select name="provinces" id="provinces" required>
                                    <option value="">- เลือกจังหวัด -</option>
                                </select>
                              </span>
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="amphures">
                                <select name="amphures" id="amphures" required>
                                    <option value=''>- เลือกอำเภอ -</option>
                                </select>
                              </span>
                              </div>
                            </div>
                          </div> 
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="districts">
                                <select name="districts" id="districts" required>
                                    <option value=''>- เลือกตำบล -</option>
                                </select>
                              </span>
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="zipcodes">
                              	<select name="zipcodes" required>
                                    <option value=''>- รหัสไปรษณีย์ -</option>
                                </select>
                              </span>
                              </div>
                            </div>
                          </div> 
                          
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input name="mobile" type="text" id="mobile" placeholder="เบอร์โทรศัพท์" OnKeyPress="return chkNumber(this)" maxlength="10" required >
                              </div>                             
                            </div> 
                            
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input name="email" type="email" id="email" placeholder="Email" required >
                              </div>                             
                            </div>
                          </div> 
							กรุณาเลือกช่องทางการรับสินค้า <br><br>
                        <div class="row">
                            <div class="col-sm-6">    
                            <input type="radio" name="type_send" id="type_send1" value="1" onclick="show_table(this.value);" required /> จัดส่งสินค้า <br>
                            <font color="#FF0000">หมายเหตุ: การจัดส่งหากสินค้าที่ส่งไม่ถึง 1,000฿ + ค่าจัดส่ง 50฿ หากสินค้าที่สั่งเกิน 1,000฿ จัดส่งฟรี</font>
                            </div>
                          	<div class="col-md-6">
                            <input type="radio" name="type_send" id="type_send2" value="2" onclick="show_table(this.value);" required  /> มารับสินค้าด้วยตนเอง <br>
                            <font color="#FF0000">หมายเหตุ: มารับด้วยตนเองต้องชำระเงินจำนวน 50% ของราคาสินค้า</font>
                           </div>
                           
                           	
                        </div>
                        
                        </div>
                      </div>
                      
                      <div class ="form-group">
                      
                      	<label for="text" class="col-sm-6" ><font color = "red">  *กรุณากรอกข้อมูลให้ครบทุกช่อง </font><br><br> </label> <br>
                        </div>
                   </div>
                  </div>
                  
                </div>
              </div>

              <div class="col-md-6">
                <div class="checkout-right">
                  <h4>รายการสินค้าที่สั่งซื้อ</h4>
                  <div class="aa-order-summary-area">
                    <table class="table table-responsive">
                      <thead>
                        <tr>
                          <th width="12%">ลำดับ</th>
                          <th width="30%">รูป</th>
                          <th width="30%">สินค้า</th>
                          <th width="13%">จำนวน</th>
                          <th width="15%">ราคา</th>
                        </tr>
                      </thead>
                     
                      <?
						  $intRows = 0 ;
						  $Total = 0;
						  $SumTotal = 0;
						  $sumram=0;
						  $sumdisk=0;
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
									$sumram = $_SESSION["price_ram".$i];
									$sumdisk = $_SESSION["price_disk".$i];
									$SumTotal = $SumTotal + ($Total+$sumram+$sumdisk);
					?>
                     <?
					
						$intRows ++;
	
                    ?>
                      
                      <tbody>
                        <tr>
                          <td align="center" width="1"> <? echo $intRows; ?> </td>
                          <td><div align="center"><img src="admin/<?=$objResult[pic];?>" width="120"></div></td>
                          <input type="hidden" name="ram<?=$i;?>" value="<?=$_SESSION["ram"][$i];?>">
                          <input type="hidden" name="disk<?=$i;?>" value="<?=$_SESSION["disk"][$i];?>">
                          <td>
                          		<div align="left">
								<?=$objResult[name_product];?><br>
                                <?
									if($sumram != 0){
										if($_SESSION["ram"][$i] == 1){
											echo '+ Ram 4G<br>';
										}else if($_SESSION["ram"][$i] == 2){
											echo '+ Ram 8G<br>';
										}else if($_SESSION["ram"][$i] == 3){
											echo '+ Ram 16G<br>';
										}else if($_SESSION["ram"][$i] == 4){
											echo '+ Ram 32G<br>';
										}
									}
								?>
                                <?	
									if($sumdisk != 0){
										if($_SESSION["disk"][$i] == 1){
											echo '+ Harddisk 500GB<br>';
										}else if($_SESSION["disk"][$i] == 2){
											echo '+ Harddisk 1TB<br>';
										}else if($_SESSION["disk"][$i] == 3){
											echo '+ Harddisk 2TB<br>';
										}else if($_SESSION["disk"][$i] == 4){
											echo '+ Harddisk 3TB<br>';
										}
									}
										
								?>
                                </div>
                          </td>
                          <td><?=$_SESSION["strQty"][$i];?></td>
                          <td><div align="right"><?=number_format($Total+$sumram+$sumdisk);?><input type="hidden" name="price<?=$i;?>" value="<?=$Total+$sumram+$sumdisk;?>"></div></td>
                        </tr>
                        <? 
							  }
						  }
					  ?>
                      </tbody>
                      <tfoot>
                      	<tr>
                              <td colspan="4"><div align="right">รวมท้งหมด</div></td>
                              <td><div align="right"><b><?=number_format($SumTotal);?> บาท</b></div></td>
                          </tr>
                      	<table width="100%" cellpadding="0" cellspacing="0" id="table_1" style="display:none">
                        <? if($SumTotal < 1000){ ?>
                        <tr>
                          <th colspan="3"><div align="right">ค่าจัดส่ง</div></th>
                          <td><div align="right"><b><?=number_format(50);?> บาท<b></b></div></td>
                        </tr>
                        <tr>
                              <th colspan="3"><div align="right"><font color="#FF0000">ยอดชำระ</font></div></th>
                              <td><div align="right"><b><font color="#FF0000"><?=number_format($SumTotal+50);?> บาท</font></b></div></td>
                        </tr>
                        <? }else{ ?>
                        <tr>
                              <th colspan="3"><div align="right"><font color="#FF0000">ยอดชำระ</font></div></th>
                              <td><div align="right"><b><font color="#FF0000"><?=number_format($SumTotal);?> บาท</font></b></div></td>
                        </tr>
                        <? } ?>
                        </table>
                        <table width="100%" cellpadding="0" cellspacing="0" id="table_2" style="display:none">
                          <tr>
                              <th colspan="3"><div align="right"><font color="#FF0000">ยอดชำระ 50% (ขอยอดรวมทั้งหมด)</font></div></th>
                              <td><div align="right"><b><font color="#FF0000"><?=number_format($SumTotal/2);?> บาท</font></b></div></td>
                          </tr>
                          
                        </table>
                      </tfoot>
                    </table>
                    <br> <br>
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