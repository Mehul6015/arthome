<?php include('include/header.php');?>
<div id="main">
 <?php include('include/sidebar_left.php');?>
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
          <li class="crumb-active"><a href="#">Sales Report</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-trail">Sales Report</li>
        </ol>
      </div>
    </div>
    <div id="content">

      <div class="row">

<?php if($this->session->flashdata('L_strErrorMessage'))
  { ?>
		  <div class="alert alert-success alert-dismissable">
                                        <i class="fa fa-check"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Success!</b> <?php echo $this->session->flashdata('L_strErrorMessage',5); ?>
                                    </div>



  <?php }


  ?>
<?php if($this->session->flashdata('flashError')!='') { ?>
<div class="alert alert-danger alert-dismissable">
                                        <i class="fa fa-warning"></i>
                                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                                        <b>Error!</b> <?php echo $this->session->flashdata('flashError',5); ?>
                                    </div>
<?php }  ?>


<div class="col-md-12">
		<form action="<?php echo $base_url."reports_management/download_report";?>" method="post" enctype="multipart/form-data">

			<input type="hidden" value="<?php echo $startdate; ?>" id="startdate1" name="startdate">	
			<input type="hidden" value="<?php echo $enddate; ?>" id="enddate1" name="enddate">	
			<input type="hidden" value="<?php echo $status; ?>" id="status" name="status">	


			<input class="submit btn btn-alert pull-right " type="submit" value="Download Report">	

			<!--<a href="#" onclick="download_report();" class="btn btn-alert pull-right"><i class="fa fa-plus"></i> Download Report</a> -->
	</form>
		</div>
		<div class="clearfix">&nbsp;</div>
      </div>
	  
	  <div class="row">
	     <div class="col-md-12">			
			  <div class="panel">
            <div class="panel-heading"> <span class="panel-title" > <span class="glyphicon glyphicon-search"></span>Search Sales Report  </span> </div>
			<div class="panel-body">
           <form action="<?php echo $base_url."reports_management/order";?>" method="post" enctype="multipart/form-data"> 
		   
				  <div class="form-group col-md-3">
                  <label for="categoryname">Start Date</label>
                  <input id="startdate" name="startdate" class="form-control" value="<?php echo $startdate; ?>" type="text" placeholder="Select Date" />
				  </div>
				  
				  <div class="form-group col-md-3">
                  <label for="categoryname">End Date</label>
                  <input id="enddate" name="enddate" class="form-control" value="<?php echo $enddate; ?>" type="text" placeholder="Select Date"/>
				  </div>
				  
				
				
                <div class="form-group col-md-3">
					<label for="inputEmail">Order Status</label>
					<select  id="status" name="status" class="form-control" >
					<option value="" selected>Please Select Status</option>
						  <option value="P"<?php if($status=='P'){ echo 'selected';} ?>>Pending</option>
						  <option value="S"<?php if($status=='S'){ echo 'selected';} ?>>Shipped</option>
                          <option value="D"<?php if($status=='D'){ echo 'selected';} ?>>Delivered</option>
                          <option value="O"<?php if($status=='O'){ echo 'selected';} ?>>Out of Delivery</option>
						  <option value="K"<?php if($status=='K'){ echo 'selected';} ?>>Packed</option>
                          <!--<option value="C"<?php if($status=='C'){ echo 'selected';} ?>>Canceled</option>-->
					</select>
				</div>
			<div class="form-group col-md-1">
			<label for="inputEmail">&nbsp;</label>
			<input class="submit btn bg-purple2 pull-right " type="submit" value="Search">	
			</div>
			
			<div class="form-group col-md-1">
			<label for="inputEmail">&nbsp;</label>
			 <a href="<?php echo $base_url;?>reports_management/order" class="submit btn bg-purple2 pull-right"/>Reset</a>
			</div>
				 <!-- <div class="form-group col-md-3">
                  <label for="categoryname">Total Orders :</label> <?php echo $totalorder; ?>
				  </div>
			
				   <div class="form-group col-md-3">
                  <label for="categoryname">Total Amount : Rs.</label> <?php echo $ordertotal; ?>
				  </div> -->
			</form>
			</div>
			</div>
			</div>
	  </div>
	  
	  
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-list-alt"></span>Sales Report List</span> </div>
            <div class="panel-body">
			  <form action="<?php echo $base_url."orders/deleteOrders";?>" method="post" enctype="multipart/form-data" id="form">
			  <INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">

              <div class="table-responsive">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
						<th>Select</th>
						<th>Order ID</th>
						<th>Order Date</th>
						<th>User Name</th>
						<th>Amount</th>
						<th>Payment Mode</th>
						<th>Payment Status</th> 
						<th>Order Status</th>
						<!--<th>Action</th>
						<th>Action</th>-->
                    </tr>
                  </thead>

                  <tbody>
                <?php
				
				
                  if (isset($orders_list) and count($orders_list)) {
					//  print_r($orders_list); die;
					foreach ($orders_list as $key => $orders) {
				?>
				
				
				<tr>
					<td><input name="selected[]" id="selected[]" value="<?php echo $orders['order_id']; ?>" type="checkbox"  class="minimal-red"></td>
					<td><?php echo $orders['order_id']; ?></td>
					
					<td><?php
							$order_date = strtotime( $orders['cdate'] );
									echo $mysqldate = date( 'F d, Y', $order_date );?></td>
					
					<td><?php echo $orders['user_name']; ?></td>
					<td>Rs.<?php echo number_format($orders['order_total']); ?></td>
					 <td> 
						<?php 
							if($orders['paymentmode'] == '1'){  
								echo 'Cash On Delivery';
							}elseif($orders['paymentmode'] == '2'){ 
								echo 'Online Payment'; 
							} ?>
					</td> 
					<td> 
						<?php if($orders['payment_status']=='-'){ echo "Success"; }else{ echo $orders['payment_status'];	 }  ?>
					</td>
					
					
                     <td> <?php if($orders['order_status'] == 'P')
					{
						echo 'Pending';					
					}
					else if($orders['order_status'] == 'K')
					{
					echo 'Packed';	
					} 
					else if($orders['order_status'] == 'R')
					{
					echo 'Processing';	
					} 
					else if($orders['order_status'] == 'S')
					{
					echo 'Shipped';	
					}
					else if($orders['order_status'] == 'O')
					{
					echo 'Out For Delivery';	
					}					
					else if($orders['order_status'] == 'D')
					{
					echo 'Delivered';	
					} else 
					{
						echo 'Canceled';	
					}
						?> 
                    </td> 
				
					<!--<td>
                        <a class="btn bg-purple2" href="<?php echo $base_url.'orders/detail/'.$orders['order_id']?>" title="Detail">
                          <i class="fa fa-eye">Details</i>
                        </a>
                    </td>-->
				</tr>
				<?php
                    }
                  } else {
					  echo 'No Orders Available.';
				  }
                ?>
                  </tbody>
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
function statust(order_id,status)
{
		var conf = confirm("Are you sure want to change Status ?");
		if(conf == true){
		var base_url = '<?php echo $base_url.'orders/changeStatusmail'; ?>';
				window.location = base_url+"/"+order_id+"/"+status;
		return true;
		}else{
			return false;
		}
	
}	
</script>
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
