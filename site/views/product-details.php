<?php include("includes/header.php"); ?>

<style>
/* component */

.star-rating {
    direction: rtl;
    display: inline-flex;

}

.star-rating input[type=radio] {
    display: none
}

.star-rating label {
    color: #bbb;
    font-size: 18px;
    padding: 0;
    cursor: pointer;
    -webkit-transition: all .3s ease-in-out;
    transition: all .3s ease-in-out
}

.star-rating label:hover,
.star-rating label:hover~label,
.star-rating input[type=radio]:checked~label {
    color: #f2b600
}

	.color-drop{display: block;
    width: 100%;
    height: 34px;
    padding: 6px 12px;
    font-size: 14px;
    line-height: 1.42857143;
    color: #555;
    background-color: #fff;
    background-image: none;
    border: 1px solid #ccc;
    border-radius: 4px;}

.products-customize{   background-color: #efefef;
    padding: 20px 10px;
       width: 100%;
    display: table;
    margin-bottom: 20px;}
.customize-option p{font-size: 14px;
    font-weight: 400;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: #333333;    margin: 0;
    padding-bottom: 5px;}
.cont_nm{
    width: 70% !important;
    border-bottom-color: #dadada !important;
   }
.customize-option a{padding-top: 10px;}
.na-app{    font-size: 12px !important;
    color: #ff2424 !important;}
.cust-left{    width: 50%;
    margin: 0;
    float: left;}
.cust-right{    width: 50%;
    margin: 0;
    float: left;}

@media only screen and (max-width: 767px){
.cust-left {width: 100%;}	
.cust-right {width: 100%;    padding-top: 25px;}
	
	}
	
	
</style>

<div class="offcanvas-overlay"></div>

<!-- Single Products Section Start -->

<div class="section section-padding border-bottom">

    <div class="container">

        <div class="row learts-mb-n40">

            <?php $product_image = $this->home_model->get_all_productimage($products->id);
                      $product_price = $this->home_model->product_minprice($products->id);
                      $product_attribute = $this->home_model->product_attribute($products->id); ?>

            <!-- Product Images Start -->

            <div class="col-lg-6 col-12 learts-mb-40">



                <div class="product-images vertical">
                    <!-- <?php 
                        // $img_arr = [];
                        // foreach ($product_image as $key => $product_images) {
                        //     // array_push($img_arr,{"src": "", "w": 810, "h": 1080});
                        //     $path =  "{$front_base_url}'upload/products/large/'{$product_images->image}";
                        //     $img_arr[] = (object) ["src" => $path , "w" => 10 ,"h"=> 1080];       
                        // }

                        // $encode_data = json_encode($img_arr);
                        // echo $encode_data;
                       
                             ?> -->

                   <!-- <button class="product-gallery-popup hintT-left" data-hint="Click to enlarge" data-images='[

                                        {"src": "<?php echo $front_base_url; ?>/images/product/detail-1-zoom.jpg", "w": 810, "h": 1080},

                                        {"src": "<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg", "w": 810, "h": 1080},

                                        {"src": "<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg", "w": 810, "h": 1080},

                                        {"src": "<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg", "w": 810, "h": 1080},

                                        {"src": "<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg", "w": 810, "h": 1080}

                                    ]'><i class="far fa-expand"></i></button>-->

                    <!--  <a href="https://www.youtube.com/watch?v=1jSsy7DtYgc" class="product-video-popup video-popup hintT-left" data-hint="Click to see video"><i class="fal fa-play"></i></a> -->

                    <div class="product-gallery-slider">
                        <?php foreach ($product_image as $key => $product_images) {
                            // print_r($product_images); exit();
                        	 ?>
                            
                        <div class="product-zoom change-image"
                            data-image="<?php echo $front_base_url; ?>upload/products/large/<?php echo $product_images->image; ?>">

                            <img src="<?php echo $front_base_url; ?>upload/products/large/<?php echo $product_images->image; ?>"
                                alt="" class="change-imagess">

                        </div>
                    
                        <?php } ?>
                        <!-- <div class="product-zoom" data-image="<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/detail-1.jpg" alt="">

                            </div> -->

                        <!-- <div class="product-zoom" data-image="<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/detail-1.jpg" alt="">

                            </div> -->

                        <!-- <div class="product-zoom" data-image="<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/detail-1.jpg" alt="">

                            </div> -->

                        <!-- <div class="product-zoom" data-image="<?php echo $base_url_views; ?>/images/product/detail-1-zoom.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/detail-1.jpg" alt="">

                            </div> -->

                    </div>

                    <div class="product-thumb-slider-vertical">
                        <?php foreach ($product_image as $key => $product_images) {
                        	 ?>
                        <div class="item fsgsd">

                            <img src="<?php echo $front_base_url; ?>upload/products/large/<?php echo $product_images->image; ?>"
                                alt="" id="color_<?php echo $product_images->backimage; ?>" >

                        </div>
                        <?php } ?>
                        <!-- <div class="item">

                                <img src="<?php echo $base_url_views; ?>/images/product/small.jpg" alt="">

                            </div>

                            <div class="item">

                                <img src="<?php echo $base_url_views; ?>/images/product/small.jpg" alt="">

                            </div>

                            <div class="item">

                                <img src="<?php echo $base_url_views; ?>/images/product/small.jpg" alt="">

                            </div>

                            <div class="item">

                                <img src="<?php echo $base_url_views; ?>/images/product/small.jpg" alt="">

                            </div> -->

                    </div>

                </div>













            </div>

            <!-- Product Images End -->



            <!-- Product Summery Start -->
            <?php $product_review=$this->home_model->get_reviewdata($products->id);  ?>
            <div class="col-lg-6 col-12 learts-mb-40">

                <div class="product-summery">

                   <!-- <div class="product-nav">

                        <a href="#"><i class="fal fa-long-arrow-left"></i></a>

                        <a href="#"><i class="fal fa-long-arrow-right"></i></a>

                    </div>-->
                    <?php foreach ($product_review as $key => $product_review_count) {
                            $ratting_count +=$product_review_count->ratting; 
                        }  $cal_count = ($ratting_count / count($product_review));  ?>
                    <div>
                        <div class="star-rating">
                            <input type="radio" id="<?php echo $products->id; ?>" name="<?php echo $products->name; ?>"
                                value="5" <?php if($cal_count == 4){echo "checked";} ?> />
                            <label for="5-stars" class="star">&#9733;</label>
                            <input type="radio" id="<?php echo $products->id; ?>" name="<?php echo $products->name; ?>"
                                value="4" <?php if($cal_count == 4){echo "checked";} ?> />
                            <label for="4-stars" class="star">&#9733;</label>
                            <input type="radio" id="<?php echo $products->id; ?>" name="<?php echo $products->name; ?>"
                                value="3" <?php if($cal_count == 3){echo "checked";} ?> />
                            <label for="3-stars" class="star">&#9733;</label>
                            <input type="radio" id="<?php echo $products->id; ?>" name="<?php echo $products->name; ?>"
                                value="2" <?php if($cal_count == 2){echo "checked";} ?> />
                            <label for="2-stars" class="star">&#9733;</label>
                            <input type="radio" id="<?php echo $products->id; ?>" name="<?php echo $products->name; ?>"
                                value="1" <?php if($cal_count == 1){echo "checked";} ?> />
                            <label for="1-star" class="star">&#9733;</label>
                        </div>
                        <a href="#reviews" class="review-link">(<span
                                class="count"><?php if($product_review){ echo count($product_review);} else {echo "0";} ?></span>
                            customer reviews)</a>
                    </div>

                    <h3 class="product-title"><?php echo $products->name; ?></h3>
                    <?php if($products->discount > 0) { ?>
                    <div style="display: flex;">
                        
                        <div class="product-price"><i class="fa fa-inr" aria-hidden="true"></i><del><span id="product_price">
                            <?php echo $product_price; ?></span></del></div>

                            <?php $selling = $product_price - ($product_price * ($products->discount / 100)); ?>
                            <div class="product-price" style="margin-left: 30px"><i class="fa fa-inr" aria-hidden="true"></i><span id="discount_product_price">
                                <?php echo round($selling); ?></span><span class="gst">(Include Of All Taxes)</span></div>
                            
                            
                        </div>
                        <?php } else { ?>
                        <div class="product-price"><i class="fa fa-inr" aria-hidden="true"></i><span id="product_price">
                            <?php echo $product_price; ?></span><span class="gst">(Include Of All Taxes)</span></div>
                        <?php } ?>

                    <div class="product-variations">

                        <table>

                            <tbody>

                                 <tr>
                                    <?php $all_color = $this->home_model->skin_type(); ?>
                                    <?php $product_attribute22 = $this->home_model->product_attribute_table($products->id,$product_price); 
                                     ?>
                                        <td class="label"><span>Select Color</span></td>

                                        <td class="value">

                                           <div class="select-dropdown">
                                        	<select class="color-drop" onchange="get_size_from_color('<?php echo $products->id;?>', this.value);return false;">
                                        		
                                                
                                                <?php foreach ( $product_attribute AS $key => $line ) { 
                                                if ( !in_array($line->colour, $product_attribute) ) { 
                                                    $product_attribute[] = $line->colour; 
                                                    $newArray[$key] = $line; 
                                                } 
                                            } 
                                                 foreach ($newArray as $key => $all_colors) {

                                                 ?>
                                        		<option value="<?php echo $all_colors->colour; ?>" <?php if($all_colors->colour==$product_attribute22->colour){echo "selected";} ?>><?php echo $this->home_model->colorname($all_colors->colour); ?></option>
                                            <?php } ?>
                                        		<!-- <option value="Red">Red</option>
                                        		<option value="Blue">Blue</option>
                                        		<option value="Orange">Orange</option> -->
                                        	</select>
                                        </div>

                                        </td>

                                    </tr> 

                               <!--  <tr>

                                    <td class="label"><span>Select Size</span></td>

                                    <td class="value">

                                                              <?php $sizefromcolor = $this->home_model->show_product_size($product_attribute22->colour,$products->id); ?>
                                    <div class="select-dropdown">
                                        <span id="prod1">
                                            <select class="color-drop" id="size_value"> Onchange="get_price_from_size('<?php echo $products->id;?>',this.value,'<?php echo $product_attribute22->colour;?>');">
                                                <option value="">Select Size</option>
                                                <?php foreach ($sizefromcolor as $key => $sizefromcolors) {
                                                  ?>
                                                <option value="<?php echo  $sizefromcolors->size; ?>" <?php if($sizefromcolors->size==$product_attribute22->size){echo "selected";} ?>><?php echo $this->home_model->sizename($sizefromcolors->size); ?></option>
                                            <?php } ?>
                                            </select>
                                        </span>
                                        </div>

                                    </td>

                                </tr> -->

                                <tr>
                                    <input type="hidden" name="pro_color" value="<?php echo $product_attribute22->colour; ?>" id="pro_color">
                                    <input type="hidden" name="pro_size" value="<?php echo $product_attribute22->size; ?>" id="pro_size">
                                    <td class="label"><span>Quantity</span></td>

                                    <td class="value">

                                        <div class="product-quantity">

                                            <span class="qty-btn minus"><i class="ti-minus"></i></span>

                                            <input type="text" id="pro_qty" class="input-qty" value="1">

                                            <span class="qty-btn plus"><i class="ti-plus"></i></span>

                                        </div>

                                    </td>

                                </tr>

                            </tbody>

                        </table>

                    </div>
                       <div class="products-customize" style="<?php if($products->customization==1) { echo "display : flex"; } else {echo "display : none";} ?>">
                          <div class="customize-option">
                             <div><p>For Customization (Download pdf and select design)</p>
                                <p class="na-app">Extra charge for each customize option Rs 50</p>
                            </div>

                            <div class="cust-left">				
                                <label for="chkYes">
                                    <input type="checkbox" id="chkYes" name="customize_name_box" /> Customize Name 
                              </label>

                              <div id="dvPinNo" style="display: none">
                                  <input type="text" id="customize_name" class="cont_nm" name="customize_name" placeholder="Name">

                              </div>
                          </div>

                          <div class="cust-right">				
                            <label for="chkYes1">
                              <input type="checkbox" id="chkYes1" name="customiza_design_box" /> Customize Design 
                          </label>

                          <div id="dvPinNo1" style="display: none">
                              <input type="text" id="customiza_design" class="cont_nm" name="customiza_design" placeholder="Design No">
                              <p><a href="<?php echo $base_url_views;?>images/DesignBrochure.pdf" target="_blank">Download pdf</a></p>		
                          </div>
                      </div>



                  </div>

              </div>
                    <span id="errorcontact" class="error alert-message valierror "
                        style="display:none;margin-bottom:15px;"></span>
                    <div class="product-buttons">
                        <?php if($this->session->userdata('userid')) { ?>
                        <a href="javascript:void(0);" onclick="addtowishlist('<?php echo $products->id;?>');"
                            class="btn btn-icon btn-outline-body btn-hover-dark hintT-top"
                            data-hint="Add to Wishlist"><i class="fal fa-heart"></i></a>
                        <?php } else { ?>
                        <a href="<?php echo $base_url; ?>login"
                            class="btn btn-icon btn-outline-body btn-hover-dark hintT-top"
                            data-hint="Add to Wishlist"><i class="fal fa-heart"></i></a>
                        <?php } ?>

                        <a href="javascript:void(0);" onclick="addtocart('<?php echo $products->id; ?>',1);"
                            class="btn btn-dark btn-outline-hover-dark"><i class="fal fa-shopping-cart"></i> Add to
                            Cart</a>

                        <!--                             <a href="#" class="btn btn-icon btn-outline-body btn-hover-dark hintT-top" data-hint="Compare"><i class="fal fa-random"></i></a> -->

                    </div>



                    <div class="product-meta">

                        <table>

                            <tbody>





                                <!--  <tr>

                                        <td class="label"><span>Share on</span></td>

                                        <td class="va">

                                            <div class="product-share">

                                                <a href="#"><i class="fab fa-facebook-f"></i></a>

                                                <a href="#"><i class="fab fa-twitter"></i></a>

                                                <a href="#"><i class="fab fa-google-plus-g"></i></a>

                                                <a href="#"><i class="fab fa-pinterest"></i></a>

                                                <a href="#"><i class="fal fa-envelope"></i></a>

                                            </div>

                                        </td>

                                    </tr>-->

                            </tbody>

                        </table>

                    </div>







                    <div class="product-description">

                        <h6>DESCRIPTION</h6>

                        <?php echo $products->description; ?>

                       <!-- <h6>HOW TO USE</h6>-->

                        <?php echo $products->wash_and_care; ?>

                       <!-- <h6>INGREDIENTS</h6>-->

                        <?php echo $products->craft_description; ?>

                    </div>









                    <!--   <div class="product-brands">

                            <span class="title">Brands</span>

                            <div class="brands">

                                <a href="#"><img src="assets/images/brands/2.png" alt=""></a>

                            </div>

                        </div> -->

                    <!--  <div class="product-meta">

                            <table>

                                <tbody>

                                    <tr>

                                        <td class="label"><span>SKU</span></td>

                                        <td class="value">040416</td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Category</span></td>

                                        <td class="value">

                                            <ul class="product-category">

                                                <li><a href="#"> CLEANSING BALM</a></li>

                                               

                                            </ul>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Tags</span></td>

                                        <td class="value">

                                            <ul class="product-tags">

                                                <li><a href="#">Biotique</a></li>

                                                <li><a href="#">Body Shop</a></li>

                                                <li><a href="#">Cetaphil</a></li>

                                                

                                            </ul>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Share on</span></td>

                                        <td class="va">

                                            <div class="product-share">

                                                <a href="#"><i class="fab fa-facebook-f"></i></a>

                                                <a href="#"><i class="fab fa-twitter"></i></a>

                                                <a href="#"><i class="fab fa-google-plus-g"></i></a>

                                                <a href="#"><i class="fab fa-pinterest"></i></a>

                                                <a href="#"><i class="fal fa-envelope"></i></a>

                                            </div>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div> -->

                </div>

            </div>

            <!-- Product Summery End -->



        </div>

    </div>



