<?php include("includes/header.php"); ?>







<style>



.ppDate {

  height: 38px;

  font-size: 12px;

  padding-left: 6px;border-radius: 50px;

    outline: none;

    padding: 0px 15px;

}

.ppDate::-webkit-inner-spin-button,

.ppDate::-webkit-calendar-picker-indicator {

    display: none;

    -webkit-appearance: none;

}

.ppDate:focus::-webkit-calendar-picker-indicator, .ppDate:hover::-webkit-calendar-picker-indicator {

  display: block;

  -webkit-appearance: menulist;

}

.ppDate::-webkit-clear-button {

  display: none;

  -webkit-appearance: none;

}

.constrained {

   width:100%;

}



.add_new_track_section {padding:5px 0px;}







.tabs-left {







  border-bottom: none;







}















.tabs-left>li {







  float: none;







 margin:0px;







 width:100%;







  







}







.nav>li>a:focus, .nav>li>a:hover {background:transparent;}







.nav-tabs>li>a {color:#fff;}







.tabs-left>li.active>a,







.tabs-left>li.active>a:hover,







.tabs-left>li.active>a:focus {







  border-bottom-color: #ddd;







  border-right-color: transparent;







  background:#d82732;







  border:none;







  border-radius:0px;







  margin:0px;







  color:#fff;







}







.nav-tabs>li>a:hover {







    /* margin-right: 2px; */







    line-height: 1.42857143;







    color:#fff;







    border: 1px solid transparent;







    /* border-radius: 4px 4px 0 0; */







}







.tabs-left>li.active>a::after{content: "";







    position: absolute;







    top: 10px;







    right: -10px;







    border-top: 10px solid transparent;







  border-bottom: 10px solid transparent;







  







  border-left: 10px solid #d82732;







    display: block;







    width: 0;}























@media screen and (max-width: 767px) {







.sideways {







    border-bottom: 1px solid #ccc;







}







}















</style>



<!--BANNER SECTION START-->







<div class="banner_inner_page" style="background-image: url(<?php echo $base_url_views;?>images/sos-checkout-bg.jpg); background-size: cover; height: 300px;">















  <div class="container-fluid">







    <div class="banner_inner_img">







  <div class="inner_banner_title"><h2>Payments</h2></div>







  <div class="inner_pg_breadcrumbs">







    <ul class="wvc-breadcrumb-list">







      <li itemprop="itemListElement" itemscope="" itemtype=""><a itemprop="item" href="<?php echo $base_url; ?>" class="internal-link"><span itemprop="name">Main Home</span></a><meta itemprop="position" content="1"></li>







      <span class="wvc-breadcrumb-delimiter"> <i class="fa fa-angle-right"></i> </span>







      <li itemprop="itemListElement" itemscope="" itemtype=""><a itemprop="item" href="<?php echo $base_url; ?>home" class="internal-link"><span itemprop="name">My Account</span></a><meta itemprop="position" content="2"></li>







      <!--<span class="wvc-breadcrumb-delimiter"> <i class="fa fa-angle-right"></i> </span>







      <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"><a itemprop="item" href="https://preview.wolfthemes.live/decibel/product-category/music/" class="internal-link"><span itemprop="name">Music</span></a><meta itemprop="position" content="3"></li>-->







      <li><span class="wvc-breadcrumb-delimiter"> <i class="fa fa-angle-right"></i> </span></li>







      <li itemprop="itemListElement" itemscope="" itemtype="">







        <span itemprop="name" class="pdt-list-cor">Payments</span><meta itemprop="position" content="4">







      </li>







    </ul>







  </div>







</div>







</div>















</div>







<!--BANNER SECTION CLOSE-->















<div class="main_bg_section my_account_main_section">







        <div class="container-fluid">





<?php include("includes/left-sidebar.php"); ?>

<!-- <div class="left_sidebar_account">







    <div class="col-md-12">







      <div class="my_aac_list">







        <ul>







          <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class="">Home</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







          <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class="">Tracks</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







        <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class="">Orders</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







          <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class="">Payments</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







          







             <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class=""> Profile & PayOuts</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







          







             <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class=""> Withdrawal</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







        







          <li>







            <div class="col-md-1 vl-line active hidden-sm hidden-xs"></div>







            <div class="col-md-11">







<div class="acc-box"><a href="#"><span class=""> Logout</span><span class="fa fa-angle-right"></span></a><div class="acc-line"></div></div>







</div>







          </li>







        </ul>







      </div>







    </div>







  </div> -->





<div class="right_section_account">



<div class="cart-details">



<div class="filter_section track_pt20">



<article class="module filters">

<div id="music-search-form-sticky-wrapper" class="sticky-wrapper" style=""><form class="styled sticky" id="music-search-form" data-spacing="0" method="post" action="/music-search-proxy">

<div class="">

<div class="row">



<div class="col-lg-4">

<fieldset>

<div class="choices" data-type="select-one" role="combobox" tabindex="0" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" dir="ltr">

      <div class="choices__inner"><select id="cars">

  <option value="volvo">Approved</option>

  <option value="saab">Show All</option>

  <option value="opel">Approved</option>

  <option value="audi">Processing</option>

  <option value="audi">Cancelled</option>

</select></div></div>

</fieldset>

</div>



<div class="col-lg-4">

<fieldset>

<div class="form-group">

            

            <div class="input-group mb-4 constrained">

            

            <input type="date" class="form-control ppDate" id="from-date" aria-describedby="date-design-prepend">

            </div>

          </div>

</fieldset>

</div>



<div class="col-lg-4">

<fieldset>

<div class="input-group mb-4 constrained">

            

            <input type="date" class="form-control ppDate" id="from-date" aria-describedby="date-design-prepend">

            </div>



</fieldset>

</div>

</div>

</div>

<input type="hidden" name="_token" value="Iv41h7aqNWfKesAclaaoI4SubdBb7vuKGnBi9wQL"></form></div>

</article>

</div>



 

<div class="artist_track_table_section">

      <!--<hr class="wishlist-mob-top">-->



      



            <?php /*?><div class="filter_section track_pt20">







<article class="module filters">



<div id="music-search-form-sticky-wrapper" class="sticky-wrapper" style=""><form class="styled sticky" id="music-search-form" data-spacing="0" method="post" action="/music-search-proxy">



<div class="">



<div class="row">



<div class="col-lg-4">



<fieldset>



<input class="submit-on-enter" type="text" placeholder="Search " name="q" value="">



<i class="fa fa-search icon"></i>



</fieldset>



</div>



<div class="col-lg-4">



<fieldset>



<div class="choices" data-type="select-one" role="combobox" tabindex="0" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" dir="ltr">



      <div class="choices__inner"><select id="cars">



  <option value="volvo">Filter by Category</option>



  <option value="saab">lorem ipsum</option>



  <option value="opel">lorem ipsum</option>



  <option value="audi">lorem ipsum</option>



  <option value="audi">lorem ipsum</option>



</select></div></div>



</fieldset>



</div>



<!--<div class="col-lg-3">



<fieldset>



<div class="choices" data-type="select-one" role="combobox" tabindex="0" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" dir="ltr">



      <div class="choices__inner"><select id="cars">



  <option value="volvo">Search Moods</option>



  <option value="saab">Angry</option>



  <option value="opel">Dark</option>



  <option value="audi">Dreamy</option>



</select></div></div>



</fieldset>



</div>-->



<div class="col-lg-4">



<!--<fieldset class="clearfix">



<div class="radio sos-opt-radio" style="width: 50%">



<input type="checkbox" name="version[]" value="regular" id="radio1" onchange="$('#music-search-form').submit();">



<label for="radio1"><span>Regular</span></label>



</div>



<div class="radio sos-opt-radio" style="width: 50%">



<input type="checkbox" name="version[]" value="instrumental" id="radio2" onchange="$('#music-search-form').submit();">



<label for="radio2"><span>Instrumental</span></label>



</div>



</fieldset>-->



<fieldset>



<div class="choices" data-type="select-one" role="combobox" tabindex="0" aria-autocomplete="list" aria-haspopup="true" aria-expanded="false" dir="ltr">



      <div class="choices__inner"><select id="cars">



  <option value="volvo">Show Entries</option>



  <option value="saab">25</option>



  <option value="opel">50</option>



  <option value="audi">75</option>



  <option value="audi">100</option>



</select></div></div>



</fieldset>



</div>



</div>



</div>



<input type="hidden" name="_token" value="Iv41h7aqNWfKesAclaaoI4SubdBb7vuKGnBi9wQL"></form></div>



</article>



</div><?php */?>



            



           <div class="col-md-12 order">



                <!--<div class="col-md-12 order-detail-btn">



                  <div class="col-md-2 pro-img order-pro-img"><p>Images</p></div>



                        <div class="col-md-2 my_ordr_pdt_info"><p>Name</p></div> 



                        <div class="col-md-2 order-pro-details"><p>Status</p></div>



                        <div class="col-md-2"><p>Price</p></div>



                        <div class="col-md-2 order-pro-details"><p>Date</p></div>



                        <div class="col-md-2"><p>Actions</p></div>



                </div>-->



                 



                 <!--<div class="col-sm-12 order-items">



                      <div class="col-md-2 pro-img order-pro-img"><img src="<?php echo $base_url_views;?>images/pdt10.jpg"></div>



                        <div class="col-md-2 my_ordr_pdt_info"><p>Lorem ipsum</p></div> 



                        <div class="col-md-2 order-pro-details"><p>Published</p></div>



                        <div class="col-md-2"><p>£15.00</p></div>



                        <div class="col-md-2 order-pro-details"><p><span>Price : </span>20-01-2021</p></div>



                        <div class="col-md-2">



                        <ul class="artist_track_actions">



                        <li><i class="fa fa-eye" aria-hidden="true"></i></li>



                        <li><i class="fa fa-edit" aria-hidden="true"></i></li>



                        <li><i class="fa fa-times" aria-hidden="true"></i></li>



                        </ul>



                        </div>



                  </div>-->

                  

                   <table class="rwd-table">

    <tbody>

      <tr>

       <!--  <th>Invoice ID</th>

        <th>Order IDs</th>

        <th>Commission IDs</th> -->
        <th>Date of Payment</th>
        <th>Month</th>
        <th>Year</th>
        <th>Amount</th>

        <th> Type of Payment</th>

        <th>Mode of Payment</th>

       <!--  <th>Additional Info</th>

        <th>Note</th> -->

      <!--   <th>Date</th> -->

      </tr>
      <?php foreach ($all_payment as $key => $all_payments) {
       ?>
      <tr>

        <td data-th="Supplier Code">

         <?php echo $all_payments->dop; ?>

        </td>

        <td data-th="Supplier Name">

         <?php echo $all_payments->month; ?>

        </td>

        <td data-th="Invoice Number">

          <?php echo $all_payments->year; ?>

        </td>

        <td data-th="Invoice Date">

          £<?php echo $all_payments->amount; ?>	

        </td>

        <td data-th="Due Date">

         <?php echo $all_payments->top; ?>

        </td>

        <td data-th="Net Amount">

       <?php echo $all_payments->mop; ?>

        </td>

       <!--  <td data-th="Invoice Date">

          -	

        </td>

        <td data-th="Due Date">

          -

        </td>

        <td data-th="Net Amount">

         20-01-2021

        </td> -->

      </tr>

      
<?php } ?>
      

      

    </tbody>

  </table>



                  



                 <!-- <div class="col-xs-12 placed-date">



                  <div class="col-sm-6 col-xs-12">



                      <p>Order On : Sun, Jul 29th 18</p>



                    </div>



                    



                    <div class="col-sm-6 col-xs-12 order-total">



                      <p>Order Total : <span style="font-size:20px"><i class="fa fa-rupee"></i> 919.00</span></p>



                    </div>



                  </div>-->



            </div>

</div>

            









</div>



</div>

 







</div>



</div>







</div>















<!--checkout section close-->











<?php include("includes/footer.php"); ?>



</div>