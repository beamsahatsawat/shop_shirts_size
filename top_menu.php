   <!-- start header bottom  -->
   <header id="aa-header">
    <!-- start header top  -->
    <div class="aa-header-top">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="aa-header-top-area">
              <!-- start header top left -->
              <div class="aa-header-top-left">
              </div>
              <!-- / header top left -->
              <div class="aa-header-top-right">
              	<div class="aa-language">
                  <div class="dropdown">
                  <?
				  	if($_SESSION["email"] == ''){
				  ?>
                  	<ul class="aa-head-top-nav-right">
                    	<li><a href="register.php"> <span class="fa fa-user"></span> สมัครสมาชิก</a></li>
                    	<li><a href="login.php"> <span class="fa fa-sign-out"></span> เข้าสู่ระบบ</a></li>
                    <ul>
                  <? }else{ ?>
                  	<a class="btn dropdown-toggle" href="admin/profile_member.php" type="button" id="dropdownMenu1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                      <font color="#CCCCCC"><span class="fa fa-user"></span> <?=$_SESSION["fname"];?> <span class="fa fa-angle-double-down"></span></font></a>
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenu1">
                      <li><a href="admin/profile_member.php"><span class="fa fa-cog"></span> จัดการข้อมูลส่วนตัว</a></a></li>
                      <li><a href="admin/order.php?member=<?=base64_encode($_SESSION["id_member"]);?>"><span class="fa fa-dropbox"></span> การสั่งซื้อสินค้าของฉัน</a></li>
                      <li><a href="logout.php"><span class="fa fa-power-off"></span> ออกจากระบบ</a></a></li>
                    </ul>
                   <? } ?>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="aa-header-bottom">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="aa-header-bottom-area">
              <!-- logo  -->
              <div class="aa-logo">
                <!-- Text based logo -->
                <a href="index.php">
                  <img src="img/logow.jpg" height="100"> ร้านเสื้อผ้าออนไลน์
                </a>
                <!-- img based logo -->
                <!-- <a href="index.html"><img src="img/logo.jpg" alt="logo img"></a> -->
              </div>
              <!-- / logo  -->
               <!-- cart box -->
               <br />
              <div class="aa-cartbox">
                <a class="aa-cart-link" href="show_cart.php">
                  <span class="fa fa-shopping-basket"></span>
                  <span class="aa-cart-title">สินค้าที่เลือก</span>
                  <? if($_SESSION["numProduct"] != 0 || $_SESSION["numProduct"] != ''){ ?>
                  <span class="aa-cart-notify"><?=$_SESSION["numProduct"];?></span>
                  <? } ?>
                </a>

              </div>
              <!-- / cart box -->
              <!-- search box -->
             <!-- <div class="aa-search-box">
                <form action="">
                  <input type="text" name="" id="" placeholder="Search">
                  <button type="submit"><span class="fa fa-search"></span></button>
                </form>
              </div>-->
              <!-- / search box -->             
            </div>
          </div>
        </div>
      </div>
    </div>
  