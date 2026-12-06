<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

	class Home extends CI_Controller 
	{
	function __construct() {
		parent::__construct();		
		$this->load->model('home_model'); 
	
		include("phpmailer/PHPMailer.php");
		include("phpmailer/SMTP.php");
		include("phpmailer/POP3.php");
		
		//include("phpmailer/class.phpmailer.php");
		$this->load->helper('url','form');
        $this->load->library("pagination");
		$this->load->model('account_model');
		$this->load->model('cart_model');
		$this->load->model('home_Model');
	}

	function index()
	{
		$data['err_msg'] = '';	
		 $data["banner"] = $this->home_Model->banner();
		 $data["category_home_data"] = $this->home_Model->category_home_data();
		$data["product"] = $this->home_Model->home_product();
		$data["brand"] = $this->home_Model->all_brands();
		$data["system"] = $this->home_Model->get_system();
		$data["super_deal"] = $this->home_Model->super_deal();
		// $data['is_home'] = true;
		// $data['cat_id']="";
		
		$this->load->view('index',$data);
	}

	function shop()
	{
		$data['err_msg'] = '';
		$data['is_home'] = false;

		if($_GET && $_GET['search']){
		$data['search'] = $_GET['search'];
		}else{
			$data['search'] = "";	
		}


		if($_GET && $_GET['price']){
		$data['price'] = $_GET['price'];
		}else{
			$data['price'] = "";	
		}

		if($_GET && $_GET['price_range']){
			$data['price_range'] = $_GET['price_range'];
			}else{
				$data['price_range'] = "";	
			}

		if($_GET && $_GET['sort_by']){
		$data['sort_by'] = $_GET['sort_by'];
		}else{
			$data['sort_by'] = "";	
		}
		
		if($_GET && $_GET['skin_type_val']){
		$data['skin_type_val'] = $_GET['skin_type_val'];
		}else{
			$data['skin_type_val'] = "";	
		}
		
		if($_GET && $_GET['skin_concern_val']){
		$data['skin_concern_val'] = $_GET['skin_concern_val'];
		}else{
			$data['skin_concern_val'] = "";	
		}

		if($_GET && $_GET['category_name']){
		$data['category_name'] = $_GET['category_name'];
		}else{
			$data['category_name'] = "";	
		}

		if($_GET && $_GET['brand_name']){
		$data['brand_name'] = $_GET['brand_name'];
		}else{
			$data['brand_name'] = "";	
		}

		if($_GET && $_GET['best_sellings']){
		$data['best_sellings'] = $_GET['best_sellings'];
		}else{
			$data['best_sellings'] = "";	
		}
		
		$data["product"] = $this->home_Model->all_product_listing($data['skin_type_val'], $data['skin_concern_val'], $data['price'], $data['search'], $data['sort_by'], $data['price_range'], $data['category_name'], $data['brand_name'], $data['best_sellings']);
		$this->load->view('product-listing',$data);
		
	}

	function best_selling()
	{
		$data['err_msg'] = '';
		$data['is_home'] = false;
		$data["product"] = $this->home_Model->best_selling_product();
		$data['best_sellings'] = 1;
		$this->load->view('product-listing',$data);
		
	}

	function order_tracking()
	{
		$data['id'] = $this->input->post('order_status');
		echo $id;
		$data['err_msg'] = '';
		$data['is_home'] = false;
		 $data["order_status"] = $this->home_Model->get_order_status($data['id']);
		$this->load->view('order-tracking',$data);
		
	}

	function cart()
	{
		$data['err_msg'] = '';
		$data['is_home'] = false;
		$this->load->view('shopping-cart',$data);
		
	}

	function brand($pageurl)
	{
		$data['err_msg'] = '';
		$data['is_home'] = false;
		$data["brand_id"] = $this->home_Model->get_brand_id($pageurl);
		$data['brand_name'] = $data["brand_id"]->id;
		$data["product"] = $this->home_Model->get_product_by_brand($data["brand_id"]->id);
		$this->load->view('product-listing',$data);
		
	}

	function category($pageurl)
	{
		$data['err_msg'] = '';
		$data['is_home'] = false;
		$data["category_id"] = $this->home_Model->get_category_id($pageurl);
		$data["category_name"] = $data["category_id"]->id;
		$data["product"] = $this->home_Model->get_product_by_category($data["category_id"]->id);
		$this->load->view('product-listing',$data);
		
	}

	function product($pageurl)
	{
		
		$data['err_msg'] = '';
		$data['is_home'] = false;
		$data["products"] = $this->home_Model->product($pageurl);
		$data["user"] = $this->home_Model->user_detail();
		$this->load->view('product-details',$data);
		
	}

	function wishlist()
	{
		$data['err_msg'] = '';
		$data['is_home'] = false;
		$data["wishlist"] = $this->home_Model->get_wishlist();
		$this->load->view('wishlist',$data);
		
	}
	function addtowishlist()
	{
 		$id = $this->input->post('id');
		$rvalue =  $this->home_model->addtowishlistajax($id);
		echo $rvalue;
	}


function myaccount()
    { 
        $data['err_msg'] = '';
        $data["user"] = $this->home_Model->user_detail();
        $data["order"] = $this->home_Model->my_booking($this->session->userdata('userid'));
        $data["address"] = $this->home_Model->getadd($this->session->userdata('userid'));
        
        $this->load->view('my-account',$data);
     }

	function update_User_profile()

    {
        
        if($this->input->post("action")=="update_profile")
            {
                foreach($_POST as $key => $value)  
                {   
                    $data[$key]=$this->input->post($key);
                }
                $content['fname']  = $data['fname']; 
                $content['dob'] = $data['dob'];
                $content['mobile']  = $data['mobile'];  
                $datass = $this->home_Model->update_profile($content);
               $this->session->set_flashdata('contact_succsess','Profile updated successfully');
                redirect($this->config->item('base_url').'my-account');
                
            }
            $this->load->view('my-account',$data);
    }

	function checkout()
	{
		$data['err_msg'] = '';	
		
		$data['is_home'] = false;
		$this->session->set_userdata('redirect_url','checkout');
		$data['address'] = $this->home_Model->getadd($this->session->userdata('userid'));
		$this->load->view('checkout',$data);
	}

	function get_address()
	{
		$size_id = $_POST['aid'];
		
		$data = $this->home_Model->get_user_address($size_id);
		$returnValue['fname'] = $data->first_name;
		$returnValue['lname'] = $data->last_name;
		$returnValue['country'] = $data->country;
		$returnValue['address1'] = $data->address1;
		$returnValue['address2'] = $data->address2;
		$returnValue['city'] = $data->city;
		$returnValue['state'] = $data->state;
		$returnValue['post_code'] = $data->post_code;
		$returnValue['email_address'] = $data->email_address;
		$returnValue['phone_number'] = $data->phone_number;

		echo json_encode($returnValue);

		
	}

	function delete_address($id)
	{
		$data['err_msg'] = '';	
		$datass = $this->home_Model->delete_address($id);
		$this->session->set_flashdata('contact_succsess','Address Deleted Successfully!');
		redirect($this->config->item('base_url').'my-account');
	}

	function remove_wishlisitem($id)
	{
		$data['err_msg'] = '';	
		$datass = $this->home_Model->remove_wishlist($id);
		echo '1';
	}

	function rozarpay($id)	{	
		$data['err_msg'] = "";
		if($this->session->userdata('userid')==""){
			redirect($this->config->item('base_url'));
		}
		$data['plan']=$this->home_model->get_plan($id);	
		$this->session->set_userdata('plan_id',$id);	
		$data['amount'] = $data['plan']->price * 100;	
		$data['uname']   = $this->session->userdata('name');	
		$data['email']  = $this->session->userdata("email");	
		$this->load->view('rozarpay.php',$data);
	}

	function rozarpayupdate($id)
	   {	
	   		$data['transactionid'] =$id;
			$data['plan']=$this->home_model->get_plan($this->session->userdata('plan_id'));
			$this->home_model->add_plan($data['plan'],$data['transactionid']);
			$this->home_model->updateuser($this->session->userdata('userid'));
			$this->session->set_flashdata('contact_succsess', 'Plan Purchase Successfully');
			
			redirect($this->config->item('base_url').'enquiry');
			$this->load->view('plan',$data);

		}
	
	function login()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		
		$this->load->view('login',$data);
	}

	function register()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		
		$this->load->view('register',$data);
	}

	

	function profile()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		
		$this->load->view('profile',$data);
	}
	


	function contact()
	{
		$data['err_msg'] = '';	
		//$data['is_home'] = false;
		
		$this->load->view('contact_us',$data);
	}
	
	function contact_us_email()	{			
		$name = $this->input->post('name');	
		$email = $this->input->post('email');	
		$message = $this->input->post('message');	
					
		//$this->home_model->addconatct_us($email,$contact_name,$contact_message);		
	
		$message = '<!doctype html>
	<html>
		<head>
			<meta charset="utf-8">
			<title>Contact Email</title>
	
			<style>
				.logo {
					text-align: center;
					width: 100%;
				}
				.wrapper {
					width: 100%;
					max-width:500px;
					margin:auto;               
					font-size:14px;
					line-height:24px;
					font-family:Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;
					color:#555;
				}
				.wrapper div {                
					height: auto;
					float: left;
					margin-bottom: 15px;
					width:100%;
				}
				.text-center {
					text-align: center;                
				}
				.email-wrapper {
					padding:5px;
					border:1px solid #ccc;
					width:100%;
					
				}
				.big {
					text-align: center;
					font-size: 26px;
					color: #e31e24;
					font-weight: bold;
					margin-bottom: 0 !important;
					text-transform: uppercase;
					line-height: 34px;
				}
				.welcome {                
					font-size: 17px;                
					font-weight: bold;
				}
				.footer {
					text-align: center;
					color: #999;
					font-size: 13px;
				}
			</style>
		</head>
		
		<body>
			<div class="wrapper" >
				<div class="logo">
					<img width="150" src="'.$this->config->item('base_url_views').'images/logo/logo-1.png" >
				</div>
				<div class="email-wrapper" >
	
					<table style="border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="10">                    
					  
						<tr>
							<td>
								<table width="100%" border="0" cellspacing="0" cellpadding="5">                    
								   
									<tr>
										<td style="font-size:18px;">Hello ,</td>
									</tr>
									<tr>
										<td style="line-height:20px;">
										   Please find the below Contact Us details
										</td>                        
									</tr>
								</table>
							</td>
						</tr>
						<tr>
							<td>
								<table style="border-top:3px solid #333;" bgcolor="#f7f7f7" width="100%" border="0" cellspacing="0" cellpadding="5">                    
									<tr>
										<td width="50%">
											 
										<table width="100%" border="0" cellspacing="0" cellpadding="5">   
										<tr><td width="100px">Name: </td><td>'.$name.'</td></tr> 
										<tr><td width="100px">Email Id: </td><td>'.$email.'</td></tr>
										<tr><td width="100px">Message: </td><td>'.$message.'</td></tr>
										</table>
										</td>	
										</tr>			
										</table>
										</td>	
										</tr>
										
										</table>	
					
						</div>
						
			</div>
		</body>
	</html>';	
	
		$subject  = 'Contact Us - Art Home Decor'; 	
		$headers  = 'MIME-Version: 1.0' . "\r\n";
		$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
		$headers .= 'From:arthomeluxuryhomedecor.com <arthomeluxuryhomedecor@gmail.com>' . "\r\n" .
			'Reply-To:  arthomeluxuryhomedecor@gmail.com' . "\r\n" .
			'X-Mailer: PHP/' . phpversion();
		//$headers .= 'Cc:  customarecare@classicsteelsmumbai.com' . "\r\n";
		
		mail('mehul@vishwainfoways.com', $subject, $message, $headers);	
		
		echo "1";		
		}

	function terms()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		$data['term_condition'] = $this->home_Model->get_cms(12);
		$this->load->view('terms-and-condition',$data);
	}
	
		function cms($id)
	{
		$data['err_msg'] = '';	
		$data['cms_detail'] = $this->home_model->cms_detail($id);
		$this->load->view('cms',$data);
	}

	function policy()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		$data['term_condition'] = $this->home_Model->get_cms(9);
		$this->load->view('terms-and-condition',$data);
	}

	function faq()
	{
		$data['err_msg'] = '';	
		$data['all_faq'] = $this->home_Model->get_faq();
		$data['is_home'] = false;
		$this->load->view('faq',$data);
	}

	function about_us()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		
		$this->load->view('about-us',$data);
	}
	
	
	
	
	function checkmobile()
	{
		$mobile = $_POST['mobile'];
		$email = $_POST['email'];
		
		$data = $this->home_model->checkemail($mobile, $email);
		if($data !=""){
			echo "0"; die;
		}else
		{
			echo "1"; die;
		}
	}

	function checkemailid()
	{
		$email = $_POST['email'];
		$data = $this->home_model->checkemailadd($email);
		if($data !=""){
			echo "0"; die;
		}else
		{
			echo "1"; die;
		}
	}


	function changepassword()
	{
		$data['err_msg'] = '';	
		
		$data['is_home'] = false;
		$this->load->view('lost-password',$data);
	}
	

	function editprofile()
	{
		$data['err_msg'] = '';	
		$data['is_home'] = false;
		
		$this->load->view('editprofile',$data);
	}

	function forgot_password()
	{
		$data['L_strErrorMessage'] = ''; 
		$data['is_home'] = false;
	
		$email  = $_POST['login_email']; 
		
		if($this->input->post("action")=="forgot_pass")
		{
						
			$userdata = $this->home_model->userdata_forgot($email);
			
			$message = '<!doctype html>
			<html>
			<head>
			<meta charset="utf-8">
			<title>Login Details</title>

			<style>
			.logo {
				text-align: center;
				width: 100%;
			}
			.wrapper {
				width: 100%;
				max-width:500px;
				margin:auto;               
				font-size:14px;
				line-height:24px;
				font-family:Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;
				color:#555;
			}
			.wrapper div {                
				height: auto;
				float: left;
				margin-bottom: 15px;
				width:100%;
			}
			.text-center {
				text-align: center;                
			}
			.email-wrapper {
				padding:5px;
				border:1px solid #ccc;
				width:100%;
				
			}
			.big {
				text-align: center;
				font-size: 26px;
				color: #e31e24;
				font-weight: bold;
				margin-bottom: 0 !important;
				text-transform: uppercase;
				line-height: 34px;
			}
			.welcome {                
				font-size: 17px;                
				font-weight: bold;
			}
			.footer {
				text-align: center;
				color: #999;
				font-size: 13px;
			}
			</style>
			</head>
			
			<body>
			<div class="wrapper" >
			<div class="logo">
			
			<img src="'.$this->config->item('base_url_views').'images/logo/logo-1.png" style="width: 30%;" >
			</div>
			<div class="email-wrapper" >

			<table style="border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="10">                    
			
			<tr>
			<td>
			<table width="100%" border="0" cellspacing="0" cellpadding="5">                    
			<tr>
			<td style="font-size:18px;">Hello ,</td>
			</tr>
			<tr>
			<td style="line-height:20px;">
			User Details
			</td>                        
			</tr>
			</table>
			</td>
			</tr>
			<tr>
			<td>
			<table style="border-top:3px solid #333;" bgcolor="#f7f7f7" width="100%" border="0" cellspacing="0" cellpadding="5">                    
			<tr>
			<td width="50%">
			
			<table width="100%" border="0" cellspacing="0" cellpadding="5">    
			<tr><td width="100px">Name: </td><td>'.$userdata->fname.'</td></tr>					
			<tr><td width="100px">Email Id: </td><td>'.$userdata->email.'</td></tr>	
			<tr><td width="100px"> Password : </td><td>'.$userdata->password.'</td></tr>							
			</table>
			
			</td>	
			</tr>			
			</table>
			</td>	
			</tr>
			</table>	
			</div>
			</div>
			</body>
			</html>';
			$subject = "Lost Password - Art Home Decor"; 
			$to = $userdata->email;			
			$subject1  = 'Lost Password - Art Home Decor'; 	
			$headers1  = 'MIME-Version: 1.0' . "\r\n";	
			$headers1 .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";	
			$headers1 .= 'From:arthomeluxuryhomedecor.com <arthomeluxuryhomedecor@gmail.com>' . "\r\n" .			
			'Reply-To: arthomeluxuryhomedecor@gmail.com' . "\r\n" .		
			'X-Mailer: PHP/' . phpversion();	
			mail($to, $subject, $message, $headers1);	
			mail("arthomeluxuryhomedecor@gmail.com", $subject, $message, $headers1);			
			$this->session->set_flashdata('contact_succsess','Your detail sent on your email Successfully');
	
			
					redirect($this->config->item('base_url').'login');
			
			
		}

		$this->load->view('forgot-password',$data);
	}

	function signup()

	{
		$data['L_strErrorMessage'] = ''; 
		foreach($_POST as $key => $value)  
		{	
			$data[$key]=$this->input->post($key);
		}

		$content['name'] = $name = $data['name'];
		// $content['type']  = $type  = $data['type'];
		$content['mobile'] = $mobile = $data['register_mobile'];
		 $content['email'] = $email = $data['register_email'];
		 $content['password'] = $password = $data['register_password'];

		if($this->input->post("action")=="registration")
		{   

					$id= $this->home_model->add_user($content);
					$userdata = $this->home_model->sos_artist_detail($id);
						// print_r($userdata); exit();
					$this->load->library('session');
					$this->session->set_userdata(array(
						'userid'  => $userdata->id,
                        'name'  => $userdata->fname,						
						 'email'  => $userdata->email,					
						'mobile'  => $userdata->mobile,
						// 'user_role'  => $userdata->gest_user,	
						'logged_in' => true

		));

			$message = '<!doctype html><html lang="en"><head>
	<title>Register Email</title>
	<style>
		@import url("https://fonts.googleapis.com/css?family=Lato");
	</style> </head><body style="text-align: center;margin: 0;background: #ececec; font-family: "Lato", sans-serif;font-weight: 100;">
	<div style="max-width:630px;margin: 0 auto;border: thin solid #f3f0f0;background: #fff; border:1px solid #ccc">
		<div style="float: left; width: 100%; border-bottom:1px solid #ccc; text-align:center">
		<a href="'.$this->config->item('base_url').'"><img src="'.$this->config->item('base_url_views').'images/logo/logo-1.png" style="margin-top:20px;max-width:200px;"></a>
		</div>
		<div style="float: left; width: 92%;padding: 10px 4%;text-align: left;">
			<p style="font-size: 16px;line-height: 30px;color: #58595B;font-family: "Lato", sans-serif;font-weight: 100;margin: 0;">Hello '.$userdata->fname.' </p> <p style="font-size: 16px;line-height: 30px;color: #58595B;font-family: "Lato", sans-serif;font-weight: 100;margin: 0;">A Very Warm Welcome to Art Home Decor ! </p>
			<p style="font-size: 16px;line-height: 30px;color: #58595B;font-family: "Lato", sans-serif;font-weight: 100;margin: 0;">We are delighted to have you Join our Community. We look forward to give you all the Support through Health, Wellness & Happiness- Products & Services. Our connection will be focused on empowering you in every possible way. With Miles of Smiles.</p>
		</div>
		<div style="float: left; width: 92%;padding: 10px 4%;text-align: left;">
						<p style="font-size: 16px;line-height: 30px;color: #58595B;font-family: "Lato", sans-serif;font-weight: 100;margin: 0;">With Miles of Smiles,<BR>
			Team Art Home Decor</p><br>
						<p style="font-size: 16px;line-height: 30px;color: #58595B;font-family: "Lato", sans-serif;font-weight: 100;     margin: 0;">Need Help?<br>
						<a href="'.$this->config->item('base_url').'contact-us" style="font-size: 16px;line-height: 30px;color: #58595B;font-family: "Lato", sans-serif;font-weight: 100;     margin: 0;">Contact Us for Help & Support</a></p>
					</div>
		<div style="clear: both">
	</div></div>
</body>
</html>';
				$subject = "Thank you for Registration with Art Home Decor";
				$to = $userdata->email;

				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From:arthomeluxuryhomedecor.com <arthomeluxuryhomedecor@gmail.com>' . "\r\n" .
					'Reply-To: arthomeluxuryhomedecor@gmail.com' . "\r\n" .
					'X-Mailer: PHP/' . phpversion();
				$headers .= 'Cc: arthomeluxuryhomedecor@gmail.com' . "\r\n";
				mail($to, $subject, $message, $headers);
				mail('arthomeluxuryhomedecor@gmail.com', $subject, $message, $headers);
				


				


				
			

		$this->session->set_flashdata('contact_succsess','Register successfully');
		redirect($this->config->item('base_url').'my-account');
		
		}
		$data['is_home'] = false;

		$this->load->view('register', $data);

	}

	function checlogin()
	{
		$data['email'] = $_POST['email'];
		$data['password'] = $_POST['password'];
		$data = $this->home_model->checkLogin($data);
		echo $data;	
	}

	function signin()
	{

        $data = array();
		$data['err_msg'] = '';
		$data['flashError'] = ''; 
		$data['is_home'] = false;
		$this->load->library('session');


			if($this->input->post("action")=="login") { 

				foreach($_POST as $key => $value) {	$data[$key]=$this->input->post($key); }
               //print_r($data);die;
				$content['email'] = $data['login_email'];
                $content['password'] = $data['login_password']; 
				$checklogin = $this->home_model->userlogin($content);  


				if($checklogin !='')
				{
					$newuserdata = array(
                        'userid'  => $checklogin->id,
                        'name'  => $checklogin->name,
						'email'  => $checklogin->email,
						// 'user_role'  => $checklogin->gest_user,
						'mobile'  => $checklogin->mobile,		
						'logged_in' => true
					);
					$check = $this->session->set_userdata($newuserdata);

					$this->session->set_flashdata('contact_succsess','Login successfully');	
							
								//redirect($this->config->item('base_url').'profile');
								
					if($this->session->userdata('redirect_url') != '') {
					redirect($this->session->userdata('redirect_url'));
			  } else {
				   redirect($this->config->item('base_url').'my-account');
			  }
							
					}					
            }

			}

			function logout()
	{
		$this->load->library('session');
		$this->session->sess_destroy();

		// $this->session->set_userdata('userlogout','1');
		//echo $this->session->userdata('userlogout');  

		redirect($this->config->item('base_url'));
	}

	function myreview()
	{
		$data['err_msg'] = '';
		if($this->input->post('action') == 'writereviw') {
				foreach($_POST as $key => $value) {  
					$form_field[$key] = $this->input->post($key);	
				}
			
				if(!$this->home_model->checkreview($form_field)) {
					if($response = $this->home_model->add_review($form_field)) {
							$this->session->set_flashdata('contact_succsess', 'Product Review Added Successfully!!!!');
						redirect($_SERVER['HTTP_REFERER']);		
						
					}
				}else
				{
						$this->session->set_flashdata('L_strErrorMessage', 'Product Review Already Added!');
						redirect($_SERVER['HTTP_REFERER']);		
						
				}
			}
		redirect($_SERVER['HTTP_REFERER']);		
		
	}

	function newslatteremail()	{			
	
	$this->load->library('session');	
	$email = $this->input->post('email_subscribe');	
	if(!$this->home_model->checknewsletters($email))	
		{						
	$this->home_model->addnewsletters($email);		

	$message = '<!doctype html><html>  
	<head>       
	<meta charset="utf-8">    
    <title>Registration Email</title>   
	<style>           
	.logo {         
	text-align: center;    
	width: 100%;         
	}          
	.wrapper {  
	width: 100%;  
	max-width:500px; 
	margin:auto;       
	font-size:14px;       
	line-height:24px;      
	font-family:Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;     
	color:#555;          
	}           

	.wrapper div { 
	height: auto;          
	float: left;          
	margin-bottom: 15px;
	width:100%;         
	}         

	.text-center {   
	text-align: center;        
	}         

	.email-wrapper {  
	padding:5px;        
	border:1px solid #ccc;	
	width:100%;				 
	}            
	.big {      
	text-align: center;     
	font-size: 26px;      
	color: #e31e24;      
	font-weight: bold;     
	margin-bottom: 0 !important;  
	text-transform: uppercase;
	line-height: 34px;          
	}         

	.welcome {    
	font-size: 17px;    
	font-weight: bold;  
	}           
	.footer {      
	text-align: center; 
	color: #999;       
	font-size: 13px;   
	}        </style>
    </head>		<body>  
	<div class="wrapper" >    
	<div class="logo">      
	<img src="'.$this->config->item('base_url_views').'images/logo/logo-1.png" style="width: 30%;" >    
	</div>     
	<div class="email-wrapper" >    
	<table style="border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="10">        
	<tr>                   
	<td>             
	<table width="100%" border="0" cellspacing="0" cellpadding="5">    
	<tr>                  
	<td style="font-size:18px;">Hello ,</td>       
	</tr>                          
	<tr>               
	<td style="line-height:20px;">    
	Please find the below Subscribe details                    
	</td>   
	</tr>        
	</table>       
	</td>         
	</tr>         
	<tr>        
	
	<td>                   

	<table style="border-top:3px solid #333;" bgcolor="#f7f7f7" width="100%" border="0" cellspacing="0" cellpadding="5">        
	<tr>               
	<td width="50%">
	<table width="100%" border="0" cellspacing="0" cellpadding="5">   			
	<tr><td width="100px">Email Id: </td><td>'.$email.'</td></tr>		
	</table>		
	</td>			
	</tr>			
	</table>			
	</td>				
	</tr>				
	</table>			
	</div>				
	<!--  <div class="footer">	
	Maker Tower E, 16/F Cuffe Parade, Mumbai - 400005     
	<br>              
	Tel: +91 022- 27572599 &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; Email: contact@lyngum.com                <br>                For further queries, you can email us at contact@lyngum.com				</div> -->			

	</div>  
	</body></html>  
	';		

	$subject  = 'Subscribe - Art Home Decor'; 	

	$headers  = 'MIME-Version: 1.0' . "\r\n";
	$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
	$headers .= 'From: arthomeluxuryhomedecor.com <arthomeluxuryhomedecor@gmail.com>' . "\r\n" .
				'Reply-To: arthomeluxuryhomedecor@gmail.com' . "\r\n" .
				'X-Mailer: PHP/' . phpversion();
	$headers .= 'Cc: arthomeluxuryhomedecor@gmail.com' . "\r\n";

	mail($email, $subject, $message, $headers);
	mail('arthomeluxuryhomedecor@gmail.com', $subject, $message, $headers);
	// mail('mehul@vishwainfoways.com', $subject, $message, $headers);	
	
	/*$AddAttachment=array();
	$addcc=array();
	$this->mailsent('info@classicsteelsmumbai.com',$subject,$message,$addcc,$AddAttachment);*/
		
	$this->session->set_flashdata('contact_succsess','Thank you for subscribe');
                redirect($this->config->item('base_url'));		
	} else {
	$this->session->set_flashdata('L_strErrorMessage','You have already subscribed');
                redirect($this->config->item('base_url'));
            }
            $this->load->view('index',$data);
	}

	// function mailsent($to,$subject,$message,$addcc,$AddAttachment)
	// {

	// 	error_reporting(E_STRICT);
		
	// 		$mail = new PHPMailer(true);
	// 		try {
	// 		//Server settings
	// 		//$mail->SMTPDebug = 2;                                       // Enable verbose debug output
	// 		//$mail->isSMTP();                                            // Set mailer to use SMTP
	// 		$mail->Host       = 'smtp.gmail.com';  // Specify main and backup SMTP servers
	// 		$mail->SMTPAuth   = true;                                   // Enable SMTP authentication
	// 		$mail->Username   = 'nikul@vishwainfoways.com';                     // SMTP username
	// 		$mail->Password   = 'vishwa@#9580';                               // SMTP password
	// 		$mail->SMTPSecure = "ssl";         // Enable TLS encryption, `PHPMailer::ENCRYPTION_SMTPS` also accepted
	// 		$mail->Port       = 465;                                    // TCP port to connect to

	// 		//Recipients
	// 		$mail->setFrom('info@classicsteelsmumbai.com', 'Classicsteels Mumbai');
	// 		$mail->addAddress($to, "");     // Add a recipient
	// 		if($addcc !='' && count($addcc)>0)
	// 		{
	// 			foreach($addcc as $key=>$value)
	// 			{	
	// 				$mail->addCC($value);	
	// 			}
	// 		}
	// 		if($AddAttachment !='' && count($AddAttachment)>0)
	// 		{
	// 			foreach($AddAttachment as $key=>$value)
	// 			{	
	// 				if($value !='')
	// 				{
	// 					$mail->addAttachment($value);
	// 				}
	// 			}
	// 		}
	// 		// Content
	// 		$mail->isHTML(true);                                  // Set email format to HTML
	// 		$mail->Subject = $subject;
	// 		$mail->Body    = $message;

	// 		$mail->send();
	// 		//echo 'Message has been sent';
	// 	} catch (Exception $e) {
	// 		echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
	// 	}
	// }
	
}

/* End of file welcome.php */

/* Location: ./system/application/controllers/welcome.php */