<?php
	class Cms extends CI_Controller {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('adminId') == ''){
			redirect($this->config->item('base_url'));
        }
		$this->load->model('Cms_model');
	}
	function add()
	{
		//$L_strErrorMessage='';
		$form_field = $data = array(  
			
			'name' => '',
			
			'description' => '',
			'upload' => '',
			
				
			);
			
		if($this->input->post('action') == 'add_cms') 
		{
			foreach($form_field as $key => $value)
			{	
				$data[$key]=$this->input->post($key);	
				
			}
			
			/*if($_FILES['upload']['name'] != '') { 
				
				$tmp_name1 =  $_FILES['upload']['tmp_name'];  //$_FILES['attachment'.$i]['tmp_name'];
		 		$rootpath1 =  $this->config->item('upload')."cms/";
				//$logoname  =  $this->sprojects->upload_Classifile('attachment'.$i,$rootpath1);
				$logoname = time().$_FILES['upload']['name'];
				move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );*/
				
				
			$this->load->library('validation');
			$rules['name'] = "trim|required";
			
			
			$this->validation->set_rules($rules);
			$fields['name'] = "name";
			
			$this->validation->set_fields($fields);
		
			/*print_r($data); die;
			$data['upload']= $logoname;*/
						 $this->Cms_model->add($data);
						 
						$this->session->set_flashdata('L_strErrorMessage','CMS Added Successfully!!!!');
						redirect($this->config->item('base_url').'cms/lists');
						
						if ($this->validation->run() == FALSE)
						{
				$data['L_strErrorMessage'] = $this->validation->error_string;
			} 
					
		/*}*/
	
		}
		 
		$this->load->view('add_cms',$data);
	}
	
    function edit($id)
	{
		
	//echo $id; die;
			if(is_numeric($id))
			{
				$result = $this->Cms_model->get_cms($id);  
				//print_r($result);die();
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result[0]->id,
						'name' =>  $result[0]->name,						
						'description' =>  $result[0]->description,
						//'upload' =>  $result[0]->image,
						
						);
		
				
					
				if($this->input->post('action') == 'edit_cms') 
				{
				//	echo $id; die;
					foreach($data as $key => $value) {
						$form_field[$key]=$this->input->post($key);	}
					
					$this->load->library('validation');
					$rules['name'] = "trim|required";
					
  					$this->validation->set_rules($rules);
					$fields['name']   = "name";
					
				 
					$this->validation->set_fields($fields);
					if ($this->validation->run() == FALSE) 
					{
							$data = $form_field;
							$data['L_strErrorMessage'] = $this->validation->error_string;
							//$data['category_id'] = $id;
					} 
					else 
					{
						/*print_r($form_field);die;
						if($_FILES['upload']['name'] != '') { 
					//echo "hi"; die;
				
					$tmp_name1 =  $_FILES['upload']['tmp_name'];  
					$rootpath1 =  $this->config->item('upload')."cms/";
				
					$logoname = time().$_FILES['upload']['name'];
					move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
					$form_field['upload']= $logoname;
					
					
						}
						else{
							$form_field['upload']= '';
							
						}*/
						
							$this->Cms_model->edit($id, $form_field);
							$this->session->set_flashdata('L_strErrorMessage','CMS Updated Successfully!!!!');
							redirect($this->config->item('base_url').'cms/lists');
					}
				}
				
	
				$this->load->view('edit_cms',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Tutorial !!!!');
				redirect($this->config->item('base_url').'cms/lists');
			}
	}
	
	function lists()
	{
	
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		
		$config['base_url'] = $url_to_paging.'cms/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		//using for searching data...
		//$data['categoryname'] = $this->input->post('categoryname');
		
		$per_page = '1';
		$perpage = '3';
		
		//below is used in all perpose
		//print_r($return);die;
		$return = $this->Cms_model->lists($config['per_page'],$this->uri->segment(3), $data);
		//print_r($return);die;
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
		$this->load->view('list_cms', $data);
	}
	
	
	function deletes()
	{
	
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) {
	
			foreach($_POST['selected'] as $selCheck) {
				
				if($this->Cms_model->deletes($selCheck)) {
					$this->session->set_flashdata('L_strErrorMessage','CMS Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						
				}
				 
				
			}
		}
		redirect($this->config->item('base_url').'cms/lists');
	}
