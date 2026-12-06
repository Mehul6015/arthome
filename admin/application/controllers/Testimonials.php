<?php
    class Testimonials extends CI_Controller 
    {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
        if($this->session->userdata('adminId') == '')
        {
			redirect($this->config->item('base_url'));
        }
		$this->load->model('testimonials_model');
	}

	function add()
	{
	
		$form_field = $data = array(


                'title' => '',
                'image' => '',
				'description' => '',
            
			);

		if($this->input->post('action') == 'add_testimonials')
		{
			foreach($form_field as $key => $value)
			{
				$data[$key]=$this->input->post($key);

			}
			// $this->load->library('validation');
			// $rules['title'] = "trim|required";

			// $this->validation->set_rules($rules);
			// $fields['title'] = "title";

			// $this->validation->set_fields($fields);

            if($_FILES['image']['name'] != '')
            {
                $fileName = time().".".$_FILES["image"]["name"];
                $fileName = str_replace(' ', '_', $fileName);
                $fileTmpLoc = $_FILES["image"]["tmp_name"];
                $pathAndName = $this->config->item('upload')."image/testimonials/".$fileName;
                $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);

                $tmp_path = $this->config->item('upload')."image/testimonials/".$fileName;

                $image_thumb= $this->config->item('upload')."image/testimonials/large/".$fileName;

                $height=303;
                $width=422;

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

                $tmp_path = $this->config->item('upload')."image/testimonials/".$fileName;
                $image_thumb= $this->config->item('upload')."image/testimonials/medium/".$fileName;

                 $height=228;                
				 $width=241;
               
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

                $tmp_path = $this->config->item('upload')."image/testimonials/".$fileName;
                $image_thumb= $this->config->item('upload')."image/testimonials/small/".$fileName;

                $height=86;
                $width=86;

                $this->load->library('image_lib');

                $config['image_library']    = 'gd2';
                $config['source_image']     = $tmp_path;
                $config['new_image']        = $image_thumb;
                $config['maintain_ratio']   = false;
                $config['height']           = $height;
                $config['width']            = $width;

                $this->image_lib->initialize($config);	//intitialize what ever user use library
                $this->image_lib->resize();	//resize file as per customer want
                $this->image_lib->clear();	//after all process clear the above condition for new file

                $data['image'] = $fileName;
            }
            else
            {
                $data['image']='';
            }



				//print_r($data);die;
				$this->testimonials_model->add($data);

				$this->session->set_flashdata('L_strErrorMessage', 'Testimonials Added Successfully!!!!');
				redirect($this->config->item('base_url') . 'testimonials/lists');

			}

		$this->load->view('add_testimonials',$data);
    }
    
	 function edit($id)
	{
		//print_r($id); die;

			if(is_numeric($id))
			{
				$result = $this->testimonials_model->get_user($id);
				//print_r($result);die();
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id' =>  $result[0]->id,
                        'title' =>  $result[0]->customer_name,
                        // 'banner_image' =>  $result[0]->banner_image, 
                        'image' =>  $result[0]->image,
					    'description' =>  $result[0]->description,
                    
						);

				if($this->input->post('action') == 'edit_testimonials')
				{

					foreach($data as $key => $value) {  $form_field[$key]=$this->input->post($key);	}

					$this->load->library('validation');

					$rules['title'] = "trim|required"; 	//its for ci validation its must to fill this fields in form
  					$this->validation->set_rules($rules);

					$fields['title']   = "title";
					$this->validation->set_fields($fields);

					if ($this->validation->run() == FALSE)
					{
							$data = $form_field;
							$data['L_strErrorMessage'] = $this->validation->error_string;
							$data['id'] = $id;
					}
					else
					{
					    $ccid=$id;

                        if($_FILES['image']['name'] != ''){
                            $fileName = time().".".$_FILES["image"]["name"];
                            $fileName = str_replace(' ', '_', $fileName);
                            $fileTmpLoc = $_FILES["image"]["tmp_name"];
                            $pathAndName = $this->config->item('upload')."image/testimonials/".$fileName;
                            $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);

                            $tmp_path = $this->config->item('upload')."image/testimonials/".$fileName;

                            $image_thumb= $this->config->item('upload')."image/testimonials/large/".$fileName;

                            $height=303;
                            $width=422;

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

                            $tmp_path = $this->config->item('upload')."image/testimonials/".$fileName;
                            $image_thumb= $this->config->item('upload')."image/testimonials/medium/".$fileName;

                            $height=228;   
                            $width=241;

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

                            $tmp_path = $this->config->item('upload')."image/testimonials/".$fileName;
                            $image_thumb= $this->config->item('upload')."image/testimonials/small/".$fileName;

                            $height=86;
                            $width=86;

                            $this->load->library('image_lib');

                            $config['image_library']    = 'gd2';
                            $config['source_image']     = $tmp_path;
                            $config['new_image']        = $image_thumb;
                            $config['maintain_ratio']   = false;
                            $config['height']           = $height;
                            $config['width']            = $width;

                            $this->image_lib->initialize($config);	//intitialize what ever user use library
                            $this->image_lib->resize();	//resize file as per customer want
                            $this->image_lib->clear();	//after all process clear the above condition for new file

                            $form_field['image'] = $fileName;
                        }
                        else
                        {
                            $form_field['image']='';
                        }


					  $this->testimonials_model->edit($id, $form_field);
					  $this->session->set_flashdata('L_strErrorMessage','Testimonials Updated Successfully!!!!');
					  redirect($this->config->item('base_url').'testimonials/lists');

					}
				}

				$this->load->view('edit_testimonials',$data);
			}
			else
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such testimonials !!!!');
				redirect($this->config->item('base_url').'testimonials/lists');
			}

	}

		function lists()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');

		$config['base_url'] = $url_to_paging.'testimonials/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		//using for searching data...
		$data['title'] = $this->input->post('title');
		//$data['description'] = $this->input->post('description');
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$return = $this->testimonials_model->lists($config['per_page'],$this->uri->segment(3), $data);

		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);

		$this->load->view('list_testimonials', $data);
	}

	function deletes()
	{
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) { //name = selected and count the selected 

			foreach($_POST['selected'] as $selCheck) { //array value store in $selcheck

				if($this->testimonials_model->deletes($selCheck)) { //
					$this->session->set_flashdata('L_strErrorMessage','Testimonials Deleted Successfully!!!!');
				}
				else
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');

				}

			}
		}
		redirect($this->config->item('base_url').'testimonials/lists');
	}

    function updateorder($id,$val){
        
        $this->testimonials_model->updateorder($id,$val);
        $this->session->set_flashdata("L_strErrorMessage","Set Order updated succesfully");
        redirect($this->config->item('base_url').'testimonials/lists');
    }
		

 }
?>