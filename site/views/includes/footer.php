<div class="footer3-section section section-fluid section-padding">
        <div class="container">
            <div class="row learts-mb-n40">

                <div class="col-xl-4 col-lg-5 col-12 learts-mb-40">
                    <div class="widget-contact">
                        <p class="email">arthomeluxuryhomedecor@gmail.com></p>
                        <p class="phone">(+91) 9925370017</p>
                 
                    </div>
                </div>

                <div class="col-xl-4 col-lg-7 col-12 learts-mb-40">
                    <div class="row row-cols-sm-3 row-cols-1 learts-mb-n40">
                        <div class="col learts-mb-40">
                            <ul class="widget-list">
                                <li><a href="<?php echo $base_url; ?>shop">New Arrival</a></li>
                              <li><a href="<?php echo $base_url; ?>about-us">About Us</a></li>
                                <li><a href="<?php echo $base_url; ?>contact">Contact</a></li>
								<li><a href="<?php echo $base_url; ?>login">Login</a></li>
                             
                            </ul>
                        </div>
                        <div class="col learts-mb-40">
                            <ul class="widget-list">
                               
                                <li><a href="<?php echo $base_url; ?>terms-conditions">Terms & Condition</a></li>
                                <li><a href="<?php echo $base_url; ?>privacy-policy">Privacy Policy</a></li>
                                <li><a href="<?php echo $base_url; ?>refund-policy">Refund policy</a></li>
                                <li><a href="<?php echo $base_url; ?>delivery-information">Shipping Policy</a></li>
                             
                            </ul>
                        </div>
                        <div class="col learts-mb-40">
                            <ul class="widget-list">
                                <!-- <li> <i class="fab fa-twitter"></i> <a href="#">Twitter</a></li> -->
                                <li> <i class="fab fa-facebook-f"></i> <a href="#">Facebook</a></li>
                                <li> <i class="fab fa-instagram"></i> <a href="#">Instagram</a></li>
                                <!-- <li> <i class="fab fa-youtube"></i> <a href="#">Youtube</a></li> -->
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-xl-4 col-12 learts-mb-40">
                    <h5 class="widget-title mb-2">Newsletter</h5>
					 <form id="subscribe_form" class="mc-form widget-subscibe2"
                    action="<?php echo $base_url; ?>home/newslatteremail" method="post">

                    <input id="mc-email" autocomplete="off" type="email" placeholder="Enter your e-mail address"
                        name="email_subscribe">
                    <div id="errorrsubscribe" class="alert-message valierror form-group"
                        style="display:none;font-family: 'Lato', sans-serif !important;"><i
                            class="fa fa-exclamation-triangle" aria-hidden="true"></i></div>
                    <button id="mc-submit" type="button" onClick="subscribe();" class="btn">subscribe</button>

                </form>
                   <!-- <form id="mc-form" class="mc-form widget-subscibe2" novalidate="true">
                        <input id="mc-email" autocomplete="off" type="email" placeholder="Enter your e-mail address" name="EMAIL">
                        <button id="mc-submit" class="btn">subscibe</button>
                    </form>-->
                    <!-- mailchimp-alerts Start -->
                    <div class="mailchimp-alerts text-centre">
                        <div class="mailchimp-submitting"></div><!-- mailchimp-submitting end -->
                        <div class="mailchimp-success text-success"></div><!-- mailchimp-success end -->
                        <div class="mailchimp-error text-danger"></div><!-- mailchimp-error end -->
                    </div><!-- mailchimp-alerts end -->
                </div>

            </div>
        </div>
    </div>




  <div class="footer3-bottom section section-fluid section-padding pt-0">
        <div class="container">
            <div class="row align-items-end learts-mb-n40">

                <div class="col-md-4 col-12 learts-mb-40 order-md-2" style="margin-bottom: 10px;">
                    <div class="widget-about text-center">
                        <img src="<?php echo $base_url_views;?>images/logo/logo-footer.png" alt="">
                    </div>
                </div>

                <div class="col-md-4 col-12 learts-mb-40 order-md-3">
                    <div class="widget-payment text-center text-md-right">
                        <img src="<?php echo $base_url_views;?>images/pay.png" alt="">
                    </div>
                </div>

                <div class="col-md-4 col-12 learts-mb-40 order-md-1">
                    <div class="widget-copyright">
                        <p class="copyright text-center text-md-left">&copy; 2021 Art Home Decor. All Rights Reserved</a></p>
                    </div>
                </div>

            </div>
        </div>
    </div>




