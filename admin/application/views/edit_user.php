<?php include('include/header.php');?>

<!-- Start: Main -->
<div id="main"> 
  
 <?php include('include/sidebar_left.php');?>
 
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
		  <li class="crumb-active"><a href="javascript:void(0);"> Edit <?php echo $display_name; ?></a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>user/<?php echo $button_url; ?>"><?php echo $display_name; ?></a></li>
          <li class="crumb-trail">Edit <?php echo $display_name; ?></li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel">
            <div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span>Edit <?php echo $display_name; ?></span> </div>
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
			
            <form role="form" id="form" method="post" action="<?php echo $base_url;?>user/edit/<?php echo $id; ?>" enctype="multipart/form-data" >
			<INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
			<INPUT TYPE="hidden" NAME="action" VALUE="edit_user">
			<INPUT TYPE="hidden" NAME="hiddenaction" VALUE="<?php echo $id;?>">

				
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Company Name</label>
                  <input id="company_name" name="company_name" type="text"  class="form-control" placeholder="Enter Company Name" value="<?php echo $company_name; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Registered Address </label>
                  <textarea id="registered_address" name="registered_address" type="text"  class="form-control" placeholder="Enter Category Name" /><?php echo $registered_address; ?></textarea>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Address </label>
                  <textarea id="address" name="address" type="text"  class="form-control" placeholder="Enter Address" /><?php echo $address; ?></textarea>
                </div>
				<?php if($flage==1){ ?>
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Pincode. </label>
                  <input id="pincode" name="pincode" type="text"  class="form-control" placeholder="Enter Pincode." value="<?php echo $pincode; ?>"/>
                </div>
				<?php } ?>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Tel No. </label>
                  <input id="tel_no" name="tel_no" type="text"  class="form-control" placeholder="Enter Tel No." value="<?php echo $tel_no; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Fax No</label>
                  <input id="Fax_No" name="Fax_No" type="text"  class="form-control" placeholder="Enter Category Name" value="<?php echo $Fax_No; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Email Id* </label>
                  <input id="email_id" name="email_id" type="text"  class="form-control" placeholder="Enter Category Name" value="<?php echo $email_id; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Website </label>
                  <input id="Website" name="Website" type="text"  class="form-control" placeholder="Enter Category Name" value="<?php echo $Website; ?>"/>
                </div>
				
				<!--<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Vat Tin No. </label>
                  <input id="Vat_Tin_No" name="Vat_Tin_No" type="text"  class="form-control" placeholder="Enter Vat Tin No." value="<?php echo $Vat_Tin_No; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">CST No. </label>
                  <input id="CST_No" name="CST_No" type="text"  class="form-control" placeholder="Enter CST No." value="<?php echo $CST_No; ?>"/>
                </div>-->
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">GST No. </label>
                  <input id="Service_Tax_no" name="Service_Tax_no" type="text"  class="form-control" placeholder="Enter Service Tax no." value="<?php echo $Service_Tax_no; ?>"/>
                </div>
				
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Pancard No.</label>
                  <input id="pancardnumber" name="pancardnumber" type="text"  class="form-control" placeholder="Enter Pancard No." value="<?php echo $pancardnumber; ?>"/>
                </div>
				
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Excise Reg No. </label>
                  <input id="Excise_Reg_No" name="Excise_Reg_No" type="text"  class="form-control" placeholder="Enter Excise Reg No." value="<?php echo $Excise_Reg_No; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Gumasta Lisence No. </label>
                  <input id="Gumasta_Lisence_No" name="Gumasta_Lisence_No" type="text"  class="form-control" placeholder="Enter Gumasta Lisence No." value="<?php echo $Gumasta_Lisence_No; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Contact Person Detail 1 </label>
                  <input id="Contact_Person1" name="Contact_Person1" type="text"  class="form-control" placeholder="Enter Contact Person Detail 1" value="<?php echo $Contact_Person1; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Contact Person Detail  2</label>
                  <input id="Contact_Person2" name="Contact_Person2" type="text"  class="form-control" placeholder="Enter Contact Person Detail 2" value="<?php echo $Contact_Person2; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Distributor / Wholesaler* </label>
								<select name="Distributor_Wholeseller" id="Distributor_Wholeseller" class="form-control">
								    <option selected="" value="">Please Select</option>
									<option value="Distributor" <?php if($Distributor_Wholeseller=="Distributor"){ echo "selected";} ?>>Distributor</option>
									<option value="Wholeseller" <?php if($Distributor_Wholeseller=="Wholeseller"){ echo "selected";} ?>>Wholeseller</option>
								</select>

                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Business Area </label>
                  <input id="Business_Area" name="Business_Area" type="text"  class="form-control" placeholder="Enter Business Area" value="<?php echo $Business_Area; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Bank Name </label>
                  <input id="Bank_Name" name="Bank_Name" type="text"  class="form-control" placeholder="Enter Bank Name" value="<?php echo $Bank_Name; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Account Holder Name </label>
                  <input id="Account_Holder_Name" name="Account_Holder_Name" type="text"  class="form-control" placeholder="Enter Account Holder Name" value="<?php echo $Account_Holder_Name; ?>"/>
                </div>
				
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Account No </label>
                  <input id="Account_No" name="Account_No" type="text"  class="form-control" placeholder="Enter Account No" value="<?php echo $Account_No; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name"> IFSC Code </label>
                  <input id="IFSC_Code" name="IFSC_Code" type="text"  class="form-control" placeholder="Enter IFSC Code" value="<?php echo $IFSC_Code; ?>"/>
                </div>
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">No of years in Business </label>
                  <input id="No_of_years_in_Business" name="No_of_years_in_Business" type="text"  class="form-control" placeholder="Enter No of years in Business" value="<?php echo $No_of_years_in_Business; ?>"/>
                </div>
				
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">List of Customers </label>
                  <input id="List_of_Customers" name="List_of_Customers" type="text"  class="form-control" placeholder="Enter List of Customers" value="<?php echo $List_of_Customers; ?>"/>
                </div>
			
				<?php if($flage==1){?>
				<div class="form-group">
                  <label style="width:100%; margin:15px 0 5px;" for="name">Commission</label>
                  <input id="commission" name="commission" type="text"  class="form-control" placeholder="Enter Commission" value="<?php echo $commission; ?>"/>
                </div>
				<?php }else{ ?>
					<input name="commission" type="hidden"  value=""/>
				<?php } ?>
				
				
				</div>

				<div class="form-group">
                  <input class="submit btn bg-purple pull-right" type="submit" value="Update" onclick="javascript:validate();return false;"/>
				   <a href="<?php echo $base_url;?>user/<?php echo $button_url; ?>" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a>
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
	
		var company_name = $("#company_name").val();
		if(company_name == ''){		
			$("#error_msg1").html("Please Enter Company Name.");
			$("#validator").css("display","block");
			return false;
		}
		
		var registered_address = $("#registered_address").val();
		if(registered_address == ''){		
			$("#error_msg1").html("Please Enter Registered Address.");
			$("#validator").css("display","block");
			return false;
		}
		var address = $("#address").val();
		if(address == ''){		
			$("#error_msg1").html("Please Enter Address.");
			$("#validator").css("display","block");
			return false;
		}
		var tel_no = $("#tel_no").val();
		if(tel_no == ''){		
			$("#error_msg1").html("Please Enter Tel No.");
			$("#validator").css("display","block");
			return false;
		}
			
		/*var Vat_Tin_No = $("#Vat_Tin_No").val();
		if(Vat_Tin_No == ''){		
			$("#error_msg1").html("Please Enter Vat Tin No.");
			$("#validator").css("display","block");
			return false;
		}*/
		var Service_Tax_no = $("#Service_Tax_no").val();
		if(Service_Tax_no == ''){		
			$("#error_msg1").html("Please Enter Service Tax no.");
			$("#validator").css("display","block");
			return false;
		}
		var Gumasta_Lisence_No = $("#Gumasta_Lisence_No").val();
		if(Gumasta_Lisence_No == ''){		
			$("#error_msg1").html("Please Enter Gumasta Lisence No.");
			$("#validator").css("display","block");
			return false;
		}
		var Contact_Person1 = $("#Contact_Person1").val();
		if(Contact_Person1 == ''){		
			$("#error_msg1").html("Please Enter Contact Person Detail 1.");
			$("#validator").css("display","block");
			return false;
		}
		var Contact_Person2 = $("#Contact_Person2").val();
		if(Contact_Person2 == ''){		
			$("#error_msg1").html("Please Enter Contact Person Detail 2.");
			$("#validator").css("display","block");
			return false;
		}
		var Distributor_Wholeseller = $("#Distributor_Wholeseller").val();
		if(Distributor_Wholeseller == ''){		
			$("#error_msg1").html("Please Select Distributor / Wholesaler.");
			$("#validator").css("display","block");
			return false;
		}
		var Bank_Name = $("#Bank_Name").val();
		if(Bank_Name == ''){		
			$("#error_msg1").html("Please Enter Bank Name.");
			$("#validator").css("display","block");
			return false;
		}
		var Account_Holder_Name = $("#Account_Holder_Name").val();
		if(Account_Holder_Name == ''){		
			$("#error_msg1").html("Please Enter Account Holder Name.");
			$("#validator").css("display","block");
			return false;
		}
		var Account_No = $("#Account_No").val();
		if(Account_No == ''){		
			$("#error_msg1").html("Please Enter Account No.");
			$("#validator").css("display","block");
			return false;
		}
		var IFSC_Code = $("#IFSC_Code").val();
		if(IFSC_Code == ''){		
			$("#error_msg1").html("Please Enter IFSC Code.");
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