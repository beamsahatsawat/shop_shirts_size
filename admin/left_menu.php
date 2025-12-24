<? 
session_start();
include '../connectDb.php';

?>
<? if($_SESSION["emp_position"] == '0' || $_SESSION["emp_position"] == '1'){ ?>
<ul class="nav nav-list">
  <li>
      <a href="main.php">
          <i class="menu-icon glyphicon glyphicon-signal"></i>
          <span class="menu-text"> สรุปยอดทั้งหมด</span>
      </a>

      <b class="arrow"></b>
  </li>
  <li>
      <a href="profile_emp.php">
          <i class="menu-icon glyphicon glyphicon-user"></i>
          <span class="menu-text"> ข้อมูลส่วนตัว </span>
      </a>

      <b class="arrow"></b>
  </li>
  <li>
      <a href="list_member.php">
          <i class="menu-icon fa fa-star"></i>
          <span class="menu-text"> ข้อมูลสมาชิก </span>
      </a>

      <b class="arrow"></b>
  </li>
  <? if($_SESSION["emp_position"] == '0'){ ?>
  <li class="">
      <a href="#" class="dropdown-toggle">
          <i class="menu-icon fa fa-users"></i>
          <span class="menu-text"> ข้อมูลผู้ใช้งาน </span>

          <b class="arrow fa fa-angle-down"></b>
      </a>

      <b class="arrow"></b>

      <ul class="submenu">
      	  <li class="">
              <a href="form_employee.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  เพิ่มข้อมูลผู้ใช้งาน
              </a>

              <b class="arrow"></b>
          </li>
          <li class="">
              <a href="list_employee.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  ข้อมูลผู้ใช้งาน
              </a>

              <b class="arrow"></b>
          </li>
      </ul>
   </li> 
	
   <li class="">
      <a href="#" class="dropdown-toggle">
          <i class="menu-icon fa fa-barcode"></i>
          <span class="menu-text"> ข้อมูลโค้ดส่วนลด </span>

          <b class="arrow fa fa-angle-down"></b>
      </a>

      <b class="arrow"></b>

      <ul class="submenu">
      	  <li class="">
              <a href="form_code.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  เพิ่มข้อมูลโค้ดส่วนลด
              </a>

              <b class="arrow"></b>
          </li>
          <li class="">
              <a href="list_code.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  ข้อมูลโค้ดส่วนลด
              </a>

              <b class="arrow"></b>
          </li>
      </ul>
   </li> 

   <!-- /////////////////////////////////////////////////////////////// -->
	<?
			$sql_type = "SELECT * FROM  product_list group by pro_id, list_size, list_color ";
			$st_type = mysql_query($sql_type);
			while($rowtype = mysql_fetch_array($st_type)){
				if($rowtype[list_amount] < 100){ 
					$bg++; 
				}else{
					$bg=$bg;
				}
			}
			if($bg>0){
				$txt = '<i class="ace-icon fa fa-exclamation-triangle red bigger-130"></i>';
			}
		  ?>
   <li class="">
      <a href="#" class="dropdown-toggle">
          <i class="menu-icon fa fa-cubes"></i>
          <span class="menu-text"> ข้อมูลสินค้า <?=$txt;?></span>

          <b class="arrow fa fa-angle-down"></b>
      </a>

      <b class="arrow"></b>
	
      <ul class="submenu">
		  
		  <li class="">
              <a href="list_product_min.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  สินค้าคงเหลือ <span class="badge badge-danger"><?=$bg;?></span>
              </a>

              <b class="arrow"></b>
          </li>
      	  <li class="">
              <a href="list_product_pc.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  รายการสินค้า
              </a>

              <b class="arrow"></b>
          </li> 
          <li class="">
              <a href="list_type_product_pc.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  ประเภทสินค้า
              </a>

              <b class="arrow"></b>
          </li>   
          <li class="">
              <a href="list_band_product.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  ยี่ห้อสินค้า
              </a>

              <b class="arrow"></b>
          </li>
      </ul>
   </li>
   <? } ?>
   <li class="">
      <a href="#" class="dropdown-toggle">
          <i class="menu-icon fa fa-btc"></i>
          <span class="menu-text"> ข้อมูลการชำระเงิน </span>

          <b class="arrow fa fa-angle-down"></b>
      </a>

      <b class="arrow"></b>

      <ul class="submenu">
          <li class="">
              <a href="order_admin.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  ข้อมูลสั่งซื้อสินค้า
              </a>

              <b class="arrow"></b>
          </li>
          
          <li class="">
              <a href="list_invoice.php">
                  <i class="menu-icon fa fa-caret-right"></i>
                  พิมพ์ใบเสร็จ
              </a>

              <b class="arrow"></b>
          </li>
      </ul>
   </li>
   
   <!-- /////////////////////////////////////////////////////////////// -->
   <li>
      <a href="list_send.php">
          <i class="menu-icon fa fa-truck"></i>
          <span class="menu-text"> ข้อมูลจัดส่งสินค้า </span>
      </a>

      <b class="arrow"></b>
  </li>
	
	<li>
      <a href="report_payment.php">
          <i class="menu-icon fa fa-bar-chart-o"></i>
          <span class="menu-text"> รายงานยอดขายสินค้า </span>
      </a>

      <b class="arrow"></b>
  </li>
   

	<li class="">
      <a href="logout.php">
          <i class="menu-icon fa fa-sign-out"></i>
          <span class="menu-text"> ออกจากระบบ </span>
      </a>

      <b class="arrow"></b>
  </li>
</ul><!-- /.nav-list -->
<? }else{ ?>
<ul class="nav nav-list">
  <li class="active">
      <a href="../index.php">
          <i class="menu-icon fa fa-tachometer"></i>
          <span class="menu-text"> หน้าแรก </span>
      </a>

      <b class="arrow"></b>
  </li>
  <li class="">
      <a href="profile_member.php">
          <i class="menu-icon glyphicon glyphicon-user"></i>
          <span class="menu-text"> ข้อมูลส่วนตัว </span>
      </a>

      <b class="arrow"></b>
  </li>

   <li>
      <a href="order.php">
          <i class="menu-icon glyphicon glyphicon-shopping-cart"></i>
          <span class="menu-text"> ข้อมูลสั่งซื้อสินค้า </span>
      </a>

      <b class="arrow"></b>
  </li>
   
   <li>
      <a href="list_send.php">
          <i class="menu-icon fa fa-truck"></i>
          <span class="menu-text"> ข้อมูลจัดส่งสินค้า </span>
      </a>

      <b class="arrow"></b>
  </li>
   
   <li class="">
      <a href="../logout.php">
          <i class="menu-icon fa fa-sign-out"></i>
          <span class="menu-text"> ออกจากระบบ </span>
      </a>

      <b class="arrow"></b>
  </li>
</ul><!-- /.nav-list -->
<? } ?>
