<?php include('include/header.php');?>


<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
  <!-- Start: Content -->
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
          <li class="crumb-active"><a href="javascript:void(0);">Product</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>         
          <li class="crumb-trail">Product</li>
        </ol>
      </div>
    </div>
    <div id="content">
      
      <div class="row">
                
<?php if($this->session->flashdata('L_strErrorMessage')){ ?>
		  <div class="alert alert-success alert-dismissable">
                                        <i class="fa fa-check"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Success!</b> <?php echo $this->session->flashdata('L_strErrorMessage',5); ?>
			</div>         
  <?php } ?>


<?php if($this->session->flashdata('flashError')!=''){ ?>
<div class="alert alert-danger alert-dismissable">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Error!</b> <?php echo $this->session->flashdata('flashError',5); ?>
                                    </div>
<?php }  ?>

		<div class="col-md-12">
		<a href="javascript:void('0');" onclick="deletecountry();" class="btn btn-danger pull-right"  style="margin-left:10px"><i class="fa fa-trash-o"></i> Delete</a>
		<!--<a href="<?php echo $base_url;?>product/xlsuploadattributes" class="btn btn-alert pull-right" style="margin-left:10px"><i class="fa fa-plus" ></i> Update Attributes</a>-->
		<!--<a href="<?php echo $base_url;?>product/download_attributes" class="btn btn-alert pull-right" style="margin-left:10px"><i class="fa fa-plus" ></i> Download Attributes</a>-->
		<!--<a href="<?php echo $base_url;?>product/download_product" class="btn btn-alert pull-right" style="margin-left:10px"><i class="fa fa-plus" ></i> Download Current Product Inventory</a>-->
		<!--<a href="<?php echo $base_url;?>product/xlsuploadproduct" class="btn btn-alert pull-right" style="margin-left:10px"><i class="fa fa-plus" ></i> Add Bulk Products</a>-->
		<a href="<?php echo $base_url;?>product/add/" class="btn btn-alert pull-right"><i class="fa fa-plus"></i> Add Product</a>
		
		</div>
		<div class="clearfix">&nbsp;</div>
			  
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-list-alt"></span>Product Listing </span> </div>
            <div class="panel-body">
			  <form action="<?php echo $base_url."product/deletes";?>" method="post" enctype="multipart/form-data" id="form">
			  <INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
   
              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Select</th>
                      <th>Product Name</th>
					  <th>SKU Code</th>
					  <th>Category </th>
					  <th>Set As Home</th>
					  <th>Best Selling</th>
                     <!--  <th>Craft </th>
					  <th>Redefining Indian Crafts</th> -->
					  <th>Add Image</th>
                      <th class="sorting" role="columnheader" aria-controls="table-2" style="width: auto;">Action</th>
                    </tr>
                  </thead>
     
				  
                  <tbody>
                <?php if($result){ for($i=0;$i<count($result);$i++){ ?>
         <tr>
					<td><input name="selected[]" id="selected[]" value="<?php echo $result[$i]['id']; ?>" type="checkbox"  class="minimal-red"></td>
					       
                          <td><?php echo $result[$i]['name']; ?></td>
						  <td><?php echo $result[$i]['product_code']; ?></td>
						  <?php $category =  $this->product_model->get_cate_name($result[$i]['category_id']); ?>
						  <td><?php if($category) { foreach ($category as $key => $category_name) {
						  	echo $category_name->name; if(count($category) > 1) { echo "," ;}
						  } } ?></td>	
						  <td> 
						<input type="checkbox" id="set_home" name="set_home"  value="1" onclick="featured_product('<?php echo $result[$i]['id']; ?>',this);" <?php if($result[$i]['set_home'] == '1') { echo "checked"; } ?> >
					</td>

					<td> 
						<input type="checkbox" id="best_selling" name="best_selling"  value="1" onclick="best_selling_product('<?php echo $result[$i]['id']; ?>',this);" <?php if($result[$i]['best_selling'] == '1') { echo "checked"; } ?> >
					</td>
						 <td><a class="btn bg-purple2" title="Edit" href="<?php echo $base_url."product/editimage/"; ?><?php echo $result[$i]['id']; ?>">Add Image</a></td>
						 
					
                        <td><a class="btn bg-purple2" title="Edit" href="<?php echo $base_url."product/edit/"; ?><?php echo $result[$i]['id'];?>">
					<i class="fa fa-pencil"></i></a></td>
					
        </tr>
				<?php }   } else { echo 'No Product Found'; } ?>           
                  </body>
                </table>
              </div>
			  </form>
			</div>
          </div>
        </div>
        <div class="clearfix"></div>
      </div>
      
      
    </div>
  </section>
  
  <?php include('include/sidebar_right.php');?>
 </div>
<!-- End #Main --> 
<?php include('include/footer.php')?>


<!-- DATA TABES SCRIPT -->
	<link href="<?php echo $base_url_views; ?>plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <script src="<?php echo $base_url_views; ?>plugins/datatables/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="<?php echo $base_url_views; ?>plugins/datatables/dataTables.bootstrap.min.js" type="text/javascript"></script>
	<link href="<?php echo $base_url_views; ?>plugins/iCheck/minimal/_all.css" rel="stylesheet" type="text/css" />
	<script src="<?php echo $base_url_views; ?>plugins/iCheck/icheck.min.js" type="text/javascript"></script>
	
 <!-- page script -->
    <script type="text/javascript">
      $(function () {
        $('#example1').dataTable({
          "bPaginate": true,
          "bLengthChange": true,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false
        });
		
	   $('input[type="checkbox"].minimal-red, input[type="radio"].minimal-red').iCheck({
          checkboxClass: 'icheckbox_minimal-red',
          radioClass: 'iradio_minimal-red'
        });
		
      });
    </script>
      

<script>
function approve(url,is_active){
		if(is_active=='1'){
		var t = confirm('Are you sure you want to Active Coupan ?');	
			}
		else
		{
		var t = confirm('Are you sure you want to Deactive Coupan  ?');
				}
			
			if(t){
			window.location.href = url+"/"+is_active;
				} 
			else {
				return false; 
				}
}
function deletecountry(){
	var checked = $("#form input:checked").length > 0;
    if (!checked)
	{
        alert("Please select at least one record to delete");
        return false;
    }
	else
	{
		var conf = confirm("Do you want to delete?");
		if(conf == true){
			$('#form').submit(); 
			return true;
		}else{
			return false;
		}
		
	}
	 
    }
</script>
 
     <script>
	 function featured_product(id,value)
	 
	 {
		 
			if(value.checked)
			{
				
				var base_url = '<?php echo $base_url. 'product/featured_product';?>';
				window.location = base_url+"/"+id+"/1";				
			}
			else
			{
				
				var base_url = '<?php echo $base_url. 'product/featured_product';?>';
				window.location = base_url+"/"+id+"/0";
			}
		
	 }

	  function best_selling_product(id,value)
	 
	 {
		 
			if(value.checked)
			{
				
				var base_url = '<?php echo $base_url. 'product/best_selling_pro';?>';
				window.location = base_url+"/"+id+"/1";				
			}
			else
			{
				
				var base_url = '<?php echo $base_url. 'product/best_selling_pro';?>';
				window.location = base_url+"/"+id+"/0";
			}
		
	 }
	 
	 </script>