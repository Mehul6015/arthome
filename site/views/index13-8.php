<?php include("includes/header.php"); ?>


<div class="offcanvas-overlay"></div>



<!-- Slider main container Start -->

<div class="home1-slider swiper-container section  bg-white">

    <div class="swiper-wrapper">

        <?php foreach ($banner as $key => $banners) {
     ?>

        <div class="home1-slide-item swiper-slide" data-swiper-autoplay="5000">
            
<img src="<?php echo $front_base_url; ?>upload/banner/<?php echo $banners->image; ?>" style="width:100%;">
           <!-- <div class="home1-slide3-content">

              

                <h3 class="sub-title">

                    <img class="left-icon " src="<?php echo $base_url_views; ?>/images/slider/home1/slide-2-2.png"
                        alt="Slide Icon">

                    <?php echo $banners->title1; ?>

                    <img class="right-icon " src="<?php echo $base_url_views; ?>/images/slider/home1/slide-2-3.png"
                        alt="Slide Icon">

                </h3>

                <div class="link"><a href="<?php echo $banners->url; ?>">shop now</a></div>

            </div>-->

        </div>
        <?php } ?>
        <!-- <div class="home1-slide-item swiper-slide" data-swiper-autoplay="5000" data-bg-image="<?php echo $base_url_views; ?>/images/slider/banner-1.jpg">

                <div class="home1-slide3-content">

                   
                    <h3 class="sub-title">

                        <img class="left-icon " src="<?php echo $base_url_views; ?>/images/slider/home1/slide-2-2.png" alt="Slide Icon">

                        Get your glow on with vitamin C

                        <img class="right-icon " src="<?php echo $base_url_views; ?>/images/slider/home1/slide-2-3.png" alt="Slide Icon">

                    </h3>

                    <div class="link"><a href="product-listing.html">shop now</a></div>

                </div>

              </div> -->

    </div>

    <div class="home1-slider-prev swiper-button-prev"><i class="ti-angle-left"></i></div>

    <div class="home1-slider-next swiper-button-next"><i class="ti-angle-right"></i></div>

</div>

<!-- Slider main container End -->




















<!-- Sale Banner Section Start -->

<div class="section section-padding" data-bg-image="<?php echo $base_url_views; ?>/images/bg/home-2.jpg">

    <div class="container">
  <!-- Section Title Start -->
            <div class="section-title text-center" style="    margin-bottom: 30px;">
               
               <div class="col-md-12">

            <p class="brand-title">SHOP BY CATEGORY</p>

        </div>
            </div>
            <!-- Section Title End -->
        <div class="row learts-mb-n30">


            <?php $i=1;
              
                            foreach ($category_home_data as $key => $categorys) {
                ?>

            <div class="col-lg-5 col-md-6 col-12 learts-mb-30 <?php if($i%2==0){?>ml-auto<?php }?>">
                <?php if($i%2==0){?><div class="section-padding pb-0 d-none d-lg-block"></div><?php }?>

                <div class="category-banner2">

                    <a href="<?php echo $base_url; ?>category/<?php echo $categorys->page_url; ?>" class="inner">

                        <div class="image">
                            <?php if($categorys->home_image) { ?>
                            <img src="<?php echo $front_base_url; ?>upload/category_home/large/<?php echo $categorys->home_image; ?>"
                                alt="<?php echo $categorys->name; ?>">
                            <?php } else { ?>
                            <img src="<?php echo $base_url_views; ?>/images/category-noimage.jpg"
                                alt="<?php echo $categorys->name; ?>">
                            <?php } ?>
                        </div>

                        <div class="content">

                            <h3 class="title"><?php echo $categorys->name; ?></h3>

                        </div>

                    </a>

                   

                </div>

            </div>

            <?php $i++;} ?>

           



       


         






        </div>

    </div>

</div>

<!-- Sale Banner Section End -->





