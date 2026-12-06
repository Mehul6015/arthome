<?php

$front_base_url = $this->config->item('front_base_url');

$base_url 		= $this->config->item('base_url');

$index_url 		= $this->config->item('index_url');

$findex_url 		= $this->config->item('findex_url');

$base_url_views = $this->config->item('base_url_views');

$http_host = $this->config->item('http_host');

?>

<!DOCTYPE html>

<html class="no-js" lang="en">



<head>

    <meta charset="utf-8">

    <meta http-equiv="x-ua-compatible" content="ie=edge">

    <title>Art Home Decor</title>

    <meta name="robots" content="noindex, follow" />

    <meta name="description" content="">

    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Favicon -->

    <link rel="shortcut icon" type="image/x-icon" href="<?php echo $base_url_views; ?>/images/fav-logo.png">



    <!-- CSS

  ============================================ -->



    <!-- Vendor CSS (Bootstrap & Icon Font) -->

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/vendor/bootstrap.min.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/vendor/font-awesome-pro.min.css">



    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/vendor/themify-icons.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/vendor/customFonts.css">



    <!-- Plugins CSS (All Plugins Files) -->

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/select2.min.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/perfect-scrollbar.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/swiper.min.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/nice-select.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/ion.rangeSlider.min.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/photoswipe.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/photoswipe-default-skin.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/magnific-popup.css">

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/plugins/slick.css">



    <!-- Main Style CSS -->

    <link rel="stylesheet" href="<?php echo $base_url_views; ?>/css/style.css">



    <!-- Use the minified version files listed below for better performance and remove the files listed above -->

    <!-- <link rel="stylesheet" href="assets/css/vendor/vendor.min.css">

    <link rel="stylesheet" href="assets/css/plugins/plugins.min.css">

    <link rel="stylesheet" href="assets/css/style.min.css"> -->

    <style type="text/css">

    .successmain {
        background-color: green;
        border-color: #ee2e34;
    }

    .valierror {
        background-color: #ee2e34;
        border-color: #ee2e34;
        color: #fff;
    }

    .topalert {
        z-index: 9999;
        text-align: center;
        padding: 10px;
        font-size: 18px;
        color: #fff;
        position: fixed;
        top: 0px;
    }

    .alert-message {
        background-size: 40px 40px;
        background-image: linear-gradient(135deg, rgba(255, 255, 255, .05) 25%, transparent 25%,

                transparent 50%, rgba(255, 255, 255, .05) 50%, rgba(255, 255, 255, .05) 75%,

                transparent 75%, transparent);
        /*  box-shadow: inset 0 -1px 0 rgba(255,255,255,.4);*/

        width: 100%;
        border: 0px solid;
        color: #fff;
        padding: 10px;
        /*position: fixed;*/
        /* _position: absolute;     text-shadow: 0 1px 0 rgba(0,0,0,.5);*/

        animation: animate-bg 5s linear infinite;
        display: block;
    }

    .valierror123 {
        background-color: #008000;
        border-color: #008000;
        color: #fff;
    }

    .line-through {
        text-decoration: line-through;
    }
    .offcanvas-menu > ul > li .sub-menu{position: absolute;}
    .gst {
        font-weight: 100;
        font-size:15px;
        margin-left:5px;
    }
    </style>

</head>
<div><span id="errorcontact" class="error alert-message valierror topalert"
        style="display:none; margin-bottom: 5px;"></span></div>
<span id="success_profile1" class="topalert alert-message valierror123 form-control"
    style="display:none;margin-bottom: 5px;"></span>

