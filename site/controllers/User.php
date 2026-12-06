<?php
class User extends Controller {
	function Page()
	{
		parent::Controller();
		$this->load->model('user_model');	
	}

	function signin()
	{
		$this->load->library('session');	
		$this->load->model('home_model');
		$data = array();
		$data['err_msg'] = '';
		
		$data['captcha'] = $captcha=rand(1000,9999);
		$this->session->set_userdata('captcha',$captcha);
		/*//$_SESSION["captcha"]=$captcha;
		$im = imagecreatetruecolor(50, 24);
		$bg = imagecolorallocate($im, 22, 86, 165);
		$fg = imagecolorallocate($im, 255, 255, 255);
		imagefill($im, 0, 0, $bg);
		$data['image'] = imagestring($im, 5, 5, 5,  $captcha, $fg);
		header("Cache-Control: no-cache, must-revalidate");
		header('Content-type: image/png');
		imagepng($im);*/
		//imagedestroy($im);
		
		$data['allcountry'] = $this->home_model->allcountry();
		$this->load->view('signin',$data);
	}

	function register()
	{
		$this->load->model('home_model');
		$code=rand(1000,9999);
		$this->session->set_userdata('code',$code); 

		$data = array();
		$data['err_msg'] = '';
		$data['txtname'] = '';
		$data['txtemail'] = '';
		$data['allcountry'] = $this->home_model->allcountry();
		$this->load->view('register',$data);
	}

	function captchcode()
	{
		session_start();
		$captcha=rand(1000,9999);
		$this->session->set_userdata('captcha',$captcha);
		$_SESSION["captcha"]=$captcha;
		$im = imagecreatetruecolor(50, 24);
		$bg = imagecolorallocate($im, 22, 86, 165);
		$fg = imagecolorallocate($im, 255, 255, 255);
		imagefill($im, 0, 0, $bg);
		imagestring($im, 5, 5, 5,  $captcha, $fg);
		header("Cache-Control: no-cache, must-revalidate");
		header('Content-type: image/png');
		imagepng($im);
		imagedestroy($im);
	}

	function saveuser()
	{
		$this->load->model('home_model');
		$this->load->model('user_model');
	        /* if ($this->input->post('captcha') != $this->session->userdata('code')) {
			 
			$data['err_msg'] = 'Captcha Code doesnt match please enter again.';
			$data['txtname'] = $this->input->post('txtname');
			$data['txtemail'] = $this->input->post('txtemail');
			$this->load->view('register',$data);

		} else {*/
		if ($this->input->post('txtemail') != '') {	
		
		
		// Your code here to handle a successful verification
		foreach($_POST as $key => $value)  {	
			$data[$key]=$this->input->post($key);
		}

		$content['txtname']			= $data['txtname'];
		$content['txtemail']		= $data['txtemail'];
		$content['txtpassword']		= $data['password']; 
		//$content['mobile']			= $data['mobile'];
		//$content['country']			= $data['country'];
		//$content['captcha']			= $data['captcha'];
		
		
		
		$alreadyexists = $this->user_model->checkvalidemail($content);
//print_r($alreadyexists);die;
		if($alreadyexists != ''){
			$this->session->set_flashdata('err_msg', 'Email Id already Exists');
			$data['err_msg']    = 'Email Id already Exists';
			$data['txtname']    =  $this->input->post('txtname');
			$data['txtemail']   = $this->input->post('txtemail');
			//$data['allcountry'] = $this->home_model->allcountry();
			$this->load->view('signin',$data);
		} else {
			
			if($custid = $this->user_model->adduser($content)) {
					$custdata = array(
								//'userid'  => $custid,
								//'emailid'  =>  $this->input->post('txtemail'),
								//'firstname'  =>  $this->input->post('txtname'),
								//'captcha'=>=>  $this->input->post('captcha'),
								'userid'  =>   $custid,
							    'emailid'  =>  $this->input->post('txtemail'),
							    'username'  => $this->input->post('txtname'),
								'logged_in' => TRUE
								);
					
				$this->session->set_userdata($custdata);
				
				$footercontent = $this->footer->systemcontent();
				$message = $footercontent->registeremail; 
				
				$message = str_replace('{Name}',$this->input->post('txtname'),$message);
				$message = str_replace('{Email}',$this->input->post('txtemail'),$message);
				$message = str_replace('{passsword}',$this->input->post('password'),$message);
			
				$to = $this->input->post('txtemail');
				/*$subject  = 'Thank you for Registering with buyngiftfromindia.com';
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: buyngiftfromindia.com' . "\r\n" .
							'Reply-To: info@buyngiftfromindia.com' . "\r\n" .
							'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: info@buyngiftfromindia.com' . "\r\n";
				$headers .= 'Bcc: ihsupplements@gmail.com' . "\r\n";*/
				
				$subject  = 'Thank you for Registering with scentclub.in';  
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: scentclub.in <info@scentclub.in>' . "\r\n" .
							'Reply-To: info@scentclub.in' . "\r\n" .
							'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: info@scentclub.in' . "\r\n";
				mail($to, $subject, $message, $headers);
				mail('patelnikul321@gmail.com', $subject, $message, $headers);
 				if($this->cart->total_items() > 0) {
					redirect($this->config->item('base_url').'cart/viewcart','refresh');		
				} else { 
					redirect($this->config->item('base_url').'account/orders','refresh');
				}
			}
		 }
	  }else{
			  
		//redirect('home/signin','refresh');
		
		redirect($this->config->item('base_url').'home','refresh');
		  }
	}