<!--<div class="section section-fluid learts-pt-30 bg-white">
        <div class="container">
            <div class="row learts-mb-n30">

                <div class="col-md-4 learts-mb-30">
                 <div class="sale-banner11">
                        <div class="inner">
                            <img src="<?php echo $base_url_views;?>images/new-arr.jpg" alt="">
                            <div class="content" style="text-align: left;
    padding-left: 47px;">
                                <h3 class="title fnt-white">NEW ARRIVAL</h3>
                               <div class="link"><a href="<?php echo $base_url; ?>shop" class="btn btn-black btn-hover-primary">shop now</a></div>
                            </div>
                        </div>
                    </div>
                </div>
				
				
				
				  <div class="col-md-8 learts-mb-30">
                    <div class="learts-blockquote abts">
                        <div class="inner">
                            <h2 class="title">ABOUT US</h2>
                            <div class="desc">
                                <p>Classic steels is one of the leading brands in India and largest manufacturers of stainless steel utensils in Mumbai.For almost 3 decades, it has been an integrated stainless steel utensil manufacturer with a network of about 500 distributors and over 5000 retail shops spread across India.</p>
                            </div>
                            <a href="<?php echo $base_url; ?>about-us" class="link">READ MORE</a>
                        </div>
                    </div>
                </div>
				
				
				
				
			
				<div class="col-md-4 learts-mb-30">
				  <div class="sale-banner11">
                        <div class="inner">
                            <img src="<?php echo $base_url_views;?>images/spring-sale.jpg" alt="">
                            <div class="content" style="    text-align: left;
    padding-left: 47px;">
                                <h3 class="title fnt-white">Custom 
Prints</h3>
								
                          <div class="link"><a href="<?php echo $base_url; ?>shop" class="btn btn-black btn-hover-primary">shop now</a></div> 
                            </div>
                        </div>
                    </div>
				</div>
				
				
				
				  <div class="col-md-4 learts-mb-30">
                    <div class="youtube-sec1">
                       <iframe width="100%" height="482px" src="https://www.youtube.com/embed/sKQuIzGjmiM" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                </div>
				
				
                <div class="col-md-4 learts-mb-30">
                    <div class="sale-banner11">
                        <div class="inner">
                            <img src="<?php echo $base_url_views;?>images/spring-sale.jpg" alt="">
                            <div class="content">
                                <h3 class="title fnt-white">Spring sale</h3>
								<p style="font-size: 41px;
    color: #fff;
    font-weight: 500;">UP TO 10% ALL</p>
                            
                            </div>
                        </div>
                    </div>
                </div>
				
				
				
		
      

            </div>
        </div>
    </div>-->



<!-- Shop By Brands Section Start -->

<div class="section section-fluid section-padding bg-white border-top-dashed border-bottom-dashed">

    <div class="container">



       <!-- Section Title Start -->
            <div class="section-title text-center" style="    margin-bottom: 30px;">
               
               <div class="col-md-12">

            <p class="brand-title">Latest Collections</p>

        </div>
            </div>
            <!-- Section Title End -->



        <div class="brand-carousel width-carousel">

            <?php foreach ($product as $key => $products) {
                    $product_image = $this->home_model->get_productimage($products->id);
                    $product_price = $this->home_model->product_minprice($products->id);
                    
                    ?>

            <div class="col prod-b">

                <div class="brand-item">

                    <a href="<?php echo $base_url; ?>product/<?php echo $products->page_url; ?>">
                        <?php if($product_image->image) { ?>
                        <img src="<?php echo $front_base_url; ?>/upload/products/large/<?php echo $product_image->image; ?>"
                            alt="<?php echo $products->name; ?>">
                        <?php } else { ?>
                        <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg"
                            alt="<?php echo $products->name; ?>">
                        <?php } ?></a>

                </div>
                <?php $category_data =  $this->home_model->get_cate_name($products->category_id); ?>
                <p class="brand-it-name">
                    <?php if($category_data) { foreach ($category_data as $key => $category_name) { ?>
                    <a
                        href="<?php echo $base_url; ?>category/<?php echo $category_name->page_url; ?>"><?php echo $category_name->name; if(count($category_data) > 1) { echo "," ;} ?></a>
                    <?php 
                          } } ?>
                </p>

                <p class="brand-it-text"><?php echo $products->name; ?></p>

                <p class="price"><i class="fa fa-inr" aria-hidden="true"></i>

                    <?php echo $product_price; ?></p>

            </div>

            <?php } ?>



            <!-- <div class="col prod-b">

                    <div class="brand-item">

                        <a href="#"><img src="<?php echo $base_url_views; ?>/images/product/product2.png" alt="Brands Image"></a>

                    </div>

          <p class="brand-it-name"><a href="#">Earth Rhythm</a></p>

            <p class="brand-it-text">Energising Water Gel Cleanser with Earth Marine Water 100GM</p>

            <p class="price"><i class="fa fa-inr" aria-hidden="true"></i>

 560.00</p>