</div>

<!-- Single Products Section End -->







<!-- Single Products Infomation Section Start -->

<div class="section section-padding border-bottom">

    <div class="container">



        <ul class="nav product-info-tab-list">

            <!--  <li><a class="active" data-toggle="tab" href="#tab-description">Description</a></li>

                <li><a data-toggle="tab" href="#tab-pwb_tab">Brand</a></li> -->

            <li><a class="active" data-toggle="tab" href="#tab-additional_information">Additional information</a></li>

            <li><a data-toggle="tab" href="#tab-reviews">Reviews
                    (<?php if($product_review){ echo count($product_review);} else {echo "0";} ?>)</a></li>

        </ul>

        <div class="tab-content product-infor-tab-content">

            <!--    <div class="tab-pane fade show active" id="tab-description">

                    <div class="row">

                        <div class="col-lg-10 col-12 mx-auto">

                            <p>Easy clip-on handle – Hold the brush and dustpan together for storage; the dustpan edge is serrated to allow easy scraping off the hair without entanglement. High-quality bristles – no burr damage, no scratches, thick and durable, comfortable to remove dust and smaller particles. Rubber lip – The rubber lip on the front of the dustpan helps to remove all dust at once.</p>

                        </div>

                    </div>

                </div> -->

            <!--  <div class="tab-pane fade" id="tab-pwb_tab">

                    <div class="row learts-mb-n30">

                        <div class="col-12 learts-mb-30">

                            <div class="row learts-mb-n10">

                                <div class="col-lg-2 col-md-3 col-12 learts-mb-10"><img src="assets/images/brands/brand-3.png" alt=""></div>

                                <div class="col learts-mb-10">

                                    <p>We’ve worked with numerous industries and famous fashion brands around the world. We have also created tremendous impacts on fashion manufacturing and online sales. When we partner with an eCommerce agency, we connect every activity to set the trend and win customers’ trust. We make sure our customers are always happy with our products.</p>

                                </div>

                            </div>

                        </div>

                        <div class="col-12 learts-mb-30">

                            <div class="row learts-mb-n10">

                                <div class="col-lg-2 col-md-3 col-12 learts-mb-10"><img src="assets/images/brands/brand-8.png" alt=""></div>

                                <div class="col learts-mb-10">

                                    <p>Prior to Houdini, there have been many clothing brands that achieved such a roaring success. However, there’s no other brand that can obtain such a precious position like us. We have successfully built our site to make more people know about our products as well as our motto. We’ve been the inspiration for many other small and medium-sized businesses.</p>

                                </div>

                            </div>

                        </div>

                    </div>

                </div> -->

            <div class="tab-pane fade show active" id="tab-additional_information">

                <div class="row">

                    <div class="col-lg-8 col-md-10 col-12 mx-auto">

                        <div class="product-meta" style="    padding-top: 0;

    border-top: none;">
							<div class="table-responsive">

                            <table class="table table-bordered"> 

                                <tbody>
                                    <?php if($products->product_code) { ?>
                                    <tr>

                                        <td class="label"><span>SKU</span></td>

                                        <td class="value"><?php echo $products->product_code; ?></td>

                                    </tr>
                                <?php } ?>
                                    <tr>

                                        <td class="label"><span>Category</span></td>

                                        <td class="value">

                                            <ul class="product-category">
                                                <?php $category_names = $this->home_model->get_cate_name($products->category_id); ?>
                                                <li><a href="#"><?php if($category_names) { foreach ($category_names as $key => $category_name) {
                            echo $category_name->name; if(count($category_names) > 1) { echo "," ;}
                          } } ?>
                              
                          </a></li>

                                                <!-- <li><a href="#">Home Decor</a></li> -->

                                            </ul>

                                        </td>

                                    </tr>

                                <!--    <tr>

                                     <td class="label"><span>Texture</span></td>

                                        <td class="value"><?php echo $products->texture; ?></td>

                                    </tr>-->

                                    <!-- <tr>

                                        <td class="label"><span>Cliam</span></td>

                                        <td class="value"><?php echo $products->cliam; ?></td>

                                    </tr>-->
                                    <?php $product_attribute11 = $this->home_model->product_attribute_table($products->id,$product_price);
                                     ?>
                                    <tr id="material1" style="display:none">

                                       <td class="label"><span>Material</span></td>

                                        <td class="value" id="material"><?php echo $product_attribute11->material; ?></td>

                                    </tr>
                                  
                                    <tr id="item_length1" style="display:none">
                                        <td class="label"><span>Item Length</span></td>
                                            <td id="item_length"><?php echo $product_attribute11->item_length; ?></td>
                                        </tr>
                                  
                                    <tr id="item_width1" style="display:none">
                                        <td class="label"><span>Item Width</span></td>
                                            <td id="item_width"><?php echo $product_attribute11->item_width; ?></td>
                                        </tr>
                                   
                                    <tr id="item_height1" style="display:none">
                                        <td class="label"><span>Item Height</span></td>
                                            <td id="item_height"><?php echo $product_attribute11->item_height; ?></td>
                                        </tr>
                                   
                                    <tr id="item_weight_gram1" style="display:none">
                                        <td class="label"><span>Item Weight</span></td>
                                            <td id="item_weight_gram"><?php echo $product_attribute11->item_weight_gram; ?></td>
                                        </tr>
                                   
                                    <tr id="item_pck_length1" style="display:none">
                                        <td class="label"><span>Item Package Length</span></td>
                                            <td id="item_pck_length"><?php echo $products->item_pck_length; ?></td>
                                        </tr>
                                   
                                    <tr id="item_pck_width1" style="display:none">
                                        <td class="label"><span>Item Package Width </span></td>
                                            <td id="item_pck_width"><?php echo $product_attribute11->item_pck_width; ?></td>
                                        </tr>
                                   
                                    <tr id="item_pck_height1" style="display:none">
                                        <td class="label"><span>Item Package Height </span></td>
                                            <td id="item_pck_height"><?php echo $product_attribute11->item_pck_height; ?></td>
                                        </tr>
                                  
                                    <tr id="package_gram1" style="display:none">
                                        <td class="label"><span>Package Weight </span></td>
                                            <td id="package_gram"><?php echo $product_attribute11->package_gram; ?></td>
                                        </tr>
                                  
                                    <tr id="no_of_item1" style="display:none">
                                        <td class="label"><span>Number of Items</span></td>
                                            <td id="no_of_item"><?php echo $product_attribute11->no_of_item; ?></td>
                                        </tr>
                                  
                                    <tr id="no_of_piece1" style="display:none">
                                        <td class="label"><span>Number of Pieces</span></td>
                                            <td id="no_of_piece"><?php echo $product_attribute11->no_of_piece; ?></td>
                                        </tr>
                                   
                                        <tr id="item_per_inner_pack1" style="display:none">
                                        <td class="label"><span>Items per Inner Pack</span></td>
                                            <td id="item_per_inner_pack"><?php echo $product_attribute11->item_per_inner_pack; ?></td>
                                        </tr>
                                   
                                        <tr id="inner_pack_per_master1" style="display:none">
                                        <td class="label"><span>Inner Packs Per Master Pack</span></td>
                                            <td id="inner_pack_per_master"><?php echo $product_attribute11->inner_pack_per_master; ?></td>
                                        </tr>
                                   
                                    <tr id="no_of_boxes1" style="display:none">
                                        <td class="label"><span>Number of Boxes</span></td>
                                            <td id="no_of_boxes"><?php echo $product_attribute11->no_of_boxes; ?></td>
                                        </tr>
                                      
                                    <tr id="bullet_points1" style="display:none">
                                        <td class="label"><span>Bullet Point</span></td>
                                            <td id="bullet_points"><?php echo $product_attribute11->bullet_points; ?></td>
                                        </tr>
                                    <!-- <?php  if($products->warranty_desc) { ?>
                                    <tr>
                                        <td class="label"><span>Warranty Description</span></td>
                                            <td><?php echo $products->warranty_desc; ?></td>
                                        </tr>
                                    <?php } ?> -->
                                    <!-- <tr>

                                        <td class="label"><span>Tags</span></td>

                                        <td class="value">

                                            <ul class="product-tags">

                                                <li><a href="#">Biotique</a></li>

                                                <li><a href="#">Body Shop</a></li>

                                                <li><a href="#">Cetaphil</a></li>

                                                

                                            </ul>

                                        </td>

                                    </tr> -->



                                </tbody>

                            </table>

                        </div>
					</div>
                    </div>

                </div>

            </div>

            <div class="tab-pane fade" id="tab-reviews">

                <div class="product-review-wrapper">

                    <span class="title"><?php if($product_review){ echo count($product_review);} else {echo "0";} ?>
                        reviews for Classic Steels</span>

                    <ul class="product-review-list">
                        <?php foreach ($product_review as $key => $product_reviews) {
                         ?>
                        <li>

                            <div class="product-review">

                                <div class="thumb"><img src="<?php echo $base_url_views; ?>/images/review/review-1.jpeg"
                                        alt=""></div>

                                <div class="content">

                                    <div class="star-rating">
                                        <input type="radio" id="<?php echo $product_reviews->id; ?>"
                                            name="<?php echo $product_reviews->user_name; ?>" value="5"
                                            <?php if($product_reviews->ratting == 5){echo "checked";} ?> />
                                        <label for="5-stars" class="star">&#9733;</label>
                                        <input type="radio" id="<?php echo $product_reviews->id; ?>"
                                            name="<?php echo $product_reviews->user_name; ?>" value="4"
                                            <?php if($product_reviews->ratting == 4){echo "checked";} ?> />
                                        <label for="4-stars" class="star">&#9733;</label>
                                        <input type="radio" id="<?php echo $product_reviews->id; ?>"
                                            name="<?php echo $product_reviews->user_name; ?>" value="3"
                                            <?php if($product_reviews->ratting == 3){echo "checked";} ?> />
                                        <label for="3-stars" class="star">&#9733;</label>
                                        <input type="radio" id="<?php echo $product_reviews->id; ?>"
                                            name="<?php echo $product_reviews->user_name; ?>" value="2"
                                            <?php if($product_reviews->ratting == 2){echo "checked";} ?> />
                                        <label for="2-stars" class="star">&#9733;</label>
                                        <input type="radio" id="<?php echo $product_reviews->id; ?>"
                                            name="<?php echo $product_reviews->user_name; ?>" value="1"
                                            <?php if($product_reviews->ratting == 1){echo "checked";} ?> />
                                        <label for="1-star" class="star">&#9733;</label>
                                    </div>

                                    <div class="meta">

                                        <h5 class="title"><?php echo $product_reviews->user_name; ?></h5>

                                        <span class="date"><?php
                            $order_date = strtotime( $product_reviews->added_date );
                                    echo $mysqldate = date( 'F d, Y', $order_date );?></span>

                                    </div>

                                    <p><?php echo $product_reviews->comment; ?></p>

                                </div>

                            </div>

                        </li>
                        <?php } ?>
                        <!-- <li>

                                <div class="product-review">

                                    <div class="thumb"><img src="<?php echo $base_url_views; ?>/images/review/review-2.jpeg" alt=""></div>

                                    <div class="content">

                                      <div class="star-rating">
  <input type="radio" id="5-stars" name="rating" value="5" />
  <label for="5-stars" class="star">&#9733;</label>
  <input type="radio" id="4-stars" name="rating" value="4" />
  <label for="4-stars" class="star">&#9733;</label>
  <input type="radio" id="3-stars" name="rating" value="3" />
  <label for="3-stars" class="star">&#9733;</label>
  <input type="radio" id="2-stars" name="rating" value="2" />
  <label for="2-stars" class="star">&#9733;</label>
  <input type="radio" id="1-star" name="rating" value="1" />
  <label for="1-star" class="star">&#9733;</label>