	function checkforgotpasswordemail(){
		$this->load->view('forgot_password');
 	}
function forgotpassword(){
		$this->load->model('user_model');
		$userdata = $this->user_model->userbyemail($this->input->post('email'));
		if($userdata!=''){		
		$message = '<table><tr>
				<td>Name:</td><td>'.$userdata->fname.'</td></tr>
				<tr><td>Email:</td><td>'.$userdata->email.'</td></tr>
				<tr><td>Password:</td><td>'.$userdata->pass.'</td>
			    </tr></table>
				<br/>
				<p>Click Here to <a href="'.$this->config->item("base_url").'#login">Sign In</a></p>
				';
		$to = $this->input->post('email');
		 $subject  = 'scentclub.in : Forgot password';  
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: scentclub.in <info@scentclub.in>' . "\r\n" .
							'Reply-To: info@scentclub.in' . "\r\n" .
							'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: info@scentclub.in' . "\r\n";
				$headers .= 'Bcc: patelnikul321@gmail.com' . "\r\n";
		mail($userdata->email, $subject, $message, $headers);	
		echo "Your password has been sent In Email";
		
		} else {
			 echo "The email ID does not exist";
			//redirect('user/checkforgotpasswordemail','refresh');
		}
		
	}
	/*function forgotpassword(){
		$this->load->model('user_model');
		$userdata = $this->user_model->userbyemail($this->input->post('txtemail'));
		if($userdata!=''){		
		$message = '<table><tr>
				<td>Name:</td><td>'.$userdata->fname.'</td></tr>
				<tr><td>Email:</td><td>'.$userdata->email.'</td></tr>
				<tr><td>Password:</td><td>'.$userdata->pass.'</td>
			    </tr></table>
				<br/>
				<p>Click Here to <a href="'.$this->config->item("base_url").'#login">Sign In</a></p>
				';
		$to = $this->input->post('txtemail');
		 $subject  = 'scentclub.in : Forgot password';  
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: scentclub.in <info@scentclub.in>' . "\r\n" .
							'Reply-To: info@scentclub.in' . "\r\n" .
							'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: info@scentclub.in' . "\r\n";
				$headers .= 'Bcc: patelnikul321@gmail.com' . "\r\n";
		mail($userdata->email, $subject, $message, $headers);	
		$this->session->set_flashdata('forgot', 'Your password has been sent to your registered email Id');
		if($this->cart->total_items() > 0) {
				//redirect('checkout/step/1','refresh');	
			redirect($this->config->item('base_url').'checkout/step/1', 'location');				
		} else { 
				
				//redirect('user/checkforgotpasswordemail','refresh');
				redirect($this->config->item('base_url').'user/checkforgotpasswordemail', 'location');
		}
		} else {
			$this->session->set_flashdata('err_msg', 'The email ID provided does not belong to our database.');
			redirect('user/checkforgotpasswordemail','refresh');
		}
		
	}*/
	
