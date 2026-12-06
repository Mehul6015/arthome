<?php
    class Media extends CI_Controller 
    {
	private $_data = array();
	function __construct()
	{
		parent::__construct();
        if($this->session->userdata('adminId') == '')
        {
			redirect($this->config->item('base_url'));
        }
		$this->load->model('media_model');
	}

	function add()
	{
	
		$form_field = $data = array(


                'title' => '',
                // 'banner_image' => '',
                'image' => '',
				'url' => '',
            
			);

		if($this->input->post('action') == 'add_media')
		{
			foreach($form_field as $key => $value)
			{
				$data[$key]=$this->input->post($key);

			}
			$this->load->library('validation');
			$rules['title'] = "trim|required";

			$this->validation->set_rules($rules);
			$fields['title'] = "title";

			$this->validation->set_fields($fields);

            if($_FILES['image']['name'] != '')
            {
                $fileName = time().".".$_FILES["image"]["name"];
                $fileName = str_replace(' ', '_', $fileName);
                $fileTmpLoc = $_FILES["image"]["tmp_name"];
                $pathAndName = $this->config->item('upload')."image/media/".$fileName;
                $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);

                $tmp_path = $this->config->item('upload')."image/media/".$fileName;

                $image_thumb= $this->config->item('upload')."image/media/large/".$fileName;

                $height=500;
                $width=500;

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

                $tmp_path = $this->config->item('upload')."image/media/".$fileName;
                $image_thumb= $this->config->item('upload')."image/media/medium/".$fileName;

                 $height=500;                
				 $width=500;
               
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

                $tmp_path = $this->config->item('upload')."image/media/".$fileName;
                $image_thumb= $this->config->item('upload')."image/media/small/".$fileName;

                $height=50;
                $width=50;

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

				$this->media_model->add($data);

				$this->session->set_flashdata('L_strErrorMessage', 'Super Deals Added Successfully!!!!');
				redirect($this->config->item('base_url') . 'media/lists');

			}

		$this->load->view('add_media',$data);
    }
    
	 function edit($id)
	{
		//print_r($id); die;

			if(is_numeric($id))
			{
				$result = $this->media_model->get_user($id);
				//print_r($result);die();
				$form_field = $data = array(
						'L_strErrorMessage' => '',
						'id' =>  $result[0]->id,
                        'title' =>  $result[0]->title,
                        // 'banner_image' =>  $result[0]->banner_image, 
                        'image' =>  $result[0]->image,
					    'url' =>  $result[0]->url,
                    
						);

				if($this->input->post('action') == 'edit_media')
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
                            $pathAndName = $this->config->item('upload')."image/media/".$fileName;
                            $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);

                            $tmp_path = $this->config->item('upload')."image/media/".$fileName;

                            $image_thumb= $this->config->item('upload')."image/media/large/".$fileName;

                            $height=500;
                            $width=500;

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

                            $tmp_path = $this->config->item('upload')."image/media/".$fileName;
                            $image_thumb= $this->config->item('upload')."image/media/medium/".$fileName;

                            $height=500;   
                            $width=500;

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

                            $tmp_path = $this->config->item('upload')."image/media/".$fileName;
                            $image_thumb= $this->config->item('upload')."image/media/small/".$fileName;

                            $height=50;
                            $width=50;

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


                        // if($_FILES['banner_image']['name'] != ''){

                        //     $fileName = time().".".$_FILES["banner_image"]["name"];
                        //     $fileName = str_replace(' ', '_', $fileName);
                        //     $fileTmpLoc = $_FILES["banner_image"]["tmp_name"];
                        //     $pathAndName = $this->config->item('upload')."media_banner/media/".$fileName;
                        //     $moveResult = move_uploaded_file($fileTmpLoc, $pathAndName);

                        //     $tmp_path = $this->config->item('upload')."media_banner/media/".$fileName;

                        //     $image_thumb= $this->config->item('upload')."media_banner/media/large/".$fileName;

                        //     $height=375;
                        //     $width=1125;

                        //     $this->load->library('image_lib');

                        //     // CONFIGURE IMAGE LIBRARY
                        //     $config['image_library']    = 'gd2';
                        //     $config['source_image']     = $tmp_path;
                        //     $config['new_image']        = $image_thumb;
                        //     $config['maintain_ratio']   = false;
                        //     $config['height']           = $height;
                        //     $config['width']            = $width;

                        //     $this->image_lib->initialize($config);
                        //     $this->image_lib->resize();
                        //     $this->image_lib->clear();

                        //     $tmp_path = $this->config->item('upload')."media_banner/media/".$fileName;
                        //     $image_thumb= $this->config->item('upload')."media_banner/media/medium/".$fileName;

                        //     $height=660;   
                        //     $width=700;

                        //     $this->load->library('image_lib');

                        //     $config['image_library']    = 'gd2';
                        //     $config['source_image']     = $tmp_path;
                        //     $config['new_image']        = $image_thumb;
                        //     $config['maintain_ratio']   = false;
                        //     $config['height']           = $height;
                        //     $config['width']            = $width;

                        //     $this->image_lib->initialize($config);
                        //     $this->image_lib->resize();
                        //     $this->image_lib->clear();

                        //     $tmp_path = $this->config->item('upload')."media_banner/media/".$fileName;
                        //     $image_thumb= $this->config->item('upload')."media_banner/media/small/".$fileName;

                        //     $height=50;
                        //     $width=50;

                        //     $this->load->library('image_lib');

                        //     $config['image_library']    = 'gd2';
                        //     $config['source_image']     = $tmp_path;
                        //     $config['new_image']        = $image_thumb;
                        //     $config['maintain_ratio']   = false;
                        //     $config['height']           = $height;
                        //     $config['width']            = $width;

                        //     $this->image_lib->initialize($config);  //intitialize what ever user use library
                        //     $this->image_lib->resize(); //resize file as per customer want
                        //     $this->image_lib->clear();  //after all process clear the above condition for new file

                        //     $form_field['banner_image'] = $fileName;
                        // }
                        // else
                        // {
                        //     $form_field['banner_image']='';
                        // }
                       

					  $this->media_model->edit($id, $form_field);
					  $this->session->set_flashdata('L_strErrorMessage','Super Deals Updated Successfully!!!!');
					  redirect($this->config->item('base_url').'media/lists');

					}
				}

				$this->load->view('edit_media',$data);
			}
			else
			{
				$this->session->set_flashdata('L_strErrorMessage','No Such Super Deals !!!!');
				redirect($this->config->item('base_url').'media/lists');
			}

	}

		function lists()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');

		$config['base_url'] = $url_to_paging.'media/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		//using for searching data...
		$data['title'] = $this->input->post('title');
		//$data['description'] = $this->input->post('description');
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$return = $this->media_model->lists($config['per_page'],$this->uri->segment(3), $data);

		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);

		$this->load->view('list_media', $data);
	}

	function deletes()
	{
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) { //name = selected and count the selected 

			foreach($_POST['selected'] as $selCheck) { //array value store in $selcheck

				if($this->media_model->deletes($selCheck)) { //
					$this->session->set_flashdata('L_strErrorMessage','Super Deals Deleted Successfully!!!!');
				}
				else
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');

				}

			}
		}
		redirect($this->config->item('base_url').'media/lists');
	}
		

 }
?>