</div>

                                        <div class="meta">

                                            <h5 class="title">Scott James</h5>

                                            <span class="date">November 27, 2020</span>

                                        </div>

                                        <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. </p>

                                    </div>

                                </div>

                            </li>-->




                        <!--<li>

                                <div class="product-review">

                                    <div class="thumb"><img src="<?php echo $base_url_views; ?>/images/review/review-3.jpeg" alt=""></div>

                                    <div class="content">

                                      <div class="star-rating">
  <input type="radio" id="5-stars" name="rating" value="5" />
  <label for="5-stars" class="star">&#9733;</label>
  <input type="radio" id="4-stars" name="rating" value="4" />
  <label for="4-stars" class="star">&#9733;</label>
  <input type="radio" id="3-stars" name="rating" value="3" />
  <label for="3-stars" class="star">&#9733;</label>
  <input type="radio" id="2-stars" name="rating" value="2" />
  <label for="2-stars" class="star">&#9733;</label>
  <input type="radio" id="1-star" name="rating" value="1" />
  <label for="1-star" class="star">&#9733;</label>
</div>

                                        <div class="meta">

                                            <h5 class="title">Owen Christ</h5>

                                            <span class="date">November 27, 2020</span>

                                        </div>

                                        <p>Good Product!</p>

                                    </div>

                                </div>

                            </li>-->

                    </ul>

                    <span class="title">Add a review</span>

                    <div class="review-form">

                        <p class="note">Your email address will not be published. Required fields are marked *</p>

                        <form action="<?php echo $base_url ?>home/myreview" method="post" id="writerivewsss">
                            <input type="hidden" name="productid" id="productid" value="<?php echo $products->id; ?>" />
                            <input type="hidden" name="action" id="action" value="writereviw" />
                            <div class="row learts-mb-n30">

                                <div class="col-md-6 col-12 learts-mb-30"><input type="text" name="fname"
                                        value="<?php echo $user->fname; ?>" placeholder="Name *"></div>

                                <div class="col-md-6 col-12 learts-mb-30"><input type="email" name="email"
                                        value="<?php echo $user->email; ?>" readonly placeholder="Email *"></div>

                                <div class="col-12 learts-mb-10">

                                    <div class="form-rating">

                                        <span class="title">Your rating</span>

                                        <!--<span class="rating"><span class="star"></span></span>-->
                                        <div class="star-rating">
                                            <input id="star-5" type="radio" name="ratting" value="5" />
                                            <label for="star-5" title="5 stars">
                                                <i class="active fa fa-star" aria-hidden="true"></i>
                                            </label>
                                            <input id="star-4" type="radio" name="ratting" value="4" />
                                            <label for="star-4" title="4 stars">
                                                <i class="active fa fa-star" aria-hidden="true"></i>
                                            </label>
                                            <input id="star-3" type="radio" name="ratting" value="3" />
                                            <label for="star-3" title="3 stars">
                                                <i class="active fa fa-star" aria-hidden="true"></i>
                                            </label>
                                            <input id="star-2" type="radio" name="ratting" value="2" />
                                            <label for="star-2" title="2 stars">
                                                <i class="active fa fa-star" aria-hidden="true"></i>
                                            </label>
                                            <input id="star-1" type="radio" name="ratting" value="1" />
                                            <label for="star-1" title="1 star">
                                                <i class="active fa fa-star" aria-hidden="true"></i>
                                            </label>
                                        </div>

                                    </div>

                                </div>

                                <div class="col-12 learts-mb-30">
                                    <textarea id="comentario" name="review_msg" placeholder="Your Review *"></textarea>
                                </div>
                                <div id="errorrivew" class="alert-message valierror form-group"
                                    style="display:none;font-family: 'Lato', sans-serif !important;"><i
                                        class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                                <?php if($this->session->userdata('userid') == '') { ?>
                                <div class="col-12 text-center learts-mb-30"><a
                                        href="<?php echo $base_url; ?>login"><button type="button"
                                            class="btn btn-dark btn-outline-hover-dark">Submit</button></a></div>
                                <?php }else{ ?>
                                <div class="col-12 text-center learts-mb-30"><button type="button"
                                        onClick="writerivew();"
                                        class="btn btn-dark btn-outline-hover-dark">Submit</button></div>
                                <?php } ?>


                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>



    </div>

