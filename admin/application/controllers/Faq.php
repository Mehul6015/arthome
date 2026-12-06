<?php
    class faq extends CI_Controller 
    {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
        if($this->session->userdata('adminId') == '')
        {
			redirect($this->config->item('base_url'));
        }
		$this->load->model('faq_model'); 
	}

    function add()
    {
		$L_strErrorMessage='';
		$form_field = $data = array(

			'question' => '',
            
            'answer' => '',
        );
        
		if($this->input->post('action') == 'add_faq') 
		{ 
			foreach($form_field as $key => $value)
			{	
				$data[$key]=$this->input->post($key);	
            }
            $this->load->library('validation');
            
			// $rules['title'] = "required";
			
			// $this->validation->set_rules($rules);
			
			// $fields['title'] = "title";
			
            // $this->validation->set_fields($fields);

			$this->faq_model->add($data);
			$this->session->set_flashdata('L_strErrorMessage','Faq Added Successfully!!!!');
			redirect($this->config->item('base_url').'faq/lists');
			
                if ($this->validation->run() == FALSE)
                {
				$data['L_strErrorMessage'] = $this->validation->error_string;
			    } 
    }
	//$data['allcategory']=$this->home_dynamic_model->allcategory();
	
	//$data['allproduct']=$this->home_dynamic_model->allproduct();
	
    $this->load->view('add_faq',$data);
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
				$result = $this->faq_model->get_coupan($id);  
			
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result[0]->id,
					
                        'question' =>  $result[0]->question,
                  
                        'answer' => $result[0]->answer,
						);  

				if($this->input->post('action') == 'edit_faq') 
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
							
								$ccid=$id;
								$this->faq_model->edit($id, $form_field);
								$this->session->set_flashdata('L_strErrorMessage','Faq Updated Successfully!!!!');
								redirect($this->config->item('base_url').'faq/lists');
					}
				
					//$data['allcategory']=$this->home_dynamic_model->allcategory();
					//$data['allproduct']=$this->home_dynamic_model->allcategory_product();
					/*$data['allproduct']=$this->home_dynamic_model->allproduct(); */
				$this->load->view('edit_faq',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Faq !!!!');
				redirect($this->config->item('base_url').'faq/lists');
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
		$return = $this->faq_model->lists($config['per_page'],$this->uri->segment(3), $data);
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
       
	$this->load->view('list_faq', $data);
	}

	function deletes()
	{
        if(isset($_POST['selected']) && count($_POST['selected']) > 0) 
        {
            foreach($_POST['selected'] as $selCheck) 
            {
                if($this->faq_model->deletes($selCheck)) 
                {
					$this->session->set_flashdata('L_strErrorMessage','Faq Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						break;
				}
			}
		}
		redirect($this->config->item('base_url').'faq/lists');
	}
}

?>