	function contactus(){
		 	
		$message = '<table><tr>
					<td>Name:</td><td>'.$this->input->post('rname').'</td></tr>
					<tr><td>Email:</td><td>'.$this->input->post('remail').'</td></tr>
					<tr><td>Country:</td><td>'.$this->input->post('country').'</td>
					<tr><td>Message:</td><td>'.$this->input->post('message').'</td>
 					</tr></table>
  				';
				$subject  = 'buyngiftfromindia.com : Contact Us';  
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: buyngiftfromindia.com <info@buyngiftfromindia.com>' . "\r\n" .
							'Reply-To: info@buyngiftfromindia.com' . "\r\n" .
							'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: info@buyngiftfromindia.com' . "\r\n";
				$headers .= 'Bcc: patelnikul321@gmail.com' . "\r\n";	
				//echo($message);die;
		mail('info@buyngiftfromindia.com', $subject, $message, $headers);	
		$this->session->set_flashdata('contact-us', 'Thanks for contacting us we will get back to you in 24 hours.');
 		redirect('contact-us','refresh');		

	}

	function thanks(){
		$data = array();
		$data['err_msg'] = '';
		$data['txtname'] = '';
		$data['txtemail'] = '';
		$this->load->view('registerthanks',$data);
	}

	function saveuser_checkout()
	{
		//echo "hi";die;
		
		$this->load->model('user_model');
			
		foreach($_POST as $key => $value)  {	
				$data[$key]=$this->input->post($key);
		}

		$content['txtname']			= $data['txtname'];
		$content['txtemail']			= $data['txtemail'];
		$content['txtpassword']			= $data['txtpassword']; 
		//$content['mobile']			= $data['mobile']; 
		//$content['country']			= $data['country']; 
		$alreadyexists = $this->user_model->checkvalidemail($content);
			//print_r($alreadyexists);die;
		if($alreadyexists != ''){
			$this->session->set_flashdata('err_msg', 'Email Id already Exists');
			$data['err_msg']    = 'Email Id already Exists';
			$data['txtname']    =  $this->input->post('txtname');
			$data['txtemail']   = $this->input->post('txtemail');
			//$data['allcountry'] = $this->home_model->allcountry();
			//$this->load->view('signin',$data);
			redirect($this->config->item('base_url').'checkout/step/1','refresh');
		} else {
			if($custid = $this->user_model->adduser($content)) {
				
				$footercontent = $this->footer->systemcontent();
				$message = $footercontent->registeremail; 
				
				$message = str_replace('{Name}',$this->input->post('txtname'),$message);
				$message = str_replace('{Email}',$this->input->post('txtemail'),$message);
				$message = str_replace('{passsword}',$this->input->post('txtpassword'),$message);
				//$message = str_replace('{mobile}',$this->input->post('mobile'),$message);
				/*$message = str_replace('{country}',$this->input->post('country'),$message);*/

				$to = $this->input->post('txtemail');
		
				 $subject  = 'Thank you for Registering with scentclub.in';  
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: scentclub.in <info@scentclub.in>' . "\r\n" .
							'Reply-To: info@scentclub.in' . "\r\n" .
							'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: info@scentclub.in' . "\r\n";
				$headers .= 'Bcc: amvisolution@gmail.com' . "\r\n";
				mail($to, $subject, $message, $headers);	
				
				$custdata = array(
						/*'cust'  => $custid,
						'email'  =>  $this->input->post('txtemail'),
						'fname'  =>  $this->input->post('txtname'),*/
						'userid'  => $custid,
						'username'  => $this->input->post('txtname'),
						'emailid'  => $this->input->post('txtemail'),
						'logged_in' => TRUE
						);
					
			$this->session->set_userdata($custdata);
			if($this->cart->total_items() > 0) {
				redirect($this->config->item('base_url').'cart/viewcart','refresh');		
			} else { 
				redirect($this->config->item('base_url').'account/orders','refresh');
			}
		}
		}
		
	}