</div>

<!-- Single Products Infomation Section End -->







<!-- Recommended Products Section Start -->

<div class="section section-padding">

    <div class="container">



        <!-- Section Title Start -->

        <div class="section-title2 text-center">

            <h2 class="title">You Might Also Like</h2>

        </div>

        <!-- Section Title End -->



        <!-- Products Start -->

        <div class="product-carousel sp-list-pr">

            <?php $related_product = $this->home_model->get_related_product_by_category($products->id); 
                foreach ($related_product as $key => $related_products) {
                 $related_product_image = $this->home_model->get_productimage($related_products->id);
                    $related_product_price = $this->home_model->product_minprice($related_products->id); ?>

            <div class="col">

                <div class="product">

                    <div class="product-thumb">

                        <a href="<?php echo $base_url; ?>product/<?php echo $related_products->page_url; ?>"
                            class="image">

                            <?php if($related_product_image->image) { ?>

                            <img src="<?php echo $front_base_url; ?>/upload/products/large/<?php echo $related_product_image->image; ?>"
                                alt="<?php echo $related_product->name; ?>">
                            <?php } else { ?>
                            <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg"
                                alt="<?php echo $related_product->name; ?>">
                            <?php } ?></a>

                        </a>

                        <!--   <a href="wishlist.html" class="add-to-wishlist hintT-left" data-hint="Add to wishlist"><i class="far fa-heart"></i></a> -->

                    </div>
                    <?php $product_sizes = $this->home_model->product_size_by_price($related_product_price, $related_products->id); ?>

                    <input type="hidden" runat="server" name="pro_sizess" id="related_pro_size"
                        value="<?php echo $product_sizes; ?>">
                    <div class="product-info">

                        <h6 class="title"><a
                                href="<?php echo $base_url; ?>product/<?php echo $related_products->page_url; ?>"><?php echo $related_products->name; ?></a>
                        </h6>


                        <span class="price">

                            <i class="fa fa-inr" aria-hidden="true"></i> <?php echo $related_product_price; ?>

                        </span>

                        <div class="product-buttons">
                            <?php if($this->session->userdata('userid')) { ?>
                            <a href="javascript:void(0);"
                                onclick="addtowishlist('<?php echo $related_products->id;?>');"
                                class="product-button hintT-top" data-hint="Wishlist"><i class="fal fa-heart"></i></a>
                            <?php } else { ?>
                            <a href="<?php echo $base_url; ?>login" class="product-button hintT-top"
                                data-hint="Wishlist"><i class="fal fa-heart"></i></a>
                            <?php } ?>


                            <a href="javascript:void(0);"
                                onclick="addtocartlisting('<?php echo $related_products->id; ?>','<?php echo $product_sizes; ?>');"
                                class="product-button hintT-top" data-hint="Add to Cart"><i
                                    class="fal fa-shopping-cart"></i></a>



                        </div>





                    </div>

                </div>

            </div>

            <?php } ?>

            <!-- <div class="col">

                    <div class="product">

                        <div class="product-thumb">

                            <a href="product-details.html" class="image">

                               

                                <img src="<?php echo $base_url_views; ?>/images/product/also-like-2.jpg" alt="Product Image">

                               

                            </a>

                         

                        </div>

                        <div class="product-info">

                            <h6 class="title"><a href="product-details.html">Retinol 2.5%, + Vitamin E & Hyaluronic acid Face Serum 20ml</a></h6>

                          <span class="price">

                                <i class="fa fa-inr" aria-hidden="true"></i> 949.00

                            </span>

                        <div class="product-buttons">

                                <a href="wishlist.html" class="product-button hintT-top" data-hint="Wishlist"><i class="fal fa-heart"></i></a>

                                <a href="shopping-cart.html" class="product-button hintT-top" data-hint="Add to Cart"><i class="fal fa-shopping-cart"></i></a>

                               

                            </div>

                        </div>

                    </div>

                </div>



                <div class="col">

                    <div class="product">

                        <div class="product-thumb">

                            <a href="product-details.html" class="image">

                               

                                <img src="<?php echo $base_url_views; ?>/images/product/also-like-3.jpg" alt="Product Image">

                               

                            </a>

                          

                        </div>

                        <div class="product-info">

                            <h6 class="title"><a href="product-details.html">Tea Tree Mattifying Lotion 50ml</a></h6>

                          <span class="price">

                                <i class="fa fa-inr" aria-hidden="true"></i> 796.00

                            </span>

                        <div class="product-buttons">

                                <a href="wishlist.html" class="product-button hintT-top" data-hint="Wishlist"><i class="fal fa-heart"></i></a>

                                <a href="shopping-cart.html" class="product-button hintT-top" data-hint="Add to Cart"><i class="fal fa-shopping-cart"></i></a>

                               

                            </div>

                        </div>

                    </div>

                </div>



              <div class="col">

                    <div class="product">

                        <div class="product-thumb">

                            <a href="product-details.html" class="image">

                               

                                <img src="<?php echo $base_url_views; ?>/images/product/also-like-2.jpg" alt="Product Image">

                               

                            </a>

                          

                        </div>

                        <div class="product-info">

                            <h6 class="title"><a href="product-details.html">Retinol 2.5%, + Vitamin E & Hyaluronic acid Face Serum 20ml</a></h6>

                          <span class="price">

                                <i class="fa fa-inr" aria-hidden="true"></i> 949.00

                            </span>

                          <div class="product-buttons">

                                <a href="wishlist.html" class="product-button hintT-top" data-hint="Wishlist"><i class="fal fa-heart"></i></a>

                                <a href="shopping-cart.html" class="product-button hintT-top" data-hint="Add to Cart"><i class="fal fa-shopping-cart"></i></a>

                               

                            </div>

                        </div>

                    </div>

                </div>



            <div class="col">

                    <div class="product">

                        <div class="product-thumb">

                            <a href="product-details.html" class="image">

                               

                                <img src="<?php echo $base_url_views; ?>/images/product/also-like-1.jpg" alt="Product Image">

                               

                            </a>

                           

                        </div>

                        <div class="product-info">

                            <h6 class="title"><a href="product-details.html">Hello Aloe Skin Loving Facewash 75ml</a></h6>

                          <span class="price">

                                <i class="fa fa-inr" aria-hidden="true"></i> 293.00

                            </span>

                         <div class="product-buttons">

                                <a href="wishlist.html" class="product-button hintT-top" data-hint="Wishlist"><i class="fal fa-heart"></i></a>

                                <a href="shopping-cart.html" class="product-button hintT-top" data-hint="Add to Cart"><i class="fal fa-shopping-cart"></i></a>

                               

                            </div>

                        </div>

                    </div>

                </div> -->


        </div>

        <!-- Products End -->



    </div>

