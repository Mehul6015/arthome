<?php include("includes/header.php"); ?>

<div class="offcanvas-overlay"></div>







<!-- Page Title/Header Start -->
<?php if($category_id->image) {  ?>
<div class="page-title-section section"
    data-bg-image="<?php echo $front_base_url; ?>upload/category_banner/large/<?php echo $category_id->image; ?>">
    <?php } else { ?>
    <div class="page-title-section section" data-bg-image="<?php echo $base_url_views; ?>/images/bg/list-banner.jpg">
        <?php } ?>
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="page-title">
                        <h1 class="title">Shop</h1>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?php echo $base_url; ?>">Home</a></li>
                            <li class="breadcrumb-item active">Products</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Page Title/Header End -->







    <!-- Shop Products Section Start -->

    <div class="section section-padding pt-0">

        <form id="music-search-form" class="styled sticky" action="<?php echo $base_url; ?>shop"
                            method="get" data-spacing="0">
                <input type="hidden" name="category_name" value="<?php echo $category_name; ?>">
                <input type="hidden" name="brand_name" value="<?php echo $brand_name; ?>">
                <input type="hidden" name="best_sellings" value="<?php echo $best_sellings; ?>">
        <!-- Shop Toolbar Start -->

        <div class="shop-toolbar border-bottom">

            <div class="container">

                <div class="row learts-mb-n20">



                    <!-- Isotop Filter Start -->

                    <!--  <div class="col-md col-12 align-self-center learts-mb-20">

                        <div class="isotope-filter shop-product-filter" data-target="#shop-products">

                            <button class="active" data-filter="*">all</button>

                            <button data-filter=".featured">Hot Products</button>

                            <button data-filter=".new">New Products</button>

                            <button data-filter=".sales">Sales Products</button>

                        </div>

                    </div> -->

                    <!-- Isotop Filter End -->



                    <div class="col-md-12 col-12 learts-mb-20">

                        <ul class="shop-toolbar-controls sort-fil">



                            <li>

                                <div class="product-sorting">

                                    <select class="nice-select" name="sort_by" onchange ="allfilter();">

                                        <option value="menu_order" selected="selected">Sort By</option>
                                        <!-- 
                                        <option value="popularity">Sort by popularity</option>

                                        <option value="rating">Sort by average rating</option> -->

                                        <!--  <option value="date">Sort by latest</option> -->

                                        <option value="low-to-high">Sort by price: low to high</option>

                                        <option value="high_to_low">Sort by price: high to low</option>

                                    </select>

                                </div>

                            </li>

                            <!--     <li>

                                <div class="product-column-toggle d-none d-xl-flex">

                                    <button class="toggle hintT-top" data-hint="5 Column" data-column="5"><i class="ti-layout-grid4-alt"></i></button>

                                    <button class="toggle hintT-top" data-hint="4 Column" data-column="4"><i class="ti-layout-grid3-alt"></i></button>

                                    <button class="toggle active hintT-top" data-hint="3 Column" data-column="3"><i class="ti-layout-grid2-alt"></i></button>

                                </div> 

                            </li> -->

                            <!--   <li>

                                <a class="product-filter-toggle" href="#product-filter">Filters</a>

                            </li> -->



                        </ul>

                    </div>



                </div>

            </div>

        </div>

        <!-- Shop Toolbar End -->



        <!-- Product Filter Start -->

        <div id="product-filter" class="product-filter bg-light">

            <div class="container">

                <div class="row row-cols-lg-5 row-cols-md-3 row-cols-sm-2 row-cols-1 learts-mb-n30">



                    <!-- Sort by Start -->

                    <div class="col learts-mb-30">

                        <h3 class="widget-title product-filter-widget-title">Sort by</h3>

                        <ul class="widget-list product-filter-widget customScroll">

                            <li><a href="#">Popularity</a></li>

                            <li><a href="#">Average rating</a></li>

                            <!--  <li><a href="#">Newness</a></li> -->

                            <li><a href="#">Price: low to high</a></li>

                            <li><a href="#">Price: high to low</a></li>

                        </ul>

                    </div>

                    <!-- Sort by End -->



                    <!-- Price filter Start -->

                    <div class="col learts-mb-30">

                        <h3 class="widget-title product-filter-widget-title">Price filter</h3>

                        <ul class="widget-list product-filter-widget customScroll">

                            <!-- <li> <a href="#">All</a></li> -->

                            <li> <a href="#"><span class="amount">Upto<span class="cur-symbol"
                                            style="padding-left: 5px;"><i class="fa fa-inr pf"
                                                aria-hidden="true"></i></span>500</span> </a></li>

                            <li> <a href="#"><span class="amount">
                                        <span class="cur-symbol"><i class="fa fa-inr pf"
                                                aria-hidden="true"></i></span>500</span> - <span class="amount">
                                        <span class="cur-symbol"><i class="fa fa-inr pf"
                                                aria-hidden="true"></i></span>1000</span></a></li>

                            <!--  <li> <a href="#"><span class="amount"><span class="cur-symbol"><i class="fa fa-inr pf" aria-hidden="true"></i></span>160.00</span> - <span class="amount"><span class="cur-symbol"><i class="fa fa-inr pf" aria-hidden="true"></i></span>240.00</span></a></li> -->

                            <!--    <li> <a href="#"><span class="amount"><span class="cur-symbol"><i class="fa fa-inr pf" aria-hidden="true"></i></span>240.00</span> - <span class="amount"><span class="cur-symbol"><i class="fa fa-inr pf" aria-hidden="true"></i></span>320.00</span></a></li> -->

                            <li> <a href="#"><span class="amount"><span class="cur-symbol"><i class="fa fa-inr pf"
                                                aria-hidden="true"></i></span>1000</span> +</a></li>

                        </ul>

                    </div>

                    <!-- Price filter End -->



                    <!-- Categories Start -->

                    <div class="col learts-mb-30">

                        <h3 class="widget-title product-filter-widget-title">Categories</h3>

                        <ul class="widget-list product-filter-widget customScroll">

                            <li><a href="#">Cleansing Balm</a> <span class="count">16</span></li>

                            <li><a href="#">Cleanser</a> <span class="count">16</span></li>

                            <li><a href="#">Toner</a> <span class="count">6</span></li>

                            <li><a href="#">Exfoilater</a> <span class="count">15</span></li>

                            <li><a href="#">Exfoilating Serum</a> <span class="count">4</span></li>

                            <li><a href="#">Serum</a> <span class="count">4</span></li>

                            <li><a href="#">Moisturiser</a> <span class="count">6</span></li>

                        </ul>

                    </div>

                    <!-- Categories End -->



                    <!-- Filters by colors Start -->

                    <!--    <div class="col learts-mb-30">

                        <h3 class="widget-title product-filter-widget-title">Filters by colors</h3>

                        <ul class="widget-colors product-filter-widget customScroll">

                            <li><a href="#" class="hintT-top" data-hint="Black"><span data-bg-color="#000000">Black</span></a></li>

                            <li><a href="#" class="hintT-top" data-hint="White"><span data-bg-color="#FFFFFF">White</span></a></li>

                            <li><a href="#" class="hintT-top" data-hint="Dark Red"><span data-bg-color="#b2483c">Dark Red</span></a></li>

                            <li><a href="#" class="hintT-top" data-hint="Flaxen"><span data-bg-color="#d5b85a">Flaxen</span></a></li>

                            <li><a href="#" class="hintT-top" data-hint="Pine"><span data-bg-color="#01796f">Pine</span></a></li>

                            <li><a href="#" class="hintT-top" data-hint="Tortilla"><span data-bg-color="#997950">Tortilla</span></a></li>

                        </ul>

                    </div> -->

                    <!-- Filters by colors End -->



                    <!-- Brands Start -->

                    <div class="col learts-mb-30 brd-sp">

                        <h3 class="widget-title product-filter-widget-title">Brands</h3>

                        <ul class="widget-list product-filter-widget customScroll">

                            <li><a href="#">Biotique</a> <span class="count">(2)</span></li>

                            <li><a href="#">Body Shop</a> <span class="count">(4)</span></li>

                            <li><a href="#">Cetaphil</a> <span class="count">(7)</span></li>

                            <li><a href="#">Earth Rhythm</a> <span class="count">(13)</span></li>

                            <li><a href="#">Forest Essentials</a> <span class="count">(2)</span></li>

                            <li><a href="#">Mama Earth</a> <span class="count">(15)</span></li>

                            <li><a href="#">Pure By Priyanka</a> <span class="count">(7)</span></li>

                            <li><a href="#"> Neemli</a> <span class="count">(11)</span></li>

                        </ul>

                    </div>

                    <!-- Brands End -->



                </div>

            </div>

        </div>

        <!-- Product Filter End -->



        <div class="section learts-mt-70">

            <div class="container">

                <div class="row learts-mb-n50">







                    <div class="col-lg-3 col-12 learts-mb-10">

                       <!--  <form id="music-search-form" class="styled sticky" action="<?php echo $base_url; ?>shop"
                            method="get" data-spacing="0"> -->
                            <!-- <input type="hidden" name="skin_concern_val" id="skin_concern_val" value="<?php echo $skin_concern_val;?>">
                <input type="hidden" name="skin_type_val" id="skin_type_val" value="<?php echo $skin_type_val;?>"> -->
                            <!-- <input type="hidden" name="artist_val" id="artist_val" value="<?php echo $artist_val;?>">
                <input type="hidden" name="sort_val" id="sort_val" value="<?php echo $sort_val;?>"> -->
                            <!-- Search Start -->

                            <!-- <div class="single-widget learts-mb-40">

                            <div class="widget-search">

                                <form action="#">

                                    <input type="text" placeholder="Search products....">

                                    <button><i class="fal fa-search"></i></button>

                                </form>

                            </div>

                        </div> -->

                            <!-- Search End -->



                            <!-- Categories Start -->

                            <!--   <div class="single-widget learts-mb-40">

                            <h3 class="widget-title product-filter-widget-title">Product categories</h3>

                            <ul class="widget-list">

                                <li><a href="#">Cleansing Balm</a> <span class="count">16</span></li>

                            <li><a href="#">Cleanser</a> <span class="count">16</span></li>

                            <li><a href="#">Toner</a> <span class="count">6</span></li>

                            <li><a href="#">Exfoilater</a> <span class="count">15</span></li>

                            <li><a href="#">Exfoilating Serum</a> <span class="count">4</span></li>

                            <li><a href="#">Serum</a> <span class="count">4</span></li>

                            <li><a href="#">Moisturiser</a> <span class="count">6</span></li>

                            </ul>

                        </div> -->

                            <div class="left-filter">

                                <h5>Filter By</h5>

                                <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">

                                    <div class="panel panel-default">

                                        <div class="panel-heading" role="tab" id="headingOne">

                                            <h4 class="panel-title">

                                                <a role="button" data-toggle="collapse" data-parent="#accordion"
                                                    href="#collapseOne" aria-expanded="true"
                                                    aria-controls="collapseOne">

                                                    Price

                                                </a>

                                            </h4>

                                        </div>

                                        <div id="collapseOne" class="panel-collapse collapse show" role="tabpanel"
                                            aria-labelledby="headingOne">

                                            <div class="panel-body">
                                                <!-- 
                                                <ul class="filter-list">



                                                    <li>



                                                        <input id="collection2" type="checkbox" name="price[]"
                                                            value="500">



                                                        <label for="collection1">Upto<i class="fa fa-inr"
                                                                aria-hidden="true"></i> 500</label>



                                                    </li>



                                                    <li>



                                                        <input id="collection3" type="checkbox" name="price[]"
                                                            value="500-1000">



                                                        <label for="collection2"><i class="fa fa-inr"
                                                                aria-hidden="true"></i> 500 - 1000</label>



                                                    </li>



                                                    <li>



                                                        <input id="collection3" type="checkbox" name="price[]"
                                                            value="1000+">



                                                        <label for="collection3"><i class="fa fa-inr"
                                                                aria-hidden="true"></i> 1000 +</label>



                                                    </li>







                                                </ul> -->
                                                <div class="filterBox">
                                                    <div id="filterBoxContent_2" class="filterBoxContent">
                                                        <label><input type="radio" id="price_range"
                                                                onclick="allfilter();" name="price_range" value="0,499"
                                                                <?php if($price_range == '0,499'){ echo 'checked';} ?>>
                                                            Rs 0 - Rs 499</label>
                                                        <label><input type="radio" id="price_range"
                                                                onclick="allfilter();" name="price_range"
                                                                value="500,999"
                                                                <?php if($price_range == '500,999'){ echo 'checked';} ?>>
                                                            Rs 500 - Rs 999</label>
                                                        <label><input type="radio" id="price_range"
                                                                onclick="allfilter();" name="price_range"
                                                                value="1000,1499"
                                                                <?php if($price_range == '1000,1499'){ echo 'checked';} ?>>
                                                            Rs 1000 - Rs 1499</label>
                                                        <label><input type="radio" id="price_range"
                                                                onclick="allfilter();" name="price_range"
                                                                value="1500,1999"
                                                                <?php if($price_range == '1500,1999'){ echo 'checked';} ?>>
                                                            Rs 1500 - Rs 1999</label>
                                                        <label><input type="radio" id="price_range"
                                                                onclick="allfilter();" name="price_range"
                                                                value="2000,2499"
                                                                <?php if($price_range == '2000,2499'){ echo 'checked';} ?>>
                                                            Rs 2000 - Rs 2499</label>
                                                        <label><input type="radio" id="price_range"
                                                                onclick="allfilter();" name="price_range"
                                                                value="2500,1000000"
                                                                <?php if($price_range == '2500,1000000'){ echo 'checked';} ?>>
                                                            Above Rs 2500</label>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

									

                                </div>



                            </div>



                    </div>







                    <div class="col-lg-9 col-12 learts-mb-50">

                        <!-- Products Start -->

                        <div id="shop-products"
                            class="products isotope-grid row row-cols-md-3 row-cols-sm-2 row-cols-1">



                            <div class="grid-sizer col-1"></div>

                            <?php if($product){
                             foreach ($product as $key => $products) {
                                $product_image = $this->home_model->get_productimage($products->id);
                                $product_price = $this->home_model->product_minprice($products->id);
                                
                             ?>

                            <div class="grid-item col featured">

                                <div class="product">

                                    <div class="product-thumb">

                                        <a href="<?php echo $base_url; ?>product/<?php echo $products->page_url; ?>"
                                            class="image">
                                            <?php if($product_image->image) { ?>
                                            <img src="<?php echo $front_base_url; ?>/upload/products/large/<?php echo $product_image->image; ?>"
                                                alt="<?php echo $products->name; ?>">
                                            <?php } else { ?>
                                            <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg"
                                                alt="<?php echo $products->name; ?>">
                                            <?php } ?>
                                            <!-- <img class="image-hover " src="assets/images/product/s328/product-17-hover.jpg" alt="Product Image"> -->

                                        </a>

                                        <!--      <a href="wishlist.html" class="add-to-wishlist hintT-left" data-hint="Add to wishlist"><i class="far fa-heart"></i></a> -->

                                    </div>
                                    <?php $product_size = $this->home_model->product_size_by_price($product_price, $products->id); ?>
                                    <input type="hidden" name="pro_size" id="pro_size_price"
                                        value="<?php echo $product_size; ?>">
                                    <div class="product-info">

                                        <h6 class="title"><a
                                                href="<?php echo $base_url; ?>product/<?php echo $products->page_url; ?>"><?php echo $products->name; ?></a>
                                        </h6>
                                        <?php if($products->discount > 0) { ?>
                                        <div style="display: inline-flex;">
                                        <span class="price">

                                            <del><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $product_price; ?></del>

                                        </span>
                                        <?php $selling = $product_price - ($product_price * ($products->discount / 100)); ?>
                                        <span class="price" style="margin-left: 30px">

                                            <i class="fa fa-inr" aria-hidden="true"></i> <?php echo round($selling); ?>

                                        </span>
                                        
                                        </div>
                                    <?php } else { ?>
                                        <span class="price">

                                            <i class="fa fa-inr" aria-hidden="true"></i> <?php echo $product_price; ?> 

                                        </span>
                                       
                                    <?php } ?>
                                        <div class="product-buttons">
                                            <?php if($this->session->userdata('userid')) { ?>
                                            <a href="javascript:void(0);"
                                                onclick="addtowishlist('<?php echo $products->id;?>');"
                                                class="product-button hintT-top" data-hint="Wishlist"><i
                                                    class="fal fa-heart"></i></a>
                                            <?php } else { ?>
                                            <a href="<?php echo $base_url; ?>login" class="product-button hintT-top"
                                                data-hint="Wishlist"><i class="fal fa-heart"></i></a>
                                            <?php } ?>

                                            <a href="<?php echo $base_url; ?>product/<?php echo $products->page_url; ?>"
                                                
                                                class="product-button hintT-top" data-hint="Add to Cart"><i
                                                    class="fal fa-shopping-cart"></i></a>



                                        </div>

                                    </div>

                                </div>

                            </div>


                            <?php } } else { ?>

                            <h3>No product Found</h3>
                            <?php } ?>
                        </div>

                        <!-- Products End -->

                        <!--<div class="text-center learts-mt-70">

                            <a href="#" class="btn btn-dark btn-outline-hover-dark"><i class="ti-plus"></i> More</a>

                        </div>-->

                    </div>



                </div>

            </div>

        </div>

