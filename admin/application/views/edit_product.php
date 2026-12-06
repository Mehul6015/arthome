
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
		  <li class="crumb-active"><a href="javascript:void(0);"> Edit Product <?php echo $name;?></a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>product/lists">Product</a></li>
          <li class="crumb-trail">Edit Product</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Edit Product <?php echo $name;?> </span> </div>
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
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>product/edit/<?php echo $id; ?>" enctype="multipart/form-data" >
 				
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_product">
			<INPUT TYPE="hidden" NAME="hiddenaction" VALUE="<?php echo $id;?>">
            
            <div class="form-group rfa_multiple_select5">
                  <label for="category_id">You Might Also Like</label>
				  
				  <span id="prod1">
                  <select id="product_id" name="product_id[]" multiple="multiple"  class="form-control multiple-select">
				  <option value="">Select Product</option>
				  <?php  if($allproductss !='' && count($allproductss) > 0){ 
				  	$mucraft = explode(',',$product_id);
						  foreach($allproductss as $allproductsss){ ?>
					<option value="<?php echo $allproductsss->id; ?>" <?php if(in_array($allproductsss->id,$mucraft)){ echo "selected";} ?>><?php echo $allproductsss->name; ?></option>  	  
				  <?php } }  ?>			  
				  </select>
				  </span>
				 </div>

	            <div class="form-group rfa_multiple_select">
                  <label for="category_id">Category</label>
				  
				  <span id="prod1">
                  <select id="category_id" name="category_id[]" multiple="multiple"  class="form-control multiple-select">
				  <option value="">Select Category</option>
				  <?php  if($allcategory !='' && count($allcategory) > 0){ 
				  	$mucraft = explode(',',$category_id);
						  foreach($allcategory as $category){ ?>
					<option value="<?php echo $category->id; ?>" <?php if(in_array($category->id,$mucraft)){ echo "selected";} ?>><?php echo $category->name; ?></option>  	  
				  <?php } }  ?>			  
				  </select>
				  </span>
				 </div>

				<!--  <div class="form-group">
						<label for="category_id">Brand</label>
						
						<span id="prod1">
							<select id="brand_id" name="brand_id"  class="form-control">
								<option value="">Select Brand</option>
								<?php  if($allbrand !='' && count($allbrand) > 0){ 
									foreach($allbrand as $allbrands){ ?>
										<option value="<?php echo $allbrands->id; ?>" <?php if($allbrands->id==$brand_id){ echo "selected";} ?>><?php echo $allbrands->name; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div>
 -->
						<!-- <div class="form-group rfa_multiple_select" id="rfa_multiple_select1">
						<label for="category_id">Skin Type</label>
						
						<span id="prod1">
							<select id="skintype_id" name="skintype_id[]" multiple="multiple" class="form-control multiple-select">
								<option value="">Select Skin Type</option>
								<?php  if($allskintype !='' && count($allskintype) > 0){ 
									$mucraft1 = explode(',',$skintype_id);
									foreach($allskintype as $allskintypes){ ?>
										<option value="<?php echo $allskintypes->id; ?>" <?php if(in_array($allskintypes->id,$mucraft1)){ echo "selected";} ?>><?php echo $allskintypes->colour; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div>

						<div class="form-group rfa_multiple_select" id="rfa_multiple_select2">
						<label for="category_id">Skin Concern</label>
						
						<span id="prod1">
							<select id="skinconcern_id" name="skinconcern_id[]" multiple="multiple" class="form-control multiple-select">
								<option value="">Select Skin Concern</option>
								<?php  if($allskinconcern !='' && count($allskinconcern) > 0){ 
									$mucraft2 = explode(',',$skinconcern_id);
									foreach($allskinconcern as $allskinconcerns){ ?>
										<option value="<?php echo $allskinconcerns->id; ?>" <?php if(in_array($allskinconcerns->id,$mucraft2)){ echo "selected";} ?>><?php echo $allskinconcerns->pincode; ?></option>  	  
									<?php } }  ?>			  
								</select>
							</span>
						</div> -->
	              
                <div class="form-group">
                  <label for="name">Product Name</label>
                  <input id="name" name="name" type="text" class="form-control" placeholder="Enter Product Name" value="<?php echo $name;?>" />
                </div>
        		
        		

				 <div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Page Url <!--<span style="color:red"> *<span>--></label>
                  <input id="page_url" name="page_url" type="text" class="form-control" placeholder="Page Url" value="<?php echo $page_url;?>" />
                </div>
		
				<div class="form-group">
                  <label for="product_code">SKU Code</label>
                  <input id="product_code" value="<?php echo $product_code; ?>" name="product_code" type="text" class="form-control" placeholder="Enter SKU Code"  />
                </div>
				
				

									<!-- <div class="form-group">
										<label for="product_code">Item Length(cm)</label>
										<input id="item_length" name="item_length" value="<?php echo $item_length; ?>" type="text" class="form-control" placeholder="Enter Item Length(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Width(cm)</label>
										<input id="item_width" name="item_width" value="<?php echo $item_width; ?>" type="text" class="form-control" placeholder="Enter Item Width(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Height(cm)</label>
										<input id="item_height" name="item_height" value="<?php echo $item_height; ?>" type="text" class="form-control" placeholder="Enter Item Height(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Weight(grams)</label>
										<input id="item_length_gram" name="item_weight_gram" value="<?php echo $item_weight_gram; ?>" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Package Length(cm)</label>
										<input id="item_pck_length" name="item_pck_length" value="<?php echo $item_pck_length; ?>" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Package Width (cm)</label>
										<input id="item_pck_width" name="item_pck_width" value="<?php echo $item_pck_width; ?>" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Item Package Height (cm)</label>
										<input id="item_pck_height" name="item_pck_height" value="<?php echo $item_pck_height; ?>" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Package Weight (gram)</label>
										<input id="package_gram" name="package_gram" value="<?php echo $package_gram; ?>" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  />
									</div>

									<div class="form-group">
										<label for="product_code">Material</label>
										<input id="material" name="material" value="<?php echo $material; ?>" type="text" class="form-control" placeholder="Enter Material"  />
									</div>

									<div class="form-group">
										<label for="product_code">Number of Items</label>
										<input id="no_of_item" name="no_of_item" value="<?php echo $no_of_item; ?>" type="text" class="form-control" placeholder="Enter Number of Items"  />
									</div>

									<div class="form-group">
										<label for="product_code">Number of Pieces</label>
										<input id="no_of_piece" name="no_of_piece" value="<?php echo $no_of_piece; ?>" type="text" class="form-control" placeholder="Enter Number of Pieces"  />
									</div>

									<div class="form-group">
										<label for="product_code">Items per Inner Pack</label>
										<input id="item_per_inner_pack" name="item_per_inner_pack" value="<?php echo $item_per_inner_pack; ?>" type="text" class="form-control" placeholder="Enter Items per Inner Pack"  />
									</div>


									<div class="form-group">
										<label for="product_code">Inner Packs Per Master Pack</label>
										<input id="inner_pack_per_master" name="inner_pack_per_master" value="<?php echo $inner_pack_per_master; ?>" type="text" class="form-control" placeholder="Enter Inner Packs Per Master Pack"  />
									</div>


									<div class="form-group">
										<label for="product_code">Number of Boxes</label>
										<input id="no_of_boxes" name="no_of_boxes" type="text" value="<?php echo $no_of_boxes; ?>" class="form-control" placeholder="Enter Number of Boxes"  />
									</div>


									<div class="form-group">
										<label for="product_code">Bullet Points</label>
										<input id="bullet_points" name="bullet_points" value="<?php echo $bullet_points; ?>" type="text" class="form-control" placeholder="Enter Bullet Points"  />
									</div> -->

			    
				<?php 			
					if($addition_item !=''){ 	
						?>
					<input type="hidden" name="size1[]" value=""> 	
					<input type="hidden" name="price1[]" value=""> 	
					<input type="hidden" name="colour1[]" value="">
					<input type="hidden" name="qty1[]" value="">

					<input type="hidden" name="item_length1[]" value=""> 	
					<input type="hidden" name="item_width1[]" value=""> 	
					<input type="hidden" name="item_height1[]" value="">
					<input type="hidden" name="item_weight_gram1[]" value="">
					<input type="hidden" name="item_pck_length1[]" value=""> 	
					<input type="hidden" name="item_pck_width1[]" value=""> 	
					<input type="hidden" name="item_pck_height1[]" value="">
					<input type="hidden" name="package_gram1[]" value="">
					<input type="hidden" name="material1[]" value=""> 	
					<input type="hidden" name="no_of_item1[]" value=""> 	
					<input type="hidden" name="no_of_piece1[]" value="">
					<input type="hidden" name="item_per_inner_pack1[]" value="">
					<input type="hidden" name="inner_pack_per_master1[]" value=""> 	
					<input type="hidden" name="no_of_boxes1[]" value=""> 	
					<!-- <input type="hidden" name="bullet_points1[]" value=""> -->
					<?php for($i=0;$i<count($addition_item);$i++)		
						{		
					?>		
					<input type="hidden" name="updateid1xxx[]" id="updateid1xxx<?php echo $i+1; ?>" value="<?php echo $addition_item[$i]->id; ?>"> 		
					
				<div>	
				<div class="col-md-12">		
				<div class="col-md-2">		
				<div class="form-group">   
				<label for="categoryname">Size </label>	
				<select id="size<?php echo $i+1; ?>" name="sizeu[]" class="form-control jobtext" >	
				<option value="" selected>Select Size</option>	
				<?php			
				if($allsize != ''){	
				for($k=0;$k<count($allsize);$k++)		
					{			
				?>		
				<option value='<?php echo $allsize[$k]->id; ?>' <?php if($addition_item[$i]->size==$allsize[$k]->id){ echo "selected"; }  ?>>
				<?php echo $allsize[$k]->name; ?>	
				</option>		
				<?php } } ?>	
				</select>	
				</div>	
				</div>	

				<div class="col-md-2">		
				<div class="form-group">   
				<label for="categoryname">Colour </label>	
				<select id="colour<?php echo $i+1; ?>" name="colouru[]" class="form-control jobtext" >	
				<option value="" selected>Select Colour</option>	
				<?php			
				if($allskintype != ''){	
				for($k=0;$k<count($allskintype);$k++)		
					{			
				?>		
				<option value='<?php echo $allskintype[$k]->id; ?>' <?php if($addition_item[$i]->colour==$allskintype[$k]->id){ echo "selected"; }  ?>>
				<?php echo $allskintype[$k]->colour; ?>	
				</option>		
				<?php } } ?>	
				</select>	
				</div>	
				</div>
				
				
				<div class="col-md-2">	
				<div class="form-group">   
				<label for="categoryname"> Price</label>
				<input id="price<?php echo $i+1; ?>" value="<?php echo $addition_item[$i]->price; ?>" name="priceu[]" type="text" class="form-control" placeholder="Enter  Price" />    
				</div>			
				</div>		

				<div class="col-md-2">	
					<div class="form-group">
							<label for="qty">Qty</label>    
							<input id="qty<?php echo $i+1; ?>" name="qtyu[]" type="text" class="form-control" placeholder="Enter Qty" value="<?php echo $addition_item[$i]->qty; ?>" />             
					</div>			
				</div>

				<div class="col-md-2">	
              	<div class="form-group">
              		<label for="product_code">Item Length(cm)</label>
              		<input id="item_length" name="item_lengthu[]" type="text" value="<?php echo $addition_item[$i]->item_length; ?>" class="form-control" placeholder="Enter Item Length(cm)"  />
              	</div>			
              </div>

              <div class="col-md-2">	
              	<div class="form-group">
              		<label for="product_code">Item Width(cm)</label>
              		<input id="item_width<?php echo $i+1; ?>" name="item_widthu[]" value="<?php echo $addition_item[$i]->item_width; ?>" type="text" class="form-control" placeholder="Enter Item Width(cm)"  />
              	</div>			
              </div>
              
          </div>
          <div class="col-md-12">
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Height(cm)</label>
          			<input id="item_height<?php echo $i+1; ?>" name="item_heightu[]" value="<?php echo $addition_item[$i]->item_height; ?>" type="text" class="form-control" placeholder="Enter Item Height(cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Weight(grams)</label>
          			<input id="item_weight_gram<?php echo $i+1; ?>" name="item_weight_gramu[]" value="<?php echo $addition_item[$i]->item_weight_gram; ?>" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Length(cm)</label>
          			<input id="item_pck_length<?php echo $i+1; ?>" name="item_pck_lengthu[]" value="<?php echo $addition_item[$i]->item_pck_length; ?>" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Width (cm)</label>
          			<input id="item_pck_width<?php echo $i+1; ?>" name="item_pck_widthu[]" value="<?php echo $addition_item[$i]->item_pck_width; ?>" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Height (cm)</label>
          			<input id="item_pck_height<?php echo $i+1; ?>" name="item_pck_heightu[]" value="<?php echo $addition_item[$i]->item_pck_height; ?>" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Package Weight (gram)</label>
          			<input id="package_gram<?php echo $i+1; ?>" name="package_gramu[]" value="<?php echo $addition_item[$i]->package_gram; ?>" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  />
          		</div>			
          	</div>
          </div>

          <div class="col-md-12">
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Material</label>
          			<input id="material<?php echo $i+1; ?>" name="materialu[]" type="text" value="<?php echo $addition_item[$i]->material; ?>" class="form-control" placeholder="Enter Material"  />
          		</div>			
          	</div>
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Items</label>
          			<input id="no_of_item<?php echo $i+1; ?>" name="no_of_itemu[]" type="text" value="<?php echo $addition_item[$i]->qty; ?>" class="form-control" placeholder="Enter Number of Items"  />
          		</div>			
          	</div>
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Pieces</label>
          			<input id="no_of_piece<?php echo $i+1; ?>" name="no_of_pieceu[]" value="<?php echo $addition_item[$i]->no_of_piece; ?>" type="text" class="form-control" placeholder="Enter Number of Pieces"  />
          		</div>			
          	</div>
          	<!-- <div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Items per Inner Pack</label>
          			<input id="item_per_inner_pack<?php echo $i+1; ?>" name="item_per_inner_packu[]" value="<?php echo $addition_item[$i]->item_per_inner_pack; ?>" type="text" class="form-control" placeholder="Enter Items per Inner Pack"  />
          		</div>			
          	</div> -->
          	<!-- <div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Inner Packs Per Master Pack</label>
          			<input id="inner_pack_per_master<?php echo $i+1; ?>" name="inner_pack_per_masteru[]" value="<?php echo $addition_item[$i]->inner_pack_per_master; ?>" type="text" class="form-control" placeholder="Enter Inner Packs Per Master Pack"  />
          		</div>			
          	</div> -->
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Boxes</label>
          			<input id="no_of_boxes<?php echo $i+1; ?>" name="no_of_boxesu[]" value="<?php echo $addition_item[$i]->no_of_boxes; ?>" type="text" class="form-control" placeholder="Enter Number of Boxes"  />
          		</div>			
          	</div>
          </div>
          <div class="col-md-12">
          	<!-- <div class="col-md-6">	
          		<div class="form-group">
          			<label for="product_code">Bullet Points</label>
          			<input id="bullet_points<?php echo $i+1; ?>" name="bullet_pointsu[]" value="<?php echo $addition_item[$i]->bullet_points; ?>" type="text" class="form-control" placeholder="Enter Bullet Points"  />
          		</div>			
          	</div> -->
          	
				<div class="col-md-6">	
				<a href="#" onclick="singledelete('<?php echo $base_url."product/removeprice/"; ?><?php echo $addition_item[$i]->p_id;?>/<?php echo $addition_item[$i]->id; ?>');" href="javascript:void(0);" style="margin-right: 87px; margin-top: 22px;" class="btn btn-danger pull-right"> Remove</a>	
			</div>
				</div>						
				</div>


				<?php } } else {  ?>	
				<div>	
				<div class="col-md-12">		
				<div class="col-md-2">	
				<div class="form-group">  
				<label for="size1">Size </label>	
				<select id="size1" name="size1[]" class="form-control jobtext" >	
				<option value="" selected>Select Size</option>
				<?php				
				if($allsize != ''){		
				for($k=0;$k<count($allsize);$k++)	
					{				
				?>			

				<option value='<?php echo $allsize[$k]->id; ?>'><?php echo $allsize[$k]->name; ?></option>	
				<?php } } ?>
				</select>	
				</div>	
				</div>	

				<div class="col-md-2">	
				<div class="form-group">  
				<label for="colour1">Colour </label>	
				<select id="colour1" name="colour1[]" class="form-control jobtext" >	
				<option value="" selected>Select Colour</option>
				<?php				
				if($allskintype != ''){		
				for($k=0;$k<count($allskintype);$k++)	
					{				
				?>			

				<option value='<?php echo $allskintype[$k]->id; ?>'><?php echo $allskintype[$k]->colour; ?></option>	
				<?php } } ?>
				</select>	
				</div>	
				</div>
										
				<div class="col-md-2">	
				<div class="form-group">  
                <label for="price1"> Price</label>   
				<input id="price1" name="price1[]" type="text" class="form-control" placeholder="Enter Price" />              
				</div>	
				</div>	
				
				<div class="col-md-2">	
					<div class="form-group">
							<label for="qty">Qty</label>    
							<input id="qty" name="qty1[]" type="text" class="form-control" placeholder="Enter Qty" value=""/>             
					</div>			
				</div>
				
				<div class="col-md-2">	
              	<div class="form-group">
              		<label for="product_code">Item Length(cm)</label>
              		<input id="item_length" name="item_length1[]" type="text" class="form-control" placeholder="Enter Item Length(cm)"  />
              	</div>			
              </div>

              <div class="col-md-2">	
              	<div class="form-group">
              		<label for="product_code">Item Width(cm)</label>
              		<input id="item_width" name="item_width1[]" type="text" class="form-control" placeholder="Enter Item Width(cm)"  />
              	</div>			
              </div>
              
          </div>
          <div class="col-md-12">
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Height(cm)</label>
          			<input id="item_height" name="item_height1[]" type="text" class="form-control" placeholder="Enter Item Height(cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Weight(grams)</label>
          			<input id="item_weight_gram" name="item_weight_gram1[]" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Length(cm)</label>
          			<input id="item_pck_length" name="item_pck_length1[]" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Width (cm)</label>
          			<input id="item_pck_width" name="item_pck_width1[]" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Item Package Height (cm)</label>
          			<input id="item_pck_height" name="item_pck_height1[]" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  />
          		</div>			
          	</div>

          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Package Weight (gram)</label>
          			<input id="package_gram" name="package_gram1[]" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  />
          		</div>			
          	</div>
          </div>

          <div class="col-md-12">
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Material</label>
          			<input id="material" name="material1[]" type="text" class="form-control" placeholder="Enter Material"  />
          		</div>			
          	</div>
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Items</label>
          			<input id="no_of_item" name="no_of_item1[]" type="text" class="form-control" placeholder="Enter Number of Items"  />
          		</div>			
          	</div>
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Pieces</label>
          			<input id="no_of_piece" name="no_of_piece1[]" type="text" class="form-control" placeholder="Enter Number of Pieces"  />
          		</div>			
          	</div>
          	<!-- <div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Items per Inner Pack</label>
          			<input id="item_per_inner_pack" name="item_per_inner_pack1[]" type="text" class="form-control" placeholder="Enter Items per Inner Pack"  />
          		</div>			
          	</div> -->
          	<!-- <div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Inner Packs Per Master Pack</label>
          			<input id="inner_pack_per_master" name="inner_pack_per_master1[]" type="text" class="form-control" placeholder="Enter Inner Packs Per Master Pack"  />
          		</div>			
          	</div> -->
          	<div class="col-md-2">	
          		<div class="form-group">
          			<label for="product_code">Number of Boxes</label>
          			<input id="no_of_boxes" name="no_of_boxes1[]" type="text" class="form-control" placeholder="Enter Number of Boxes"  />
          		</div>			
          	</div>
          </div>
          <!-- <div class="col-md-12">
          	<div class="col-md-6">	
          		<div class="form-group">
          			<label for="product_code">Bullet Points</label>
          			<input id="bullet_points" name="bullet_points1[]" type="text" class="form-control" placeholder="Enter Bullet Points"  />
          		</div>			
          	</div>
          </div> -->
      </div>



				<?php } ?>		

				<div class="input_fields_wrap12">	

				</div>									

				<div class="form-group">									
				<div class="col-sm-12">							
				<button style="border: medium none; margin-right: -12px; line-height: 23px; margin-top: -49px;" class="submit btn bg-purple pull-right" type="button" id="add_field_button12">Add Price</button>							
				</div>				
				</div>

				<!--<div class="form-group">
					<label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Cliam</label>
					<textarea id="cliam" name="cliam" class="form-control" placeholder="Enter Cliam"><?php  echo $cliam; ?></textarea>
				</div>-->

				<!-- <div class="form-group">
				<label for="name">Type of Bottle </label>
				<input id="typeofbottle" name="typeofbottle" value="<?php echo $typeofbottle;?>" type="text" class="form-control" placeholder="Enter Type of Bottle "  />
				</div>

				<div class="form-group">
					<label for="name">Texture</label>
					<input id="texture" name="texture" value="<?php echo $texture;?>" type="text" class="form-control" placeholder="Enter Texture"  />
				</div> -->
				<div class="form-group">
						<label for="product_code">Discount</label>
						<input id="discount" name="discount" value="<?php echo $discount; ?>" type="text" class="form-control" placeholder="Enter Discount"  />
					</div>
					<div class="form-group">
					<label for="product_code">Gst</label>
					<input id="gst" name="gst" type="text" value="<?php echo $gst; ?>" class="form-control" placeholder="Enter Gst"  />
				</div>					
									<!-- <div class="form-group">
					<label for="product_code">Customization</label>
					<input id="customization" name="customization" value="1" <?php if($customization == 1) {echo "checked";} ?> type="checkbox"  />
				</div>
				<div class="form-group">
					<label for="product_code">Customize Name Price</label>
					<input id="customization_name_prize" name="customization_name_prize" value="<?php echo $customization_name_prize; ?>" type="text" class="form-control" placeholder="Enter Customize Name Price"  />
				</div>
				<div class="form-group">
					<label for="product_code">Customize Design Price</label>
					<input id="customization_design_prize" name="customization_design_prize" type="text" value="<?php echo $customization_design_prize; ?>" class="form-control" placeholder="Enter Customize Design Price"  />
				</div> -->
				<div class="form-group">
                  <label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Description</label>
                  <textarea id="desc" name="description" class="form-control" placeholder="Enter Short Description"><?php  echo $description; ?></textarea>
                </div>

                <!-- <div class="form-group">
					<label for="short_desc" style="margin:15px 0 5px 0px; width:100%;"> Warranty Description</label>
					<textarea id="warranty_desc" name="warranty_desc" class="form-control" placeholder="Enter Warranty Description"><?php  echo $warranty_desc; ?></textarea>
				</div> -->

				<!-- <div class="form-group">
                  <label for="wash_and_care" style="margin:15px 0 5px 0px; width:100%;"> How to Use</label>
                  <textarea id="wash_and_care" name="wash_and_care" class="form-control" placeholder="Enter Short How to Use"><?php  echo $wash_and_care; ?></textarea>
                </div>

                <div class="form-group">
                  <label for="craft_description" style="margin:15px 0 5px 0px; width:100%;">Ingredients </label>
                  <textarea id="craft_description" name="craft_description" class="form-control" placeholder="Ingredients "><?php  echo $craft_description; ?></textarea>
                </div> -->
			
				<div class="form-group">
					<label for="craft_description" style="margin:15px 0 5px 0px; width:100%;">Search Tag</label>
					<textarea id="search_tag" name="search_tag" class="form-control" placeholder="Search Tag"><?php  echo $search_tag; ?></textarea>
				</div>

				<!-- <div class="form-group">
                  <label for="meta_title">Meta Title</label>
                  <input id="meta_title" name="meta_title" value="<?php echo $meta_title; ?>" type="text" class="form-control" placeholder="Enter Meta Title"  />
                </div>
				
				<div class="form-group">
                  <label for="meta_keyword">Meta Keywords</label>
                  <input id="meta_keyword" name="meta_keyword" value="<?php echo $meta_keyword; ?>" type="text" class="form-control" placeholder="Enter Meta Keywords"  />
                </div>
				
				
				<div class="form-group">
                  <label for="meta_desc">Meta Description</label>
                  <textarea id="meta_desc" name="meta_desc" type="text" class="form-control" placeholder="Enter Meta Description"  ><?php echo $meta_desc; ?></textarea>
                </div>
                
                <div class="form-group">
                  <label for="search_keywords">Search Keywords</label>
                  <textarea id="search_keywords" name="search_keywords" type="text" class="form-control" placeholder="Enter Search Keywords"  ><?php echo $search_keywords; ?></textarea>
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
		var cid="<?php echo $category_id; ?>";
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
		var sid="<?php echo $subcatefory_id; ?>";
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
 function delete_chart(id){
	   var url = '<?php echo $base_url;?>product/delete_sizechart';
    $.ajax({
        url: url,
        type: 'post',
        data: 'id=' + id,
        success:function(msg)
        {
            console.log(msg);
			
            if(msg == "1"){ 

         jQuery("#size_charts").load(" #size_charts");
                return false; 
            }
            else{
                console.log("err");
            }
                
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
//     CKEDITOR.disableAutoInline = false;
// });


// jQuery(document).ready(function () {
// 	"use strict";
// 	Core.init();
// 	Ajax.init();
// 	CKEDITOR.replace('craft_description',
// 	{
// 	});
//     CKEDITOR.disableAutoInline = false;
// });

// jQuery(document).ready(function () {
// 	"use strict";
// 	Core.init();
// 	Ajax.init();
// 	CKEDITOR.replace('warranty_desc',
// 	{
  
// 	});
//     CKEDITOR.disableAutoInline = false;
// });


</script>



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
	$(wrapper).append('<div><div class="col-md-12"><div class="col-md-2"><div class="form-group"><label for="categoryname">Size </label><select id="size'+b+'" name="size1[]" class="form-control jobtext" ><option value="" selected>Select Size</option><?php if($allsize != ""){ for($k=0;$k<count($allsize);$k++) { ?> <option value="<?php echo $allsize[$k]->id; ?>"><?php echo $allsize[$k]->name; ?></option><?php } } ?></select></div></div><div class="col-md-2">	<div class="form-group">  <label for="colour1">Colour </label>	<select id="colour'+b+'" name="colour1[]" class="form-control jobtext" > <option value="" selected>Select Colour</option> <?php	if($allskintype != ''){	for($k=0;$k<count($allskintype);$k++)	{	?>	<option value="<?php echo $allskintype[$k]->id; ?>"><?php echo $allskintype[$k]->colour; ?></option>	<?php } } ?> </select>	</div>	</div><div class="col-md-2"><div class="form-group"><label for="categoryname"> Price</label><input id="price'+b+'" name="price1[]" type="text" class="form-control" placeholder="Enter  Price" /></div></div><div class="col-md-2"><div class="form-group"><label for="qty">Qty</label><input id="qty" name="qty1[]" type="text" class="form-control" placeholder="Enter Qty" /></div></div><div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Length(cm)</label> <input id="item_length" name="item_length1[]" type="text" class="form-control" placeholder="Enter Item Length(cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Width(cm)</label> <input id="item_width" name="item_width1[]" type="text" class="form-control" placeholder="Enter Item Width(cm)"  /> </div> </div> </div> <div class="col-md-12"> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Height(cm)</label> <input id="item_height" name="item_height1[]" type="text" class="form-control" placeholder="Enter Item Height(cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Weight(grams)</label> <input id="item_weight_gram" name="item_weight_gram1[]" type="text" class="form-control" placeholder="Enter Item Weight(grams)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Package Length(cm)</label> <input id="item_pck_length" name="item_pck_length1[]" type="text" class="form-control" placeholder="Enter Item Package Length(cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Package Width (cm)</label> <input id="item_pck_width" name="item_pck_width1[]" type="text" class="form-control" placeholder="Enter Item Package Width (cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Item Package Height (cm)</label> <input id="item_pck_height" name="item_pck_height1[]" type="text" class="form-control" placeholder="Enter Item Package Height (cm)"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Package Weight (gram)</label> <input id="package_gram" name="package_gram1[]" type="text" class="form-control" placeholder="Enter Package Weight (gram)"  /> </div> </div> </div> <div class="col-md-12"> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Material</label> <input id="material" name="material1[]" type="text" class="form-control" placeholder="Enter Material"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Number of Items</label> <input id="no_of_item" name="no_of_item1[]" type="text" class="form-control" placeholder="Enter Number of Items"  /> </div> </div> <div class="col-md-2"> <div class="form-group"> <label for="product_code">Number of Pieces</label> <input id="no_of_piece" name="no_of_piece1[]" type="text" class="form-control" placeholder="Enter Number of Pieces"  /> </div> </div>   <div class="col-md-2"> <div class="form-group"> <label for="product_code">Number of Boxes</label> <input id="no_of_boxes" name="no_of_boxes1[]" type="text" class="form-control" placeholder="Enter Number of Boxes"  /> </div> </div> </div> <a href="#" class="btn btn-danger pull-right remove_field1" style="margin-right: 87px; margin-top: 24px;">Remove</a></div>'); }
	}); 
    $(wrapper).on("click",".remove_field1", function(e){  
	e.preventDefault(); 
	$(this).parent('div').remove();
	b--; 
	})
	});
	
	</script>
	
	
	
	<script>
	
	 function singledelete(url)
	 {
		 window.location.href=url;
	 }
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
	$('#rfa_multiple_select5 .fs-label').text('Select Product');
</script>