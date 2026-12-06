<?php
    class other extends CI_Controller 
    {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
        if($this->session->userdata('adminId') == '')
        {
			redirect($this->config->item('base_url'));
        }
		$this->load->model('other_model'); 
	}

    function add()
    {
		$L_strErrorMessage='';
		$form_field = $data = array(
            
			'title' => '',
			'used_point'=>'',
            'purchase_point' => '',
            'url' => '',
        );
        
		if($this->input->post('action') == 'add_other') 
		{ 
			foreach($form_field as $key => $value)
			{	
				$data[$key]=$this->input->post($key);	
            }
            
			$this->load->library('validation');
           
			$rules['title'] = "required";
			
			$this->validation->set_rules($rules);
			
			$fields['title'] = "title";
			
            $this->validation->set_fields($fields);
            
			
   //          if($_FILES['image']['name'] != '') 
   //          {
			// 	$tmp_name =  $_FILES['image']['tmp_name'];  
		 // 		$rootpath1 =  $this->config->item('upload')."other/";
				
			// 	$logoname = time().str_replace('','-',$_FILES['image']['name']);
			// 	move_uploaded_file( $tmp_name , $rootpath1.$logoname );
			
			// 	$tmp_path = $this->config->item('upload')."other/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."other/medium/".$logoname; 
				
			// 	$height=150;
			// 	$width=282;
				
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
 
			// 	$tmp_path = $this->config->item('upload')."other/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."other/large/".$logoname; 
				
			// 	$height=297;
			// 	$width=564;
				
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
				
			// 	$tmp_path = $this->config->item('upload')."other/".$logoname;
			// 	$image_thumb= $this->config->item('upload')."other/small/".$logoname; 
				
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
   //              			$this->image_lib->clear();
                
			// 	$data['image']=$logoname;
   //          }
   //          else
			// {
			// 	$data['image']='';
			// }
		
			$this->other_model->add($data);
			$this->session->set_flashdata('L_strErrorMessage','System Added Successfully!!!!');
			redirect($this->config->item('base_url').'other/lists');
			
                if ($this->validation->run() == FALSE)
                {
				$data['L_strErrorMessage'] = $this->validation->error_string;
			    } 
    }
	//$data['allcategory']=$this->home_dynamic_model->allcategory();
	
	//$data['allproduct']=$this->home_dynamic_model->allproduct();
	
    $this->load->view('add_other',$data);
}

 
	
    function edit($id)
	{	 
			if(is_numeric($id))
			{
				$result = $this->other_model->get_coupan($id);  
			
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result[0]->id,
						'title' =>  $result[0]->title,
						// 'used_point' =>  $result[0]->used_point,
						'purchase_point' =>  $result[0]->purchase_point,
						'image' =>  $result[0]->image,
						'image1' =>  $result[0]->image1,
                        // 'image'=>$result[0]->image,
                        // 'description' =>  $result[0]->description,

                        // 'url' =>  $result[0]->url,
						);  

				if($this->input->post('action') == 'edit_other') 
				{
                    foreach($data as $key => $value) 
                    {  
                        $form_field[$key]=$this->input->post($key);	
                    }
					// $this->load->library('validation');
                   
					// $rules['title'] = "trim|required";
					// $this->validation->set_rules($rules);
					
					// $fields['title'] = "discount";
					
					// $this->validation->set_fields($fields);
					// if ($this->validation->run() == FALSE) 
					// {
					// 		$data = $form_field;
					// 		$data['L_strErrorMessage'] = $this->validation->error_string;
					// 		$data['id'] = $id;
					// } 
					// else 
					// {
							
   if($_FILES['image']['name'] != ''){
						$fileName = time().".".$_FILES["image"]["name"]; 
						$fileName = str_replace(' ', '_', $fileName);
						$fileTmpLoc = $_FILES["image"]["tmp_name"];
						$pathAndName = $this->config->item('upload')."system/".$fileName; 
						$moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						$tmp_path = $this->config->item('upload')."system/".$fileName;
						$image_thumb= $this->config->item('upload')."system/large/".$fileName; 
						
						$height=600;
						$width=900;
						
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

						if($_FILES['image1']['name'] != ''){
						$fileName = time().".".$_FILES["image1"]["name"]; 
						$fileName = str_replace(' ', '_', $fileName);
						$fileTmpLoc = $_FILES["image1"]["tmp_name"];
						$pathAndName = $this->config->item('upload')."system/".$fileName; 
						$moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);
						
						$tmp_path = $this->config->item('upload')."system/".$fileName;
						$image_thumb= $this->config->item('upload')."system/medium/".$fileName; 
						
						$height=600;
						$width=900;
						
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
				
						$form_field['image1'] = $fileName;
						}
			
								$ccid=$id;
								$this->other_model->edit($id, $form_field);
								$this->session->set_flashdata('L_strErrorMessage','System Updated Successfully!!!!');
								redirect($this->config->item('base_url').'other/edit/4');
					
				}
					//$data['allcategory']=$this->home_dynamic_model->allcategory();
					//$data['allproduct']=$this->home_dynamic_model->allcategory_product();
					/*$data['allproduct']=$this->home_dynamic_model->allproduct(); */
				$this->load->view('edit_other',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Earthwear Curated Looks !!!!');
				redirect($this->config->item('base_url').'other/edit/4');
			}
	}

	function lists()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		$config['base_url'] = $url_to_paging.'coupan/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		//using for searching data...
		$data['coupanname'] = $this->input->post('coupanname');
		$data['startdate'] = $this->input->post('startdate');
		$data['enddate'] = $this->input->post('enddate');
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$return = $this->other_model->lists($config['per_page'],$this->uri->segment(3), $data);
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
       
	$this->load->view('list_other', $data);
	}

	function deletes()
	{
        if(isset($_POST['selected']) && count($_POST['selected']) > 0) 
        {
            foreach($_POST['selected'] as $selCheck) 
            {
                if($this->other_model->deletes($selCheck)) 
                {
					$this->session->set_flashdata('L_strErrorMessage','System Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						break;
				}
			}
		}
		redirect($this->config->item('base_url').'other/lists');
	}

	function updateorder($id,$val){
		
		$this->other_model->updateorder($id,$val);
		$this->session->set_flashdata("L_strErrorMessage","Set Order updated succesfully");
		redirect($this->config->item('base_url').'other/lists');
	}
}
?>