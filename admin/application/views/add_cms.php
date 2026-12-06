
<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);"> Add CMS</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>cms/lists">CMS</a></li>
          <li class="crumb-trail">Add CMS</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> CMS  </span> </div>
            <div class="panel-body">
                      
<?php if($this->session->flashdata('L_strErrorMessage')) 
  { ?>
		  <div class="alert alert-success alert-dismissable">
                                        <i class="fa fa-check"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Success!</b> <?php echo $this->session->flashdata('L_strErrorMessage'); ?>
                                    </div>
                                    
                                    
                  
  <?php } 


  ?>


<?php if($this->session->flashdata('flashError')!='') { ?>
<div class="alert alert-danger alert-dismissable">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Error!</b> <?php echo $this->session->flashdata('flashError'); ?>
                                    </div>
<?php }  ?>

				<div id="validator"  class="alert alert-danger alert-dismissable" style="display:none;">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Error &nbsp; </b><span id="error_msg1"></span>
                                    </div>
    
    
            <div class="col-md-12">			
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>cms/add" enctype="multipart/form-data">
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="add_cms">
				
				
                <div class="form-group">
                  <label 	 for="categoryname">Name <span class="required">*</span></label>
                  <input id="name" name="name" type="text" class="form-control" placeholder="Enter name"  />
                </div>
				
				
				
				
				<!--<div class="form-group">
                  <label for="fabricname">Image</label>
                  <input id="upload" name="upload"  type="file" class="form-control" />
				</div> -->
				
				
				<div class="form-group">
                  <label for="categoryname">Description</label>
                  <textarea id="desc" name="description" type="text" class="form-control" placeholder="Enter name"  /></textarea>
                </div>
				
                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Submit" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>cms/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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

 <script src="<?php echo $base_url_views; ?>/ckeditor/ckeditor.js"></script>
<script>
CKEDITOR.replace('desc',
	{
			filebrowserBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Images',
			filebrowserFlashBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Flash',
			filebrowserUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			filebrowserImageUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			filebrowserFlashUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
	});

CKEDITOR.replace('design_over',
	{
			filebrowserBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Images',
			filebrowserFlashBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Flash',
			filebrowserUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			filebrowserImageUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			filebrowserFlashUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
	});	
	
CKEDITOR.replace('cust_policy',
	{
			filebrowserBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html',
			filebrowserImageBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Images',
			filebrowserFlashBrowseUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/ckfinder.html?Type=Flash',
			filebrowserUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
			filebrowserImageUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
			filebrowserFlashUploadUrl : '<?php echo $base_url_views; ?>ckeditor/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash'
	});	
	
</script>    
             
<script>
	function validate(){
		
	
	/*
		var group_id = $("#group_id").val();
		if(group_id == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Select Group.");
			$("#validator").css("display","block");
			return false;
		}

		var cat_id = $("#cat_id").val();
		if(cat_id == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Select Category.");
			$("#validator").css("display","block");
			return false;
		}
*/
		/*
		var subcat_id = $("#subcat_id").val();
		if(subcat_id == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Select Sub Category.");
			$("#validator").css("display","block");
			return false;
		}
		
		*/
		var name = $("#name").val();
		if(name == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Enter Name.");
			$("#validator").css("display","block");
			return false;
		}

		/*var designation = $("#designation").val();
		if(designation == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Enter Designation");
			$("#validator").css("display","block");
			return false;
		}*/
		
		var upload = $("#upload").val();
		if(upload == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please upload Image.");
			$("#validator").css("display","block");
			return false;
		}
		/*
		var checked = $("#form input:checked").length > 0;
		if (!checked)
		{
		$("#error_msg1").html("Please select at least one color.");
		$("#validator").css("display","block");
        return false;
		}
		*/
		$('#form').submit();
	}
	function numbersonly(e){
		var unicode=e.charCode? e.charCode : e.keyCode
		if (unicode!=8){ //if the key isn't the backspace key (which we should allow)
			 if (unicode < 45 || unicode > 57) //if not a number
				return false //disable key press
		}
	}

</script>
