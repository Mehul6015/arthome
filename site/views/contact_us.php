<?php include("includes/header.php"); ?>

<style>
.alert-success {
    color: #3c763d;
    background-color: #dff0d8;
    border-color: #d6e9c6;
}

.alert-error {
    color: red;
    background-color: #dff0d8;
    border-color: red;
}

.alert {
    margin-bottom: 0;
}
</style>
<div class="offcanvas-overlay"></div>







<!-- Contact Information & Map Section Start -->

<div class="section section-padding">

    <div class="container">

        <!-- Section Title Start -->

        <div class="section-title2 text-center">

            <h2 class="title">Keep in touch with us</h2>

            <!-- <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quod itaque recusandae commodi mollitia facere iure nisi, laudantium quis quas perferendis a minus dolores.</p> -->

        </div>

        <!-- Section Title End -->



        <!-- Contact Information Start -->

     
		
		
		
		
		
		<div class="row row-cols-md-3 row-cols-1 learts-mb-n30">

                <div class="col learts-mb-30">
                    <div class="icon-box1">
                        <div class="inner">
                            <div class="icon"><i class="ti-mobile"></i></div>
                            <div class="content">
                                <h6 class="title">PHONE</h6>
                                <p><a href="tel:(+91) 9925370017">(+91) 9925370017</a></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col learts-mb-30">
                    <div class="icon-box1">
                        <div class="inner">
                            <div class="icon"><i class="ti-location-pin"></i></div>
                            <div class="content">
                                <h6 class="title">ADDRESS</h6>
                                <p>101&102 Sarovar plaza, near Gangotri circle, Nikol, Ahmedabad, Gujarat 382350</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col learts-mb-30">
                    <div class="icon-box1">
                        <div class="inner">
                            <div class="icon"><i class="ti-email"></i></div>
                            <div class="content">
                                <h6 class="title">EMAIL</h6>
                                <p><a href="mailto:@gmail.com">arthomeluxuryhomedecor@gmail.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        <!-- Contact Information End -->



        <!-- Contact Map Start -->
            <div class="row learts-mt-60">
                <div class="col">
               <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3671.4118454888567!2d72.66786711485001!3d23.045357921259406!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e87ba0623ef1d%3A0x8f7539b541feb3d3!2sART%20HOME%20LUXURY%20HOME%20DECOR!5e0!3m2!1sen!2sin!4v1629448145198!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
            <!-- Contact Map End -->



    </div>

</div>

<!-- Contact Information & Map Section End -->



<!-- Contact Form Section Start -->

<div class="section section-padding pt-0">

    <div class="container">

        <!-- Section Title Start -->

        <div class="section-title2 text-center">

            <h2 class="title">Send a message</h2>

        </div>

        <!-- Section Title End -->



        <div class="row">

            <div class="col-lg-8 col-12 mx-auto">

                <div class="contact-form">

                    <form id="contactForm" class="contact__form" method="post">
                        <div id="contact_success" class="alert alert-success contact__msg" style="display: none"
                            role="alert"></div>
                        <div id="contact_error" class="alert alert-error contact__msg" style="display: none"
                            role="alert"></div>
                        <div class="row learts-mb-n30">

                            <div class="col-md-6 col-12 learts-mb-30">
                                <input type="text" placeholder="Your Name *" name="name" id="name">
                            </div>

                            <div class="col-md-6 col-12 learts-mb-30">
                                <input type="email" placeholder="Email *" name="email" id="email">
                            </div>

                            <div class="col-12 learts-mb-30">
                                <textarea name="message" id="message" placeholder="Message"></textarea>
                            </div>

                            <div class="col-12 text-center learts-mb-30"><button type="button"
                                    class="btn btn-dark btn-outline-hover-dark"
                                    onclick="javascript:contact_validation();">Submit</button></div>

                        </div>

                    </form>

                    <!-- <p class="form-messege"></p> -->

                </div>

            </div>

        </div>



    </div>

</div>
<div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=9925370017"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
<!-- Contact Form Section End -->

<?php include("includes/footer.php"); ?>
<script>
function contact_validation() {
    var name = jQuery("#name").val();
    if (name == '') {
        jQuery('#contact_error').html("Please enter Name");
        jQuery('#contact_error').show().delay(0).fadeIn('show');
        jQuery('#contact_error').show().delay(2000).fadeOut('show');
        return false;
    }
    var email = jQuery("#email").val();
    if (email == '') {
        jQuery('#contact_error').html("Please enter Email Id");
        jQuery('#contact_error').show().delay(0).fadeIn('show');
        jQuery('#contact_error').show().delay(2000).fadeOut('show');
        return false;
    }
    var em = jQuery('#email').val();
    var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
    if (!filter.test(em)) {
        jQuery('#contact_error').html("Enter Valid Email Address.");
        jQuery('#contact_error').show().delay(0).fadeIn('show');
        jQuery('#contact_error').show().delay(2000).fadeOut('show');
        return false;
    }
    var message = jQuery("#message").val();
    if (message == '') {
        jQuery('#contact_error').html("Please Enter Message.");
        jQuery('#contact_error').show().delay(0).fadeIn('show');
        jQuery('#contact_error').show().delay(2000).fadeOut('show');
        return false;
    }

    var url = '<?php echo $base_url;?>home/contact_us_email';
    $.ajax({
        url: url,
        type: 'post',
        data: 'name=' + name + '&email=' + email + '&message=' + message,
        success: function(msg) {
            //console.log(msg);
            if (msg == "1") {
                jQuery('#contact_success').html(
                    "Thank you for contact us! Our team will contact you shortly!"
                );
                jQuery('#loading').hide();
                jQuery('#stop_loading').show();
                jQuery('#contact_success').show().delay(0).fadeIn('show');
                jQuery('#contact_success').show().delay(3000).fadeOut('show');
                jQuery('#name').val('');
                jQuery('#email').val('');
                jQuery('#message').val('');
                return false;
            } else {
                console.log("err");
            }

        }
    });
}
</script>