</div>
<div class="pswp" tabindex="-1" role="dialog" aria-hidden="true">



    <!-- Background of PhotoSwipe. 

         It's a separate element as animating opacity is faster than rgba(). -->

    <div class="pswp__bg"></div>



    <!-- Slides wrapper with overflow:hidden. -->

    <div class="pswp__scroll-wrap">



        <!-- Container that holds slides. 

            PhotoSwipe keeps only 3 of them in the DOM to save memory.

            Don't modify these 3 pswp__item elements, data is added later on. -->

        <div class="pswp__container">

            <div class="pswp__item"></div>

            <div class="pswp__item"></div>

            <div class="pswp__item"></div>

        </div>



        <!-- Default (PhotoSwipeUI_Default) interface on top of sliding area. Can be changed. -->

        <div class="pswp__ui pswp__ui--hidden">



            <div class="pswp__top-bar">



                <!--  Controls are self-explanatory. Order can be changed. -->



                <div class="pswp__counter"></div>



                <button class="pswp__button pswp__button--close" title="Close (Esc)"></button>



                <button class="pswp__button pswp__button--share" title="Share"></button>



                <button class="pswp__button pswp__button--fs" title="Toggle fullscreen"></button>



                <button class="pswp__button pswp__button--zoom" title="Zoom in/out"></button>



                <!-- Preloader demo https://codepen.io/dimsemenov/pen/yyBWoR -->

                <!-- element will get class pswp__preloader--active when preloader is running -->

                <div class="pswp__preloader">

                    <div class="pswp__preloader__icn">

                        <div class="pswp__preloader__cut">

                            <div class="pswp__preloader__donut"></div>

                        </div>

                    </div>

                </div>

            </div>



            <div class="pswp__share-modal pswp__share-modal--hidden pswp__single-tap">

                <div class="pswp__share-tooltip"></div>

            </div>



            <button class="pswp__button pswp__button--arrow--left" title="Previous (arrow left)">

            </button>



            <button class="pswp__button pswp__button--arrow--right" title="Next (arrow right)">

            </button>



            <div class="pswp__caption">

                <div class="pswp__caption__center"></div>

            </div>



        </div>



    </div>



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
                header_wishlist();

            } else {

                $("#success_profile1").css("display", "block");

                $("#success_profile1").addClass("success");

                $('#success_profile1').show().delay(0).fadeIn('slow');

                $('#success_profile1').hide().delay(2000).fadeOut('slow');

                $("#success_profile1").html("<i class='fa fa-check'></i>Product is already in your wishlist.");

            }

        }

    });

}
</script>

