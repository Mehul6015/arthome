<div class="left_sidebar_account">
    <div class="col-md-12">
      <div class="my_aac_list">
        <ul>
          <li>

            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>
            <div class="col-md-11">

<div class="acc-box"><a href="<?php echo $base_url ?>home"><span class="">Home</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>
</div>
<div class="col-md-11">

<?php if($this->session->userdata('userid')!="") { ?>

<div class="acc-box"><a href="<?php echo $base_url ?>profile"><span class=""> Profile & PayOuts</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>

<?php } ?>

</div>
          </li>
          <li>
            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>
            <?php if($this->session->userdata('user_role')==1) { ?>
            <div class="col-md-11">
<div class="acc-box"><a href="<?php echo $base_url ?>artist-tracks"><span class="">Tracks</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>
<?php } ?>


          </li>



        <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            <div class="col-md-11">



<div class="acc-box"><a href="<?php echo $base_url ?>orders"><span class=""> My Orders</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>



          </li>

          <li>
            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>
            <?php if($this->session->userdata('user_role')==1) { ?>
            <div class="col-md-11">
<div class="acc-box"><a href="<?php echo $base_url ?>order-received"><span class="">Order Received</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>
<?php } ?>


          </li>



        <li>

          <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            <div class="col-md-11">



<div class="acc-box"><a href="<?php echo $base_url ?>wishlist"><span class="">Wishlist</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>



          </li>

<?php if($this->session->userdata('user_role')==1) { ?>

          <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            <div class="col-md-11">



<div class="acc-box"><a href="<?php echo $base_url ?>payment"><span class="">Payments</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>



          </li>



          



             <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            



          </li>



          



             <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            <div class="col-md-11">



<div class="acc-box"><a href="<?php echo $base_url ?>withdrawl"><span class=""> Withdrawal</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>



          </li>

<?php } ?>

        <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            <div class="col-md-11">



<div class="acc-box"><a href="<?php echo $base_url ?>changepassword"><span class=""> Change Password</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>



</div>



          </li>



          <li>



            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>



            <div class="col-md-11">

<?php if($this->session->userdata('userid')!="") { ?>

<div class="acc-box"><a href="<?php echo $base_url ?>logout"><span class=""> Logout</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>

<?php } ?>

</div>



          </li>



        </ul>



      </div>



    </div>



  </div>