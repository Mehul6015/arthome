<?php include("includes/header.php"); ?>
<div class="offcanvas-overlay"></div>



   

 <!-- Login & Register Section Start -->

    <div class="section section-padding">

        <div class="container">

            <div class="row no-gutters">

               

                <div class="col-lg-6" style="    margin: 0 auto;">

                    <div class="user-login-register" style="    background-color: #f8f9fa;">

                        <div class="login-register-title">

                            <h2 class="title">Register</h2>

                            <p class="desc">If you don’t have an account, register now!</p>

                        </div>

                        <div class="login-register-form">

                            <form id="registerfor"  action="<?php echo $base_url;?>home/signup" enctype="multipart/form-data" method="post">
                                <input type="hidden" name="action" value="registration">
                                <div class="row learts-mb-n50">

                                   <div class="col-12 learts-mb-50">

                                        <input type="name" id="name" name="name" placeholder="Name">

                                    </div>

									  <div class="col-12 learts-mb-50">

                                        <input type="email" id="register_email" name="register_email" placeholder="Email address">

                                    </div>

									 <div class="col-12 learts-mb-50">

                                        <input type="phone" id="register_mobile" name="register_mobile" placeholder="Phone no">

                                    </div>

                                    <div class="col-12 learts-mb-50">

                                        <input type="password" id="register_password" name="register_password" placeholder="Password"></div>

										 <div class="col-12 learts-mb-50">

                                        <input type="password" id="conf_password" name="conf_password" placeholder="Confirm Password"></div>

                                        <div class="col-12 text-center learts-mb-50">
                                            <span id="error_msg1" class="error alert-message valierror " style="display:none;margin-bottom:15px;"></span>
                                        </div>

                                    <div class="col-12 text-center learts-mb-50">

                                        <button onclick="javascript:register();return false;" class="btn btn-dark btn-outline-hover-dark">Register</button>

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

                </div>

            </div>



        </div>



    </div>
    <?php include("includes/footer.php"); ?>

    <script>







    function register(){



        var fname = $("#name").val();

        if(fname == ''){

            $("#error_msg1").html("Please Enter Name.");

            $('#error_msg1').show().delay(0).fadeIn('show');

            $('#error_msg1').show().delay(2000).fadeOut('show');

            return false;

        }


        var email = jQuery("#register_email").val();

      if(email == ''){


        jQuery('#error_msg1').html("Please enter Email Id");   


        jQuery('#error_msg1').show().delay(0).fadeIn('show');

        jQuery('#error_msg1').show().delay(2000).fadeOut('show');

        return false;

    }


    var em = jQuery('#register_email').val();


    var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

    if (!filter.test(em)) {


      jQuery('#error_msg1').html("Enter Valid Email Address.");

      jQuery('#error_msg1').show().delay(0).fadeIn('show');


      jQuery('#error_msg1').show().delay(2000).fadeOut('show');

      return false;

  }


 
    var mobile_number = jQuery("#register_mobile").val();

    if(mobile_number == ''){

      jQuery('#error_msg1').html("Please enter Mobile Number");    

      jQuery('#error_msg1').show().delay(0).fadeIn('show');


      jQuery('#error_msg1').show().delay(2000).fadeOut('show');

      return false;


    }


    var em = $("#register_mobile").val();


    var filter = /^([0-9]{10})+$/;


    if (!filter.test(em)){  


      $("#error_msg1").html("Mobile number must be 10 digit .");

      $('#error_msg1').show().delay(0).fadeIn('show');

      $('#error_msg1').show().delay(2000).fadeOut('show');


      return false;

    }


        var url = '<?php echo $base_url;?>home/checkmobile';

        $.ajax({


            url:url,

            type:'post',


            data:'mobile='+mobile_number+'&email='+email,

            success:function(msg)

            {


                if(msg == "0"){

                    $("#error_msg1").html("Mobile No or Email Already Exists.");

                    $('#error_msg1').show().delay(0).fadeIn('show');

                    $('#error_msg1').show().delay(2000).fadeOut('show');


                    $('email').val('');
                    return false;


                }

        var regpassword = $("#register_password").val();

        if(regpassword == ''){

            $("#error_msg1").html("Please Enter Password.");

            $('#error_msg1').show().delay(0).fadeIn('show');

            $('#error_msg1').show().delay(2000).fadeOut('show');

            return false;

        }


        var confassword = $("#conf_password").val();

        if(confassword == ''){

            $("#error_msg1").html("Please Enter Re-Password.");

            $('#error_msg1').show().delay(0).fadeIn('show');

            $('#error_msg1').show().delay(2000).fadeOut('show');

            return false;

        }

        if(confassword != regpassword ){


            $("#error_msg1").html("Password And Conform Password Not Match.");

            $('#error_msg1').show().delay(0).fadeIn('show');

            $('#error_msg1').show().delay(2000).fadeOut('show');


            return false;


        }



                $('#registerfor').submit();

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