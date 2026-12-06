<?php include("includes/header.php"); ?>

<div class="offcanvas-overlay"></div>



   



  <!-- Order Tracking Section Start -->

    <div class="section section-padding">

        <div class="container">



            <div class="order-tracking">

                <p>To track your order please enter your Order Number in the box below and press the "Track" button. This was given to you on your order status.</p>

               <form id="order-status-form" class="styled sticky" action="<?php echo $base_url; ?>order-tracking" method="post" data-spacing="0">

                    <div class="row learts-mb-n30">

                        <div class="col-12 learts-mb-30">

                            <label for="orderID">Order Number</label>

                            <input id="orderID" type="text" value="<?php echo $id; ?>" name="order_status"  placeholder="Enter your Order number.">

                        </div>

                        <!-- <div class="col-12 learts-mb-30">

                            <label for="billingEmail">Billing email</label>

                            <input id="billingEmail" type="text" placeholder="Email you used during checkout.">

                        </div> -->
                        <div class="col-12 text-center learts-mb-30">
                        	<span id="error_msg" class="error alert-message valierror " style="display:none;margin-bottom:15px;"></span>
                        </div>

                        <div class="col-12 text-center learts-mb-30">

                            <button type="button" onclick="get_order();" class="btn btn-dark btn-outline-hover-dark">Track</button>

                        </div>

                    </div>


                </form>
                <?php if($order_status != "") { ?>
				<div class="col-12 text-center learts-mb-30">
                    <h3>Order Id <span>#<?php echo $order_status->order_number; ?></span></h3>
                </div>
                <div class="col-12 text-center learts-mb-30">
                    <h3>Order Status <span>: <?php if ($order_status->order_status=="C"){echo "Cancel";}
                    if ($order_status->order_status=="P"){echo "Pending";}
                    if ($order_status->order_status=="K"){echo "Packed";}
                    if ($order_status->order_status=="S"){echo "Shipped";}
                    if ($order_status->order_status=="O"){echo "Out For Delivery";}
                    if ($order_status->order_status=="D"){echo "Delivered";}
                     ?></span></h3>
                </div>
            <?php } ?>
                <!-- <div class="col-12 text-center learts-mb-30">
                    <h3>Order Status <span>#<?php if ($order_status->order_status=="C"){echo "Cancel";}
                    if ($order_status->order_status=="P"){echo "Pending";} ?></span></h3>
                </div> -->
            </div>



        </div>



    </div>
    <?php include("includes/footer.php"); ?>

    <script type="text/javascript">
    	function get_order() {

    		var email = jQuery("#orderID").val();

      if(email == ''){


        jQuery('#error_msg').html("Please enter Order Id");   

        jQuery('#error_msg').show().delay(0).fadeIn('show');

        jQuery('#error_msg').show().delay(2000).fadeOut('show');

        return false;

    }

        $('#order-status-form').submit(); 


       


    	}
    </script>