	function login()
	{
		$this->load->model('checkoutmodel');
			
		foreach($_POST as $key => $value)  {	
				$data[$key]=$this->input->post($key);
		}
			
			//print_r($data);
		$content['txtemail']			= $data['txtemail'];
		$content['password']			= $data['password']; 
	
		if($custid = $this->checkoutmodel->addBillDetails($content,$this->session->userdata('cust'))) {
			
			foreach($custid as $custkey => $custval)
			{

				$custdata = array(
							'cust'  => $custval['id'],
							'email'  => $custval['email'],
							'fname'  => $custval['fname'],
							'logged_in' => TRUE
							);
				
				$this->session->set_userdata($custdata);
			}	
				redirect($this->input->post('url'));
			
			} else {
			$this->session->set_flashdata('err_msg', 'You have entered incorrect Email or Password !');
				$this->load->view('signin',$data);
			
			}
	}

	function account($tab_id ='0'){
			$this->load->model('user_model');
			if($this->session->userdata('cust') == ''){
				redirect('user/signin','refresh');
			}

			$data['tabid']= 'account';
			$data['userdetails'] = $this->user_model->userdetails($this->session->userdata('cust'));
			$data['mylastaddress'] = $this->user_model->mylastaddress($this->session->userdata('cust'));
 			$this->load->view('account.php',$data);
	}

	function changepassword($tab_id ='0'){
			$this->load->model('user_model');
			if($this->session->userdata('cust') == ''){
				redirect('user/signin','refresh');
			}

			$data['tabid']= 'changepassword';
			$data['userdetails'] = $this->user_model->userdetails($this->session->userdata('cust'));
		 
 			$this->load->view('account.php',$data);
	}

	function myorders($tab_id ='0'){
			$this->load->model('user_model');
			if($this->session->userdata('cust') == ''){
				redirect('user/signin','refresh');
			}

			$data['tabid']= 'myorders';
			$data['orderdetails'] = $this->user_model->orderdetails($this->session->userdata('cust'));
			$this->load->view('account.php',$data);
	}

	function myreviews($tab_id ='0'){
			$this->load->model('user_model');
			$this->load->model('cart_model');

			if($this->session->userdata('cust') == ''){
				redirect('user/signin','refresh');
			}

			$data['tabid']= 'myreviews';
			$data['myreviews'] = $this->user_model->myreviews($this->session->userdata('cust'));
 			$this->load->view('account.php',$data);
	}

	function mywishlist($tab_id ='0'){
			$this->load->model('user_model');
			$this->load->model('cart_model');
			if($this->session->userdata('cust') == ''){
				redirect('user/signin','refresh');
			}

			$data['tabid']= 'mywishlist';
			$data['mywishlist'] = $this->user_model->mywishlist($this->session->userdata('cust'));
 			$this->load->view('account.php',$data);
	}
	function feedback($tab_id ='0'){
			$this->load->model('user_model');
			$this->load->model('cart_model');
			$this->load->model('home_model');
			if($this->session->userdata('cust') == ''){
				redirect('user/signin','refresh');
			}

			$data['tabid']= 'feedback';
			$data['allproduct'] = $this->user_model->allproduct($this->session->userdata('cust'));
			//$data['allfeedback'] = $this->user_model->myfeedback($this->session->userdata('cust'));
			//$data['allcountry'] = $this->user_model->allcountry();
 			$this->load->view('account.php',$data);
	}

