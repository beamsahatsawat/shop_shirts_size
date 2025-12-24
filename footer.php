<footer id="aa-footer">
    <!-- footer bottom -->
    <!-- footer-bottom -->
    <div class="aa-footer-bottom" style="margin-bottom:0;">
      <div class="container">
        <div class="row">
        <div class="col-md-12">
          <div class="aa-footer-bottom-area">
            <p>
            © 2018 <a href="index.php">ร้านเสื้อผ้าออนไลน์</a> 
            <? if($_SESSION["id_member"] == ''){ ?>
            <div align="right"><a href="admin/login.php"><font color="#FFFFFF">Admin Login</font></a></div>
            <? }else{ ?>
            <div align="right"><a href="admin/profile.php"><font color="#FFFFFF">ระบบการจัดการ</font></a></div>
            <? } ?>
            </p>
            
          </div>
        </div>
      </div>
      </div>
    </div>
  </footer>
