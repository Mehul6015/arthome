<?php include('include/header.php');?>


<link href="<?php echo $base_url_views; ?>css/fSelect.css" rel="stylesheet">

<link href="<?php echo $base_url_views; ?>css/mediaBoxes.css" rel="stylesheet">

<div id="main"> 
	<?php include('include/sidebar_left.php');?>
	<section id="content_wrapper">
		<div id="topbar">
			<div class="topbar-left">
				<ol class="breadcrumb">
					<li class="crumb-active"><a href="javascript:void(0);">Add Product</a></li>
					<li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
					<li class="crumb-link"><a href="<?php echo $base_url; ?>product/lists">Product</a></li>
					<li class="crumb-trail">Add Product</li>
				</ol>
			</div>
		</div>
		<div id="content">
			<div class="row">
				<div class="col-md-12">
					<div class="panel">
						<div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Add Product </span> </div>
						<div class="panel-body">
							
							<?php if($this->session->flashdata('L_strErrorMessage')) 
							{ ?>
								<div class="alert alert-success alert-dismissable">
									<i class="fa fa-check"></i>
									<button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
									<b>Success!</b> <?php echo $this->session->flashdata('L_strErrorMessage'); ?>
								</div>
								
								
								
							<?php }  ?>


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
								
								<form role="form" id="form" method="post" action="<?php echo $base_url;?>product/add" enctype="multipart/form-data">
									<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
									<INPUT TYPE="hidden" NAME="action" VALUE="add_product">
						<div class="form-group rfa_multiple_select4">
						<label for="category_id">You Might Also Like</label>
						
						<span id="prod1">
							<select id="sampleMuts" name="product_id[]" multiple="multiple" class="form-control multiple-select">
								<option value="">Select Product</option>
								<?php  if($allproduct !='' && count($allproduct) > 0){ 
									foreach($allproduct as $allproducts){ ?>
										<option value="<?php echo $allproducts->id; ?>"><?php echo $allproducts->name; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div>

						<div class="form-group rfa_multiple_select">
						<label for="category_id">Category</label>
						
						<span id="prod1">
							<select id="sampleMut" name="category_id[]" multiple="multiple" class="form-control multiple-select">
								<option value="">Select Category</option>
								<?php  if($allcategory !='' && count($allcategory) > 0){ 
									foreach($allcategory as $category){ ?>
										<option value="<?php echo $category->id; ?>"><?php echo $category->name; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div>


						<!-- <div class="form-group ">
						<label for="category_id">Brand</label>
						
						<span id="prod1">
							<select id="brand_id" name="brand_id"  class="form-control">
								<option value="">Select Brand</option>
								<?php  if($allbrand !='' && count($allbrand) > 0){ 
									foreach($allbrand as $allbrands){ ?>
										<option value="<?php echo $allbrands->id; ?>"><?php echo $allbrands->name; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div> -->

						<!-- <div class="form-group rfa_multiple_select" id="rfa_multiple_select1">
						<label for="category_id">Skin Type</label>
						
						<span id="prod1">
							<select id="skintype_id" name="skintype_id[]" multiple="multiple" class="form-control multiple-select">
								<option value="">Select Skin Type</option>
								<?php  if($allskintype !='' && count($allskintype) > 0){ 
									foreach($allskintype as $allskintypes){ ?>
										<option value="<?php echo $allskintypes->id; ?>"><?php echo $allskintypes->colour; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div> -->

						<!-- <div class="form-group rfa_multiple_select" id="rfa_multiple_select2">
						<label for="category_id">Skin Concern</label>
						
						<span id="prod1">
							<select id="skinconcern_id" name="skinconcern_id[]" multiple="multiple" class="form-control multiple-select">
								<option value="">Select Skin Concern</option>
								<?php  if($allskinconcern !='' && count($allskinconcern) > 0){ 
									foreach($allskinconcern as $allskinconcerns){ ?>
										<option value="<?php echo $allskinconcerns->id; ?>"><?php echo $allskinconcerns->pincode; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div> -->
	
									
									
						<div class="form-group">
							<label for="name">Product Name</label>
							<input id="name" name="name" type="text" class="form-control" placeholder="Enter Product Name"  />
						</div>

									<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Page Url <!--<span style="color:red"> *<span>--></label>
                  <input id="page_url" name="page_url" type="text" class="form-control" placeholder="Page Url" value=""/>
                </div>
									
									<div class="form-group">
										<label for="product_code">SKU Code</label>
										<input id="product_code" name="product_code" type="text" class="form-control" placeholder="Enter SKU Code"  />
									</div>
				
				

									<!-- <div class="form-group">
										<label for="product_code">Item Length(cm)</label>
										<input id="item_length" name="item_length" type="text" class="form-control" placeholder="Enter Item Length(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Width(cm)</label>
										<input id="item_width" name="item_width" type="text" class="form-control" placeholder="Enter Item Width(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Height(cm)</label>
										<input id="item_height" name="item_height" type="text" class="form-control" placeholder="Enter Item Height(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Weight(grams)</label>
										<input id="item_weight_gram" name="item_weight_gram" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Package Length(cm)</label>
										<input id="item_pck_length" name="item_pck_length" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Package Width (cm)</label>
										<input id="item_pck_width" name="item_pck_width" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Package Height (cm)</label>
										<input id="item_pck_height" name="item_pck_height" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Package Weight (gram)</label>
										<input id="package_gram" name="package_gram" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Material</label>
										<input id="material" name="material" type="text" class="form-control" placeholder="Enter Material"  />
									</div>

									<div class="form-group">
										<label for="product_code">Number of Items</label>
										<input id="no_of_item" name="no_of_item" type="text" class="form-control" placeholder="Enter Number of Items"  />
									</div>

									<div class="form-group">
										<label for="product_code">Number of Pieces</label>
										<input id="no_of_piece" name="no_of_piece" type="text" class="form-control" placeholder="Enter Number of Pieces"  />
									</div>

									<div class="form-group">
										<label for="product_code">Items per Inner Pack</label>
										<input id="item_per_inner_pack" name="item_per_inner_pack" type="text" class="form-control" placeholder="Enter Items per Inner Pack"  />
									</div>


									<div class="form-group">
										<label for="product_code">Inner Packs Per Master Pack</label>
										<input id="inner_pack_per_master" name="inner_pack_per_master" type="text" class="form-control" placeholder="Enter Inner Packs Per Master Pack"  />
									</div>


									<div class="form-group">
										<label for="product_code">Number of Boxes</label>
										<input id="no_of_boxes" name="no_of_boxes" type="text" class="form-control" placeholder="Enter Number of Boxes"  />
									</div>


									<div class="form-group">
										<label for="product_code">Bullet Points</label>
										<input id="bullet_points" name="bullet_points" type="text" class="form-control" placeholder="Enter Bullet Points"  />
									</div> -->

									
              <div>
              <div class="col-md-12">	
              	<div class="col-md-2">											  
              		<div class="form-group">  										    
              			<label for="categoryname">Size </label>																					
              			<select id="size" name="size[]" class="form-control jobtext" >																										<option value="" selected>Select Size</option>								 <?php													 
              			if($allsize != ''){	
              				for($k=0;$k<count($allsize);$k++)	
              				{		
              					?>		
              					<option value='<?php echo $allsize[$k]->id; ?>'><?php echo $allsize[$k]->name; ?>			
              				</option>	
              			<?php } } ?>	
              		</select>		
              	</div>		
              </div>	
              
              <div class="col-md-2">											  
              		<div class="form-group">  										    
              			<label for="categoryname">Colour </label>																					
              			<select id="colour" name="colour[]" class="form-control jobtext" >																										<option value="" selected>Select Colour</option>								 <?php													 
              			if($allskintype != ''){	
              				for($k=0;$k<count($allskintype);$k++)	
              				{		
              					?>		
              					<option value='<?php echo $allskintype[$k]->id; ?>'><?php echo $allskintype[$k]->colour; ?>			
              				</option>	
              			<?php } } ?>	
              		</select>		
              	</div>		
              </div>
              
              <div class="col-md-2">	
              	<div class="form-group">
              		<label for="categoryname"> Price</label>    
              		<input id="price" name="price[]" type="text" class="form-control" placeholder="Enter  Price" />             
              	</div>			
              </div>


              <div class="col-md-2">	
              	<div class="form-group">
              		<label for="qty">Qty</label>    
              		<input id="qty" name="qty[]" type="text" class="form-control" placeholder="Enter Qty" />             
              	</div>			
              </div>	

              <div class="col-md-2">	
              	<div class="form-group">
              		<label for="product_code">Item Length(cm)</label>
              		<input id="item_length" name="item_length[]" type="text" class="form-control" placeholder="Enter Item Length(cm)"  />
              	</div>			
              </div>

              <div class="col-md-2">	
              	<div class="form-group">
              		<label for="product_code">Item Width(cm)</label>
              		<input id="item_width" name="item_width[]" type="text" class="form-control" placeholder="Enter Item Width(cm)"  />
              	</div>			
              </div>
              
          </div>
          <div class="col-md-12">
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Height(cm)</label>
          			<input id="item_height" name="item_height[]" type="text" class="form-control" placeholder="Enter Item Height(cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Weight(grams)</label>
          			<input id="item_weight_gram" name="item_weight_gram[]" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Length(cm)</label>
          			<input id="item_pck_length" name="item_pck_length[]" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Width (cm)</label>
          			<input id="item_pck_width" name="item_pck_width[]" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Height (cm)</label>
          			<input id="item_pck_height" name="item_pck_height[]" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Package Weight (gram)</label>
          			<input id="package_gram" name="package_gram[]" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  />
          		</div>			
          	</div>
          </div>

          <div class="col-md-12">
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Material</label>
          			<input id="material" name="material[]" type="text" class="form-control" placeholder="Enter Material"  />
          		</div>			
          	</div>
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Items</label>
          			<input id="no_of_item" name="no_of_item[]" type="text" class="form-control" placeholder="Enter Number of Items"  />
          		</div>			
          	</div>
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Pieces</label>
          			<input id="no_of_piece" name="no_of_piece[]" type="text" class="form-control" placeholder="Enter Number of Pieces"  />
          		</div>			
          	</div>
          	<!-- <div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Items per Inner Pack</label>
          			<input id="item_per_inner_pack" name="item_per_inner_pack[]" type="text" class="form-control" placeholder="Enter Items per Inner Pack"  />
          		</div>			
          	</div> -->
          <!-- 	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Inner Packs Per Master Pack</label>
          			<input id="inner_pack_per_master" name="inner_pack_per_master[]" type="text" class="form-control" placeholder="Enter Inner Packs Per Master Pack"  />
          		</div>			
          	</div> -->
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Boxes</label>
          			<input id="no_of_boxes" name="no_of_boxes[]" type="text" class="form-control" placeholder="Enter Number of Boxes"  />
          		</div>			
          	</div>
          </div>
          <!-- <div class="col-md-12">
          	<div class="col-md-6">	
          		<div class="form-group">
          			<label for="product_code">Bullet Points</label>
          			<input id="bullet_points" name="bullet_points[]" type="text" class="form-control" placeholder="Enter Bullet Points"  />
          		</div>			
          	</div>
          </div> -->
      </div>
          <div class="input_fields_wrap12">	
          </div>	
          
          <div class="form-group">	
          	<div class="col-sm-12">		
          		<button style="border: medium none; margin-right: -12px; line-height: 23px; margin-top: -49px;" class="submit btn bg-purple pull-right" type="button" id="add_field_button12">Add Price </button>	
          	</div>			
          </div>

          		<!--<div class="form-group">
					<label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Cliam</label>
					<textarea id="cliam" name="cliam" class="form-control" placeholder="Enter Cliam"></textarea>
				</div>-->

				<!-- <div class="form-group">
				<label for="name">Type of Bottle </label>
				<input id="typeofbottle" name="typeofbottle" type="text" class="form-control" placeholder="Enter Type of Bottle "  />
				</div>

				<div class="form-group">
					<label for="name">Texture</label>
					<input id="texture" name="texture" type="text" class="form-control" placeholder="Enter Texture"  />
				</div> -->	
				<div class="form-group">
					<label for="product_code">Discount</label>
					<input id="discount" name="discount" type="text" class="form-control" placeholder="Enter Discount"  />
				</div>
				<div class="form-group">
					<label for="product_code">Gst</label>
					<input id="gst" name="gst" type="text" class="form-control" placeholder="Enter Gst"  />
				</div>
				<!-- <div class="form-group">
					<label for="product_code">Customization</label>
					<input id="customization" name="customization" value="1" type="checkbox"  />
				</div>
				<div class="form-group">
					<label for="product_code">Customize Name Price</label>
					<input id="customization_name_prize" name="customization_name_prize" type="text" class="form-control" placeholder="Enter Customize Name Price"  />
				</div>
				<div class="form-group">
					<label for="product_code">Customize Design Price</label>
					<input id="customization_design_prize" name="customization_design_prize" type="text" class="form-control" placeholder="Enter Customize Design Price"  />
				</div>	 -->				
          		<div class="form-group">
					<label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Description</label>
					<textarea id="desc" name="description" class="form-control" placeholder="Enter Short Description"></textarea>
				</div>

				<!-- <div class="form-group">
					<label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Warranty Description</label>
					<textarea id="warranty_desc" name="warranty_desc" class="form-control" placeholder="Enter Warranty Description"></textarea>
				</div> -->
				
				<!-- <div class="form-group">
					<label for="wash_and_care" style="margin:15px 0 5px 0px; width:100%;">How to Use</label>
					<textarea id="wash_and_care" name="wash_and_care" class="form-control" placeholder="How to Use"></textarea>
				</div>

				<div class="form-group">
					<label for="craft_description" style="margin:15px 0 5px 0px; width:100%;">Ingredients</label>
					<textarea id="craft_description" name="craft_description" class="form-control" placeholder="Ingredients"></textarea>
				</div> -->

          		<div class="form-group">
					<label for="craft_description" style="margin:15px 0 5px 0px; width:100%;">Search Tag</label>
					<textarea id="search_tag" name="search_tag" class="form-control" placeholder="Search Tag"></textarea>
				</div>
			
			<!-- <div class="form-group">
				<label for="meta_title">Meta Title</label>
				<input id="meta_title" name="meta_title" type="text" class="form-control" placeholder="Enter Meta Title"  />
			</div>
			
			<div class="form-group">
				<label for="meta_keyword">Meta Keywords</label>
				<input id="meta_keyword" name="meta_keyword" type="text" class="form-control" placeholder="Enter Meta Keywords"  />
			</div>
			
			
			<div class="form-group">
				<label for="meta_desc">Meta Description</label>
				<textarea id="meta_desc" name="meta_desc" type="text" class="form-control" placeholder="Enter Meta Description"></textarea>
			</div>
			
			<div class="form-group">
				<label for="search_keywords">Search Keywords</label>
				<textarea id="search_keywords" name="search_keywords" type="text" class="form-control" placeholder="Enter Search Keywords"></textarea>
			</div> -->
			
			
			<div class="form-group">
				<input class="submit btn bg-purple pull-right" type="submit" value="Submit" onclick="javascript:validate();return false;"/>
				<a href="<?php echo $base_url;?>product/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
	function category(gid)
	{
		var cid="";
		var url = '<?php echo $base_url ?>product/show_category';
		$.ajax({
			url:url,
			type:'post',
			data:'group='+gid+'&cid='+cid,
			success:function(msg)
			{
				document.getElementById('prod1').innerHTML = msg ;
			}
		});
	}
	function subcategory(cid)
	{
		var sid="";
		var url = '<?php echo $base_url ?>product/show_subcategory';
		$.ajax({
			url:url,
			type:'post',
			data:'cid='+cid+'&sid='+sid,
			success:function(msg)
			{
				document.getElementById('prod2').innerHTML = msg ;
			}
		});
	}

</script>     
<script>
	function validate(){
		
		
		var title = $("#name").val();
		if(title == ''){
			//alert('Please Enter Fabric ');
			$("#error_msg1").html("Please Enter Product Name.");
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

<?php include('include/footer.php');?>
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
	// jQuery(document).ready(function () {
	// 	"use strict";
	// 	Core.init();
	// 	Ajax.init();
	// 	CKEDITOR.replace('wash_and_care',
	// 	{
	// 	});
	// 	CKEDITOR.disableAutoInline = false;
	// });

	// jQuery(document).ready(function () {
	// 	"use strict";
	// 	Core.init();
	// 	Ajax.init();
	// 	CKEDITOR.replace('craft_description',
	// 	{
	// 	});
	// 	CKEDITOR.disableAutoInline = false;
	// });

	// jQuery(document).ready(function () {
	// 	"use strict";
	// 	Core.init();
	// 	Ajax.init();
	// 	CKEDITOR.replace('warranty_desc',
	// 	{
	// 	});
	// 	CKEDITOR.disableAutoInline = false;
	// });



</script>
</body>
</html>

<script type="text/javascript" language="javascript">
	$(document).ready(function() {   
		var max_fields      = 50;  
		var wrapper         = $(".input_fields_wrap12");
		var add_button      = $("#add_field_button12"); 
		
		var b = 0;    
		$(add_button).click(function(e){   
			e.preventDefault();     
			if(b < max_fields){    
				b++; 	           	
				$(wrapper).append('<div><div class="col-md-12"><div class="col-md-2"><div class="form-group"><label for="categoryname">Size </label><select id="size" name="size[]" class="form-control jobtext" ><option value="" selected>Select Size</option><?php if($allsize != ""){ for($k=0;$k<count($allsize);$k++) { ?> <option value="<?php echo $allsize[$k]->id; ?>"><?php echo $allsize[$k]->name; ?></option><?php } } ?></select></div></div><div class="col-md-2"><div class="form-group"><label for="categoryname">Colour </label><select id="colour" name="colour[]" class="form-control jobtext" ><option value="" selected>Select Colour</option><?php if($allskintype != ''){ for($k=0;$k<count($allskintype);$k++)	{ ?> <option value="<?php echo $allskintype[$k]->id; ?>"><?php echo $allskintype[$k]->colour; ?>	</option><?php } } ?> </select></div>	</div><div class="col-md-2"><div class="form-group"><label for="categoryname"> Price</label><input id="price" name="price[]" type="text" class="form-control" placeholder="Enter  Price" /></div></div><div class="col-md-2"><div class="form-group"><label for="qty">Qty</label><input id="qty" name="qty[]" type="text" class="form-control" placeholder="Enter Qty"/></div></div><div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Length(cm)</label> <input id="item_length" name="item_length[]" type="text" class="form-control" placeholder="Enter Item Length(cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Width(cm)</label> <input id="item_width" name="item_width[]" type="text" class="form-control" placeholder="Enter Item Width(cm)"  /> </div> </div> </div> <div class="col-md-12"> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Height(cm)</label> <input id="item_height" name="item_height[]" type="text" class="form-control" placeholder="Enter Item Height(cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Weight(grams)</label> <input id="item_weight_gram" name="item_weight_gram[]" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Package Length(cm)</label> <input id="item_pck_length" name="item_pck_length[]" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Package Width (cm)</label> <input id="item_pck_width" name="item_pck_width[]" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Package Height (cm)</label> <input id="item_pck_height" name="item_pck_height[]" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Package Weight (gram)</label> <input id="package_gram" name="package_gram[]" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  /> </div> </div> </div> <div class="col-md-12"> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Material</label> <input id="material" name="material[]" type="text" class="form-control" placeholder="Enter Material"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Number of Items</label> <input id="no_of_item" name="no_of_item[]" type="text" class="form-control" placeholder="Enter Number of Items"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Number of Pieces</label> <input id="no_of_piece" name="no_of_piece[]" type="text" class="form-control" placeholder="Enter Number of Pieces"  /> </div> </div>   <div class="col-md-2"> <div class="form-group"> <label for="product_code">Number of Boxes</label> <input id="no_of_boxes" name="no_of_boxes[]" type="text" class="form-control" placeholder="Enter Number of Boxes"  /> </div> </div> </div> <a href="#" class="btn btn-danger pull-right remove_field1" style="margin-right: 87px; margin-top: 24px;">Remove</a></div>'); }
		}); 
		$(wrapper).on("click",".remove_field1", function(e){  
			e.preventDefault(); 
			$(this).parent('div').remove();
			b--; 
		})
	});
	
</script>



<script type="text/javascript">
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
	// $('.rfa_multiple_select .fs-wrap').addClass('col-sm-12');
	$('.rfa_multiple_select .fs-label').text('Select Category');
	$('#rfa_multiple_select2 .fs-label').text('Select Concern');
	$('#rfa_multiple_select1 .fs-label').text('Select Type');
	$('#rfa_multiple_select4 .fs-label').text('Select Product');
</script>