<?php include("includes/header.php"); ?>

<div class="offcanvas-overlay"></div>


 <!-- Login & Register Section Start -->

    <div class="section section-padding">

        <div class="container">

            <div class="row no-gutters">

                <div class="col-lg-6" style="    margin: 0 auto;">

                    <div class="user-login-register bg-light">

                        <div class="login-register-title">

                            <h2 class="title">Login</h2>

                            <p class="desc">Great to have you back!</p>

                        </div>

                        <div class="login-register-form">

                            <form action="<?php echo $base_url;?>home/signin" method="post" id="login_form1" >
								<?php $this->session->set_userdata('redirect_url',$_SERVER['HTTP_REFERER']); ?>


                                    <input type="hidden" name="action" value="login">

                                <div class="row learts-mb-n50">

                                    <div class="col-12 learts-mb-50">

                                        <input type="email" name="login_email" id="login_email" placeholder="Email address">

                                    </div>

                                    <div class="col-12 learts-mb-50">

                                        <input type="password" name="login_password" id="login_password" placeholder="Password"></div>

                                        <div class="col-12 text-center learts-mb-50">
                                        <span id="error_msg" class="error alert-message valierror " style="display:none;margin-bottom:15px;"></span>
                                        </div>
                                    <div class="col-12 text-center learts-mb-50">

                                        <button onClick="logins(); return false;" class="btn btn-dark btn-outline-hover-dark">login</button>

                                    </div>

                                    <div class="col-12 learts-mb-50">

                                        <div class="row learts-mb-n20">

                                            <!--<div class="col-12 learts-mb-20">

                                                <div class="form-check">

                                                    <input type="checkbox" class="form-check-input" id="rememberMe">

                                                    <label class="form-check-label" for="rememberMe">Remember me</label>

                                                </div>

                                            </div>-->

                                            <div class="col-12 learts-mb-20">

                                                <a href="<?php echo $base_url; ?>lost-password" class="fw-400">Lost your password?</a>

                                            </div>

										

											

                                        </div>

                                    </div>

									

									<!-- <div class="social-login">

									<div class="col-md-12">

									<p>OR Sign in with social account</p>

                                          <div class="col-md-6 social-sp">

										  <div class="login-det-f">

										  <a href="#"><i class="fa fa-facebook" aria-hidden="true"></i>Login With Facebook</a>

										  </div>

										  </div>   



										     <div class="col-md-6 social-sp">

										  <div class="login-det-g">

										  <a href="#"><i class="fa fa-google" aria-hidden="true"></i>Login With Google</a>

										  </div>

										  </div>   

  										  

												

                                            </div>

											</div> -->

										

                                </div>

                            </form>

                        </div>

                    </div>

					

						<div class="reg-page">

											<div class="col-md-12">

											<h6>New Customers</h6>

<p>Creating an account has many benefits: check out faster, keep more than one address, track orders and more.</p>

<a href="<?php echo $base_url; ?>register" class="btn btn-dark btn-outline-hover-dark">Create Account</a>

											</div>

									</div>

					

					

					

                </div>

				

				<div class="">

				

				</div>

             

            </div>



        </div>



    </div>
    <?php include("includes/footer.php"); ?>

    <script type="text/javascript">



    function logins(){ 

    var email = jQuery("#login_email").val();

      if(email == ''){


        jQuery('#error_msg').html("Please enter Email Id");   

        jQuery('#error_msg').show().delay(0).fadeIn('show');

        jQuery('#error_msg').show().delay(2000).fadeOut('show');

        return false;

    }

    var em = jQuery('#login_email').val();


    var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

    if (!filter.test(em)) {

      jQuery('#error_msg').html("Enter Valid Email Address.");

      jQuery('#error_msg').show().delay(0).fadeIn('show');

      jQuery('#error_msg').show().delay(2000).fadeOut('show');

      return false;

  }


        var password = $("#login_password").val();

    if(password == ''){


        $('#error_msg').html("Please enter Password");

        $('#error_msg').show().delay(0).fadeIn('show');

        $('#error_msg').show().delay(2000).fadeOut('show');

        return false;

    }


    var url ='<?php echo $base_url; ?>home/checlogin';

    $.ajax({

    url:url,

    type:'post',

    data:'email='+email+'&password='+password,

    success:function(msg)


    {


        if(msg =="0"){  


        $('#error_msg').html("Please enter Correct Email & Password");


        $('#error_msg').show().delay(0).fadeIn('show');


        $('#error_msg').show().delay(2000).fadeOut('show');


            return false;   

        }


        else{


        $('#login_form1').submit(); 


        }

    }

  });

}

</script>


<?php if($this->session->flashdata('contact_succsess') !=""){ ?>


<script>    

    jQuery(document).ready(function(){

    jQuery('#success_profile1').html("<?php echo $this->session->flashdata('contact_succsess'); ?>");

    jQuery('#success_profile1').show().delay(0).fadeIn('show');

    jQuery('#success_profile1').show().delay(6000).fadeOut('show');

});

</script>



<?php } ?>