</div> -->





            <!-- <div class="col prod-b">

  <div class="brand-item">

    <a href="#"><img src="<?php echo $base_url_views; ?>/images/product/product3.png" alt="Brands Image"></a>

  </div>

  <p class="brand-it-name"><a href="#">The Body Shop</a></p>

  <p class="brand-it-text">Vitamin C Glow Revealing Liquid Peel 145 ml</p>

  <p class="price"><i class="fa fa-inr" aria-hidden="true"></i>

  1596.00</p>

</div> -->







            <!-- <div class="col prod-b">

  <div class="brand-item">

    <a href="#"><img src="<?php echo $base_url_views; ?>/images/product/product4.png" alt="Brands Image"></a>

  </div>

  <p class="brand-it-name"><a href="#">Earth Rhythm</a></p>

  <p class="brand-it-text">Clear Skin - Vitamin C, Bio-Retinol, Salicylic Acid & Hyaluronic Acid 30ML</p>

  <p class="price"><i class="fa fa-inr" aria-hidden="true"></i>

  1274.00</p>

</div> -->









            <!-- <div class="col prod-b">

  <div class="brand-item">

    <a href="#"><img src="<?php echo $base_url_views; ?>/images/product/product2.png" alt="Brands Image"></a>

  </div>

  <p class="brand-it-name"><a href="#">Earth Rhythm</a></p>

  <p class="brand-it-text">Energising Water Gel Cleanser with Earth Marine Water 100GM</p>

  <p class="price"><i class="fa fa-inr" aria-hidden="true"></i>

  560.00</p>

</div> -->







            <!-- <div class="col prod-b">

  <div class="brand-item">

    <a href="#"><img src="<?php echo $base_url_views; ?>/images/product/product3.png" alt="Brands Image"></a>

  </div>

  <p class="brand-it-name"><a href="#">The Body Shop</a></p>

  <p class="brand-it-text">Vitamin C Glow Revealing Liquid Peel 145 ml</p>

  <p class="price"><i class="fa fa-inr" aria-hidden="true"></i>

  1596.00</p>

</div> -->







        </div>



    </div>

</div>

<!-- Shop By Brands Section End -->













<!-- Instagram Section Start -->

<div class="section section-padding border-top">

    <div class="container-fluid">

        <div class="off-up-sec">

            <div class="col-md-6 offer-up">

                <a href="<?php echo $system->title; ?>"><img
                        src="<?php echo $front_base_url; ?>upload/system/<?php echo $system->image;?>"
                        class="img-responsive"></a>

            </div>

            <div class="col-md-6 offer-up">

                <a href="<?php echo $system->purchase_point; ?>"><img
                        src="<?php echo $front_base_url; ?>upload/system/<?php echo $system->image1; ?>"
                        class="img-responsive"></a>

            </div>



        </div>





    </div>

</div>

<!-- Instagram Section End -->











<!-- Shop By Brands Section Start -->

<!--<div class="section section-fluid section-padding bg-white border-top-dashed border-bottom-dashed">

    <div class="container">



       

        <div class="col-md-12">

            <p class="brand-title">Top Brands</p>

        </div>

      



        <div class="brand-carousel width-carousel">


            <?php foreach ($brand as $key => $brands) {
       ?>
            <div class="col">

                <div class="brand-item">

                    <a href="<?php echo $base_url; ?>brand/<?php echo $brands->page_url; ?>">
                        <?php if($brands->image) { ?>
                        <img src="<?php echo $front_base_url; ?>upload/brand/<?php echo $brands->image; ?>"
                            alt="Brands Image">
                        <?php } else { ?>
                        <img src="<?php echo $base_url_views; ?>images/brand-noimage.jpg" alt="Brands Image">
                        <?php } ?>
                    </a>

                </div>

                <p class="brand-it-name"><a href="#"><?php echo $brands->name ?></a></p>

            </div>


            <?php } ?>
           



        </div>



    </div>

