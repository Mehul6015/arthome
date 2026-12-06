
<?php include('include/header.php');?>


<link href="<?php echo $base_url_views; ?>css/fSelect.css" rel="stylesheet">

<link href="<?php echo $base_url_views; ?>css/mediaBoxes.css" rel="stylesheet">

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);"> Edit Coupon <?php echo $coupanname;?></a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>coupan/lists">Coupon</a></li>
          <li class="crumb-trail">Edit Coupon</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit Coupon <?php echo $coupanname;?> </span> </div>
            <div class="panel-body">
                      
<?php if($this->session->flashdata('L_strErrorMessage')) 
  { ?>
		  <div class="alert alert-success alert-dismissable">
                                        <i class="fa fa-check"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Success!</b> <?php echo $this->session->flashdata('L_strErrorMessage'); ?>
                                    </div>
                                    
                                    
                  
  <?php }   ?>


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
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>coupan/edit/<?php echo $id; ?>" enctype="multipart/form-data" >
 				
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_coupan">
			<INPUT TYPE="hidden" NAME="hiddenaction" VALUE="<?php echo $id;?>">
            
            
              
    
                <div class="form-group">
                  <label for="coupanname">Coupon Name</label>
                  <input id="coupanname" name="coupanname" type="text"  value="<?php echo $coupanname;?>"class="form-control" placeholder="Enter Coupon Name"  />
                </div>
				<div class="form-group">
                  <label for="coupanname">Coupon Code</label>
                  <input id="coupancode" name="coupancode" value="<?php echo $coupancode;?>" type="text" class="form-control" placeholder="Enter Coupon Code"  />
                </div>
               

                <div class="form-group">
                  <label for="discount">Discount</label>
                  <input id="discount" name="discount" type="text"  value="<?php echo $discount;?>" class="form-control" placeholder="Enter Discount" onkeypress="return numbersonly(event)" />
                </div>
                  
                <div class="form-group">
                  <label for="no_of_coupan">Coupon Value:</label>
                  <input type="radio" value="1" name="coupanvalue"  id="coupanvalue" class="" <?php if($coupanvalue =='1'){ echo "Checked"; } ?> >&nbsp; Price &nbsp;&nbsp;
                   <input type="radio"  value="0" name="coupanvalue" id="coupanvalue" class="" <?php if($coupanvalue =='0'){ echo "Checked"; }?>>&nbsp; Percentage &nbsp;&nbsp;
                </div>
				
				 <div class="form-group">
                  <label for="minimum_order">Minimum Order</label>
                  <input id="minimum_order" value="<?php echo $minimum_order; ?>" name="minimum_order" type="text" class="form-control" placeholder="Enter Minimum Order"/>
                </div>
				
				<div class="form-group">
                  <label for="no_of_coupan">Apply for discounted product :</label>&nbsp;
					<input type="checkbox" value="1" name="is_discounted" id="is_discounted" <?php if($is_discounted =='1'){ echo "Checked"; }?>>
                </div>
				
				
				 <div class="form-group">
                  <label for="no_of_coupons">No. Of Coupons</label>
                  <input id="no_of_coupons" value="<?php echo $no_of_coupons; ?>" name="no_of_coupons" type="text" class="form-control" placeholder="Enter No. Of Coupons"/>
                </div>
				
				 <div class="form-group">
                  <label for="no_of_coupons_user">No. Of Coupons Per User</label>
                  <input id="no_of_coupons_user" value="<?php echo $no_of_coupons_user; ?>" name="no_of_coupons_user" type="text" class="form-control" placeholder="Enter No. Of Coupons Per User"/>
                </div>
				
                 <div class="form-group">
                  <label for="startdate">Start date:</label>
                  <input id="startdate" name="startdate" type="text" value="<?php echo date("m/d/Y",strtotime($startdate));?>" class="form-control" placeholder="Enter Startdate" />
                </div>
                  <div class="form-group">
                  <label for="enddate">End date:</label>
                  <input id="enddate" name="enddate" type="text" value="<?php echo date("m/d/Y",strtotime($enddate));?>" class="form-control" placeholder="Enter Enddate"  />
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="start_time">Start Time </label>
                  <input id="start_time" value="<?php echo $start_time; ?>" name="start_time" type="text" class="form-control" placeholder="Select Start Time" value=""/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="end_time">End Time </label>
                  <input id="end_time" value="<?php echo $end_time; ?>" name="end_time" type="text" class="form-control" placeholder="Select End Time" value=""/>
                </div>
				
				<div class="form-group rfa_multiple_select">
                  <label for="sampleMutdsd" >Select Category</label>
                  <select id="sampleMut" name="categoryss[]" multiple="multiple" type="text" class="form-control multiple-select col-sm-12">
				  <option value=""> Select Category</option>
				<?php 
				
				$sname = explode(',',$categoryss);
				
				if($allcategory!='')
				{
					foreach($allcategory as $ser)
					{
				  ?>
				   <option value="<?php echo $ser->id; ?>" <?php if(in_array($ser->id,$sname)) { echo "selected"; }  ?>><?php echo $ser->name; ?></option>
				   <?php } } ?>
				  </select>
                </div>
				
				 <!--<div class="form-group">
                  <label for="discount">Category</label>
                 <select id="categoryss" name="categoryss" class="form-control"> 
					<option value="0">All Category</option>
				 <?php  if($allcategory !="" && count($allcategory)){ 
				    foreach($allcategory as $categorys){ ?>
					  <option value="<?php echo $categorys->id; ?>"<?php  if($categoryss==$categorys->id){ echo "selected"; } ?>><?php echo $categorys->name; ?></option>
				 <?php }  } ?>
				 
				 </select>
                </div> -->
               
                <div class="form-group">
                  <label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Description</label>
                  <textarea id="desc" name="description" class="form-control" placeholder="Enter Short Description"><?php echo $description;?> </textarea>
                </div>
    
                <div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Submit" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>coupan/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
