<?php
	class Product extends CI_Controller {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('adminId') == ''){
			redirect($this->config->item('base_url'));
        }
		$this->load->model('product_model');
		ini_set('max_execution_time', 30000);
		ini_set("allow_url_fopen", 1);		
	}
function lists()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		$config['base_url'] = $url_to_paging.'coupan/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		
		$data['coupanname'] = $this->input->post('coupanname');
		$data['startdate'] = $this->input->post('startdate');
		$data['enddate'] = $this->input->post('enddate');
		$per_page = '1';
		$perpage = '3';
		
		$return = $this->product_model->lists($config['per_page'],$this->uri->segment(3), $data);
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		
		$this->pagination->initialize($config);
		$this->load->view('list_product', $data);
	}
	function add(){
        
		$L_strErrorMessage='';
		$form_field = $data = array(
            
			'name' => '',
			
			'category_id' => '',
			'product_id' => '',
			'page_url' =>'',
			'description' => '',
			'product_code' => '',
			'gst' => '',
			// 'craft_description'=>'',
			// 'brand_id' =>'',
			// 'customization' =>'',
			// 'customization_name_prize' =>'',
			// 'customization_design_prize'=>'',
			// 'typeofbottle' =>'',
			// 'texture' =>'',
			'search_tag'=>'',
			// 'meta_title' => '',
			// 'meta_keyword' => '',
			// 'meta_desc' => '',
			// 'search_keywords' => '',
			'discount' => '',
			// 'item_length' =>'',
			// 'item_width' => '',
			// 'item_height' => '',
			// 'item_weight_gram' => '',
			// 'item_pck_length' =>'',
			// 'item_pck_width' => '',
			// 'item_pck_height' => '',
			// 'package_gram' => '',
			// 'material' =>'',
			// 'no_of_item' => '',
			// 'no_of_piece' => '',
			// 'item_per_inner_pack' => '',
			// 'inner_pack_per_master' =>'',
			// 'no_of_boxes' => '',
			// 'bullet_points' => '',
			// 'warranty_desc' => '',
			
				
				
		
		);
		if($this->input->post('action') == 'add_product') 
		{ 
			foreach($form_field as $key => $value)
			{	
				$data[$key]=$this->input->post($key);	
			}
			// $this->load->library('validation');
			// $rules['discount'] = "required";
			// $this->validation->set_rules($rules);			
			// $fields['discount'] = "discount";
			// $this->validation->set_fields($fields);



			// if($_FILES['image']['name'] != ''){ 
			// 	$tmp_name1 =  $_FILES['image']['tmp_name'];  
		 // 		$rootpath1 =  $this->config->item('upload')."products/listimg/";
			// 	$remove_space = str_replace(' ', '-',$_FILES['image']['name']);
			// 	$logoname = time().$remove_space;
			// 	move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
			// 	$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."products/listimg/medium/".$logoname; 
				
			// 	$height=377;
			// 	$width=302;
				
			// 	$this->load->library('image_lib');

				
			// 	$config['image_library']    = 'gd2';
			// 	$config['source_image']     = $tmp_path;
			// 	$config['new_image']        = $image_thumb;
			// 	$config['maintain_ratio']   = false;
			// 	$config['height']           = $height;
			// 	$config['width']            = $width;
				
			// 	$this->image_lib->initialize($config);
			// 	$this->image_lib->resize();
			// 	$this->image_lib->clear();
 
			// 	$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."products/listimg/large/".$logoname; 
				
				
			// 	$height=720;
			// 	$width=625;
				
				
			// 	$this->load->library('image_lib');

				
			// 	$config['image_library']    = 'gd2';
			// 	$config['source_image']     = $tmp_path;
			// 	$config['new_image']        = $image_thumb;
			// 	$config['maintain_ratio']   = false;
			// 	$config['height']           = $height;
			// 	$config['width']            = $width;
				
			// 	$this->image_lib->initialize($config);
			// 	$this->image_lib->resize();
			// 	$this->image_lib->clear();


			// 	$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."products/listimg/small/".$logoname; 
				
			// 	$height=50;
			// 	$width=50;
				
			// 	$this->load->library('image_lib');

				
			// 	$config['image_library']    = 'gd2';
			// 	$config['source_image']     = $tmp_path;
			// 	$config['new_image']        = $image_thumb;
			// 	$config['maintain_ratio']   = false;
			// 	$config['height']           = $height;
			// 	$config['width']            = $width;
				
			// 	$this->image_lib->initialize($config);
			// 	$this->image_lib->resize();
			// 	$this->image_lib->clear();
			// 	$data["image"] = $logoname;
			// }

			
			
			
			
			$this->product_model->add($data);
			$this->session->set_flashdata('L_strErrorMessage','Product Added Successfully!!!!');
			redirect($this->config->item('base_url').'product/lists');
						
					
						if ($this->validation->run() == FALSE){
				$data['L_strErrorMessage'] = $this->validation->error_string;
			} 
    }
	
	$data['allcategory']= $this->product_model->alldata("category");
	$data['allproduct']= $this->product_model->alldata("product");
	$data['allsize']= $this->product_model->alldata("size");
	$data['allbrand'] = $this->product_model->alldata("brand");
	$data['allskintype'] = $this->product_model->alldata("colour");
	$data['allskinconcern'] = $this->product_model->alldata("pincode");
    $this->load->view('add_product',$data);
}



    function edit($id)
	{	 
   
			if(is_numeric($id))
			{
				$result = $this->product_model->get($id);  
				// echo "<pre>"; print_r($result);
			
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result[0]->id,
						'name' =>  $result[0]->name,
						'product_code'=>$result[0]->product_code,
						'category_id'=>$result[0]->category_id,
						'product_id'=>$result[0]->product_id,
						// 'craft_description'=>$result[0]->craft_description,
						'page_url'=>$result[0]->page_url,
						
						'description'=>$result[0]->description,
						 'gst'=>$result[0]->gst,
						'brand_id'=>$result[0]->brand_id,
						// 'customization'=>$result[0]->customization,
						// 'customization_name_prize'=>$result[0]->customization_name_prize,
						// 'customization_design_prize'=>$result[0]->customization_design_prize,
						'typeofbottle'=>$result[0]->typeofbottle,
						'texture'=>$result[0]->texture,
						// 'meta_title'=>$result[0]->meta_title,
						// 'meta_keyword'=>$result[0]->meta_keyword,
						// 'meta_desc'=>$result[0]->meta_desc,
						// 'search_keywords'=>$result[0]->search_keywords,
						'search_tag'=>$result[0]->search_tag,
						'size1' => '',	
						'colour1' => '',	
						'price1' => '',	
						
						'discount' => $result[0]->discount,
						'item_length1' =>'',
						'item_width1' => '',
						'item_height1' => '',
						'item_weight_gram1' => '',
						'item_pck_length1' =>'',
						'item_pck_width1' => '',
						'item_pck_height1' => '',
						'package_gram1' => '',
						'material1' =>'',
						'no_of_item1' => '',
						'no_of_piece1' => '',
						'item_per_inner_pack1' => '',
						'inner_pack_per_master1' =>'',
						'no_of_boxes1' => '',
						'bullet_points1' => '',
						// 'warranty_desc' => $result[0]->warranty_desc,
						);  

				if($this->input->post('action') == 'edit_product') 
				{
					foreach($data as $key => $value) {  $form_field[$key]=$this->input->post($key);	}
					$this->load->library('validation');
                   
					
					$rules['name'] = "trim|required";
					$this->validation->set_rules($rules);
					
					$fields['name'] = "name";
					
					$this->validation->set_fields($fields);
					if ($this->validation->run() == FALSE) 
					{
							$data = $form_field;
							$data['L_strErrorMessage'] = $this->validation->error_string;
							$data['id'] = $id;
					} 
					else 
					{
							
							
			// if($_FILES['image']['name'] != ''){ 
			// 	$tmp_name1 =  $_FILES['image']['tmp_name'];  
		 // 		$rootpath1 =  $this->config->item('upload')."products/listimg/";
			// 	$remove_space = str_replace(' ', '-',$_FILES['image']['name']);
			// 	$logoname = time().$remove_space;
			// 	move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
			// 	$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."products/listimg/medium/".$logoname; 
				
			// 	$height=377;
			// 	$width=302;
				
			// 	$this->load->library('image_lib');

				
			// 	$config['image_library']    = 'gd2';
			// 	$config['source_image']     = $tmp_path;
			// 	$config['new_image']        = $image_thumb;
			// 	$config['maintain_ratio']   = false;
			// 	$config['height']           = $height;
			// 	$config['width']            = $width;
				
			// 	$this->image_lib->initialize($config);
			// 	$this->image_lib->resize();
			// 	$this->image_lib->clear();
 
			// 	$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."products/listimg/large/".$logoname; 
				
				
			// 	$height=720;
			// 	$width=625;
				
				
			// 	$this->load->library('image_lib');

				
			// 	$config['image_library']    = 'gd2';
			// 	$config['source_image']     = $tmp_path;
			// 	$config['new_image']        = $image_thumb;
			// 	$config['maintain_ratio']   = false;
			// 	$config['height']           = $height;
			// 	$config['width']            = $width;
				
			// 	$this->image_lib->initialize($config);
			// 	$this->image_lib->resize();
			// 	$this->image_lib->clear();


			// 	$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."products/listimg/small/".$logoname; 
				
			// 	$height=50;
			// 	$width=50;
				
			// 	$this->load->library('image_lib');

				
			// 	$config['image_library']    = 'gd2';
			// 	$config['source_image']     = $tmp_path;
			// 	$config['new_image']        = $image_thumb;
			// 	$config['maintain_ratio']   = false;
			// 	$config['height']           = $height;
			// 	$config['width']            = $width;
				
			// 	$this->image_lib->initialize($config);
			// 	$this->image_lib->resize();
			// 	$this->image_lib->clear();
			// 	$form_field["image"] = $logoname;
			// }


				$this->product_model->edit($id, $form_field);
				$this->session->set_flashdata('L_strErrorMessage','Product Updated Successfully!!!!');
				redirect($this->config->item('base_url').'product/lists');
						
					}
				}
				// $data['allcategory']= $this->product_model->category();
				$data['allcategory']= $this->product_model->alldata("category");
				$data['allbrand'] = $this->product_model->alldata("brand");
				$data['allskintype'] = $this->product_model->alldata("colour");
				$data['allskinconcern'] = $this->product_model->alldata("pincode");
				$data['addition_item'] = $this->product_model->addition_item($id);
				$data['allproductss']= $this->product_model->alldata("product");
			
				$data['allsize']= $this->product_model->alldata("size");
				
				
				$data['allproduct'] = $this->product_model->allproduct_diff($id);
				
				$this->load->view('edit_product',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Attribute !!!!');
				redirect($this->config->item('base_url').'product/lists');
			}
	}

	function removeprice($product_id,$id)
	{
			if($this->product_model->removeattriute($product_id,$id)) 
			{
				$this->session->set_flashdata('L_strErrorMessage','Product Attribite Deleted Succcessfully!!!!');
				redirect($this->config->item('base_url').'product/edit/'.$product_id);
			}  
			else 
			{
				$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
				exit;
			}	
	}
	
	

	function deletes()
	{
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) {
			foreach($_POST['selected'] as $selCheck) {
				if($this->product_model->deletes($selCheck)) {
					$this->session->set_flashdata('L_strErrorMessage','Product Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						exit;
				}
			}
		}
		redirect($this->config->item('base_url').'product/lists');
	}
 function show_category()
	{
		$group = $_POST['group'];
		$cid = $_POST['cid'];
		$data = $this->product_model->category($group);
		$html = '<select id="category_id" name="category_id" onchange="subcategory(this.value);" class="form-control">';
		$html .= "<option value=''>Select Category</option>";
		if($data!=''){
		for($i=0;$i<count($data);$i++)
		{
			if($cid==$data[$i]->id){ $selected="selected"; }else{ $selected=""; }
			$html .= "<option value='".$data[$i]->id."' ".$selected.">".$data[$i]->name ."</option>";
		}
		}
		$html .="</select>";
		echo $html;
	}