</div>-->

<!-- Shop By Brands Section End -->











<!-- super deals Section End -->



<!--<div class="super-deals-sec">

    <div class="container">

        <div class="col-md-12">

            <p>SUPER DEALS</p>

        </div>
        <?php foreach ($super_deal as $key => $super_deals) {
  ?>
        <div class="col-md-4 offer-up">

            <a href="<?php echo $super_deals->url; ?>"><img
                    src="<?php echo $front_base_url; ?>upload/image/media/<?php echo $super_deals->image; ?>"
                    class="img-responsive"></a>

        </div>
        <?php } ?>
      

    </div>

</div>-->







<!-- super deals Section End -->




<div class="instagram-feed-section">

    <div class="container-fluid">

        <div class="col-md-12">

            <h3># Art Home Decor</h3>

            <p>Shop our instagram feed@# Art Home Decor</p>

            <img src="<?php echo $base_url_views;?>images/insta.jpg" class="img-responsive">

        </div>

    </div>

</div>




<div class="section section-padding bg-white">
        <div class="container">

            <div class="row learts-mb-n30">

                <div class="col-xl-3 col-lg-4 col-12 mr-auto learts-mb-30">
                    <h1 class="fw-400">The difference when you Shop Art Home Decor</h1>
                </div>
                <div class="col-lg-8 col-12 learts-mb-30">
                    <div class="row learts-mb-n30">

                        <div class="col-md-6 col-12 learts-mb-30">
                            <p class="text-heading fw-600 learts-mb-10">Free Shipping</p>
                            <p>Once receiving your order, we will turn your products around in 3-5 business days.</p>
                        </div>

                        <div class="col-md-6 col-12 learts-mb-30">
                            <p class="text-heading fw-600 learts-mb-10">Free Returns</p>
                            <p>We accept returns for freshly purchased products within 7 days from the payment.</p>
                        </div>

                        <div class="col-md-6 col-12 learts-mb-30">
                            <p class="text-heading fw-600 learts-mb-10">Superb Quality</p>
                            <p>We make commitments that the quality of our products will and always will be superb.</p>
                        </div>

                        <div class="col-md-6 col-12 learts-mb-30">
                            <p class="text-heading fw-600 learts-mb-10">Free Wrapping</p>
                            <p>Upon request, items bought as gifts from our store can receive free wrapping service.</p>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

    <div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=7575800434"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>







<!--<div class="subscribebar">

    <div class="container">

        <div class="row">

            <div class="col-md-12">



              

                <p>Join our mailling list to get exclusive offers, early access to product launches and more!</p>

                <form id="subscribe_form" class="mc-form widget-subscibe"
                    action="<?php echo $base_url; ?>home/newslatteremail" method="post">

                    <input id="mc-email" autocomplete="off" type="email" placeholder="Enter your e-mail address"
                        name="email_subscribe">
                    <div id="errorrsubscribe" class="alert-message valierror form-group"
                        style="display:none;font-family: 'Lato', sans-serif !important;"><i
                            class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                    <button id="mc-submit" type="button" onClick="subscribe();" class="btn btn-dark">subscibe</button>

                </form>

            </div>

        </div>

    </div>

</div>-->


<?php include("includes/footer.php"); ?>

<script type="text/javascript">
function subscribe() {

    var email = jQuery("#mc-email").val();

    if (email == '') {


        jQuery('#errorrsubscribe').html("Please enter Email Id");

        jQuery('#errorrsubscribe').show().delay(0).fadeIn('show');

        jQuery('#errorrsubscribe').show().delay(2000).fadeOut('show');

        return false;

    }

    var em = jQuery('#mc-email').val();


    var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

    if (!filter.test(em)) {

        jQuery('#errorrsubscribe').html("Enter Valid Email Address.");

        jQuery('#errorrsubscribe').show().delay(0).fadeIn('show');

        jQuery('#errorrsubscribe').show().delay(2000).fadeOut('show');

        return false;

    }


    $('#subscribe_form').submit();

}
</script>