function subcategory(cid)
{
	//alert(cid);
		//country id
		var sid = $("#sid").val();
		var url = '<?php echo $base_url ?>coupan/show_subcategory/';
		//window.location = url;
		$.ajax({
		url:url,
		type:'post',
		data:'cid='+cid+'&sid='+sid,
		success:function(msg)
		{
			//alert(msg);
			document.getElementById('prod1').innerHTML = msg ;
		}
		});
}
 </script>         
<script>

	function validate(){
        
       
		var title = $("#coupanname").val();
		if(title == ''){
			//alert('Please Enter Fabric ');
			$("#error_msg1").html("Please Enter Coupon Name.");
			$("#validator").css("display","block");
			return false;
		}
		var coupancode = $("#coupancode").val();
		if(coupancode == ''){
			//alert('Please Enter Fabric ');
			$("#error_msg1").html("Please Enter Coupon Code.");
			$("#validator").css("display","block");
			return false;
		}

		/*var pa=document.getElementById('coupanname');
		var p = /[a-zA-Z\s-, ]+$/; 
		if(!p.test(pa.value))
			{
				//alert("Please Enter Valid coupanname ");
				$("#error_msg1").html("Please Enter Valid Coupon Name.");
				$("#validator").css("display","block");
				return false;
        }*/
        
        var discount = $("#discount").val();
		if(discount == ''){
			//alert('Please Enter discount ');
			$("#error_msg1").html("Please Enter Discount.");
			$("#validator").css("display","block");
			return false;
		}
		var startdate = $("#startdate").val();
		if(startdate == ''){
			//alert('Please Enter Fabric ');
			$("#error_msg1").html("Please Select Startdate.");
			$("#validator").css("display","block");
			return false;
		}

		var enddate = $("#enddate").val();
		if(enddate == ''){
			//alert('Please Enter enddate ');
			$("#error_msg1").html("Please Select Enddate.");
			$("#validator").css("display","block");
			return false;
		}	
		var no_of_coupan = $("#no_of_coupan").val();
		if(no_of_coupan == ''){
			//alert('Please Enter no_of_coupan ');
			$("#error_msg1").html("Please Enter No of Coupon.");
			$("#validator").css("display","block");
			return false;
		}

		var coupan_per_user = $("#coupan_per_user").val();
		if(coupan_per_user == ''){
			//alert('Please Enter Fabric ');
			$("#error_msg1").html("Please Enter Coupon per User.");
			$("#validator").css("display","block");
			return false;
		}

		var mini_amount = $("#mini_amount").val();
		if(mini_amount == ''){
			//alert('Please Enter Fabric ');
			$("#error_msg1").html("Please Enter Mini Amount.");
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
  	<script type="text/javascript" src="<?php echo $base_url_views; ?>js/jquery.validate.js"></script>  
<script type="text/javascript" src="<?php echo $base_url_views; ?>js/bootstrap-datepicker.js"></script> 
<script type="text/javascript">
jQuery(document).ready(function () {
	  "use strict";
     Core.init();     
     Ajax.init();     
	 $('#startdate').datepicker()
	 $('#enddate').datepicker()
     });   
</script>
<script type="text/javascript" src="<?php echo $base_url_views; ?>js/jquery.timepicker.min.js"></script>

<link rel="stylesheet" type="text/css" href="<?php echo $base_url_views;?>css/jquery.timepicker.min.css"> 


<script type="text/javascript">
jQuery(document).ready(function () {
	 $('#start_time').timepicker(); 
     });
</script>


<script type="text/javascript">
jQuery(document).ready(function () {
	 $('#end_time').timepicker(); 
     });
</script>

<script type="text/javascript" src="<?php echo $base_url_views; ?>ckeditor/ckeditor.js"></script>
<script type="text/javascript">
jQuery(document).ready(function () {
	"use strict";
	Core.init();
	Ajax.init();
	CKEDITOR.replace('desc',
	{
  
	});
    CKEDITOR.disableAutoInline = false;
});


</script>

<script src="<?php echo $base_url_views; ?>js/fSelect.js"></script>
<script src="<?php echo $base_url_views; ?>js/jquery.mediaBoxes.dropdown.js"></script>
		<script src="<?php echo $base_url_views; ?>js/jquery.mediaBoxes.js"></script>
		<script>
			$('#grid').mediaBoxes({
				filterContainer: '#filter',
				search: '#search',
				columns: 3,
				boxesToLoadStart: 9,
				boxesToLoad: 9,
				horizontalSpaceBetweenBoxes: 30,
				verticalSpaceBetweenBoxes: 30,
				minBoxesPerFilter: 20,
				deepLinkingOnFilter: false,
				fancybox: {
					thumbs : { autoStart : true },    // Display thumbnails on opening/closing
				}
			}); 

			$('#grid2').mediaBoxes({
				filterContainer: '#filter2',
				search: '#search',
				columns: 3,
				boxesToLoadStart: 10,
				boxesToLoad: 9,
				horizontalSpaceBetweenBoxes: 20,
				verticalSpaceBetweenBoxes: 20,
				minBoxesPerFilter: 20,
				deepLinkingOnFilter: false,
			});
			
				$('.multiple-select').fSelect();
				$('.rfa_multiple_select .fs-wrap').addClass('col-sm-12');
		</script>
		
		