<?php
	class Offers extends CI_Controller {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
		if($this->session->userdata('adminId') == ''){
			redirect($this->config->item('base_url'));
        }
		$this->load->model('offers_model');
	}
	
	
    function edit($id)
	{	 
	
			if(is_numeric($id))
			{
					$result = $this->offers_model->get_category($id);  
					$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id'		   	   => $result->id,
						'buy_get_free' 	   =>  $result->buy_get_free,
						'discount_product' => $result->discount_product,
						'product1' 		   => $result->product1,
						'product2' 		   => $result->product2,
						'product3' 		   => $result->product3,
						'product4' 		   => $result->product4,	
						);	
				if($this->input->post('action') == 'edit_systems') 
				{
					foreach($data as $key => $value) {  $form_field[$key]=$this->input->post($key);	}
					
					$this->load->library('validation');
					$rules['sub_banner_1'] = "trim|required";
					
  					$this->validation->set_rules($rules);
					$fields['sub_banner_1']   = "category name";
					
							$this->validation->set_fields($fields);
					
							$this->offers_model->edit($id, $form_field);
							$this->session->set_flashdata('L_strErrorMessage','System Updated Successfully!!!!');
							redirect($this->config->item('base_url').'offers/edit/1');
					
					
				}
				
				$this->load->view('edit_offer',$data);
			} 
			else 
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Categoryy !!!!');
				redirect($this->config->item('base_url').'offers/edit/1');
			}
	}
}
?>