<!-- Modal -->
<?php foreach ($order as $key => $orders_footer) {
        $order_item_list = $this->home_model->get_order_by_item($orders_footer->order_number);
        $delivery_address = $this->home_model->get_delivery_address($orders_footer->order_number);                                     ?>
<div class="modal fade" id="myModal1<?php echo $orders_footer->order_number; ?>" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>

            </div>
            <div class="modal-body">
                <div class="row learts-mb-n30">

                    <!-- Product Images Start -->
                    <div class="col-lg-6 col-12 learts-mb-30">
                        <div class="product-order-no">
                            <h3>Order Number #<?php echo $orders_footer->order_number; ?></h3>
                            </h3>
                            <h6>Placed on <?php $order_date = strtotime( $orders_footer->cdate );
                                    echo $mysqldate = date( 'l, F d, Y', $order_date );?></h6>
                            <?php foreach ($order_item_list as $key => $order_item_lists) {
                                        $product_image_footer = $this->home_model->get_productimage($order_item_lists->product_id);
                                      ?>
                            <div class="pro-p-d">
                                <div class="pro-img">
                                    <?php if($product_image_footer->image) { ?>
                                    <img src="<?php echo $front_base_url; ?>/upload/products/small/<?php echo $product_image_footer->image; ?>"
                                        alt="<?php echo $order_item_lists->order_item_name; ?>">
                                    <?php } else { ?>
                                    <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg"
                                        alt="<?php echo $order_item_lists->order_item_name; ?>">
                                    <?php } ?>

                                </div>
                                <div class="product-detna">
                                    <p><?php echo $order_item_lists->order_item_name; ?></p>
                                    <p>Quantity -<?php echo $order_item_lists->product_quantity; ?></p>
                                    <p><i class="fa fa-inr" aria-hidden="true"></i>
                                        <?php echo sprintf ("%.2f", $order_item_lists->product_item_price); ?></p>
                                </div>
                            </div>
                            <?php } ?>
                            <!-- <div class="pro-p-d">
                           <div class="pro-img">
                               <img src="<?php echo $base_url_views;?>images/product/cart-product-3.jpg">
                               
                           </div>
                           <div class="product-detna">
                               <p>Plum</p>
                               <p>Quantity - 2</p>
                               <p><i class="fa fa-inr" aria-hidden="true"></i> 560.00</p>
                           </div>
                           </div> -->
                        </div>

                    </div>
                    <!-- Product Images End -->

                    <!-- Product Summery Start -->
                    <div class="col-lg-6 col-12 overflow-hidden learts-mb-30">
                        <div class="product-deliver">
                            <h6>Delivered To</h6>
                            <p><?php echo $delivery_address->first_name; ?></p>
                            <p><?php echo $delivery_address->address1; ?>, <?php echo $delivery_address->city; ?>,
                                <?php echo $delivery_address->state; ?> <?php echo $delivery_address->post_code; ?></p>
                        </div>

                        <div class="pro-total">
                            <?php $subTotal = $this->home_Model->get_subtotal($orders_footer->order_id);?>
                            <p><span>Subtotal</span> : <i class="fa fa-inr" aria-hidden="true"></i>
                                <?php echo $subTotal; ?></p>
                            <p><span>Discount</span> : <i class="fa fa-inr" aria-hidden="true"></i>
                                <?php echo $orders_footer->coupondiscount; ?></p>
                            <p><span>Total</span> : <i class="fa fa-inr" aria-hidden="true"></i>
                                <?php echo $subTotal-$orders_footer->coupondiscount; ?></p>
                        </div>
                    </div>
                    <!-- Product Summery End -->

                </div>
            </div>

        </div>

    </div>
</div>
<?php } ?>

<!-- Modal -->

