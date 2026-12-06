<?php include("includes/header.php"); ?>

<div class="offcanvas-overlay"></div>



   



<!-- Shopping Cart Section Start -->

    <div class="section section-padding">

        <div class="container">

            <form class="cart-form" action="#">

                <table class="cart-wishlist-table table">

                    <thead>

                        <tr>

                            <th class="name" colspan="2">Product</th>

                            <th class="price">Price</th>

                            <th class="quantity">Quantity</th>

                            <th class="subtotal">Total</th>

                            <th class="remove">&nbsp;</th>

                        </tr>

                    </thead>

                    <tbody>
                        <?php 
                        $cart_subtotal=0;
                        foreach($this->cart->contents() as $items) {
                            // echo "<pre>"; print_r($items);
                            
                          $cart_subtotal = $cart_subtotal + $items['subtotal'];
                          ?>
                        <tr>
                            <?php  $product_page_url_cart = $this->footer->wishlist_product_list($items['id']); ?>
                            <td class="thumbnail"><a href="<?php echo $base_url; ?>product/<?php echo $product_page_url_cart->page_url; ?>"><?php if($items['options']['base_image']) { ?>
                                            <img src="<?php echo $front_base_url; ?>/upload/products/small/<?php echo $items['options']['base_image']; ?>" alt="<?php echo $items['name']; ?>">
                                        <?php } else { ?>
                                            <img src="<?php echo $base_url_views; ?>/images/product-noimage.jpg" alt="<?php echo $items['name']; ?>">
                                        <?php } ?></a></td>

                            <td class="name"> <a href="<?php echo $base_url; ?>product/<?php echo $product_page_url_cart->page_url; ?>"><?php echo $items['name']; ?></a></td>

                            <td class="price"><span><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $items['price']; ?></span></td>

                            <td class="quantity">

                                <div class="product-quantity">

                                    <span class="qty-btn minus"><i class="ti-minus" onclick="price_by_qty('minus', '<?php echo $items['price']; ?>', '<?php echo $items['rowid']; ?>');"></i></span>

                                    <input type="text" class="input-qty" id="qty_box<?php echo $items['rowid']; ?>" value="<?php echo $items['qty']; ?>">

                                    <span class="qty-btn plus"><i class="ti-plus" onclick="price_by_qty('plus', '<?php echo $items['price']; ?>', '<?php echo $items['rowid']; ?>');"></i></span>

                                </div>

                            </td>

                            <td class="subtotal"><span><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $items['subtotal']; ?></span></td>

                            <td class="remove"><a href="javascript:void(0);" onclick="removeproduct_ajax('<?php echo $items['rowid'];?>','<?php echo $base_url;?>');" class="btn">×</a></td>

                        </tr>
                    <?php } ?>
                        <!-- <tr>

                            <td class="thumbnail"><a href="product-details.html"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-2.jpg"></a></td>

                            <td class="name"> <a href="product-details.html">Earth Rhythm</a></td>

                            <td class="price"><span><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></td>

                            <td class="quantity">

                                <div class="product-quantity">

                                    <span class="qty-btn minus"><i class="ti-minus"></i></span>

                                    <input type="text" class="input-qty" value="1">

                                    <span class="qty-btn plus"><i class="ti-plus"></i></span>

                                </div>

                            </td>

                            <td class="subtotal"><span><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></td>

                            <td class="remove"><a href="#" class="btn">×</a></td>

                        </tr> -->

                        <!-- <tr>

                            <td class="thumbnail"><a href="product-details.html"><img src="<?php echo $base_url_views; ?>/images/product/cart-product-3.jpg"></a></td>

                            <td class="name"> <a href="product-details.html">Body Shop</a></td>

                            <td class="price"><span><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></td>

                            <td class="quantity">

                                <div class="product-quantity">

                                    <span class="qty-btn minus"><i class="ti-minus"></i></span>

                                    <input type="text" class="input-qty" value="1">

                                    <span class="qty-btn plus"><i class="ti-plus"></i></span>

                                </div>

                            </td>

                            <td class="subtotal"><span><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></td>

                            <td class="remove"><a href="#" class="btn">×</a></td>

                        </tr> -->

                    </tbody>

                </table>

                <div class="row justify-content-between mb-n3">

                    <div class="col-auto mb-3">

                        <div class="cart-coupon">

                            <input type="text" id="input-coupon" name="firstname" placeholder="Enter your coupon code" >
                            <button class="btn" type="button" onClick="coupancheck();"><i class="fal fa-gift"></i></button>
                            <div id="coupon_error" class="error alert-message valierror form-control" style="display:none; margin-bottom: 5px; width: 100%;"></div>
