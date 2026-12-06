<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);">Edit Earthwear Enhancer</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>accessories/lists">Earthwear Enhancer</a></li>
          <li class="crumb-trail">Edit Earthwear Enhancer</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit Earthwear Enhancer </span> </div>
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
			
      <form role="form" id="form" method="post" action="<?php echo $base_url;?>accessories/edit/<?php echo $id; ?>" enctype="multipart/form-data">
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_accessories">

      <div class="form-group">
                  <label for="title">Title</label>
                  <input id="title" name="title" type="text" class="form-control" placeholder="Enter Title" value="<?php echo $title; ?>"/>
                </div>
            
				<div class="form-group">
                  <label for="image">Image (size : 564px X 297px) </label>
                  <input id="image" name="image" type="file" class="form-control" placeholder="Enter Select Image"  />
				  <img height="50" width="50" src="<?php echo $front_base_url; ?>upload/accessories/<?php echo $image; ?>">
                </div>

                <div class="form-group">
					<label for="name">Description </label>
					</div>
					<textarea rows="5" cols="150" id="description" name="description" type="text" class="form-control" placeholder="Enter Description" value=""/><?php echo $description?></textarea>

                    <div class="form-group">
                     <label  for="country">URL</label>
                     <input id="url" name="url" type="text" class="form-control" placeholder="Enter URL" value="<?php echo $url;?>"/>
                 </div>

                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Update" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>accessories/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
      var title = $("#title").val();
		if(title == '')
        {
			$("#error_msg1").html("Please Enter Title.");
			$("#validator").css("display","block");
			return false;
		}

       /* var image = $("#image").val();
		if(image == '')
        {
			$("#error_msg1").html("Please Select Image.");
			$("#validator").css("display","block");
			return false;
		}*/

    	var description = $("#description").val();
		if(description == '')
        {
			$("#error_msg1").html("Please Enter Description.");
			$("#validator").css("display","block");
			return false;
		}

    	var url = $("#url").val();
		if(url == '')
        {
			$("#error_msg1").html("Please Enter Url.");
			$("#validator").css("display","block");
			return false;
		}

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