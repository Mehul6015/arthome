<?php include("includes/header.php"); ?>

<div class="offcanvas-overlay"></div>



   



 <!-- Wishlist Section Start -->

    <div class="section section-padding">

        <div class="container">

            <form class="cart-form" action="#">

                <table class="cart-wishlist-table table">

                    <thead>

                        <tr>

                            <th class="name" colspan="2">Product</th>

                            <th class="price">Unit Price</th>

                            <th class="add-to-cart">&nbsp;</th>

                            <th class="remove">&nbsp;</th>

                        </tr>

                    </thead>

                    <tbody>
                        <?php foreach ($wishlist as $key => $wishlists) {

                           $wishlist_product = $this->home_model->wishlist_productlist($wishlists->pid);
                           
                           $product_image = $this->home_model->get_productimage($wishlist_product->id);
                                $product_price = $this->home_model->product_minprice($wishlist_product->id);
                         ?>

                        <tr>

                            <td class="thumbnail"><a href="<?php echo $base_url; ?>product/<?php echo $wishlist_product->page_url; ?>"><?php if($product_image->image) { ?>
                                            <img src="<?php echo $front_base_url; ?>/upload/products/large/<?php echo $product_image->image; ?>" alt="<?php echo $products->name; ?>">
                                        <?php } else { ?>
                                            <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg" alt="<?php echo $products->name; ?>">
                                        <?php } ?></a></td>

                            <td class="name"> <a href="<?php echo $base_url; ?>product/<?php echo $wishlist_product->page_url; ?>"><?php echo $wishlist_product->name; ?></a></td>

                            <td class="price"><span><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $product_price; ?></span></td>

                            <td class="add-to-cart"><a href="<?php echo $base_url; ?>product/<?php echo $wishlist_product->page_url; ?>" class="btn btn-light btn-hover-dark"><i class="fal fa-shopping-cart mr-2"></i>Add to Cart</a></td>

                            <td class="remove"><a href="<?php echo $base_url; ?>remove-wishlist/<?php echo $wishlist_product->id; ?>" class="btn">×</a></td>

                        </tr>
                    <?php } ?>
                        <!-- <tr>

                            <td class="thumbnail"><a href="product-details.html"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-2.jpg"></a></td>

                            <td class="name"> <a href="product-details.html">Earth Rhythm</a></td>

                            <td class="price"><span><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></td>

                            <td class="add-to-cart"><a href="shopping-cart.html" class="btn btn-light btn-hover-dark"><i class="fal fa-shopping-cart mr-2"></i>Add to Cart</a></td>

                            <td class="remove"><a href="#" class="btn">×</a></td>

                        </tr>

                        <tr>

                            <td class="thumbnail"><a href="product-details.html"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-3.jpg"></a></td>

                            <td class="name"> <a href="product-details.html">Body Shop</a></td>

                            <td class="price"><span><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></td>

                            <td class="add-to-cart"><a href="shopping-cart.html" class="btn btn-light btn-hover-dark"><i class="fal fa-shopping-cart mr-2"></i>Add to Cart</a></td>

                            <td class="remove"><a href="#" class="btn">×</a></td>

                        </tr> -->

                    </tbody>

                </table>

                <div class="row">

                    <div class="col text-center mb-n3">

                        <a class="btn btn-light btn-hover-dark mr-3 mb-3" href="<?php echo $base_url; ?>shop">Continue Shopping</a>

                        <a class="btn btn-dark btn-outline-hover-dark mb-3" href="<?php echo $base_url; ?>cart">View Cart</a>

                    </div>

                </div>

            </form>

        </div>



    </div>
    <div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=9925370017"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
<?php include("includes/footer.php"); ?>