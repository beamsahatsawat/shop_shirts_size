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
    <title>KKACTION.com</title>
    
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
 
 
<script type="text/javascript">
function checkID(id)
{
	if(id.length != 13) return false;
	for(i=0, sum=0; i < 12; i++)
	sum += parseFloat(id.charAt(i))*(13-i); if((11-sum%11)%10!=parseFloat(id.charAt(12)))
	return false; return true;
}

function fncSubmit()
{
	if(document.getElementById('email').value == "")
    {
        alert('กรุณากรอกอีเมล์');
		document.getElementById('email').focus();
        return false;
    }
	if(document.getElementById('pass').value != document.getElementById('pass2').value)
    {
        alert('รหัสผ่านของท่านไม่ตรงกัน !!');
		document.getElementById('pass').focus();
        return false;
    }
	if(document.getElementById('pass').value == "")
    {
        alert('กรุณากรอกรหัสผ่าน');
		document.getElementById('pass').focus();
        return false;
    }
	if(document.getElementById('pass2').value == "")
    {
        alert('กรุณายืนยันรหัสผ่าน');
		document.getElementById('pass2').focus();
        return false;
    }
	
	if(document.getElementById('fname').value == "")
    {
        alert('กรุณากรอกชื่อ');
		document.getElementById('fname').focus();
        return false;
    }
	if(document.getElementById('lname').value == "")
    {
        alert('กรุณากรอกนามสกุล');
		document.getElementById('lname').focus();
        return false;
    }
	
	/*if(!checkID(document.getElementById('id_card').value))
	{
		alert('รหัสประชาชนไม่ถูกต้อง');
		document.getElementById('id_card').focus();
        return false;
	}
    if(document.getElementById('id_card').value == "")
    {
        alert('กรุณากรอกเลขบัตรประชาชน');
		document.getElementById('id_card').focus();
        return false;
    }*/
	if(document.getElementById('mobile').value == "")
    {
        alert('กรุณากรอกเบอร์โทรศัพท์ที่สามารถติดต่อได้');
		document.getElementById('mobile').focus();
        return false;
    }
	/*if(document.getElementById('bankid').value == "")
    {
        alert('กรุณากรอกเลขที่บัญชี');
		document.getElementById('bankid').focus();
        return false;
    }
	if(document.getElementById('bankcode').value == "")
    {
        alert('กรุณาเลือกธนาคาร');
		document.getElementById('bankcode').focus();
        return false;
    }
	if(document.getElementById('bankname').value == "")
    {
        alert('กรุณากรอกชื่อบัญชีธนาคาร');
		document.getElementById('bankname').focus();
        return false;
    }
	if(document.getElementById('address').value == "")
    {
        alert('กรุณากรอกที่อยู่');
		document.getElementById('address').focus();
        return false;
    }
	if(document.getElementById('districts').value == "0")
    {
        alert('กรุณาเลือก แขวง/ตำบล');
		document.getElementById('districts').focus();
        return false;
    }
	if(document.getElementById('amphures').value == "0")
    {
        alert('กรุณาเลือก เขต/อำเภอ');
		document.getElementById('amphures').focus();
        return false;
    }
	if(document.getElementById('provinces').value == "0")
    {
        alert('กรุณาเลือกจังหวัด');
		document.getElementById('provinces').focus();
        return false;
    }
	if(document.getElementById('lineid').value == "")
    {
        alert('กรุณากรอก ID Line หากไม่มีให้กรอก "-"');
		document.getElementById('lineid').focus();
        return false;
    }*/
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
       <br><br>
       <div align="center"><h2>สมัครสมาชิกวันนี้...รับฟรี!! KK Snail Gold Soap Plus+ (มูลค่า 450.-)</h2></div>
       <div align="center"><img src="img/free.jpg" style="width:100%;"></div>
        <div class="checkout-area">
        <?
			/*	$sql = "SELECT * FROM tb_member WHERE id = '1' ";
				$smt = mysql_query($sql) or die ("Error Query [".$sql."]");
				$row = mysql_fetch_array($smt);*/
		?>
          <form action="add_member_kk.php" method="post" enctype="multipart/form-data" onSubmit="return fncSubmit(this);">
          <? 
		  	if($_GET[id_member] != ''){
				$advisor = base64_decode($_GET[id_member]);
				$_SESSION[advisor] = $advisor;
			}
			//if($_GET[id_member] != ''){
		  ?>
          	<input type="hidden" name="advisor" value="<?=$_SESSION[advisor];?>">
          <? // }else{ ?>
         <!-- 	<input type="hidden" name="advisor" value="0">-->
          <? //} ?>
          <input type="hidden" name="applyitem" value="W">
          <input type="hidden" name="ip_member" value="<?=$_SERVER['REMOTE_ADDR'];?>">
            <div class="row">
              <div class="col-md-6">
                <div class="checkout-left">
                  <div class="panel-group" id="accordion">
                    <!-- Shipping Address -->
                    <div class="panel panel-default aa-checkout-billaddress">
                      <div class="panel-heading">
                        <h4 class="panel-title">
                          <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne">
                            <strong>กรอกข้อมูลโดยละเอียด</strong>
                          </a>
                        </h4>
                      </div>
                      <div id="collapseOne" class="panel-collapse collapse in">
                        <div class="panel-body">
                        	<div class="row">
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="email" name="email" id="email" placeholder="อีเมล์">
                              </div>                             
                            </div>                            
                          	</div>
                            <div class="row">
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="password" name="pass" id="pass" placeholder="รหัสผ่าน">
                              </div>                             
                            </div>
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="password" name="pass2" id="pass2" placeholder="ยืนยันรหัสผ่าน">
                              </div>                             
                            </div>                            
                          	</div>
                         	<div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="fname" id="fname" value="<?=$row[fname];?>" placeholder="ชื่อ">
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="lname" id="lname" value="<?=$row[lname];?>" placeholder="นามสกุล">
                              </div>
                            </div>
                          </div> 
                          <div class="row">
                            <!--<div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="id_card" id="id_card" placeholder="เลขที่บัตรประชาชน">
                              </div>                             
                            </div>-->                            
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="mobile" id="mobile" placeholder="เบอร์โทรศัพท์">
                              </div>                             
                            </div>                            
                          </div> 
                          <!--<div class="row">
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <select name="bankcode" id="bankcode">
                                	<option value="">-- กรุณาเลือกธนาคาร --</option>
                                 	<?
										$sql_bank = "SELECT * FROM bank ";
										$smt_bank = mysql_query($sql_bank);
									?>
								  <? while($row_bank = mysql_fetch_array($smt_bank)){ ?>
                                     <option value="<?=$row_bank[code_bank];?>"><?=$row_bank[name_bank];?></option>
                                  <? } ?>
                                </select>
                              </div>                             
                            </div>                            
                          </div>
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="bankname" id="bankname" placeholder="ชื่อบัญชี">
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="bankid" id="bankid" placeholder="เลขที่บัญชี">
                              </div>
                            </div>
                          </div> 
                          <div class="row">
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="address" id="address" placeholder="ที่อยู่">
                              </div>                             
                            </div>                            
                          </div> 
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="provinces">
                                <select name="provinces" id="provinces">
                                    <option value="0">- เลือกจังหวัด -</option>
                                </select>
                              </span>
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="amphures">
                                <select name="amphures" id="amphures">
                                    <option value='0'>- เลือกอำเภอ -</option>
                                </select>
                              </span>
                              </div>
                            </div>
                          </div> 
                          <div class="row">
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="districts">
                                <select name="districts" id="districts">
                                    <option value='0'>- เลือกตำบล -</option>
                                </select>
                              </span>
                              </div>                             
                            </div>
                            <div class="col-md-6">
                              <div class="aa-checkout-single-bill">
                              <span id="zipcodes">
                              	<select name="zipcodes">
                                    <option value='0'>- รหัสไปรษณีย์ -</option>
                                </select>
                              </span>
                              </div>
                            </div>
                          </div> 
                          <div class="row">
                            <div class="col-md-12">
                              <div class="aa-checkout-single-bill">
                                <input type="text" name="lineid" id="lineid" placeholder="Line ID">
                              </div>                             
                            </div>
                          </div> -->
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <div class="checkout-right">
                  <h4>รายการสินค้า</h4>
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
                      <tbody>
                        <tr>
                          <td><div align="center"><img src="img/vip.jpg" width="120"></div></td>
                          <td><div align="left">สมัครสมาชิก VIP</div></td>
                          <td>1</td>
                          <td><div align="right">250 บาท</div></td>
                        </tr>
                        <!--<tr>
                          <td><div align="center"><img src="img/vip.jpg" width="120"></div></td>
                          <td><div align="left">สบู่ KK (มูลค่า 450 บาท) </div></td>
                          <td>1</td>
                          <td><div align="right">ฟรี</div></td>
                        </tr>-->
                      </tbody>
                      <tfoot>
                         <tr>
                          <th colspan="3"><div align="right">ค่าส่ง (ลงทะเบียน)</div></th>
                          <td><div align="right">-</div></td>
                        </tr>
                        <tr>
                          <th colspan="3"><div align="right">ค่าส่ง (EMS)</div></th>
                          <td><div align="right">-</div></td>
                        </tr>
                         <tr>
                          <th colspan="3"><div align="right">รวมทั้งหมด</div></th>
                          <td><div align="right">250 บาท</div></td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>
                  <h4>การชำระเงิน</h4>
                  <div>  
                  	<label for="paypal"><input type="radio" id="paypal" name="pay" value="CC" checked> ชำระผ่านบัตรเครดิต/บัตรเดบิต </label><br>
                  	<label for="cashdelivery"><input type="radio" id="cashdelivery" value="ATM" name="pay"> โอนผ่านธนาคาร/ATM </label><br>
                    <img src="img/bank.jpg" width="300"> <img src="kkpay/images/logo_kkpay.png" width="100"> <br> <br>  
                    <input type="submit" value="ดำเนินการชำระเงิน" class="aa-browse-btn">
                    <!--<a href="kkpay/index.php" target="_blank" class="aa-browse-btn">ชำระเงิน</a>-->             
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
	<script src="js/jquery.min.js"></script>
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