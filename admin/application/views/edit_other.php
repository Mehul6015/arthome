<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);">Edit System</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>other/lists">System</a></li>
          <li class="crumb-trail">Edit System</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit System </span> </div>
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
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>other/edit/<?php echo $id; ?>" enctype="multipart/form-data">
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_other">
                
                <div class="form-group col-md-6">
                  <label style="width:100%; margin:15px 0 5px;" for="image">Image 1 </label>
                  <input id="image" name="image" type="file" class="form-control" value=""/>
          <img src="<?php echo $front_base_url; ?>upload/system/large/<?php echo $image; ?>" height="50" width="50">
                </div>

                

                <div class="form-group col-md-6">
                  <label style="width:100%; margin:15px 0 5px;" for="image">Image 2</label>
                  <input id="image" name="image1" type="file" class="form-control" value=""/>
          <img src="<?php echo $front_base_url; ?>upload/system/medium/<?php echo $image1; ?>" height="50" width="50">
                </div>
                <div class="form-group col-md-6">
                  <label for="title">Url1</label>
                  <input id="title" name="title" type="text" class="form-control" placeholder="Enter Purchase Amount" value="<?php echo $title; ?>"/>
                </div>

				<div class="form-group col-md-6">
          <label for="title">Url2</label>
                  <input id="purchase_point" name="purchase_point" type="text" class="form-control" placeholder="Enter Purchase Point" value="<?php echo $purchase_point; ?>"/>
                  <!-- <label for="image">Image (size : 564px X 297px)</label>
                  <input id="image" name="image" type="file" class="form-control" placeholder="Enter Select Image"  />
				  <img height="50" width="50" src="<?php echo $front_base_url; ?>upload/other/<?php echo $image; ?>"> -->
                <!-- </div>
                <div class="form-group col-md-6">
                  <label for="title">Used Point</label>
                  <input id="used_point" name="used_point" type="text" class="form-control" placeholder="Enter Used Point" value="<?php echo $used_point; ?>"/>
                </div>
                 -->
                <!-- <div class="form-group">
					<label for="name">Description </label>
					</div>
					<textarea rows="5" cols="150" id="description" name="description" type="text" class="form-control" placeholder="Enter Description" value=""/><?php echo $description?></textarea>
 -->
                <!--     <div class="form-group col-md-6">
                     <label  for="country">Used Amount</label>
                     <input id="url" name="url" type="text" class="form-control" placeholder="Enter Used Amount" value="<?php echo $url;?>"/>
                 </div> -->

                 
                

                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Update" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>other/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
			$("#error_msg1").html("Please Enter Purchase Amount.");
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