function show_subcategory()
	{
		$cid = $_POST['cid'];
		$sid = $_POST['sid'];
		$data = $this->product_model->subcategory($cid);
		$html = '<select id="subcatefory_id" name="subcatefory_id"  class="form-control">';
		$html .= "<option value=''>Select Category</option>";
		if($data!=''){
		for($i=0;$i<count($data);$i++)
		{
			if($sid==$data[$i]->id){ $selected="selected"; }else{ $selected=""; }
			$html .= "<option value='".$data[$i]->id."' ".$selected.">".$data[$i]->name ."</option>";
		}
		}
		$html .="</select>";
		echo $html;
	}
	
	
	function editimage($id)
	{
		$data['L_strErrorMessage'] = '';
 		if ($this->input->post('action') == 'edit' && is_numeric($id)) {	
 		for($i = 0; $i < count($_FILES['attachment1']['name']); $i++)
		{
			if($_FILES['attachment1']['name'][$i] != '') { 
				$tmp_name1 =  $_FILES['attachment1']['tmp_name'][$i];  
		 		$rootpath1 =  $this->config->item('upload')."products/";
				$remove_space = str_replace(' ', '-',$_FILES['attachment1']['name'][$i]);
				$logoname = time().$remove_space;
				move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
				
				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/medium/".$logoname; 
				$height=460;
				$width=325;
				$this->load->library('image_lib');
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();

				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/large/".$logoname; 
				$height=1020;
				$width=725;
				$this->load->library('image_lib');
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
				
				
				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/small/".$logoname; 
				$height=280;
				$width=200;
				$this->load->library('image_lib');
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$newdata1 = array(
					'pid'   => $id,
					'image'	=> $logoname,
				);
				$id222 = $this->product_model->add_product_image($newdata1);
			}
		}
		$this->session->set_flashdata('L_strErrorMessage', 'Image Added Successfully.!!');
		redirect($this->config->item('base_url').'product/editimage/'.$id);
		}
		$data['result'] = $this->product_model->presult($id);
		$data['productimages'] = $this->product_model->productimages($id);
		$data['allskintype'] = $this->product_model->alldata("colour"); 
		$this->load->view('edit_product_image',$data);
	}
	
	
	function updateorder($val,$id,$pid)
	{
		$return = $this->product_model->updateorder($id,$val);
		$this->session->set_flashdata('L_strErrorMessage', 'Product Image Order Updated Successfully.!!');
		redirect($this->config->item('base_url').'product/editimage/'.$pid);
		
	}
	function setbaseimg($id,$pid)
	{
 
		$return = $this->product_model->setbaseimg($id,$pid);
		$this->session->set_flashdata('L_strErrorMessage', 'Base Image Set Successfully.!!');
		redirect($this->config->item('base_url').'product/editimage/'.$pid);
	}

	function setcolor($id,$pid,$color_id)
	{
 
		$return = $this->product_model->setcolor1($id,$pid,$color_id);
		$this->session->set_flashdata('L_strErrorMessage', 'Base Image Set Successfully.!!');
		redirect($this->config->item('base_url').'product/editimage/'.$pid);
	}

	function removeimage($id,$pid)
	{
 
		$return = $this->product_model->removeimage($id);
		$this->session->set_flashdata('L_strErrorMessage', 'Image deleted Successfully.!!');
		redirect($this->config->item('base_url').'product/editimage/'.$pid);
	}
	
	function featured_product($pid,$value)
	{
		
 
		$return = $this->product_model->featured_product($pid,$value);
		$this->session->set_flashdata('L_strErrorMessage', 'Set as Home Updated Successfully');
		redirect($this->config->item('base_url').'product/lists');
	}

	function best_selling_pro($pid,$value)
	{
		
 
		$return = $this->product_model->best_selling_pro($pid,$value);
		$this->session->set_flashdata('L_strErrorMessage', 'Best Selling Updated Successfully');
		redirect($this->config->item('base_url').'product/lists');
	}
	
	
	function lists1()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		$config['base_url'] = $url_to_paging.'coupan/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		
		$data['coupanname'] = $this->input->post('coupanname');
		$data['startdate'] = $this->input->post('startdate');
		$data['enddate'] = $this->input->post('enddate');
		$per_page = '1';
		$perpage = '3';
		
		$return = $this->product_model->lists1($config['per_page'],$this->uri->segment(3), $data);
		//print_r($return);die;
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		
		$this->pagination->initialize($config);
		$this->load->view('list_product_stock', $data);
	}

	
	
	
    function edit1($id)
	{	 
   
			if(is_numeric($id))
			{
				$result = $this->product_model->get($id);  
			
			
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result[0]->id,
						'name' =>  $result[0]->name,
						'group_id'=>$result[0]->group_id,
						'category_id'=>$result[0]->category_id,
						'subcatefory_id'=>$result[0]->subcatefory_id,
						'fabric_id'=>$result[0]->fabric_id,
						'neck_id'=>$result[0]->neck_id,
						'fit_id'=>$result[0]->fit_id,
						'occasion_id'=>$result[0]->occasion_id,
						'sleeve_id'=>$result[0]->sleeve_id,
						'pattern_id'=>$result[0]->pattern_id,
						/*'wash_care'=>$result[0]->wash_care, */
						/* 'size'=>$result[0]->size, */
						'description'=>$result[0]->description,
						'wash_and_care'=>$result[0]->wash_and_care,
						'discount'=>$result[0]->discount,
						'image'=>$result[0]->image,
						'product_code'=>$result[0]->product_code,
						
						'diff_color'=>$result[0]->diff_color,
						
						'model_height'=>$result[0]->model_height,
						'model_wearing_size'=>$result[0]->model_wearing_size,
						'model_wearing_fir'=>$result[0]->model_wearing_fir,
						
						'specification'=>$result[0]->specification,
						
						
						
						'size1' => '',	
						'colour1' => '',	
						'price1' => '',	
						
						
						);  

				if($this->input->post('action') == 'edit_product') 
				{
					foreach($data as $key => $value) {  $form_field[$key]=$this->input->post($key);	}
					$this->load->library('validation');
                   
					
					$rules['name'] = "trim|required";
					$this->validation->set_rules($rules);
					
					$fields['name'] = "name";
					
					$this->validation->set_fields($fields);
					if ($this->validation->run() == FALSE) 
					{
							$data = $form_field;
							$data['L_strErrorMessage'] = $this->validation->error_string;
							$data['id'] = $id;
					} 
					else 
					{
							
							
			if($_FILES['image']['name'] != ''){ 
				$tmp_name1 =  $_FILES['image']['tmp_name'];  
		 		$rootpath1 =  $this->config->item('upload')."products/listimg/";
				$remove_space = str_replace(' ', '-',$_FILES['image']['name']);
				$logoname = time().$remove_space;
				move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
				$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
				$image_thumb= $this->config->item('upload')."products/listimg/medium/".$logoname; 
				
				$height=377;
				$width=302;
				
				$this->load->library('image_lib');

				
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
 
				$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
				$image_thumb= $this->config->item('upload')."products/listimg/large/".$logoname; 
				
				
				$height=720;
				$width=625;
				
				
				$this->load->library('image_lib');

				
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();


				$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
				$image_thumb= $this->config->item('upload')."products/listimg/small/".$logoname; 
				
				$height=50;
				$width=50;
				
				$this->load->library('image_lib');

				
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
				$form_field["image"] = $logoname;
			}
			
			
								$this->product_model->edit($id, $form_field);
								$this->session->set_flashdata('L_strErrorMessage','Product Updated Successfully!!!!');
								redirect($this->config->item('base_url').'product/lists1');
						
					}
				}
				$data['allgroup']= $this->product_model->alldata("group1");
				$data['allcategory']= $this->product_model->category($result[0]->group_id);
				//$data['allcategory']= $this->product_model->alldata("category");
				$data['allsubcategory']= $this->product_model->subcategory($result[0]->category_id);
				
				$data['allcolour'] = $this->product_model->allcolour();
				
				$data['addition_item'] = $this->product_model->addition_item($id);
				
				$data['allfabric']= $this->product_model->alldata("fabric");
				$data['allneck']= $this->product_model->alldata("neck");
				$data['allfit']= $this->product_model->alldata("fit");
				$data['alloccasion']= $this->product_model->alldata("occasion");
				$data['allsleeve']= $this->product_model->alldata("sleeve");
				
				$data['allsize']= $this->product_model->alldata("size");
				$data['allpattern']= $this->product_model->alldata("pattern");
				
				$data['allproduct'] = $this->product_model->allproduct_diff($id);
				
				$this->load->view('edit_limited_stock',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Attribute !!!!');
				redirect($this->config->item('base_url').'product/lists1');
			}
	}