<div id="coupon_success" class="alert-message valierror form-control" style="display:none; margin-bottom: 5px; width: 100%;background:green;"></div>

                        </div>

                    </div>

                    <div class="col-auto">

                        <a class="btn btn-light btn-hover-dark mr-3 mb-3" href="<?php echo $base_url; ?>shop">Continue Shopping</a>

                        <!-- <button class="btn btn-dark btn-outline-hover-dark mb-3">Update Cart</button> -->

                    </div>

                </div>

            </form>

            <div class="cart-totals mt-5">

                <h2 class="title">Cart totals</h2>

                <table>

                    <tbody>

                        <tr class="subtotal">

                            <th>Subtotal</th>

                            <td><span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $cart_subtotal; ?></span></td>

                        </tr>
                        <?php $discountamount=0; if($this->session->userdata('coupancode') !=''){
                                $coupan_type=$this->session->userdata('coupanvalue'); 
                            if($coupan_type==0){ 
                                $discount=($this->cart->total()*$this->session->userdata('discount')/100);
                                $discountamount = $discount;
                             }
                             else{
                                $discountamount = $this->session->userdata('discount');
                             } 
                         }
                         $this->session->set_userdata("discount_amount",$discountamount); ?>
                         <tr class="subtotal">

                            <th>Discount</th>

                            <td><span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $discountamount; ?></span></td>

                        </tr>
                        <tr class="total">

                            <th>Total</th>

                            <td><strong><span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $totalamount=round($cart_subtotal-$discountamount); ?></span></strong></td>

                        </tr>

                    </tbody>

                </table>
                <?php if($this->session->userdata('userid')) { ?>
                <a href="<?php echo $base_url; ?>checkout" class="btn btn-dark btn-outline-hover-dark">Proceed to checkout</a>
            <?php } else { ?>
                <a href="<?php echo $base_url; ?>login" class="btn btn-dark btn-outline-hover-dark">Proceed to checkout</a>
            <?php } ?>

            </div>

        </div>



    </div>
    <div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=9925370017"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
<?php include("includes/footer.php"); ?>

<script type="text/javascript">
    function price_by_qty(data, price, rowid){
        var qtys = $('#qty_box'+rowid).val();
        var qty = parseInt(qtys);
        
        if(data=="minus") {
            qty = qty - 1;
        }
        if(data=="plus") {
            qty = qty + 1;
        }
       
        
        var url = "<?php echo $base_url; ?>cart/changeqty_ajax";
                    $.ajax({
                            url:url,
                            type:'post',
                            data:'rowid='+rowid+'&qty='+qty,
                            success:function(msg)
                                {
                                        if(msg==0){
                                            
                                           
                                            header_cart();
                                            $("#success_profile1").css("display","block");
                                            $("#success_profile1").addClass("success");
                                            $('#success_profile1').show().delay(0).fadeIn('slow');
                                            $('#success_profile1').hide().delay(2000).fadeOut('slow');
                                            $("#success_profile1").html("Qty updated successfully");
                                            // if(type==1)
                                            // {
                                           location.reload();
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

<script>
function coupancheck()  
{

        if ($("#input-coupon").val() == '')
                {
                    $("#coupon_error").html("Please Enter Coupon Code.");
                    $('#coupon_error').show().delay(0).fadeIn('show');
                    $('#coupon_error').show().delay(2000).fadeOut('show');
                        return false;
                }
                else
                {   
                    var minimum ='<?php echo $cart_subtotal; ?>';
                     $.ajax(
                     {
                         type: 'POST',
                         url: '<?php echo $base_url; ?>cart/couponcheck',
                         data: "coupon="+$("#input-coupon").val()+"&minimum="+minimum,
                         success: function(result)
                            {
                               if(result == 'invalid')
                                 {
                                    $("#coupon_error").html("Invalid Coupon Code.");
                                    $('#coupon_error').show().delay(1000).fadeIn('show');
                                    $('#coupon_error').show().delay(2000).fadeOut('show');
                                    $("#coupon_success").html("");
                                     return false;
                                 }else if (result == 'Already') {
                                     $("#coupon_error").html("Coupan Code Is Already Applied");
                                     $('#coupon_error').show().delay(1000).fadeIn('show');
                                     $('#coupon_error').show().delay(2000).fadeOut('show');
                                     $("#coupon_success").html("");
                                    return false;
                                 }else if(result == 'success'){
                                                //cartupdatetotal();
                                                $("#coupon_error").html("");
                                                $("#coupon_success").html("Coupon Code Apply Succsessfully");
                                                $('#coupon_success').show().delay(1000).fadeIn('show');
                                                $('#coupon_success').show().delay(2000).fadeOut('show');
                                                $("#input-coupon").val("");
                                                location.reload();
                                 }else{
                                     $("#coupon_error").html("Minimum order amount should be RS. "+result);
                                     $('#coupon_error').show().delay(1000).fadeIn('show');
                                     $('#coupon_error').show().delay(2000).fadeOut('show');
                                    $("#coupon_success").html("");
                                    return false; 
                                    }
                            }
                    });
                }
}
</script>