	function orderdetails($id){
		$this->load->model('ordery');
		$data['orderdetails'] = $this->ordery->getorderdetails($id);
		$data['tabid']= 'orderdetails';
		
		$this->load->view('account.php',$data);
			
		/*$shippingdetails = $this->ordery->shippingdetails($id);
		$systemfile = $this->ordery->get_prod_attr('1');
		$message = $systemfile[0]->invoicemail;*/

		//$data['shipcount'] = $this->ordery->shippingdetails($id);

		/*
		$shipping = '<table border="0" cellspacing="2" style="font-weight:bold;">
			<tr>
				<td>'.$shipcount->firstname.' '.$shipcount->lastname.'</td>
			</tr>
			<tr>
				<td>'.$shipcount->address.'</td>
			</tr>
			<tr>
				<td>Pin:'.$shipcount->pincode.','.$shipcount->city.','.$shipcount->state.'</td>
			</tr>
			<tr>
				<td>'.$shipcount->country.'</td>
			</tr>
			<tr>
				<td>Mobile :'.$shipcount->mobile.'</td>
			</tr>';
			
		if($shipcount->telephone != '' || $shipcount->telephone != '0') { 
			$shipping .= '<tr>
			<td>Phone :'.$shipcount->telephone.'</td>
		</tr>';
		}  
	
		$shipping .= '</table>';*/

		/*$ordr = '<table><tr><td> Name </td> <td> Quantity </td> <td> Price </td> </tr>';*/
		
		/*if($orderdetails != '' && count($orderdetails) > 0){
			foreach($orderdetails as $orderde) {
			
			$ordr .= '<tr><td> '.$orderde['order_item_name'].' </td> <td> '.$orderde['product_quantity'].' </td> <td> '.$orderde['product_item_price'].'</td></tr>';

			}
		}

			$ordr .= '</table>';
		
			$message = str_replace('{INVOICEDATE}','',$message);
			$message = str_replace('{FIRSTNAME}',$this->session->userdata('fname'),$message);
			$message = str_replace('{INVOICEORDER}',$id,$message);
			$message = str_replace('{PAYMENTMETHOD}',' - ',$message);
			$message = str_replace('{ORDERDETIALS}',$ordr,$message);
			$message = str_replace('{SHIPPINGDETIALS}', $shipping , $message);
			$message = str_replace('{BILLINGDETIALS}' , $shipping  , $message);
		
		$data['invoiceformat'] = $message; 
	  */
		 
		// $this->load->view('orderdetails',$data);
	}
	

	function logout()
	{
		//$this->session->sess_destroy();
	    $this->session->sess_destroy();
		session_destroy();
		redirect($this->config->item('base_url'));
	}
	
	function update(){
		$this->load->model('user_model');
			
		foreach($_POST as $key => $value)  {	
				$data[$key]=$this->input->post($key);
		}
 		$content['password']			= $data['npassword']; 
 		$update = $this->user_model->updateuser($content);
		
		$message = 'Dear user, <br/><br/>
		You have changed the password at buyngiftfromindia.com. <br/><br/>

		New Password: '.$data['npassword'].' ';

		$subject  = 'buyngiftfromindia.com : Change Password';  
		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headers .= 'From: buyngiftfromindia.com <info@buyngiftfromindia.com>' . "\r\n" .
					'Reply-To: info@buyngiftfromindia.com' . "\r\n" .
					'X-Mailer: PHP/' . phpversion();
		$headers .= 'Cc: info@buyngiftfromindia.com' . "\r\n";
 		mail($this->session->userdata('email'), $subject, $message, $headers);	

		$this->session->set_flashdata('item', 'Your password has been updated.');
		redirect($this->config->item('base_url_ssl').'/user/changepassword');
	}

	function addtestimonails(){
		$this->load->model('user_model');
		$content['message']			= $this->input->post('message');
		$content['userid']			= $this->session->userdata('cust');
		$content['addeddate']		= date('Y-m-d H:i:s');
		
		if($custid = $this->user_model->addtestimonails($content)) {
			redirect($this->config->item('base_url_ssl').'/user/account');
		}
	}
	
	function removewishlist($id){
		$this->load->model('user_model');
		$update = $this->user_model->removewishlist($id);
		$this->session->set_flashdata('message_name', 'Wishlist Remove Succcessfully');
		redirect($this->config->item('base_url_ssl').'/user/mywishlist');
	}
	function feedback123(){
					$this->load->library('session');
					//$data['name']=$_POST['name'];
					//$data['country']=$_POST['country'];
					$data['ratting']=$_POST['score'];
					$data['comment']=$_POST['comment'];
					$data['orderid']=$_POST['orderid'];
					$data['pid']=$_POST['pid'];
					$data['added_date'] = date("d-M-Y");
					//print_r($data);die;
					$this->load->model('user_model');
						if($response = $this->user_model->add_feedback($data))
						{
							$this->session->set_flashdata('message_name', 'Thanks for your feedback and Rating! ');
							redirect($this->config->item('base_url_ssl')."/user/feedback");
						}
						else 
						{
							$data['L_strErrorMessage'] = 'Some Errors prevented from adding data,please try later.';
						}
					
	}

	function listfeedback(){
		$this->load->library('session');
		$this->load->model('user_model');
		$data['allfeedback']=$this->user_model->listfeedback();
		$this->load->view('feedback',$data);
	}

}