function xlsuploadproduct()
{
		if($this->input->post('action') == 'add_XLS') 
		{
		$data['error'] = '';  
		ini_set('memory_limit', '512M');
		$file_path = $_FILES['csv']['tmp_name'];
		$file_type = $_FILES['csv']['type'];
		$this->load->library('PHPExcel');
		if($file_type == 'text/csv')
		{
			$objReader = new PHPExcel_Reader_CSV();
			$PHPExcel = $objReader->load($file_path);
		}
		else
		{	
			$PHPExcel = PHPExcel_IOFactory::load($file_path);	
		}			
	
		$objWorksheet = $PHPExcel->getActiveSheet();				
		$highestrow = $objWorksheet->getHighestRow();
	if($highestrow != 0)
	{
	
	for($i=2;$i<=$highestrow;$i++)
	{
			$obj_insData = array(
			'code.'=> addslashes($PHPExcel->getActiveSheet()->getCell('A'.$i)->getCalculatedValue()) );
			if($obj_insData == '' && count($obj_insData) == '0')
			{
				continue;
			} 
			else
			{
				
			$group 		 		= $this->product_model->commangetid("group1","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('C'.$i)->getCalculatedValue()));
			$category_id 		= $this->product_model->commangetid("category","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('D'.$i)->getCalculatedValue()));
			$subcatefory_id 	= $this->product_model->commangetid("subcategory","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('E'.$i)->getCalculatedValue()));
			$fabric_id			= $this->product_model->commangetid("fabric","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('F'.$i)->getCalculatedValue()));
			$neck_id			= $this->product_model->commangetid("neck","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('G'.$i)->getCalculatedValue()));
			$fit_id 			= $this->product_model->commangetid("fit","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('H'.$i)->getCalculatedValue()));
			$occasion_id 		= $this->product_model->commangetid("occasion","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('I'.$i)->getCalculatedValue()));
			$sleeve_id 			= $this->product_model->commangetid("sleeve","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('J'.$i)->getCalculatedValue()));
			$pattern_id			= $this->product_model->commangetid("pattern","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('K'.$i)->getCalculatedValue()));
			
			$model_wearing_size	= $this->product_model->commangetid("size","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('M'.$i)->getCalculatedValue()));
			$model_wearing_fir 	= $this->product_model->commangetid("fit","name","id",addslashes($PHPExcel->getActiveSheet()->getCell('N'.$i)->getCalculatedValue()));
			
			$diffproduct	= explode(",",addslashes($PHPExcel->getActiveSheet()->getCell('S'.$i)->getCalculatedValue()));
			$features='';
			$features1='';
			if($diffproduct !='' && count($diffproduct) > 0 )
			{ foreach($diffproduct as $key => $value) {				
				$features1[]= $this->product_model->commangetid("product","name","id",$value);
			}
			$features = implode(",",$features1);
			}
			$data=array(
			'name'=>addslashes($PHPExcel->getActiveSheet()->getCell('A'.$i)->getCalculatedValue()),
			'product_code'=>addslashes($PHPExcel->getActiveSheet()->getCell('B'.$i)->getCalculatedValue()),
			'group_id'=> $group, 
			'category_id'=>$category_id,
			'subcatefory_id'=>$subcatefory_id,
			'fabric_id'=>$fabric_id,
			'neck_id'=>$neck_id,
			'fit_id'=>$fit_id,
			'occasion_id'=>$occasion_id,
			'sleeve_id'=>$sleeve_id,
			'pattern_id'=>$pattern_id,
			
			'diff_color'=>$features,

			'model_wearing_size'=>$model_wearing_size,
			'model_wearing_fir'=>$model_wearing_fir,	
			
			'model_height'=>addslashes($PHPExcel->getActiveSheet()->getCell('L'.$i)->getCalculatedValue()),
			'description'=>addslashes($PHPExcel->getActiveSheet()->getCell('O'.$i)->getCalculatedValue()),
			'wash_and_care'=>addslashes($PHPExcel->getActiveSheet()->getCell('P'.$i)->getCalculatedValue()),
			'specification'=>addslashes($PHPExcel->getActiveSheet()->getCell('Q'.$i)->getCalculatedValue()),
			'discount'=>addslashes($PHPExcel->getActiveSheet()->getCell('R'.$i)->getCalculatedValue()),
			'image'=>addslashes($PHPExcel->getActiveSheet()->getCell('T'.$i)->getCalculatedValue()),
			'meta_title'=>addslashes($PHPExcel->getActiveSheet()->getCell('U'.$i)->getCalculatedValue()),
			'meta_keyword'=>addslashes($PHPExcel->getActiveSheet()->getCell('V'.$i)->getCalculatedValue()),
			'meta_desc'=>addslashes($PHPExcel->getActiveSheet()->getCell('W'.$i)->getCalculatedValue()),
			'product_size'=>addslashes($PHPExcel->getActiveSheet()->getCell('X'.$i)->getCalculatedValue()),
			'product_price'=>addslashes($PHPExcel->getActiveSheet()->getCell('Y'.$i)->getCalculatedValue()),
			'product_color'=>addslashes($PHPExcel->getActiveSheet()->getCell('AB'.$i)->getCalculatedValue()),
			);
			if(addslashes($PHPExcel->getActiveSheet()->getCell('Z'.$i)->getCalculatedValue()) !="")
			{
				$rootpath1 =  $this->config->item('upload')."products/listimg/";$logoname  =  "list_".time().".jpeg";
				copy(addslashes($PHPExcel->getActiveSheet()->getCell('Z'.$i)->getCalculatedValue()), $rootpath1.$logoname);
				$this->imageupload($logoname);
				$data['listimage']=$logoname;
			}else{
				$data['listimage']="";
			}
			$detailimage = addslashes($PHPExcel->getActiveSheet()->getCell('AA'.$i)->getCalculatedValue());
			if($detailimage !="")
			{
					$allimage = explode(",",$detailimage);
					foreach($allimage as  $images)
					{
						$rootpath2 =  $this->config->item('upload')."products/"; $logoname1  =  "detail_".time().".jpeg";
						copy($images, $rootpath2.$logoname1);
						$this->imageuploads($logoname1);
						$data['detailimages'][]=$logoname1;
					}
			}
			if($product = $this->product_model->get_id(addslashes($PHPExcel->getActiveSheet()->getCell('B'.$i)->getCalculatedValue()))){
			if($response = $this->product_model->adddata($data))
			{
				
			}	
			}else
			{
			if($response = $this->product_model->insert($data,1))
			{
				
			}
			}
			}
	}	
}
			$this->session->set_flashdata('L_strErrorMessage','Your Data File Uploaded Successfully.!!');
			redirect($this->config->item('base_url').'product/lists');		
		}
		$data = array();
		$this->load->view('add_xlsproduct',$data);
}	
	function imageupload($logoname)
	{
					$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
					$image_thumb= $this->config->item('upload')."products/listimg/medium/".$logoname; 
					
					$height=377;
					$width=302;
					
					$this->load->library('image_lib');

					
					$config['image_library']    = 'gd2';
					$config['source_image']     = $tmp_path;
					$config['new_image']        = $image_thumb;
					$config['maintain_ratio']   = false;
					$config['height']           = $height;
					$config['width']            = $width;
					
					$this->image_lib->initialize($config);
					$this->image_lib->resize();
					$this->image_lib->clear();
	 
					$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
					$image_thumb= $this->config->item('upload')."products/listimg/large/".$logoname; 
					
					
					$height=720;
					$width=625;
					
					
					$this->load->library('image_lib');

					
					$config['image_library']    = 'gd2';
					$config['source_image']     = $tmp_path;
					$config['new_image']        = $image_thumb;
					$config['maintain_ratio']   = false;
					$config['height']           = $height;
					$config['width']            = $width;
					
					$this->image_lib->initialize($config);
					$this->image_lib->resize();
					$this->image_lib->clear();


					$tmp_path = $this->config->item('upload')."products/listimg/".$logoname;
					$image_thumb= $this->config->item('upload')."products/listimg/small/".$logoname; 
					
					$height=50;
					$width=50;
					
					$this->load->library('image_lib');

					
					$config['image_library']    = 'gd2';
					$config['source_image']     = $tmp_path;
					$config['new_image']        = $image_thumb;
					$config['maintain_ratio']   = false;
					$config['height']           = $height;
					$config['width']            = $width;
					
					$this->image_lib->initialize($config);
					$this->image_lib->resize();
					$this->image_lib->clear();
			
	}
function imageuploads($logoname)
	{
				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/medium/".$logoname; 
				
				$height=377;
				$width=302;
				
				$this->load->library('image_lib');

				
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
 
				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/large/".$logoname; 
				
				
				$height=720;
				$width=625;
				
				
				$this->load->library('image_lib');

				
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();


				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/small/".$logoname; 
				
				$height=50;
				$width=150;
				
				$this->load->library('image_lib');

				
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = false;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
			}
function download_attributes()
	{
		$attributes_list  = $this->product_model->getattributes();
		
		
		$output = '';
		$output .= 'Sr No.,Attribute ID,Product Name,Product Code,Size Name,Color Name,Price,Quantity';
		$output .="\n";
		if($attributes_list != '' && count($attributes_list) > 0) {
			$i=1;
		foreach($attributes_list as $attributes){
		$output .= '"'.$i.'","'.$attributes->id.'","'.$attributes->productname.'","'.$attributes->productcode.'","'.$attributes->sizename.'","'.$attributes->colourname.'","'.$attributes->price.'","'.$attributes->qty.'"';  
		$output .="\n";
		$i++; }
		}
		$filename = "allattributes.csv";
		header('Content-type: application/csv');
		header('Content-Disposition: attachment; filename='.$filename);
		echo $output;
		exit;	
	}
function download_product()
	{
		$product_list  = $this->product_model->download_product();
		$output = '';
		$output .= 'Product Name,Product Code,Group,Category,Subcategory,Fabric,Neck,Fit,Occasion,Sleeve,Pattern,Model height,Model wearing size,Model wearing Fit,Description,Wash and Care,Specification,Discount,Select product for diffrent color,Listing Page,Meta Title,Meta Keywords,Meta Description,Product Sizes,Price,Listing Image,Details Images,Colour';
		$output .="\n";
		if($product_list != '' && count($product_list) > 0) {
			$i=1;
		foreach($product_list as $product){
			
			$group = $this->product_model->commangetid("group1","id","name",$product->group_id);
			$category_id 		= $this->product_model->commangetid("category","id","name",$product->category_id);
			$subcatefory_id 	= $this->product_model->commangetid("subcategory","id","name",$product->subcatefory_id);
			$fabric_id			= $this->product_model->commangetid("fabric","id","name",$product->fabric_id);
			$neck_id			= $this->product_model->commangetid("neck","id","name",$product->neck_id);
			$fit_id 			= $this->product_model->commangetid("fit","id","name",$product->fit_id);
			$occasion_id 		= $this->product_model->commangetid("occasion","id","name",$product->occasion_id);
			$sleeve_id 			= $this->product_model->commangetid("sleeve","id","name",$product->sleeve_id);
			$pattern_id			= $this->product_model->commangetid("pattern","id","name",$product->pattern_id);
			$model_wearing_size	= $this->product_model->commangetid("size","id","name",$product->model_wearing_size);
			$model_wearing_fir 	= $this->product_model->commangetid("fit","id","name",$product->model_wearing_fir);
			$features='';
			if($product->diff_color !='')
			{
				$diffproduct	= explode(",",$product->diff_color);
				$features1=array();
				 foreach($diffproduct as $key => $value) {				
					$features1[]= $this->product_model->commangetid("product","id","name",$value);
				}
				$features = implode(",",$features1);
			}
			
			
		$output .= '"'.$product->name.'","'.$product->product_code.'","'.$group.'","'.$category_id.'","'.$subcatefory_id.'","'.$fabric_id.'","'.$neck_id.'","'.$fit_id.'","'.$occasion_id.'","'.$sleeve_id.'","'.$pattern_id.'","'.$product->model_height.'","'.$model_wearing_size.'","'.$model_wearing_fir.'","","","'.$product->specification.'","'.$product->discount.'","'.$features.'","","'.$product->meta_title.'","'.$product->meta_keyword.'","'.$product->meta_desc.'","","","","",""';  
		$output .="\n";
		$i++; }
		}
		$filename = "Status_Quo_Products.csv";
		header('Content-type: application/csv');
		header('Content-Disposition: attachment; filename='.$filename);
		echo $output;
		exit;	
	}	
function xlsuploadattributes()
{
		if($this->input->post('action') == 'add_XLS') 
		{
		$data['error'] = '';  
		ini_set('memory_limit', '512M');
		$file_path = $_FILES['csv']['tmp_name'];
		$file_type = $_FILES['csv']['type'];
		$this->load->library('PHPExcel');
		if($file_type == 'text/csv')
		{
			$objReader = new PHPExcel_Reader_CSV();
			$PHPExcel = $objReader->load($file_path);
		}
		else
		{	
			$PHPExcel = PHPExcel_IOFactory::load($file_path);	
		}			
	
		$objWorksheet = $PHPExcel->getActiveSheet();				
		$highestrow = $objWorksheet->getHighestRow();
	if($highestrow != 0)
	{
		
	
	for($i=2;$i<= $highestrow;$i++)
	{
			$obj_insData = array(
			'code.'=> addslashes($PHPExcel->getActiveSheet()->getCell('A'.$i)->getCalculatedValue()) );
			if($obj_insData == '' && count($obj_insData) == '0')
			{
				continue;
			} 
			else
			{
				
			$data=array(
			'id'=>addslashes($PHPExcel->getActiveSheet()->getCell('B'.$i)->getCalculatedValue()),
			'price'=>addslashes($PHPExcel->getActiveSheet()->getCell('G'.$i)->getCalculatedValue()),
			'qty'=>addslashes($PHPExcel->getActiveSheet()->getCell('H'.$i)->getCalculatedValue()),
			);
			
			if($product = $this->product_model->get_id_atrribute(addslashes($PHPExcel->getActiveSheet()->getCell('B'.$i)->getCalculatedValue()))){
			if($response = $this->product_model->adddata_atribute($data)){ } }
			}
	}	
}
			$this->session->set_flashdata('L_strErrorMessage','Your Data File Uploaded Successfully.!!');
			redirect($this->config->item('base_url').'product/lists');		
		}
		$data = array();
		$this->load->view('add_xlsattributes',$data);
}	

function delete_sizechart(){
	$id   = $_POST['id'];
	$result = $this->product_model->delete_sizechart($id);
	if($result){
		echo "1";
	}
}
}

?>
