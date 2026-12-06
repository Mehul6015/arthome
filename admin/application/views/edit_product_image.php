<?php include('include/header.php');?>
<!-- Start: Main -->
<div id="main">
  <?php include('include/sidebar_left.php');?>
  <!-- Start: Content -->
  <section id="content_wrapper">
    <div id="topbar">
      <div class="topbar-left">
        <ol class="breadcrumb">
          <li class="crumb-active"><a href="javascript:void(0);"> Edit Product Image</a></li>
          <li class="crumb-icon"><a href="<?php echo $base_url; ?>"><span class="glyphicon glyphicon-home"></span></a></li>
          <li class="crumb-link"><a href="<?php echo $base_url; ?>product/lists">Product</a></li>
          <li class="crumb-trail">Edit Product Image</li>
        </ol>
      </div>
    </div>
    <div id="content">
      <div class="row">
        <div class="col-md-12">
          <div class="panel"> <!--div class="panel-heading"> <span class="panel-title"> <span class="glyphicon glyphicon-lock"></span> Add Banner Position </span> </div-->
            <div class="panel-body">
              <?php if($this->session->flashdata('L_strErrorMessage'))   { ?>
              <div class="alert alert-success alert-dismissable"> <i class="fa fa-check"></i>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <b>Success!</b> <?php echo $this->session->flashdata('L_strErrorMessage',5); ?> </div>
              <?php } ?>
              <?php if($this->session->flashdata('flashError')!='') { ?>
              <div class="alert alert-danger alert-dismissable"> <i class="fa fa-warning"></i>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <b>Error!</b> <?php echo $this->session->flashdata('flashError',5); ?> </div>
              <?php }  ?>
              <div id="validator"  class="alert alert-danger alert-dismissable" style="display:none;"> <i class="fa fa-warning"></i>
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <b>Error &nbsp; </b><span id="error_msg1"></span> </div>
              <div class="col-md-12">
                <form role="form" id="form" method="post" action="<?php echo $base_url;?>product/editimage/<?php echo $result->id; ?>" enctype="multipart/form-data">
                  <INPUT TYPE="hidden" NAME="hidPgRefRan" VALUE="<?php echo rand();?>">
                  <INPUT TYPE="hidden" NAME="action" VALUE="edit">
                  <INPUT TYPE="hidden" NAME="hiddenaction" VALUE="<?php echo $result->id;?>">
                  <div class="form-group">
                    <label for="fabricname">Upload Image </label>
                    <input id="attachment1" name="attachment1[]" multiple type="file" class="form-control"/>
                  </div>
                  Note :- </br>
                  1) Image Size 725px X 1020px</br>
                  2) Image Should Not More Then 1 MB.
                  <div class="form-group">
                    <input class="submit btn bg-purple pull-right" type="submit" value="Submit" onclick="javascript:validate();return false;"/>
                    <a href="<?php echo $base_url;?>product/lists" class="submit btn bg-purple pull-right" style="margin-right: 10px;" />Cancel</a> </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
      <style>
.border_parts tr td{border:1px solid #ccc; padding:6px 6px 0px 6px; width:413px; float:left; border-collapse:collapse; border-spacing:0px;}
</style>
      <table class="border_parts">
        <tr>
          <?php if($productimages != '' && count($productimages) > 0) {					$i=1;					foreach($productimages as $images)					{					?>
          <td colspan="2" style="width:340px; height:300px; margin-right:12px; margin-bottom:12px; background:#fff;"><img style="height: 202px; width: 100%;" src="<?php echo $this->config->item('front_base_url')."upload/products/".$images->image; ?>" /> &nbsp;<br>

                  <label for="categoryname">Colour </label>                                         
                    <select id="colour" name="colour" onchange="setcolor('<?php echo $images->id; ?>','<?php echo $images->pid; ?>',this.value);">                            
                      <option value="" selected>Select Colour</option>                 <?php                           
                    if($allskintype != ''){ 
                      for($k=0;$k<count($allskintype);$k++) 
                      {   
                        ?>    
                        <option value='<?php echo $allskintype[$k]->id; ?>' <?php if($images->backimage == $allskintype[$k]->id) {echo "selected";} ?>><?php echo $allskintype[$k]->colour; ?>     
                      </option> 
                    <?php } } ?>  
                  </select>
             
              <div style="float: right;">
            <label style="font-size:14px; font-weight:normal;" class="" for="inputEmail">Set Base Image </label>
            &nbsp;
            <input type="radio" name="baseimage" value="<?php echo $images->pid; ?>" <?php if($images->baseimage == '1') { echo "checked='checked'"; } ?>  onclick="setbaseimg('<?php echo $images->id; ?>','<?php echo $images->pid; ?>','<?php echo $i;	?>');" />
            &nbsp;&nbsp;
            </div>
            <!-- <label style="font-size:14px; font-weight:normal;" class="" for="inputEmail">Set Order </label>
            &nbsp;&nbsp;&nbsp;
            <input type="text" name="image_index" value="<?php echo $images->image_index;	?>" id="image_index" style="border: 1px solid rgb(204, 204, 204); text-align: center; width: 32px;" onblur="udpaterecors(this.value,'<?php echo $images->id;?>','<?php echo $images->pid; ?>');"> -->
             <a style="float: right; font-size: 12px; margin: 10px 0px; padding: 3px 0 2px; width: 64px;" class="btn btn-default" onclick="removeimage('<?php echo $this->config->item('base_url')."product/removeimage/".$images->id."/".$images->pid ;?>');"							href="#">Remove</a><br>
            <br></td>
          <?php				$i++;					}					} ?>
        </tr>
      </table>
    </div>
  </section>
  <!-- End: Content -->
  <?php include('include/sidebar_right.php');?>
</div>
<!-- End #Main -->
<?php include('include/footer.php')?>
<script>	function validate(){		
var attachment1 = $("#attachment1").val();		
if(attachment1 == ''){			
//alert('Please Enter Fabric ');			$("#error_msg1").html("Please Select Image.");				$("#validator").css("display","block");			return false;		}		$('#form').submit();	}	 	
</script>
<script>		
  function removeimage(url)	{			
    var t = confirm('Are you sure you want to remove the image');			
    if(t)			{				
      window.location.href=url;			
    }			else			{			}		}		
    function udpaterecors(val,id,pid){			
      var t = confirm('Are you sure you want to set update order of image');			
      if(t)			{				
        var url = '<?php echo $this->config->item("base_url"); ?>product/updateorder/'+val+'/'+id+'/'+pid;				window.location.href=url;			}			else			{			}		}	

        function setbaseimg(id,pid,image_index)		{			
          var t = confirm('Are you sure you want to set these image as baseimage');			
          if(t)			{				
            var url = '<?php echo $this->config->item("base_url"); ?>product/setbaseimg/'+id+'/'+pid+'/'+image_index;				
            window.location.href=url;			
          }			else			{			}		}

          function setcolor(id,pid,color_id)   {     
          var t = confirm('Are you sure you want to set these Color');     
          if(t)     {       
            var url = '<?php echo $this->config->item("base_url"); ?>product/setcolor/'+id+'/'+pid+'/'+color_id;       
            window.location.href=url;     
          }     }	
        </script>