<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);">Edit Faq</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>faq/lists">Faq</a></li>
          <li class="crumb-trail">Edit Faq</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit Faq </span> </div>
            <div class="panel-body">
                      
<?php if($this->session->flashdata('L_strErrorMessage')) 
  { ?>
		  <div class="alert alert-success alert-dismissable">
                                        <i class="fa fa-check"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b> </b> <?php echo $this->session->flashdata('L_strErrorMessage'); ?>
                                    </div>     
  <?php }  ?>

<?php if($this->session->flashdata('flashError')!='') { ?>
<div class="alert alert-danger alert-dismissable">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b> </b> <?php echo $this->session->flashdata('flashError'); ?>
                                    </div>
<?php }  ?>

		<div id="validator"  class="alert alert-danger alert-dismissable" style="display:none;">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b> &nbsp; </b><span id="error_msg1"></span>
                                    </div>
    
            <div class="col-md-12">			
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>faq/edit/<?php echo $id; ?>" enctype="multipart/form-data">
			      <INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			      <INPUT TYPE="hidden" NAME="action" VALUE="edit_faq">

                <div class="form-group">
                  <label for="question">Question</label>
                  <textarea id="question" name="question" type="text" class="form-control" placeholder="Enter Question" ><?php echo $question; ?></textarea>
                </div>
                
                  <div class="form-group">
                        <label style="width:100%; margin:15px 0 5px;" for="name">Answer </label>
                        <textarea id="answer" name="answer" type="text" class="form-control" placeholder="Enter Answer" value=""/><?php echo $answer?></textarea>
                    </div>

                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Update" onclick="javascript:validate();return false;"/>
				          <a href="<?php echo $base_url;?>faq/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
                </div>
              </form>
            </div>
          </div>
        </div>
       </div> 
      </div>
    </div>
  </section>
  <!-- End: Content --> 
  
 <?php include('include/sidebar_right.php');?>
 </div>
<!-- End #Main --> 
<?php include('include/footer.php')?>
       
<script>
	function validate()
    {
        // var question = $("#question").val();
        // if(question == '')
        // {
		// 	$("#error_msg1").html("Please Enter Question.");
		// 	$("#validator").css("display","block");
		// 	return false;
		// } 

		// var answer = $("#answer").val();
		// if(answer == ''){
		// 	$("#error_msg1").html("Please Enter Answer.");
		// 	$("#validator").css("display","block");
		// 	return false;
		// }
		$('#form').submit();
	}

	 	function numbersonly(e)
         {
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ //if the key isn't the backspace key (which we should allow)
			 if (unicode < 45 || unicode > 57) //if not a number
				return false //disable key press
		}
	}
</script>  

<script src="<?php echo $base_url_views; ?>/ckeditor/ckeditor.js"></script>
<script>
    CKEDITOR.replace('answer',
        {
            filebrowserBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html',
            filebrowserImageBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Images',
            filebrowserFlashBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Flash',
            filebrowserUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
            filebrowserImageUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
            filebrowserFlashUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
        });
</script>

<?php include('include/footer.php');?>

		<link href="<?php echo $base_url_views; ?>css/fSelect.css" rel="stylesheet">
		<link href="<?php echo $base_url_views; ?>css/mediaBoxes.css" rel="stylesheet">
		<script src="<?php echo $base_url_views; ?>js/fSelect.js"></script>
		<script src="<?php echo $base_url_views; ?>js/jquery.mediaBoxes.dropdown.js"></script>
		<script src="<?php echo $base_url_views; ?>js/jquery.mediaBoxes.js"></script>
		<script>
				$('.multiple-select').fSelect();
				$('.fs-label').html('Select Product');
		</script>
</body>
</html>