<body>

     <div class="topbar-section section section-fluid">
     <div class="container">

            <div class="row justify-content-between align-items-center">

                <div class="col-md-auto col-12">

                    <p class="text-white text-center text-md-left my-2 txt-color">Free Shipping on all orders over
                        Rs.1000!</p>

                </div>

                <div class="col-auto d-none d-md-block">

                    <div class="topbar-menu">

                        <ul>

                            <!--  <li><a href="#" class="text-white"><i class="fa fa-map-marker-alt"></i>Store Location</a></li> -->

                            <li><a href="<?php echo $base_url; ?>order-tracking" class="text-white txt-color"><i class="fa fa-truck"></i>Order Status</a></li>

                        </ul>

                    </div>

                </div>

            </div>

        </div>
    </div>







    <!-- Header Section Start -->

    <div class="header-section section section-fluid bg-white d-none d-xl-block">

        <div class="container">

            <div class="row align-items-center">



                <!-- Header Logo Start -->

                <div class="col-auto">

                    <div class="header-logo">

                        <a href="<?php echo $base_url; ?>"><img
                                src="<?php echo $base_url_views; ?>/images/logo/logo-1.png" alt="Learts Logo"></a>

                    </div>

                </div>

                <!-- Header Logo End -->



                <!-- Search Start -->

                <div class="col-auto mr-auto">

                    <nav class="site-main-menu site-main-menu-left menu-height-100 justify-content-center">

                        <ul>

                            <li><a href="<?php echo $base_url; ?>"><span class="menu-text">Home</span></a>


                                <?php $category = $this->footer->allcategory(); 
                                $brand = $this->footer->allbrand(); ?>
                            </li>

                            <li class="has-children"><a href="<?php echo $base_url; ?>shop"><span class="menu-text">Shop</span></a>

                           <ul class="sub-menu">
                                    <?php foreach ($category as $key => $categorys) {
                                      ?>
                                    <li><a href="<?php echo $base_url; ?>category/<?php echo $categorys->page_url; ?>"><span
                                                class="menu-text"><?php echo $categorys->name; ?></span></a></li>
                                    <?php } ?>
                             

                                </ul>

                            </li>

                            <!--<li class="has-children"><a href="#"><span class="menu-text">Brands</span></a>
                                <ul class="sub-menu">
                                    <?php foreach ($brand as $key => $brands) {
      ?>
                                    <li><a href="<?php echo $base_url; ?>brand/<?php echo $brands->page_url; ?>"><span
                                                class="menu-text"><?php echo $brands->name; ?></span></a></li>
                                    <?php } ?>
                                 
                                </ul>

                            </li>-->
							
							<li><a href="<?php echo $base_url; ?>about-us"><span class="menu-text">About Us</span></a>



                            </li>

                            <li><a href="<?php echo $base_url; ?>best-selling"><span class="menu-text">Bestselling</span></a>



                            </li>

                          

                            <li><a href="<?php echo $base_url; ?>contact"><span class="menu-text">Contact Us</span></a>



                            </li>

                        </ul>

                    </nav>

                </div>

                <!-- Search End -->



                <!-- Search Start -->

                <div class="col-auto d-none d-xl-block">

                    <div class="header2-search">

                        <form id="product-search-form" class="styled sticky" action="<?php echo $base_url; ?>shop" method="get" data-spacing="0">

                            <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search...">

                            <button class="btn" type="submit"><i class="far fa-search"></i></button>

                        </form>

                    </div>

                </div>

                <!-- Search End -->



                <!-- Header Tools Start -->

                <div class="col-auto">

                    <div class="header-tools justify-content-end">

                        <div class="header-login">
                            <?php if($this->session->userdata('userid')) { ?>
                            <a href="<?php echo $base_url; ?>my-account"><i class="fal fa-user"></i></a>
                            <?php } else { ?>
                            <a href="<?php echo $base_url; ?>login"><i class="fal fa-user"></i></a>
                            <?php } ?>

                        </div>
                        <?php $wishlist = $this->footer->user_wishlist($this->session->userdata('userid')); 
                        if(is_array($wishlist))
                            {
                               $wishlist = array_filter($wishlist);
                               $wishlist_count = count($wishlist);
                            }
                            else
                            {
                               $wishlist_count = 0;
                            } ?>
                        <div class="header-wishlist">
                            <a href="#offcanvas-wishlist" class="offcanvas-toggle"><span
                                    class="wishlist-count"><?php echo $wishlist_count; ?></span><i
                                    class="fal fa-heart"></i></a>

                        </div>


                        <div class="header-cart">

                            <a href="#offcanvas-cart" class="offcanvas-toggle"><span
                                    class="cart-count"><?php echo $this->cart->total_items(); ?></span><i
                                    class="fal fa-shopping-cart"></i></a>

                        </div>

                    </div>

                </div>

                <!-- Header Tools End -->



            </div>

        </div>



    </div>

    <!-- Header Section End -->





    <!-- Header Section Start -->

    <div class="sticky-header section bg-white section-fluid d-none d-xl-block">

        <div class="container">

            <div class="row align-items-center">



                <!-- Header Logo Start -->

                <div class="col-xl-auto col">

                    <div class="header-logo">

                        <a href="<?php echo $base_url; ?>"><img
                                src="<?php echo $base_url_views; ?>/images/logo/logo-1.png" alt="Learts Logo"></a>

                    </div>

                </div>

                <!-- Header Logo End -->



                <!-- Search Start -->

                <div class="col-auto mr-auto d-none d-xl-block">

                    <nav class="site-main-menu site-main-menu-left justify-content-center">

                        <ul>

                            <li><a href="<?php echo $base_url; ?>"><span class="menu-text">Home</span></a>



                            </li>

                            <li class="has-children"><a href="<?php echo $base_url; ?>shop"><span class="menu-text">Shop</span></a>
                               <ul class="sub-menu">
                                    <?php foreach ($category as $key => $categorys) {
                                      ?>
                                    <li><a href="<?php echo $base_url; ?>category/<?php echo $categorys->page_url; ?>"><span
                                                class="menu-text"><?php echo $categorys->name; ?></span></a></li>
                                    <?php } ?>

                                </ul>

                            </li>

                           <!-- <li class="has-children"><a href="#"><span class="menu-text">Brands</span></a>

                                <ul class="sub-menu">
                                    <?php foreach ($brand as $key => $brands) {
      ?>
                                    <li><a href="<?php echo $base_url; ?>brand/<?php echo $brands->page_url; ?>"><span
                                                class="menu-text"><?php echo $brands->name; ?></span></a></li>
                                    <?php } ?>
                                </ul>

                            </li>-->
							
							<li><a href="<?php echo $base_url; ?>about-us"><span class="menu-text">About Us</span></a>



                            </li>

                            <li><a href="<?php echo $base_url; ?>best-selling"><span class="menu-text">Bestselling</span></a>



                            </li>

                         
                            <li><a href="<?php echo $base_url; ?>contact"><span class="menu-text">Contact Us</span></a>



                            </li>



                        </ul>

                    </nav>

                </div>

                <!-- Search End -->



                <!-- Search Start -->

                <div class="col-auto d-none d-xl-block">

                    <div class="header2-search">

                        <form id="product-search-form1" class="styled sticky" action="<?php echo $base_url; ?>shop" method="get" data-spacing="0">

                            <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search...">

                            <button class="btn" type="submit"><i class="far fa-search"></i></button>

                        </form>

                    </div>

                </div>

                <!-- Search End -->



                <!-- Header Tools Start -->

                <div class="col-auto">

                    <div class="header-tools justify-content-end">

                        <div class="header-login d-none d-sm-block">

                            <?php if($this->session->userdata('userid')) { ?>
                            <a href="<?php echo $base_url; ?>my-account"><i class="fal fa-user"></i></a>
                            <?php } else { ?>
                            <a href="<?php echo $base_url; ?>login"><i class="fal fa-user"></i></a>
                            <?php } ?>

                        </div>



                        <div class="header-search d-none d-sm-block d-xl-none">

                            <a href="#offcanvas-search" class="offcanvas-toggle"><i class="fal fa-search"></i></a>

                        </div>

                        <div class="header-wishlist d-none d-sm-block">

                            <a href="#offcanvas-wishlist" class="offcanvas-toggle"><span
                                    class="wishlist-count"><?php echo $wishlist_count; ?></span><i
                                    class="fal fa-heart"></i></a>

                        </div>

                        <div class="header-cart">

                            <a href="#offcanvas-cart" class="offcanvas-toggle"><span
                                    class="cart-count"><?php echo $this->cart->total_items(); ?></span><i
                                    class="fal fa-shopping-cart"></i></a>

                        </div>

                        <div class="mobile-menu-toggle d-xl-none">

                            <a href="#" class="offcanvas-toggle">

                                <svg viewBox="0 0 800 600">

                                    <path
                                        d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200"
                                        id="top"></path>

                                    <path d="M300,320 L540,320" id="middle"></path>

                                    <path
                                        d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190"
                                        id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318) ">
                                    </path>

                                </svg>

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Header Tools End -->



            </div>

        </div>



    </div>

    <!-- Header Section End -->

    <!-- Mobile Header Section Start -->

    <div class="mobile-header bg-white section d-xl-none">

        <div class="container">

            <div class="row align-items-center">



                <!-- Header Logo Start -->

                <div class="col">

                    <div class="header-logo">

                        <a href="<?php echo $base_url; ?>"><img
                                src="<?php echo $base_url_views; ?>/images/logo/logo-1.png" alt="Learts Logo"></a>

                    </div>

                </div>

                <!-- Header Logo End -->



                <!-- Header Tools Start -->

                <div class="col-auto">

                    <div class="header-tools justify-content-end">

                        <div class="header-login d-none d-sm-block">

                            <a href="#"><i class="fal fa-user"></i></a>

                        </div>

                        <div class="header-search d-none d-sm-block">

                            <a href="#offcanvas-search" class="offcanvas-toggle"><i class="fal fa-search"></i></a>

                        </div>

                        <div class="header-wishlist d-none d-sm-block">

                            <a href="#offcanvas-wishlist" class="offcanvas-toggle"><span
                                    class="wishlist-count"><?php echo $wishlist_count; ?></span><i
                                    class="fal fa-heart"></i></a>

                        </div>

                        <div class="header-cart">

                            <a href="#offcanvas-cart" class="offcanvas-toggle"><span
                                    class="cart-count"><?php echo $this->cart->total_items(); ?></span><i
                                    class="fal fa-shopping-cart"></i></a>

                        </div>

                        <div class="mobile-menu-toggle">

                            <a href="#offcanvas-mobile-menu" class="offcanvas-toggle">

                                <svg viewBox="0 0 800 600">

                                    <path
                                        d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200"
                                        id="top"></path>

                                    <path d="M300,320 L540,320" id="middle"></path>

                                    <path
                                        d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190"
                                        id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318) ">
                                    </path>

                                </svg>

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Header Tools End -->



            </div>

        </div>

    </div>

    <!-- Mobile Header Section End -->



    <!-- Mobile Header Section Start -->

    <div class="mobile-header sticky-header bg-white section d-xl-none">

        <div class="container">

            <div class="row align-items-center">



                <!-- Header Logo Start -->

                <div class="col">

                    <div class="header-logo">

                        <a href="<?php echo $base_url; ?>"><img
                                src="<?php echo $base_url_views; ?>/images/logo/logo-1.png" alt="Learts Logo"></a>

                    </div>

                </div>

                <!-- Header Logo End -->



                <!-- Header Tools Start -->

                <div class="col-auto">

                    <div class="header-tools justify-content-end">

                        <div class="header-login d-none d-sm-block">

                            <a href="login.html"><i class="fal fa-user"></i></a>

                        </div>

                        <div class="header-search d-none d-sm-block">

                            <a href="#offcanvas-search" class="offcanvas-toggle"><i class="fal fa-search"></i></a>

                        </div>

                        <div class="header-wishlist d-none d-sm-block">

                            <a href="#offcanvas-wishlist" class="offcanvas-toggle"><span
                                    class="wishlist-count"><?php echo $wishlist_count; ?></span><i
                                    class="fal fa-heart"></i></a>

                        </div>

                        <div class="header-cart">

                            <a href="#offcanvas-cart" class="offcanvas-toggle"><span
                                    class="cart-count"><?php echo $this->cart->total_items(); ?></span><i
                                    class="fal fa-shopping-cart"></i></a>

                        </div>

                        <div class="mobile-menu-toggle">

                            <a href="#offcanvas-mobile-menu" class="offcanvas-toggle">

                                <svg viewBox="0 0 800 600">

                                    <path
                                        d="M300,220 C300,220 520,220 540,220 C740,220 640,540 520,420 C440,340 300,200 300,200"
                                        id="top"></path>

                                    <path d="M300,320 L540,320" id="middle"></path>

                                    <path
                                        d="M300,210 C300,210 520,210 540,210 C740,210 640,530 520,410 C440,330 300,190 300,190"
                                        id="bottom" transform="translate(480, 320) scale(1, -1) translate(-480, -318) ">
                                    </path>

                                </svg>

                            </a>

                        </div>

                    </div>

                </div>

                <!-- Header Tools End -->



            </div>

        </div>

    </div>

    <!-- Mobile Header Section End -->

    <!-- OffCanvas Search Start -->

    <div id="offcanvas-search" class="offcanvas offcanvas-search">

        <div class="inner">

            <div class="offcanvas-search-form">

                <button class="offcanvas-close">�</button>

                <form action="#">

                    <div class="row mb-n3">

                        <div class="col-lg-8 col-12 mb-3"><input type="text" placeholder="Search Products..."></div>

                        <div class="col-lg-4 col-12 mb-3">

                            <select class="search-select select2-basic">

                                <option value="0">All Categories</option>

                                <option value="kids-babies">Kids &amp; Babies</option>

                                <option value="home-decor">Home Decor</option>

                                <option value="gift-ideas">Gift ideas</option>

                                <option value="kitchen">Kitchen</option>

                                <option value="toys">Toys</option>

                                <option value="kniting-sewing">Kniting &amp; Sewing</option>

                                <option value="pots">Pots</option>

                            </select>

                        </div>

                    </div>

                </form>

            </div>

            <p class="search-description text-body-light mt-2"> <span># Type at least 1 character to search</span>
                <span># Hit enter to search or ESC to close</span>
            </p>



        </div>

    </div>

    <!-- OffCanvas Search End -->



    <!-- OffCanvas Wishlist Start -->

    <div id="offcanvas-wishlist" class="offcanvas offcanvas-wishlist">
        <div id="header_wishlist_box">
        <div class="inner">

            <div class="head">

                <span class="title">Wishlist</span>

                <button class="offcanvas-close">�</button>

            </div>

            <div class="body customScroll">

                <ul class="minicart-product-list">
                    <?php foreach ($wishlist as $key => $wishlists) {
                        $wishlist_product = $this->footer->wishlist_product_list($wishlists->pid);
                        $product_image_wishlist = $this->home_model->get_productimage($wishlist_product->id);
                      $product_price_wishlist = $this->home_model->product_minprice($wishlist_product->id);
                      // $product_attribute = $this->home_model->product_attribute($products->id); 

                     ?>
                    <li>

                        <a href="<?php echo $base_url; ?>product/<?php echo $wishlist_product->page_url; ?>"
                            class="image"><?php if($product_image_wishlist->image) { ?>
                            <img src="<?php echo $front_base_url; ?>/upload/products/large/<?php echo $product_image_wishlist->image; ?>"
                                alt="<?php echo $products->name; ?>">
                            <?php } else { ?>
                            <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg"
                                alt="<?php echo $products->name; ?>">
                            <?php } ?></a>

                        <div class="content">

                            <a href="<?php echo $base_url; ?>product/<?php echo $wishlist_product->page_url; ?>"
                                class="title"><?php echo $wishlist_product->name; ?></a>

                            <span class="quantity-price">1 x <span class="amount"><i class="fa fa-inr"
                                        aria-hidden="true"></i> <?php echo $product_price_wishlist; ?></span></span>

                            
                                <a href="javascript:void(0);"
                                onclick="remove_wishlis('<?php echo $wishlists->id; ?>','<?php echo $base_url;?>');"
                                class="remove">X</a>

                        </div>

                    </li>
                    <?php } ?>
                    <!--  <li>

                        <a href="product-details.html" class="image"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-2.jpg" alt="Cart product Image"></a>

                        <div class="content">

                            <a href="product-details.html" class="title">Earth Rhythm</a>

                            <span class="quantity-price">1 x <span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></span>

                            <a href="#" class="remove">�</a>

                        </div>

                    </li> -->

                    <!-- <li>

                        <a href="product-details.html" class="image"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-3.jpg" alt="Cart product Image"></a>

                        <div class="content">

                            <a href="product-details.html" class="title">The Body Shop</a>

                            <span class="quantity-price">1 x <span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></span>

                            <a href="#" class="remove">�</a>

                        </div>

                    </li> -->

                </ul>

            </div>

            <div class="foot">

                <div class="buttons">

                    <a href="<?php echo $base_url; ?>wishlist" class="btn btn-dark btn-hover-primary">view wishlist</a>

                </div>

            </div>

        </div>
    </div>
    </div>

    <!-- OffCanvas Wishlist End -->



    <!-- OffCanvas Cart Start -->

    <div id="offcanvas-cart" class="offcanvas offcanvas-cart">
        <div id="header_cart_box">
        <div class="inner">

            <div class="head">

                <span class="title">Cart</span>

                <button class="offcanvas-close">�</button>

            </div>

            <div class="body customScroll">
                
                <ul class="minicart-product-list">
                    <?php 
                        $cart_subtotal=0;
                        foreach($this->cart->contents() as $items) {
                          $cart_subtotal = $cart_subtotal + $items['subtotal'];
                            // echo "<pre>"; print_r($items);
                          ?>

                    <li>
                        <?php  $product_page_url = $this->footer->wishlist_product_list($items['id']); ?>
                        <a href="<?php echo $base_url; ?>product/<?php echo $product_page_url->page_url; ?>"
                            class="image"><?php if($items['options']['base_image']) { ?>
                            <img src="<?php echo $front_base_url; ?>/upload/products/small/<?php echo $items['options']['base_image']; ?>"
                                alt="<?php echo $items['name']; ?>">
                            <?php } else { ?>
                            <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg"
                                alt="<?php echo $items['name']; ?>">
                            <?php } ?></a>

                        <div class="content">

                            <a href="<?php echo $base_url; ?>product/<?php echo $product_page_url->page_url; ?>"
                                class="title"><?php echo $items['name']; ?></a>

                            <span class="quantity-price"><?php echo $items['qty']; ?> x <span class="amount"><i
                                        class="fa fa-inr" aria-hidden="true"></i>
                                    <?php echo $items['price']; ?></span></span>

                            <a href="javascript:void(0);"
                                onclick="removeproduct_ajax('<?php echo $items['rowid'];?>','<?php echo $base_url;?>');"
                                class="remove">X</a>

                        </div>

                    </li>
                    <?php } ?>
                    <!-- <li>

                        <a href="product-details.html" class="image"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-2.jpg" alt="Cart product Image"></a>

                        <div class="content">

                            <a href="product-details.html" class="title">Earth Rhythm</a>

                            <span class="quantity-price">1 x <span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></span>

                            <a href="#" class="remove">�</a>

                        </div>

                    </li> -->

                    <!-- <li>

                        <a href="product-details.html" class="image"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-3.jpg" alt="Cart product Image"></a>

                        <div class="content">

                            <a href="product-details.html" class="title">The Body Shop</a>

                            <span class="quantity-price">1 x <span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></span>

                            <a href="#" class="remove">�</a>

                        </div>

                    </li> -->

                </ul>
            
            </div>

            <div class="foot">

                <div class="sub-total">

                    <strong>Subtotal :</strong>

                    <span class="amount"><i class="fa fa-inr"
                            aria-hidden="true"></i><?php echo $cart_subtotal; ?></span>

                </div>

                <div class="buttons">

                    <a href="<?php echo $base_url; ?>cart" class="btn btn-dark btn-hover-primary">view cart</a>
                    <?php if($this->session->userdata('userid')) { ?>
                    <a href="<?php echo $base_url; ?>checkout" class="btn btn-outline-dark">checkout</a>
                    <?php } else { ?>
                    <a href="<?php echo $base_url; ?>login" class="btn btn-outline-dark">checkout</a>
                    <?php } ?>
                </div>

                <p class="minicart-message">Free Shipping on all orders over Rs.1000!</p>

            </div>

        </div>
        </div>
    </div>

    <!-- OffCanvas Cart End -->



    <!-- OffCanvas Search Start -->

    <div id="offcanvas-mobile-menu" class="offcanvas offcanvas-mobile-menu">

        <div class="inner customScroll">

            <div class="offcanvas-menu-search-form">

                <form id="product-search-form2" class="styled sticky" action="<?php echo $base_url; ?>shop" method="get" data-spacing="0">

                    <input type="text" name="search" value="<?php echo $search; ?>" placeholder="Search...">

                    <button><i class="fal fa-search"></i></button>

                </form>

            </div>

            <div class="offcanvas-menu">

                <ul>

                    <li><a href="<?php echo $base_url; ?>"><span class="menu-text">Home</span></a>



                    </li>

                    <li class="has-children"><a href="<?php echo $base_url; ?>shop"><span class="menu-text">Shop</span></a>

                       <ul class="sub-menu">
                            <?php foreach ($category as $key => $categorys) {
                                      ?>
                            <li><a href="<?php echo $base_url; ?>category/<?php echo $categorys->page_url; ?>"><span
                                        class="menu-text"><?php echo $categorys->name; ?></span></a></li>
                            <?php } ?>

                        </ul>

                    </li>

                   <!-- <li><a href="#"><span class="menu-text">Brands</span></a>
                        <ul class="sub-menu">
                            <?php foreach ($brand as $key => $brands) {
      ?>
                            <li><a href="<?php echo $base_url; ?>brand/<?php echo $brands->page_url; ?>"><span
                                        class="menu-text"><?php echo $brands->name; ?></span></a></li>
                            <?php } ?>
                        </ul>



                    </li>-->

					 <li><a href="<?php echo $base_url; ?>about-us"><span class="menu-text">About Us</span></a>



                    </li>
                    <li><a href="<?php echo $base_url; ?>best-selling"><span class="menu-text">Bestselling</span></a>



                    </li>

                 

                    <li><a href="<?php echo $base_url; ?>contact"><span class="menu-text">Contact Us</span></a>



                    </li>



                </ul>

            </div>

            <div class="offcanvas-buttons">

                <div class="header-tools">

                    <div class="header-login">

                        <?php if($this->session->userdata('userid')) { ?>
                        <a href="<?php echo $base_url; ?>my-account"><i class="fal fa-user"></i></a>
                        <?php } else { ?>
                        <a href="<?php echo $base_url; ?>login"><i class="fal fa-user"></i></a>
                        <?php } ?>

                    </div>

                    <div class="header-wishlist">

                        <a href="<?php echo $base_url; ?>wishlist"><i class="fal fa-heart"></i></a>

                    </div>

                    <div class="header-cart">

                        <a href="<?php echo $base_url; ?>cart"><span
                                class="cart-count"><?php echo $this->cart->total_items(); ?></span><i
                                class="fal fa-shopping-cart"></i></a>

                    </div>

                </div>

            </div>

 <!--<div class="offcanvas-social">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
            </div>-->

        </div>

    </div>

    <script>
    function removeproduct_ajax(id, base_url) {

        var conf = confirm("Do you want to Remove ?");
        if (conf == true) {

            // var base_url = $('#base_url').val();
            var url = base_url + 'cart/removeproduct_ajax/' + id;
            jQuery.ajax({
                url: url,
                type: 'post',
                data: '',
                success: function(msg) {
                    
                    //header_cart();
                    //jQuery(".cartitem").html(msg);
                    // $("#headercart").load("#headercart");
                    // $('.shop_table').load(document.URL + '.shop_table');
                    jQuery("#success_profile1").css("display", "block");
                    jQuery("#success_profile1").addClass("success");
                    jQuery('#success_profile1').show().delay(0).fadeIn('slow');
                    jQuery('#success_profile1').hide().delay(2000).fadeOut('slow');
                    jQuery("#success_profile1").html("Product has been removed from Cart");
                    jQuery(".cart-count").html(msg);

                    location.reload();

                }
            });
        }
    }

    function remove_wishlis(id, base_url) {
var conf = confirm("Do you want to Remove ?");
if (conf == true) {

    // var base_url = $('#base_url').val();
    var url = base_url + 'home/remove_wishlisitem/' + id;
    jQuery.ajax({
        url: url,
        type: 'post',
        data: '',
        success: function(msg) {
            
           
            jQuery("#success_profile1").css("display", "block");
            jQuery("#success_profile1").addClass("success");
            jQuery('#success_profile1').show().delay(0).fadeIn('slow');
            jQuery('#success_profile1').hide().delay(2000).fadeOut('slow');
            jQuery("#success_profile1").html("Product has been removed from Wishlist");

            location.reload();

        }
    });
}
}

    function header_cart() {
                    
     var base_url = '<?php echo $base_url; ?>'; 
     
    var url = base_url + 'cart/update_header';
    jQuery.ajax({
        url: url,
        type: 'post',
        data: '',
        success: function (msg) {
            
            $("#header_cart_box").html(msg);

        }
    });
}

function header_wishlist() {
                    
     var base_url = '<?php echo $base_url; ?>'; 
     
    var url = base_url + 'cart/update_header_wishlist';
    jQuery.ajax({
        url: url,
        type: 'post',
        data: '',
        success: function (msg) {
            
            $("#header_wishlist_box").html(msg);
            get_wishlist_count()
        }
    });
}

function get_wishlist_count() {
                    
     var base_url = '<?php echo $base_url; ?>'; 
     
    var url = base_url + 'cart/header_wishlist_count';
    jQuery.ajax({
        url: url,
        type: 'post',
        data: '',
        success: function (msg) {
           
            $(".wishlist-count").html(msg);
            
        }
    });
}
    </script>