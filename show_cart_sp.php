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
    
    <script language="javascript">
	function fncSubmit()
	{
		var txtForJs2=document.show_cart.mobile.value;
		  if(txtForJs2.length < 9){
			  alert("กรุณากรอกเบอร์โทรศัพท์ให้ถูกต้อง");
			  document.show_cart.mobile.focus();
			  return false;
		  } 
		document.show_cart.submit();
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
          <form action="save_checkout_cart_sp.php" name="show_cart" method="post" enctype="multipart/form-data" onSubmit="JavaScript:return fncSubmit();">
          <input type="hidden" name="id_member" value="<?=$_SESSION[id_member];?>">
            <div class="row">
              <div class="col-md-6">
                <div class="checkout-left">
                  <div class="panel-group" id="accordion">

                    <!-- Shipping Address -->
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
                                <input type="text" name="fname" value="" placeholder="ชื่อ" required >
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="lname" value="" placeholder="นามสกุล" required >
                              </div>
                            </div>
                          </div> 

                          <div class="row">
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="address" id="address" placeholder="ที่อยู่" required >
                              </div>                             
                            </div>                            
                          </div> 
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="provinces">
                                <select name="provinces" id="provinces" required >
                                    <option value="">- เลือกจังหวัด -</option>
                                </select>
                              </span>
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="amphures">
                                <select name="amphures" id="amphures" required >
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
                                <select name="districts" id="districts" required >
                                    <option value=''>- เลือกตำบล -</option>
                                </select>
                              </span>
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="zipcodes">
                              	<select name="zipcodes" required >
                                    <option value=''>- รหัสไปรษณีย์ -</option>
                                </select>
                              </span>
                              </div>
                            </div>
                            
                          </div> 
                          
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input name="mobile" type="text" id="mobile" placeholder="เบอร์โทรศัพท์"  OnKeyPress="return chkNumber(this)" maxlength="10" required >
                              </div>                             
                            </div> 
                            
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input name="email" type="email" id="email" placeholder="Email" required >
                              </div>                             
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
                          <th width="36%">รูป</th>
                          <th width="36%">สินค้า</th>
                          <th width="13%">จำนวน</th>
                          <th width="15%">ราคา</th>
                        </tr>
                      </thead>
                      <?

						$intSumTotal = 0;
						$intRows = 0;
						$strSQL = "SELECT * FROM tb_orders  WHERE SID = '".session_id()."' ";
						$objQuery = mysql_query($strSQL) or die ("Error Query [".$strSQL."]");
						while($objResult = mysql_fetch_array($objQuery))
						{
							$intRows ++;
							//*** Product ***//
							$strSQL = "SELECT * FROM product_detail  WHERE id = '".$objResult["id_product"]."' ";
							$objQueryPro = mysql_query($strSQL) or die ("Error Query [".$strSQL."]");
							$objResultPro = mysql_fetch_array($objQueryPro);
							$intTotal = $objResultPro["price"];
							$intSumTotal = $intSumTotal + $intTotal;
                     ?> 
                      <tbody>
                        <tr>
                          <td><div align="center"><img src="admin/<?=$objResultPro[pic];?>" width="120"></div></td>
                          <td><div align="left"><?=$objResultPro[name_product];?></div></td>
                          <td>1</td>
                          <td style="text-align:right;"><?=number_format($intTotal,2);?><input type="hidden" name="price<?=$intRows;?>" value="<?=$intTotal;?>"></td>
                        </tr>
                        <? 
						  }
					  ?>
                      </tbody>
                      <tfoot>
                         <tr>
                          <th colspan="3"><div align="right">รวมท้งหมด</div></th>
                          <td style="text-align:right;"><b><?=number_format($intSumTotal,2);?></b></td>
                        </tr>
                      </tfoot>
                    </table>
                    <br> <br>
                    <input type="submit" value="ยืนยันการสั่งซื้อ" class="aa-browse-btn">
                    <a href="product.php?menu=1" class="aa-browse-btn">ย้อนกลับ</a>            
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