</form>

    </div>
    <div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=9925370017"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
    <?php include("includes/footer.php"); ?>

    <script>
    function addtowishlist(fav)

    {

        $.ajax({

            url: '<?php echo $base_url;?>home/addtowishlist',

            type: 'post',

            data: 'id=' + fav,

            success: function(d)

            {



                if (d == '1') {

                    $("#success_profile1").css("display", "block");

                    $("#success_profile1").addClass("success");

                    $('#success_profile1').show().delay(0).fadeIn('slow');

                    $('#success_profile1').hide().delay(2000).fadeOut('slow');

                    $("#success_profile1").html(
                        "<i class='fa fa-check'></i>Product has been added to your Wishlist.");
                    header_wishlist()
                } else {

                    $("#success_profile1").css("display", "block");

                    $("#success_profile1").addClass("success");

                    $('#success_profile1').show().delay(0).fadeIn('slow');

                    $('#success_profile1').hide().delay(2000).fadeOut('slow');

                    $("#success_profile1").html(
                        "<i class='fa fa-check'></i>Product is already in your wishlist.");

                }

            }

        });

    }
    </script>
    <script>
    function addtocart(id, sizecode) {

        var qty = 1;
        // var sizecode=$('#pro_size_price').val();
        if (sizecode == '') {
            $("#errorcontact").html("Please Select Size !");
            $('#errorcontact').show().delay(0).fadeIn('show');
            $('#errorcontact').show().delay(2000).fadeOut('show');

            //alert("Please Select Size !");
            return false;
        }

        var url = "<?php echo $base_url; ?>cart/addtocart";
        $.ajax({
            url: url,
            type: 'post',
            data: 'product=' + id + '&qty=' + qty + '&sizecode=' + sizecode,
            success: function(msg) {
                if (msg == 'nostock') {

                    $("#errorcontact").html("Out Of Stock");
                    $('#errorcontact').show().delay(0).fadeIn('show');
                    $('#errorcontact').show().delay(2000).fadeOut('show');
                    return false;
                    /* alert('Out Of Stock'); */
                } else {
                    if (msg == 'incart') {

                        $("#success_profile1").css("display", "block");
                        $("#success_profile1").addClass("success");
                        $('#success_profile1').show().delay(0).fadeIn('slow');
                        $('#success_profile1').hide().delay(2000).fadeOut('slow');
                        $("#success_profile1").html("Product Already in your cart");
                    } else {
                        header_cart();
                        $(".cart-count").html(msg);
                        $("#success_profile1").css("display", "block");
                        $("#success_profile1").addClass("success");
                        $('#success_profile1').show().delay(0).fadeIn('slow');
                        $('#success_profile1').hide().delay(2000).fadeOut('slow');
                        $("#success_profile1").html("Product has been added to your cart");
                    }
                    // if(type==1)
                    // {
                    //     window.location = '<?php echo $base_url; ?>cart';
                    // }
                    // if(type==2)
                    // {
                    //     $('#login_checkout').trigger("click");
                    // }   
                }
            }
        });
    }
    </script>
    <script type="text/javascript">
    function skin_type_change(id) {



        // var base_url = '<?php echo $base_url;?>';


        // // var ids = document.getElementById("collection1").value;
        // var ids = $("#collection1"+id).val();

        // $("#skin_type_val").val(ids);


        $("#music-search-form").submit();

    }

    function allfilter() {
        $("#music-search-form").submit();
    }

    // function skin_concern_change(id) {



    //   var base_url = '<?php echo $base_url;?>';


    //   // var ids = document.getElementById("collection1").value;
    //   var ids = $("#collection2"+id).val();

    //   $("#skin_concern_val").val(ids);


    //     $("#music-search-form").submit();

    // }
    </script>