<?php
	class Subcategory extends CI_Controller {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('adminId') == ''){
			redirect($this->config->item('base_url'));
        }
		$this->load->model('subcategory_model');
	}
	function add()
	{
		$form_field = $data = array(  
		
				'group_id' => '',
				'category_id' => '',
				'name' => '',
				
				// 'size_chart' => '',
				
			);
			
		if($this->input->post('action') == 'add_category') 
		{
			foreach($form_field as $key => $value)
			{	
				$data[$key]=$this->input->post($key);	
				
			}
			$this->load->library('validation');
			$rules['name'] = "trim|required";
			
			
			$this->validation->set_rules($rules);
			$fields['name'] = "Name";
			
			$this->validation->set_fields($fields);
						
						if($_FILES['home_image']['name'] != ''){
						$fileName = time().".".$_FILES["home_image"]["name"]; 
						$fileName = str_replace(' ', '_', $fileName);
						$fileTmpLoc = $_FILES["home_image"]["tmp_name"];
						$pathAndName = $this->config->item('upload')."category_home/".$fileName; 
						$moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						$tmp_path = $this->config->item('upload')."category_home/".$fileName;
						$image_thumb= $this->config->item('upload')."category_home/large/".$fileName; 
						
						$height=600;
						$width=450;
						
						$this->load->library('image_lib');

						// CONFIGURE IMAGE LIBRARY
						$config['image_library']    = 'gd2';
						$config['source_image']     = $tmp_path;
						$config['new_image']        = $image_thumb;
						$config['maintain_ratio']   = false;
						$config['height']           = $height;
						$config['width']            = $width;
						
						$this->image_lib->initialize($config);
						$this->image_lib->resize();
						$this->image_lib->clear();
				
						$data['home_image'] = $fileName;
						}else
						{
							$data['home_image'] ="";
						}
						
						
						if($_FILES['image']['name'] != ''){
						$fileName = time().".".$_FILES["image"]["name"]; 
						$fileName = str_replace(' ', '_', $fileName);
						$fileTmpLoc = $_FILES["image"]["tmp_name"];
						$pathAndName = $this->config->item('upload')."category_banner/".$fileName; 
						$moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						$tmp_path = $this->config->item('upload')."category_banner/".$fileName;
						$image_thumb= $this->config->item('upload')."category_banner/large/".$fileName; 
						
						$height=750;
						$width=2000;
						
						$this->load->library('image_lib');

						// CONFIGURE IMAGE LIBRARY
						$config['image_library']    = 'gd2';
						$config['source_image']     = $tmp_path;
						$config['new_image']        = $image_thumb;
						$config['maintain_ratio']   = false;
						$config['height']           = $height;
						$config['width']            = $width;
						
						$this->image_lib->initialize($config);
						$this->image_lib->resize();
						$this->image_lib->clear();
				
						$data['image'] = $fileName;
						}else
						{
							$data['image'] ="";
						}
						
						// if($_FILES['size_chart']['name'] != ''){
						// $fileName = time().".".$_FILES["size_chart"]["name"]; 
						// $fileName = str_replace(' ', '_', $fileName);
						// $fileTmpLoc = $_FILES["size_chart"]["tmp_name"];
						// $pathAndName = $this->config->item('upload')."subsize_chart/".$fileName; 
						// $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						// $tmp_path = $this->config->item('upload')."subsize_chart/".$fileName;
						// $image_thumb= $this->config->item('upload')."subsize_chart/large/".$fileName; 
						
						// $height=500;
						// $width=440;
						
						// $this->load->library('image_lib');

						// // CONFIGURE IMAGE LIBRARY
						// $config['image_library']    = 'gd2';
						// $config['source_image']     = $tmp_path;
						// $config['new_image']        = $image_thumb;
						// $config['maintain_ratio']   = false;
						// $config['height']           = $height;
						// $config['width']            = $width;
						
						// $this->image_lib->initialize($config);
						// $this->image_lib->resize();
						// $this->image_lib->clear();
				
						// $data['size_chart'] = $fileName;
						// }else
						// {
						// 	$data['size_chart'] ="";
						// }
						
						
						 $this->subcategory_model->add($data);
						$this->session->set_flashdata('L_strErrorMessage','Sub Category Added Successfully!!!!');
						redirect($this->config->item('base_url').'subcategory/lists');
						
						if ($this->validation->run() == FALSE){
					$data['L_strErrorMessage'] = $this->validation->error_string;
					} 
				
		}
		$data['all_group'] = $this->subcategory_model->all_group();
		$data["allcategory"]= $this->subcategory_model->allcategory();
		$this->load->view('add_subcategory',$data);
	}
	
    function edit($id)
	{	 
			if(is_numeric($id))
			{
					$result = $this->subcategory_model->get_category($id);  
					$form_field = $data = array(
								'L_strErrorMessage' => '',
								'id'	=> $result->id,
								'group_id' => $result->group_id,
								'category_id' => $result->category_id,
								'name' => $result->name,
								
								'home_image' => $result->home_image,
								'image' =>  $result->image,
								
								// 'size_chart' =>  $result->size_chart,
						);
					
				if($this->input->post('action') == 'edit_category') 
				{
					foreach($data as $key => $value) {  $form_field[$key]=$this->input->post($key);	}
					$this->load->library('validation');
					$rules['name'] = "trim|required";
					
  					$this->validation->set_rules($rules);
					$fields['name']   = "category name";
					
				 
					$this->validation->set_fields($fields);
					if ($this->validation->run() == FALSE) 
					{
							$data = $form_field;
							$data['L_strErrorMessage'] = $this->validation->error_string;
							$data['category_id'] = $id;
					} 
					else 
					{
						if($_FILES['home_image']['name'] != ''){
						$fileName = time().".".$_FILES["home_image"]["name"]; 
						$fileName = str_replace(' ', '_', $fileName);
						$fileTmpLoc = $_FILES["home_image"]["tmp_name"];
						$pathAndName = $this->config->item('upload')."category_home/".$fileName; 
						$moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						$tmp_path = $this->config->item('upload')."category_home/".$fileName;
						$image_thumb= $this->config->item('upload')."category_home/large/".$fileName; 
						
						$height=600;
						$width=450;
						
						$this->load->library('image_lib');

						// CONFIGURE IMAGE LIBRARY
						$config['image_library']    = 'gd2';
						$config['source_image']     = $tmp_path;
						$config['new_image']        = $image_thumb;
						$config['maintain_ratio']   = false;
						$config['height']           = $height;
						$config['width']            = $width;
						
						$this->image_lib->initialize($config);
						$this->image_lib->resize();
						$this->image_lib->clear();
				
						$form_field['home_image'] = $fileName;
						}

						if($_FILES['image']['name'] != ''){
						$fileName = time().".".$_FILES["image"]["name"]; 
						$fileName = str_replace(' ', '_', $fileName);
						$fileTmpLoc = $_FILES["image"]["tmp_name"];
						$pathAndName = $this->config->item('upload')."category_banner/".$fileName; 
						$moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						$tmp_path = $this->config->item('upload')."category_banner/".$fileName;
						$image_thumb= $this->config->item('upload')."category_banner/large/".$fileName; 
						
						$height=750;
						$width=2000;
						
						$this->load->library('image_lib');

						// CONFIGURE IMAGE LIBRARY
						$config['image_library']    = 'gd2';
						$config['source_image']     = $tmp_path;
						$config['new_image']        = $image_thumb;
						$config['maintain_ratio']   = false;
						$config['height']           = $height;
						$config['width']            = $width;
						
						$this->image_lib->initialize($config);
						$this->image_lib->resize();
						$this->image_lib->clear();
				
						$form_field['image'] = $fileName;
						}
						
						// if($_FILES['size_chart']['name'] != ''){
						// $fileName = time().".".$_FILES["size_chart"]["name"]; 
						// $fileName = str_replace(' ', '_', $fileName);
						// $fileTmpLoc = $_FILES["size_chart"]["tmp_name"];
						// $pathAndName = $this->config->item('upload')."subsize_chart/".$fileName; 
						// $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						// $tmp_path = $this->config->item('upload')."subsize_chart/".$fileName;
						// $image_thumb= $this->config->item('upload')."subsize_chart/large/".$fileName; 
						
						// $height=500;
						// $width=440;
						
						// $this->load->library('image_lib');

						// // CONFIGURE IMAGE LIBRARY
						// $config['image_library']    = 'gd2';
						// $config['source_image']     = $tmp_path;
						// $config['new_image']        = $image_thumb;
						// $config['maintain_ratio']   = false;
						// $config['height']           = $height;
						// $config['width']            = $width;
						
						// $this->image_lib->initialize($config);
						// $this->image_lib->resize();
						// $this->image_lib->clear();
				
						// $form_field['size_chart'] = $fileName;
						// }else
						// {
						// 	$form_field['size_chart'] ="";
						// }
						
							$this->subcategory_model->edit($id, $form_field);
							$this->session->set_flashdata('L_strErrorMessage','Sub Category Updated Successfully!!!!');
							redirect($this->config->item('base_url').'subcategory/lists');
					}
				}
				$data['all_group'] = $this->subcategory_model->all_group();
				$data["allcategory"]= $this->subcategory_model->show_subcategory($result->group_id);
				$this->load->view('edit_subcategory',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Categoryy !!!!');
				redirect($this->config->item('base_url').'subcategory/lists');
			}
	}
	function lists()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		
		$config['base_url'] = $url_to_paging.'category/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		//using for searching data...
		$data['categoryname'] = $this->input->post('categoryname');
		
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$return = $this->subcategory_model->lists($config['per_page'],$this->uri->segment(3), $data);
		
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		$this->pagination->initialize($config);
		$this->load->view('list_subcategory', $data);
	}
	
	
	function deletes()
	{
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) {
	
			foreach($_POST['selected'] as $selCheck) {
				
				if($this->subcategory_model->deletes($selCheck)) {
					$this->session->set_flashdata('L_strErrorMessage','Sub Category Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						
				}
				 
				
			}
		}
		
		redirect($this->config->item('base_url').'subcategory/lists');
	}
	
	