<script>
    function get_size_from_color(product_id, color_id) {
        $("#color_"+color_id).trigger( "click" );
    var url = "<?php echo $base_url; ?>cart/show_size_from_colour";
    $.ajax({
        url: url,
        type: 'post',
        data: 'product_id=' + product_id + '&color_id=' + color_id,
        success: function(msg) {
            // var new_data1 = JSON.parse(msg);
            $('#pro_color').val(color_id); 
           var new_data = JSON.parse(msg);

            var discount = "<?php echo $products->discount; ?>";
          var  selling = new_data.price - (new_data.price * (discount / 100));
            $('#product_price').html(new_data.price);
            $('#discount_product_price').html(Math.round(selling));
            // $('#pro_size').val(size_id);

            if(new_data.material != "") {
            $('#material1').css("display", "table-row");    
            $('#material').html(new_data.material);
        } 
            if(new_data.item_length != "") {
                $('#item_length1').css("display", "table-row");
            $('#item_length').html(new_data.item_length);
        } 
            if(new_data.item_width != "") {
                $('#item_width1').css("display", "table-row");
            $('#item_width').html(new_data.item_width);
        } 
            if(new_data.item_height != "") {
                $('#item_height1').css("display", "table-row");
            $('#item_height').html(new_data.item_height);
        } 
            if(new_data.item_weight_gram != "") {
                $('#item_weight_gram1').css("display", "table-row");
            $('#item_weight_gram').html(new_data.item_weight_gram);
        } 
            if(new_data.item_pck_length != "") {
                $('#item_pck_length1').css("display", "table-row");
            $('#item_pck_length').html(new_data.item_pck_length);
        } 
             if(new_data.item_pck_width != "") {
                $('#item_pck_width1').css("display", "table-row");
            $('#item_pck_width').html(new_data.item_pck_width);
        } 
             if(new_data.item_pck_height != "") {
                $('#item_pck_height1').css("display", "table-row");
            $('#item_pck_height').html(new_data.item_pck_height);
        } 
            if(new_data.package_gram != "") {
                $('#package_gram1').css("display", "table-row");
            $('#package_gram').html(new_data.package_gram);
        } 
             if(new_data.no_of_item != "") {
                $('#no_of_item1').css("display", "table-row");
            $('#no_of_item').html(new_data.no_of_item);
        } 
             if(new_data.no_of_piece != "") {
                $('#no_of_piece1').css("display", "table-row");
            $('#no_of_piece').html(new_data.no_of_piece);
        } 
             if(new_data.item_per_inner_pack != "") {
                $('#item_per_inner_pack1').css("display", "table-row");
            $('#item_per_inner_pack').html(new_data.item_per_inner_pack);
        } 
             if(new_data.inner_pack_per_master != "") {
                $('#inner_pack_per_master').css("display", "table-row");
            $('#inner_pack_per_master').html(new_data.inner_pack_per_master);
        } 
             if(new_data.no_of_boxes != "") {
                $('#no_of_boxes1').css("display", "table-row");
            $('#no_of_boxes').html(new_data.no_of_boxes);
        } 
            if(new_data.bullet_points != "") {
                $('#bullet_points1').css("display", "table-row");
            $('#bullet_points').html(new_data.bullet_points);
        }
           
        }
    });
}

