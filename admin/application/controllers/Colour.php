<?php


	class Colour extends CI_Controller {


	private $_data = array();


	function __construct()


	{


		parent::__construct();


		if($this->session->userdata('adminId') == ''){


			redirect($this->config->item('base_url'));


        }


		$this->load->model('colour_model');


	}


	function add()


	{


		//$L_strErrorMessage='';


		$form_field = $data = array(  

				'colour' => '',
				// 'code' => '',
				
				
				);


			


		if($this->input->post('action') == 'add_colour') 


		{


			foreach($form_field as $key => $value)


			{	


				$data[$key]=$this->input->post($key);	


				


			}


			


			


			$this->load->library('validation');


			$rules['colour'] = "trim|required";

			$this->validation->set_rules($rules);


			$fields['colour'] = "category name";


			


			$this->validation->set_fields($fields);

			

						 $this->colour_model->add($data);


						$this->session->set_flashdata('L_strErrorMessage','Colour Added Successfully!!!!');


						redirect($this->config->item('base_url').'colour/lists');


			if ($this->validation->run() == FALSE){

				$data['L_strErrorMessage'] = $this->validation->error_string;
				}				
		}

		$this->load->view('add_colour',$data);


	}


	


    function edit($id)


	{	 


	//echo $id; die;


			if(is_numeric($id))


			{


				$result = $this->colour_model->get_colour($id);  


				//print_r($result);die();


				$form_field = $data = array(


						'L_strErrorMessage' => '',


						'id'	=> $result[0]->id,


						'colour' =>  $result[0]->colour,
						// 'code'=>$result[0]->code,

						

						);

				if($this->input->post('action') == 'edit_colour') 


				{


				//	echo $id; die;


					foreach($data as $key => $value) 


					{


						$form_field[$key]=$this->input->post($key);	


					}

					$this->load->library('validation');


					$rules['colour'] = "trim|required";


					


  					$this->validation->set_rules($rules);


					$fields['colour']   = "colour";

					$this->validation->set_fields($fields);


					if ($this->validation->run() == FALSE) 


					{


							$data = $form_field;


							$data['L_strErrorMessage'] = $this->validation->error_string;


							$data['colour'] = $id;


					} 


					else 


					{

							$this->colour_model->edit($id, $form_field);


							$this->session->set_flashdata('L_strErrorMessage','Colour  Updated Successfully!!!!');


							redirect($this->config->item('base_url').'colour/lists');

					}


				}

				$this->load->view('edit_colour',$data);
			} 
			else 
				{
				$this->session->set_flashdata('L_strErrorMessage','No Such Colour  !!!!');
				redirect($this->config->item('base_url').'colour/lists');
			}


	}


	function lists()


	{


		$this->load->library('pagination');


		$url_to_paging = $this->config->item('base_url');


		


		$config['base_url'] = $url_to_paging.'colour/lists/';


		$config['per_page'] = '10000';


		$config['first_url']='0';


		$data = array();


		//using for searching data...


		$data['colour'] = $this->input->post('colour');


		


		$per_page = '1';


		$perpage = '3';


		//below is used in all perpose


		$return = $this->colour_model->lists($config['per_page'],$this->uri->segment(3), $data);


		


		$data['result'] = $return['result'];


		$config['total_rows'] = $return['count'];


		//echo "<pre>";print_r($data);break;


		$this->pagination->initialize($config);


		$this->load->view('list_colour', $data);


	}


	


	


	function deletes()


	{


		if(isset($_POST['selected']) && count($_POST['selected']) > 0) {


	


			foreach($_POST['selected'] as $selCheck) {


				


				if($this->colour_model->deletes($selCheck)) {


					$this->session->set_flashdata('L_strErrorMessage','Colour Deleted Successfully!!!!');


				}  


				else 


				{


						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');


						


				}


				 


				


			}


		}


		


		redirect($this->config->item('base_url').'colour/lists');


	}


 


}