function featured_product($pid,$value)
	{
		$return = $this->subcategory_model->featured_product($pid,$value);
		$this->session->set_flashdata('L_strErrorMessage', 'Set As Home Page Updated Successfully');
		redirect($this->config->item('base_url').'subcategory/lists');
	}	
	
	function updateorder($id,$val)
	{	
		$this->subcategory_model->updateorder($id,$val);
		$this->session->set_flashdata("L_strErrorMessage","Set Order updated succesfully");
		redirect($this->config->item('base_url').'subcategory/lists');
	}
	
	function userstatus($id,$value)	{	
	$result=$this->subcategory_model->updatestatus($id,$value);
	$this->session->set_flashdata('L_strErrorMessage','Status Updated Succcessfully!!!!');
	redirect($this->config->item('base_url').'user/lists');
	}
	function show_subcategory()
	{
		
		$cid = $_POST['cid'];
		$sid = $_POST['sid'];
		$data = $this->subcategory_model->show_subcategory($cid);
		
		$html = "<select id='category_id' name='category_id' class='form-control jobtext'>";
		$html .= "<option value=''> -- Select Category -- </option>";
		if($data != '' && count($data) >0)
		{
			for($i=0;$i<count($data);$i++)
			{
				if($data[$i]->id==$sid){ $selected="selected"; } else { echo $selected="" ; }
				$html .= "<option value='".$data[$i]->id ."' ".$selected.">".$data[$i]->name ."</option>";
			}
		}
		$html .="</select>";
		
		echo $html;
 
	}
 
}
?>