function get_price_from_size(product_id, size_id, color) {
    var url = "<?php echo $base_url; ?>cart/show_price_ss";
    $.ajax({
        url: url,
        type: 'post',
        data: 'product_id=' + product_id + '&size_id=' + size_id + '&color=' + color,
        success: function(msg) {
            var new_data = JSON.parse(msg);

            var discount = "<?php echo $products->discount; ?>";
          var  selling = new_data.price - (new_data.price * (discount / 100));
            $('#product_price').html(new_data.price);
            $('#discount_product_price').html(Math.round(selling));
            $('#pro_size').val(size_id);

            if(new_data.material != "") {
            $('#material1').css("display", "table-row");    
            $('#material').html(new_data.material);
        } 
            if(new_data.item_length != "") {
                $('#item_length1').css("display", "table-row");
            $('#item_length').html(new_data.item_length);
        } 
            if(new_data.item_width != "") {
                $('#item_width1').css("display", "table-row");
            $('#item_width').html(new_data.item_width);
        } 
            if(new_data.item_height != "") {
                $('#item_height1').css("display", "table-row");
            $('#item_height').html(new_data.item_height);
        } 
            if(new_data.item_weight_gram != "") {
                $('#item_weight_gram1').css("display", "table-row");
            $('#item_weight_gram').html(new_data.item_weight_gram);
        } 
            if(new_data.item_pck_length != "") {
                $('#item_pck_length1').css("display", "table-row");
            $('#item_pck_length').html(new_data.item_pck_length);
        } 
             if(new_data.item_pck_width != "") {
                $('#item_pck_width1').css("display", "table-row");
            $('#item_pck_width').html(new_data.item_pck_width);
        } 
             if(new_data.item_pck_height != "") {
                $('#item_pck_height1').css("display", "table-row");
            $('#item_pck_height').html(new_data.item_pck_height);
        } 
            if(new_data.package_gram != "") {
                $('#package_gram1').css("display", "table-row");
            $('#package_gram').html(new_data.package_gram);
        } 
             if(new_data.no_of_item != "") {
                $('#no_of_item1').css("display", "table-row");
            $('#no_of_item').html(new_data.no_of_item);
        } 
             if(new_data.no_of_piece != "") {
                $('#no_of_piece1').css("display", "table-row");
            $('#no_of_piece').html(new_data.no_of_piece);
        } 
             if(new_data.item_per_inner_pack != "") {
                $('#item_per_inner_pack1').css("display", "table-row");
            $('#item_per_inner_pack').html(new_data.item_per_inner_pack);
        } 
             if(new_data.inner_pack_per_master != "") {
                $('#inner_pack_per_master').css("display", "table-row");
            $('#inner_pack_per_master').html(new_data.inner_pack_per_master);
        } 
             if(new_data.no_of_boxes != "") {
                $('#no_of_boxes1').css("display", "table-row");
            $('#no_of_boxes').html(new_data.no_of_boxes);
        } 
            if(new_data.bullet_points != "") {
                $('#bullet_points1').css("display", "table-row");
            $('#bullet_points').html(new_data.bullet_points);
        } 

        }
    });
}

