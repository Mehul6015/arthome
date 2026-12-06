<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);"> Edit Sub Category </a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>category/lists">Sub Category</a></li>
          <li class="crumb-trail">Edit Sub Category</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit Sub Category</span> </div>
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
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>subcategory/edit/<?php echo $id; ?>" enctype="multipart/form-data" >
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_category">
			<INPUT TYPE="hidden" NAME="hiddenaction" VALUE="<?php echo $id;?>">

				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Group<!--<span style="color:red"> *<span>--></label>
				  <select id="group_id" name="group_id" Onchange="get_group(this.value);"  class="form-control jobtext">
				<option value="" selected>-- Select Group --</option>
				<?php for($i=0;$i<count($all_group);$i++)
				{
				?>
				<option value='<?php echo $all_group[$i]->id; ?>' <?php if($all_group[$i]->id==$group_id){ echo "selected";} ?>><?php echo $all_group[$i]->name; ?></option>
				<?php
				}
				?>
				</select>
                  
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Category<!--<span style="color:red"> *<span>--></label>
				  <span id="prod1">
				  <select id="category_id" name="category_id"  class="form-control jobtext">
				<option value="" selected>-- Select Category --</option>
				<?php for($i=0;$i<count($allcategory);$i++)
				{
				?>
				<option value='<?php echo $allcategory[$i]->id; ?>'<?php if($category_id==$allcategory[$i]->id){ echo "selected";} ?>>
					<?php echo $allcategory[$i]->name; ?>
				</option>
				<?php
				}
				?>
				</select>
                   </span>
                </div>
				
			 <div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Sub Category Name <!--<span style="color:red"> *<span>--></label>
                  <input id="name" name="name" type="text" class="form-control" placeholder="Enter Sub Category Name" value="<?php echo $name; ?>"/>
                </div>
				
				 
				 <div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="home_image">Home Image (Size : 450px X 600px ) </label>
                  <input id="home_image" name="home_image" type="file" class="form-control" value=""/>
				  <img src="<?php echo $front_base_url; ?>upload/category_home/<?php echo $home_image; ?>" height="50" width="50">
                </div>
				
				
				 	<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="image">Banner Image (Size : 2000px X 750px ) </label>
                  <input id="image" name="image" type="file" class="form-control" value=""/>
				  <img src="<?php echo $front_base_url; ?>upload/category_banner/<?php echo $image; ?>" height="50" width="50">
                </div>
				
				
				<!-- <div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="size_chart">Size Chart (Size : 440px X 500px ) </label>
                  <input id="size_chart" name="size_chart" type="file" class="form-control" value=""/>
				  <img src="<?php echo $front_base_url; ?>upload/subsize_chart/<?php echo $size_chart; ?>" height="50" width="50">
                </div> -->
				
				</div>
				
                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Update" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>subcategory/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
	function validate(){
	
	
		var group_id = $("#group_id").val();
		if(group_id == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Select Group.");
			$("#validator").css("display","block");
			return false;
		}
		
	var category_id = $("#category_id").val();
		if(category_id == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Select Category Name.");
			$("#validator").css("display","block");
			return false;
		}
		
	var name = $("#name").val();
		if(name == ''){
			//alert('Please Enter Category ');
			$("#error_msg1").html("Please Enter Sub Category Name.");
			$("#validator").css("display","block");
			return false;
		}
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
<script>
function get_group(cid)
{		var sid='<?php echo $category_id; ?>';	
		var url = '<?php echo $base_url ?>/subcategory/show_subcategory/';
		$.ajax({
		url:url,
		type:'post',
		data:'cid='+cid+'&sid='+sid,
		success:function(msg)
		{
			
			document.getElementById('prod1').innerHTML = msg ;
		}
		});
}

</script> 