<div class="quickViewModal modal fade" id="quickViewModal">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <button class="close" data-dismiss="modal">&times;</button>

            <div class="row learts-mb-n30">



                <!-- Product Images Start -->

                <div class="col-lg-6 col-12 learts-mb-30">

                    <div class="product-images">

                        <div class="product-gallery-slider-quickview">

                            <div class="product-zoom"
                                data-image="<?php echo $base_url_views; ?>/images/product/single/1/product-zoom-1.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/single/1/product-1.jpg" alt="">

                            </div>

                            <div class="product-zoom"
                                data-image="<?php echo $base_url_views; ?>/images/product/single/1/product-zoom-2.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/single/1/product-2.jpg" alt="">

                            </div>

                            <div class="product-zoom"
                                data-image="<?php echo $base_url_views; ?>/images/product/single/1/product-zoom-3.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/single/1/product-3.jpg" alt="">

                            </div>

                            <div class="product-zoom"
                                data-image="<?php echo $base_url_views; ?>/images/product/single/1/product-zoom-4.jpg">

                                <img src="<?php echo $base_url_views; ?>/images/product/single/1/product-4.jpg" alt="">

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Product Images End -->



                <!-- Product Summery Start -->

                <div class="col-lg-6 col-12 overflow-hidden learts-mb-30">

                    <div class="product-summery customScroll">

                        <div class="product-ratings">

                            <span class="star-rating">

                                <span class="rating-active" style="width: 100%;">ratings</span>

                            </span>

                            <a href="#reviews" class="review-link">(<span class="count">3</span> customer reviews)</a>

                        </div>

                        <h3 class="product-title">Cleaning Dustpan & Brush</h3>

                        <div class="product-price">£38.00 – £50.00</div>

                        <div class="product-description">

                            <p>Easy clip-on handle – Hold the brush and dustpan together for storage; the dustpan edge
                                is serrated to allow easy scraping off the hair without entanglement. High-quality
                                bristles – no burr damage, no scratches, thick and durable, comfortable to remove dust
                                and smaller particles.</p>

                        </div>

                        <div class="product-variations">

                            <table>

                                <tbody>

                                    <tr>

                                        <td class="label"><span>Size</span></td>

                                        <td class="value">

                                            <div class="product-sizes">

                                                <a href="#">Large</a>

                                                <a href="#">Medium</a>

                                                <a href="#">Small</a>

                                            </div>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Color</span></td>

                                        <td class="value">

                                            <div class="product-colors">

                                                <a href="#" data-bg-color="#000000"></a>

                                                <a href="#" data-bg-color="#ffffff"></a>

                                            </div>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Quantity</span></td>

                                        <td class="value">

                                            <div class="product-quantity">

                                                <span class="qty-btn minus"><i class="ti-minus"></i></span>

                                                <input type="text" class="input-qty" value="1">

                                                <span class="qty-btn plus"><i class="ti-plus"></i></span>

                                            </div>

                                        </td>

                                    </tr>

                                </tbody>

                            </table>

                        </div>

                        <div class="product-buttons">

                            <a href="#" class="btn btn-icon btn-outline-body btn-hover-dark"><i
                                    class="fal fa-heart"></i></a>

                            <a href="#" class="btn btn-dark btn-outline-hover-dark"><i class="fal fa-shopping-cart"></i>
                                Add to Cart</a>

                            <a href="#" class="btn btn-icon btn-outline-body btn-hover-dark"><i
                                    class="fal fa-random"></i></a>

                        </div>

                        <div class="product-brands">

                            <span class="title">Brands</span>

                            <div class="brands">

                                <a href="#"><img src="<?php echo $base_url_views; ?>/images/brands/brand-3.png"
                                        alt=""></a>

                                <a href="#"><img src="<?php echo $base_url_views; ?>/images/brands/brand-8.png"
                                        alt=""></a>

                            </div>

                        </div>

                        <div class="product-meta mb-0">

                            <table>

                                <tbody>

                                    <tr>

                                        <td class="label"><span>SKU</span></td>

                                        <td class="value">0404019</td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Category</span></td>

                                        <td class="value">

                                            <ul class="product-category">

                                                <li><a href="#">Kitchen</a></li>

                                            </ul>

                                        </td>

                                    </tr>

                                    <tr>

                                        <td class="label"><span>Tags</span></td>

                                        <td class="value">

                                            <ul class="product-tags">

                                                <li><a href="#">handmade</a></li>

                                                <li><a href="#">learts</a></li>

                                                <li><a href="#">mug</a></li>

                                                <li><a href="#">product</a></li>

                                                <li><a href="#">learts</a></li>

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

                        </div>

                    </div>

                </div>

                <!-- Product Summery End -->



            </div>

        </div>

    </div>

</div>



<!-- JS

============================================ -->



<!-- Vendors JS -->

<script src="<?php echo $base_url_views; ?>/js/vendor/modernizr-3.6.0.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/vendor/jquery-3.4.1.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/vendor/jquery-migrate-3.1.0.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/vendor/bootstrap.bundle.min.js"></script>



<!-- Plugins JS -->

<script src="<?php echo $base_url_views; ?>/js/plugins/select2.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.nice-select.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/perfect-scrollbar.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/swiper.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/slick.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/mo.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.instagramFeed.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.ajaxchimp.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.countdown.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/imagesloaded.pkgd.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/isotope.pkgd.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.matchHeight-min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/ion.rangeSlider.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/photoswipe.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/photoswipe-ui-default.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.zoom.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/ResizeSensor.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.sticky-sidebar.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/product360.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.magnific-popup.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/jquery.scrollUp.min.js"></script>

<script src="<?php echo $base_url_views; ?>/js/plugins/scrollax.min.js"></script>



<!-- Use the minified version files listed below for better performance and remove the files listed above -->

<!-- <script src="assets/js/vendor/vendor.min.js"></script>

<script src="assets/js/plugins/plugins.min.js"></script> -->



<!-- Main Activation JS -->

<script src="<?php echo $base_url_views; ?>/js/main.js"></script>

<?php if($this->session->flashdata('contact_succsess') !=""){ ?>

<script>
jQuery(document).ready(function() {
    jQuery('#success_profile1').html("<?php echo $this->session->flashdata('contact_succsess'); ?>");

    jQuery('#success_profile1').show().delay(0).fadeIn('show');

    jQuery('#success_profile1').show().delay(6000).fadeOut('show');


});
</script>

<?php } ?>

<?php if($this->session->flashdata('L_strErrorMessage') !=""){ ?>

<script>
jQuery(document).ready(function() {
    jQuery('#errorcontact').html("<?php echo $this->session->flashdata('L_strErrorMessage'); ?>");

    jQuery('#errorcontact').show().delay(0).fadeIn('show');

    jQuery('#errorcontact').show().delay(6000).fadeOut('show');


});
</script>

<?php } ?>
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
</body>



</html>