function addtocart(id, type) {

    //  var qty=1;
    // var sizecode = 3;

    var qty = $('#pro_qty').val();
    if (qty == '') {
        $("#errorcontact").html("Please Select Qty !");
        $('#errorcontact').show().delay(0).fadeIn('show');
        $('#errorcontact').show().delay(2000).fadeOut('show');

        return false;
    }
    var colorcode = $('#pro_color').val();
    if (colorcode == '') {
        $("#errorcontact").html("Please Select Color !");
        $('#errorcontact').show().delay(0).fadeIn('show');
        $('#errorcontact').show().delay(2000).fadeOut('show');

        return false;
    }
    var sizecodes = "";
    // if (sizecodes == '') {
    //     $("#errorcontact").html("Please Select Size !");
    //     $('#errorcontact').show().delay(0).fadeIn('show');
    //     $('#errorcontact').show().delay(2000).fadeOut('show');

    //     //alert("Please Select Size !");
    //     return false;
    // }
    var customize_name_box = $('#chkYes')[0].checked;
    if (customize_name_box) {
        var customize_name = $('#customize_name').val();
    if (customize_name == '') {
        $("#errorcontact").html("Please Enter Customize Name !");
        $('#errorcontact').show().delay(0).fadeIn('show');
        $('#errorcontact').show().delay(2000).fadeOut('show');

        //alert("Please Select Size !");
        return false;
    }
    }

    var customiza_design_box = $('#chkYes1')[0].checked;
    if (customiza_design_box) {
        var customiza_design = $('#customiza_design').val();
    if (customiza_design == '') {
        $("#errorcontact").html("Please Enter Customize Design !");
        $('#errorcontact').show().delay(0).fadeIn('show');
        $('#errorcontact').show().delay(2000).fadeOut('show');

        //alert("Please Select Size !");
        return false;
    }
    }


    var url = "<?php echo $base_url; ?>cart/addtocart";
    $.ajax({
        url: url,
        type: 'post',
        data: 'product=' + id + '&qty=' + qty + '&sizecode=' + sizecodes + '&colorcode=' + colorcode + '&customize_name=' + customize_name + '&customiza_design=' + customiza_design,
        success: function(msg) {
            if (msg == 'incart') {

                $("#errorcontact").html("Product already in cart");
                $('#errorcontact').show().delay(0).fadeIn('show');
                $('#errorcontact').show().delay(2000).fadeOut('show');
                return false;
                /* alert('Out Of Stock'); */
            }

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
            }
        }
    });
}


function addtocartlisting(id, sizecodes) {

    var qty = 1;
    // var sizecodes = $("#related_pro_size").val();

    if (sizecodes == '') {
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
        data: 'product=' + id + '&qty=' + qty + '&sizecode=' + sizecodes,
        success: function(msg) {
            if (msg == 'incart') {

                $("#errorcontact").html("Product already in cart");
                $('#errorcontact').show().delay(0).fadeIn('show');
                $('#errorcontact').show().delay(2000).fadeOut('show');
                return false;
                /* alert('Out Of Stock'); */
            }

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
function writerivew() {
    var radios = document.getElementsByName("ratting");
    var formValid = false;

    var i = 0;
    while (!formValid && i < radios.length) {
        if (radios[i].checked) formValid = true;
        i++;
    }
    if (!formValid) {
        document.getElementById('errorrivew').innerHTML = " Please Select Rating ";
        $('#errorrivew').show().delay(0).fadeIn('show');
        $('#errorrivew').show().delay(2000).fadeOut('show');
        return formValid;
    }

    var ratting_comment = $('#comentario').val();

    if (ratting_comment == '') {
        document.getElementById('errorrivew').innerHTML = "Please Enter Your Review ";
        $('#errorrivew').show().delay(0).fadeIn('show');
        $('#errorrivew').show().delay(2000).fadeOut('show');
        return false;
    }
    $("#writerivewsss").submit();
}
</script>

<script>
 $(function() {
   $("input[name='customize_name_box']").click(function() {
     if ($("#chkYes").is(":checked")) {
       $("#dvPinNo").show();
     } else {
       $("#dvPinNo").hide();
     }
   });
 });

</script>

<script>
 $(function() {
   $("input[name='customiza_design_box']").click(function() {
     if ($("#chkYes1").is(":checked")) {
       $("#dvPinNo1").show();
     } else {
       $("#dvPinNo1").hide();
     }
   });
 });

</script>



