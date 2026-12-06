<?php
	class Pincode extends CI_Controller {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('adminId') == ''){
			redirect($this->config->item('base_url'));
        }
		
		$this->load->model('pincode_model');
	}
	function add()
	{
		
		$form_field = $data = array(  
				'name' => '',
				'is_cashon' => '',
			);
			
		if($this->input->post('action') == 'add_Attribute') 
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
			
			 if(!$this->pincode_model->is_add($this->input->post('name')))
			{
						 $this->pincode_model->add($data);
						$this->session->set_flashdata('L_strErrorMessage','Skin Concern Added Successfully!!!!');
						redirect($this->config->item('base_url').'pincode/lists');
			}
			else
			{
				$this->session->set_flashdata('flashError','Skin Concern Already Exist!');
			}			
						if ($this->validation->run() == FALSE){
					$data['L_strErrorMessage'] = $this->validation->error_string;
					} 
				
		}
		$this->load->view('add_pincode',$data);
	}
	
    function edit($id)
	{	 
	//echo $id; die;
			if(is_numeric($id))
			{
				$result = $this->pincode_model->get_category($id);  
				//print_r($result);die();
					$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'	=> $result->id,
						'name' =>  $result->pincode,
						'is_cashon' =>  $result->is_cashon,
						);
			
				
					
				if($this->input->post('action') == 'edit_Attribute') 
				{
				//	echo $id; die;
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
						$ccid=$id;
						if(!$this->pincode_model->is_exist($this->input->post('name'),$ccid))
						{
							$this->pincode_model->edit($id, $form_field);
							$this->session->set_flashdata('L_strErrorMessage','Skin Concern Updated Successfully!!!!');
							redirect($this->config->item('base_url').'pincode/lists');
						}
						else
						{
							$this->session->set_flashdata('flashError','Skin Concern Already Exist!!!!');
						}
					}
				}
				
				$this->load->view('edit_pincode',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Attribute !!!!');
				redirect($this->config->item('base_url').'fabric/lists');
			}
	}
	function lists()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		
		$config['base_url'] = $url_to_paging.'attribute/lists/';
		$config['per_page'] = '1000000';
		$config['first_url']='0';
		
		//using for searching data...
		$data['categoryname'] = $this->input->post('categoryname');
		
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$return = $this->pincode_model->lists($config['per_page'],$this->uri->segment(3), $data);
		
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
		
		$this->load->view('list_pincode', $data);
	}
	function deletes()
	{
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) {
	
			foreach($_POST['selected'] as $selCheck) {
				
				if($this->pincode_model->deletes($selCheck)) {
					$this->session->set_flashdata('L_strErrorMessage','Skin Concern Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						
				}
				 
				
			}
		}
		
		redirect($this->config->item('base_url').'pincode/lists');
	}
	function userstatus($id,$value){	
	$result=$this->pincode_model->updatestatus($id,$value);
	$this->session->set_flashdata('L_strErrorMessage','Status Updated Succcessfully!!!!');
	redirect($this->config->item('base_url').'user/lists');
	}
	function addxlspincode() {
	ini_set('memory_limit', '512M');
	 $file_path = $_FILES['name']['tmp_name'];
	$file_type = $_FILES['name']['type'];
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
	for($i=2;$i<= $highestrow;$i++)
	{
		$obj_insData = array(
		'state'=> addslashes($PHPExcel->getActiveSheet()->getCell('A'.$i)->getCalculatedValue()) );
			if($obj_insData == '' && count($obj_insData) == '0')
			{
				continue;
			} 
			else
			{
			$data=array(
			'name'=>addslashes($PHPExcel->getActiveSheet()->getCell('A'.$i)->getCalculatedValue()),
			'is_cashon'=>addslashes($PHPExcel->getActiveSheet()->getCell('B'.$i)->getCalculatedValue()),
			);
			
			 if(!$this->pincode_model->is_add($data['name']))
				{
					$this->pincode_model->add($data);
					
				}else
				{
					$this->pincode_model->edit_pincode($data);
				}
			}

	}	
			$this->session->set_flashdata('message','Your Data File Uploaded Succcessfully.!!');

			redirect($this->config->item('base_url').'pincode/lists');
	}
	function add_xls()
		{
			$data = array(  			
			);		
		$this->load->view('add_pincode_xls',$data);
		}
}
?>