function getcat(){
		$id = $this->input->post('id');
		$catid = $this->input->post('catid');
		$result = $this->product_model->allcategory($id);
		$html =' <select id="cat_id" name="cat_id"  class="form-control jobtext" onchange="getsubcat(this.value);">
				<option value="" selected="selected">Select Category</option>';
				if($result != '' && count($result)){
					foreach($result as $res){
						if($res->id==$catid){ $selected="selected";}else{ echo $selected="";}
						$html .= "<option value='".$res->id."'".$selected.">".$res->category_name."</option>";
					}
		
				}				
		$html .= '</select>';						
		echo $html;
	}
function getsubcat(){
		$id = $this->input->post('id');
		$subcatid = $this->input->post('subcatid');
		$result = $this->product_model->allsubcategory($id);
		$html =' <select id="subcat_id" name="subcat_id"  class="form-control jobtext">
				<option value="" selected="selected">Select Sub Category</option>';
				if($result != '' && count($result)){
					foreach($result as $res){
						if($res->id==$subcatid){ $selected="selected";}else{ echo $selected="";}
						$html .= "<option value='".$res->id."'".$selected.">".$res->subcategory."</option>";
					}
		
				}				
		$html .= '</select>';						
		echo $html;
	}
function editimage($id)
	{
		$data['L_strErrorMessage'] = '';
 
 		if ($this->input->post('action') == 'edit' && is_numeric($id)) {
		if($_FILES['attachment1'] !=''){
 		for($i = 0; $i < count($_FILES['attachment1']['name']); $i++)
		{

			if($_FILES['attachment1']['name'][$i] != '') { 
				
				$tmp_name1 =  $_FILES['attachment1']['tmp_name'][$i];  //$_FILES['attachment'.$i]['tmp_name'];
		 		$rootpath1 =  $this->config->item('upload')."products/";
				//$logoname  =  $this->sprojects->upload_Classifile('attachment'.$i,$rootpath1);
				$logoname = time().$_FILES['attachment1']['name'][$i];
				move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
			
				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/medium/".$logoname; 
				
				$height=300;
				$width=250;
				
				$this->load->library('image_lib');

				// CONFIGURE IMAGE LIBRARY
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = true;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();
 
				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/large/".$logoname; 
				
				$height=700;
				$width=650;
				
				
				$this->load->library('image_lib');

				// CONFIGURE IMAGE LIBRARY
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = true;
				$config['height']           = $height;
				$config['width']            = $width;
				
				$this->image_lib->initialize($config);
				$this->image_lib->resize();
				$this->image_lib->clear();


				$tmp_path = $this->config->item('upload')."products/".$logoname;
				$image_thumb= $this->config->item('upload')."products/small/".$logoname; 
				
				$height=100;
				$width=100;
				
				$this->load->library('image_lib');

				// CONFIGURE IMAGE LIBRARY
				$config['image_library']    = 'gd2';
				$config['source_image']     = $tmp_path;
				$config['new_image']        = $image_thumb;
				$config['maintain_ratio']   = true;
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
		redirect($this->config->item('base_url').'product/editimage/'.$id);
		}
		}
		
		$data['result'] = $this->product_model->presult($id);
		$data['productimages'] = $this->product_model->productimages($id); 
		$this->load->view('editimg',$data);
	}
function removeimage($id,$pid)
	{
 
		$return = $this->product_model->removeimage($id);
		$this->session->set_flashdata('L_strErrorMessage', 'Image deleted Successfully');
		redirect($this->config->item('base_url').'product/editimage/'.$pid);
	}
function updateorder($val,$id,$pid){
		$return = $this->product_model->updateorder($id,$val);
		$this->session->set_flashdata('L_strErrorMessage', 'Image Order Set Successfully');
		redirect($this->config->item('base_url').'Product/editimage/'.$pid);
		
	}
function setbaseimg($id,$pid)
	{
 
		$return = $this->product_model->setbaseimg($id,$pid);
		$this->session->set_flashdata('L_strErrorMessage', 'Front Image set Successfully');
		redirect($this->config->item('base_url').'Product/editimage/'.$pid);
	}
function setbackimg($id,$pid)
	{
 
		$return = $this->product_model->setbackimg($id,$pid);
		$this->session->set_flashdata('L_strErrorMessage', 'Back Image set Successfully');
		redirect($this->config->item('base_url').'Product/editimage/'.$pid);
	}
		
	
 
}