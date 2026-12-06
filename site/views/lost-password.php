<?php include("includes/header.php"); ?>

<div class="offcanvas-overlay"></div>


<!-- Lost Password Section Start -->

    <div class="section section-padding">

        <div class="container">



            <div class="lost-password">

                <p>Lost your password? Please enter your username or email address. You will receive a link to create a new password via email.</p>

                <form action="<?php echo $base_url;?>home/forgot_password" method="post" enctype="multipart/form-data" id="change-password1">
                    <input type="hidden" name="action" value="forgot_pass">
                   

                    <div class="row learts-mb-n30">

                        <div class="col-12 learts-mb-30">

                            <label for="userName">Username or email</label>

                            <input id="userName" name="login_email" type="text">

                        </div>
                        
            <span id="error_msg" class="error alert-message valierror " style="display:none;margin-bottom:15px;"></span> 
                        <div class="col-12 text-center learts-mb-30">

                            <button onClick="forgotpassword(); return false;" class="btn btn-dark btn-outline-hover-dark">reset password</button>

                        </div>

                    </div>

                </form>

            </div>



        </div>



    </div>
    <?php include("includes/footer.php"); ?>

    <script type="text/javascript">

    function forgotpassword(){ 

    

    var email = jQuery("#userName").val();

      if(email == ''){

        jQuery('#error_msg').html("Please enter Email Id");   

        jQuery('#error_msg').show().delay(0).fadeIn('show');

        jQuery('#error_msg').show().delay(2000).fadeOut('show');

        return false;

    }

    

    var em = jQuery('#userName').val();

    var filter = /^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

    if (!filter.test(em)) {

      jQuery('#error_msg').html("Enter Valid Email Address.");

      jQuery('#error_msg').show().delay(0).fadeIn('show');

      jQuery('#error_msg').show().delay(2000).fadeOut('show');

      return false;

  }

    

    var url ='<?php echo $base_url; ?>home/checkemailid';

    $.ajax({

    url:url,

    type:'post',

    data:'email='+email,

    success:function(msg)

    {

        

        if(msg =="1"){  

        $('#error_msg').html("Please enter Correct Email & Password");

        $('#error_msg').show().delay(0).fadeIn('show');

        $('#error_msg').show().delay(2000).fadeOut('show');

            return false;   

        }

        else{

        $('#change-password1').submit(); 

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