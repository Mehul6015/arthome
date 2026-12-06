<?php
    class accessories extends CI_Controller 
    {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
        if($this->session->userdata('adminId') == '')
        {
			redirect($this->config->item('base_url'));
        }
		$this->load->model('accessories_model'); 
	}

    function add()
    {
		$L_strErrorMessage='';
		$form_field = $data = array(
			'title' => '',
			'image'=>'',
			'description' => '',
            		'url' => '',
        );
        
		if($this->input->post('action') == 'add_accessories') 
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
            
            if($_FILES['image']['name'] != '') 
            {
				$tmp_name =  $_FILES['image']['tmp_name'];  
		 		$rootpath1 =  $this->config->item('upload')."accessories/";
				
				$logoname = time().str_replace('','-',$_FILES['image']['name']);
				move_uploaded_file( $tmp_name , $rootpath1.$logoname );
			
				$tmp_path = $this->config->item('upload')."accessories/".$logoname;
				$image_thumb= $this->config->item('upload')."accessories/medium/".$logoname; 
				
				$height=150;
				$width=282;
				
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
 
				$tmp_path = $this->config->item('upload')."accessories/".$logoname;
				$image_thumb= $this->config->item('upload')."accessories/large/".$logoname; 
				
				$height=297;
				$width=564;
				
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
				
				$tmp_path = $this->config->item('upload')."accessories/".$logoname;
				$image_thumb= $this->config->item('upload')."accessories/small/".$logoname; 
				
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
                
				$data['image']=$logoname;
          			  }
          		  else
			{
				$data['image']='';
			}
		
			$this->accessories_model->add($data);
			$this->session->set_flashdata('L_strErrorMessage','Earthwear Enhancer Added Successfully!!!!');
			redirect($this->config->item('base_url').'accessories/lists');
			
                if ($this->validation->run() == FALSE)
                {
				$data['L_strErrorMessage'] = $this->validation->error_string;
			    } 
    }
	//$data['allcategory']=$this->home_dynamic_model->allcategory();
	
	//$data['allproduct']=$this->home_dynamic_model->allproduct();
	
    $this->load->view('add_accessories',$data);
}

 /*function get_product()
	{
		$cid = $_POST['cid'];
		
		$data = $this->home_dynamic_model->allcategory_product($cid);
		$html = '';
	
		if($data!=''){
		for($i=0;$i<count($data);$i++)
		{
			$html .= '<div class="col-md-4">';
			
			
			$html .= "
			<input name='product[]' type='checkbox' value='".$data[$i]->id."'> &nbsp;".$data[$i]->name ."";
			
			$html .="</div>";
		}
		}
		else
		{
			$html .="No Product Found";
		}
		
		echo $html;
	}*/
	
    function edit($id)
	{	 
			if(is_numeric($id))
			{
				$result = $this->accessories_model->get_coupan($id);  
			
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result[0]->id,
						'title' =>  $result[0]->title,
                        				'image'=>$result[0]->image,
						'description' =>  $result[0]->description,
                       				 'url' =>  $result[0]->url,
						);  

				if($this->input->post('action') == 'edit_accessories') 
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
							
            if($_FILES['image']['name'] != '') 
            {
				$tmp_name =  $_FILES['image']['tmp_name'];  
		 		$rootpath1 =  $this->config->item('upload')."accessories/";
				
				$logoname = time().str_replace('','-',$_FILES['image']['name']);
				move_uploaded_file( $tmp_name , $rootpath1.$logoname );
			
				$tmp_path = $this->config->item('upload')."accessories/".$logoname;
				$image_thumb= $this->config->item('upload')."accessories/medium/".$logoname; 
				
				$height=150;
				$width=282;
				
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
 
				$tmp_path = $this->config->item('upload')."accessories/".$logoname;
				$image_thumb= $this->config->item('upload')."accessories/large/".$logoname; 
			
				$height=297;
				$width=564;
					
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
				
				$tmp_path = $this->config->item('upload')."accessories/".$logoname;
				$image_thumb= $this->config->item('upload')."accessories/small/".$logoname; 
				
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
				$form_field['image']=$logoname;
            }
            else
			{
				$form_field['image']='';
			}
			
								$ccid=$id;
								$this->accessories_model->edit($id, $form_field);
								$this->session->set_flashdata('L_strErrorMessage','Earthwear Enhancer Updated Successfully!!!!');
								redirect($this->config->item('base_url').'accessories/lists');
					}
				
					//$data['allcategory']=$this->home_dynamic_model->allcategory();
					//$data['allproduct']=$this->home_dynamic_model->allcategory_product();
					/*$data['allproduct']=$this->home_dynamic_model->allproduct(); */
				$this->load->view('edit_accessories',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Earthwear Enhancer !!!!');
				redirect($this->config->item('base_url').'accessories/lists');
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
		$return = $this->accessories_model->lists($config['per_page'],$this->uri->segment(3), $data);
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
       
	$this->load->view('list_accessories', $data);
	}

	function deletes()
	{
        if(isset($_POST['selected']) && count($_POST['selected']) > 0) 
        {
            foreach($_POST['selected'] as $selCheck) 
            {
                if($this->accessories_model->deletes($selCheck)) 
                {
					$this->session->set_flashdata('L_strErrorMessage','Earthwear Enhancer Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						break;
				}
			}
		}
		redirect($this->config->item('base_url').'accessories/lists');
	}

	function updateorder($id,$val){
		
		$this->accessories_model->updateorder($id,$val);
		$this->session->set_flashdata("L_strErrorMessage","Set Order updated succesfully");
		redirect($this->config->item('base_url').'accessories/lists');
	}
}
?>