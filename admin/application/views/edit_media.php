<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);"> Edit Super Deals</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>media/lists">Super Deals</a></li>
          <li class="crumb-trail">Edit Super Deals</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit Super Deals</span> </div>
            <div class="panel-body">
                      
<?php if($this->session->flashdata('L_strErrorMessage')) 
  {
     ?>
		  <div class="alert alert-success alert-dismissable">
                                        <i class="fa fa-check"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b> </b> <?php echo $this->session->flashdata('L_strErrorMessage'); ?>
                                    </div>
                                           
  <?php
   } 
  ?>

<?php if($this->session->flashdata('flashError')!='') 
{ 
?>
<div class="alert alert-danger alert-dismissable">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b> </b> <?php echo $this->session->flashdata('flashError'); ?>
                                    </div>
<?php 
}  
if($L_strErrorMessage !="")
{ 
  ?>
                <div class="alert alert-danger alert-dismissable">
                    <i class="fa fa-warning"></i>
                    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                    <b> </b> <?php echo $L_strErrorMessage; ?>
                </div>

              <?php 
            } 
            ?>

		<div id="validator"  class="alert alert-danger alert-dismissable" style="display:none;">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b> &nbsp; </b><span id="error_msg1"></span>
                                    </div>
            <div class="col-md-12">			
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>media/edit/<?php echo $id; ?>" enctype="multipart/form-data" >
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_media">
			<INPUT TYPE="hidden" NAME="hiddenaction" VALUE="<?php echo $id;?>">
                
                <div class="form-group">
                  
                   <div class="form-group">
                     <label  for="title">Title </label>
                     <input id="title" name="title" type="text" class="form-control" placeholder="Enter Title" value="<?php echo $title;?>"/>
                 </div>

              

                 <div class="form-group">
                        <label style="width:100%; margin:15px 0 5px;" for="name">Image (500x500)</label>
                        <input id="image" name="image" type="file" class="form-control" value=""/>

                        <img src="<?php echo $front_base_url; ?>upload/image/media/<?php echo $image; ?>" height="50" width="50">
                    </div>
                    <div class="form-group">
                  
                   <div class="form-group">
                     <label  for="title">Url </label>
                     <input id="url" name="url" type="text" class="form-control" placeholder="Enter Url" value="<?php echo $url;?>"/>
                 </div>

                    <!-- <div class="form-group">
                        <label style="width:100%; margin:15px 0 5px;" for="banner_name">Banner Image</label>
                        <input id="banner_image" name="banner_image" type="file" class="form-control" value=""/>

                        <img src="<?php echo $front_base_url; ?>upload/media_banner/media/<?php echo $banner_image; ?>" height="50" width="50">
                    </div> -->
              
                            <!-- <div class="form-group">
				            <label style="width:100%; margin:15px 0 5px;" for="cmsname">Description </label>
                 	        <textarea id="description" name="description" type="text" class="form-control" placeholder="Enter description" value=""/><?php echo $description;?></textarea> 
                            </div>
								  -->
                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Update" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>media/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
CKEDITOR.replace('description',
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

function validate()
{

var name = $("#title").val();

if(name == '')
{

  $("#error_msg1").html("Please Enter Title.");

  $("#validator").css("display","block");

  return false;

}
/*
var page_url = $("#page_url").val();

if(page_url == '')
{

  $("#error_msg1").html("Please Enter Page Url.");

  $("#validator").css("display","block");

  return false;

}
*/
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

<script>

$(function() 
{

$("#name").keyup(function() 
{

  var Text = $(this).val();

  Text = Text.toLowerCase();
  
  Text = Text.replace(/[^a-zA-Z0-9]/g, '-');

  $("#page_url").val(Text);

});

});

</script>