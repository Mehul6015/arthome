<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	private $_data = array();
	function __construct() {
		parent::__construct();		
		$this->load->model('home_model'); 
		
	}
	
	function index()
	{
		if($this->session->userdata('userid') !=''){
			redirect($this->config->item('base_url')."home");
		}	
		$data['err_msg'] = '';	
		$this->load->view('index',$data);
	}
	function logout()
	{

		$this->load->library('session');
		$this->session->sess_destroy();
		redirect($this->config->item('base_url'));

	}
	function forgot_password()
	{
		$data['L_strErrorMessage'] = '';
		$data['L_strsuccessMessage']='';					
		if($this->input->post("action")=="forgot_password") 
		{
					
			if($response = $this->home_model->check_email($this->input->post("txtUserName"),$editid="")) 
			{
				$message='<!doctype html>
		<html>
			<head>
        <meta charset="utf-8">
        <title>Registration Email</title>

        <style>            
            .wrapper {
                width: 100%;
                max-width:600px;
                margin:auto;               
                font-size:13px;
                line-height:24px;
                font-family: Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;
                color:#000;
                text-transform: uppercase;
                text-align: center;
            }
            .wrapper > div {                
                height: auto;
                float: left;
                margin-bottom: 15px;
                width: 100%;
            }
            img {max-width: 100%;}
            .email-wrapper {                
                background-color: #67cba2;                
                font-weight: bold;
            }
            .email-wrapper div {                
                height: auto;
                margin: 0 auto;
                margin-bottom: 15px;
                width: 90%;                
            }
            .big {                
                font-size: 22px;
                color: #333;
                font-weight: bold;
                line-height: 34px;
            }            
            .footer, .footer a, .footer a:hover, .footer a:focus, .footer a:active {                
                color: #999;
                font-size: 12px;
                font-weight: bold;
                text-decoration: none;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <div style="height:20px; width:100%; background-color:#3b6b9e;">
                
            </div>
            
            <div class="email-wrapper" style="background-color:#fff;">
                <div style="width:100%;">
                    <img src="'.$this->config->item('base_url_views').'image/logo.png" >
                </div>
                <div>
					<div>
                        Dear : '.$response->company_name.'
                    </div>
					<div>
                       Login Detail
                    </div>
                    <div>
                        Email : '.$this->input->post("txtUserName").'
                    </div>
					<div>
                        Password : '.$response->password.'
                    </div>


                   

                    <div>
                        
                    </div>
                </div>
            </div>
            <div class="big">
                Happy Shopping at ETM!
            </div>
                     
        </div>
    </body>
</html>';
			
				$to = $this->input->post('txtUserName'); 				
				$subject  = 'ETM - Forgot Password'; 
				$this->mailsend($to,$subject,$message);
				$data['L_strsuccessMessage'] = "Password has been sent to your Email Id.";
			} 
			else 
			{
				$data['L_strErrorMessage'] = "Email does not exist in our records.";	
			}
		} 
		$this->load->view('forgot_password',$data);
	}
	
	function login(){
		$data['L_strErrorMessage']='';
 		$this->load->library('session');
		$this->load->library('validation');
		$this->load->helper('cookie');
		if($this->input->post("action")=="login") 
		{
			
			
			$form_field	=	array(
							'txtUserName'=> '',
							'txtPassword'=>''
							);
			$rules['txtUserName'] =	"trim|required";
			$rules['txtPassword'] =	"trim|required";
			$this->validation->set_rules($rules);
			$fields['txtUserName'] = "Email";
			$fields['txtPassword'] = "Password";
				$this->validation->set_fields($fields);
			
					if($this->input->post("txtUserName")) 
					{
						$data = array(
								   'username'  => $this->input->post("txtUserName"),
								   'password'  => $this->input->post("txtPassword")
							   );
							   
					
						if($this->input->post("remember")=="on"){
									
								
						$cookie_name = "email_id";
						$cookie_value = $this->input->post("txtUserName");
						setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
							
						$cookie_pass = "user_password";
						$cookie_value_pass = $this->input->post("txtPassword");
						setcookie($cookie_pass, $cookie_value_pass, time() + (86400 * 30), "/");							
				

					//echo "Yes"; die;
					/*$this->load->helper('cookie');
					$cookie = array(
									'name'   => 'email_id',
									'value'  => $data['username'],
									'expire' => '22222222222',
									'secure' => TRUE
								   );
					
					$user_password = array(
									'name'   => 'user_password',
									'value'  => $data['password'],
									'expire' => '22222222222',
									'secure' => TRUE
								   ); 
						set_cookie($cookie);
						set_cookie($user_password);	*/		
						

						
					}
					
					if($this->input->post("remember")=="")
					{		
						
				
						$cookie_name = "email_id";
						$cookie_value = '';
						setcookie($cookie_name, $cookie_value, time() + (86400 * 30), "/");
							
						$cookie_pass = "user_password";
						$cookie_value_pass = '';
						setcookie($cookie_pass, $cookie_value_pass, time() + (86400 * 30), "/");
						
						
						unset($_COOKIE['email_id']);
						unset($_COOKIE['user_password']);
						
						/*$cookie = array(
									'name'   => 'email_id',
									'value'  => '',
									'expire' => '22222222222',
									'secure' => TRUE
								   );
						$user_password = array(
									'name'   => 'user_password',
									'value'  => '',
									'expire' => '22222222222',
									'secure' => TRUE
								   );									
						delete_cookie('user_email');
						delete_cookie('user_password');*/
						
					}
					
						if($response = $this->home_model->check_login($data)) 
						{				
					
							
							
							if($response->is_active==1)
							{	
						
							$newdata = array(
									'userid'  => $response->id,
									'username'  => $response->company_name,
									'emailid'  => $response->email_id,
									'flag'=> $response->flage,
									'logged_in' => true
							   );
							$this->session->set_userdata($newdata);
							if($response->flage==1)
							{
								
							
								redirect($this->config->item('base_url').'account');
							}else
							{
								redirect($this->config->item('base_url').'home');	
							}
							
							}else
							{
								$data['L_strErrorMessage'] = "Your account is not activated.";
								$this->load->view('login',$data);
							}
						} 
						else 
						{
							
							$data['L_strErrorMessage'] = "Invalid User Name  or Password.";
							$this->load->view('login',$data);
						}
				} 
				else
				{
					$this->load->view('login',$data);
				}
		 } 
		 else 
	     {
			$this->load->view('login',$data);	
		 }
	}
	function vendor_register()
	{
			$data['err_msg'] = '';	
			if($this->input->post("action")=="registration")
			{
				
				foreach($_POST as $key => $value)  
				{	
					$data[$key]=$this->input->post($key);
				}
				
				$content['company_name']  = $data['company_name']; 
				$content['registered_address'] = $data['registered_address'];
				$content['address']  = $data['address'];
				
				$content['pincode']  = $data['pincode'];
				
				
				$content['tel_no']  = $data['tel_no'];
				$content['tel_no_a']  = $data['tel_no_a'];
				$content['Fax_No']  = $data['Fax_No'];
				
				$content['email_id']  = $data['email_id']; 
				$content['password'] = $data['password'];
				$content['Website']  = $data['Website'];
				/*
				$content['Vat_Tin_No']  = $data['Vat_Tin_No'];
				$content['CST_No']  = $data['CST_No'];*/
				
				
				$content['Service_Tax_no']  = $data['Service_Tax_no']; 
				$content['Excise_Reg_No'] = $data['Excise_Reg_No'];
				$content['Gumasta_Lisence_No']  = $data['Gumasta_Lisence_No'];
				$content['Contact_Person1']  = $data['Contact_Person1'];
				$content['Contact_Person2']  = $data['Contact_Person2'];
				
				
				$content['Distributor_Wholeseller']  = $data['Distributor_Wholeseller']; 
				$content['Business_Area'] = $data['Business_Area'];
				$content['Bank_Name']  = $data['Bank_Name'];
				$content['Account_Holder_Name']  = $data['Account_Holder_Name'];
				$content['Account_No']  = $data['Account_No'];
				
				
				$content['IFSC_Code']  = $data['IFSC_Code']; 
				$content['No_of_years_in_Business'] = $data['No_of_years_in_Business'];
				$content['List_of_Customers']  = $data['List_of_Customers'];
				$content['pancardnumber']  = $data['pancardnumber'];
				
				$content['flage']  = $data['flage'];
				
				
				$id = $this->home_model->adduser($content);
				$userdata = $this->home_model->userdata($id);
				$this->load->library('session');
				$newuserdata = array(				
						'userid'  => $userdata->id,
                        'username'  => $userdata->company_name,
						'emailid'  => $userdata->email_id,
						'flag'=> $userdata->flage,
						'logged_in' => true
						);
				//$check = $this->session->set_userdata($newuserdata);
				
				$message='<!doctype html>
		<html>
			<head>
        <meta charset="utf-8">
        <title>Registration Email</title>

        <style>            
            .wrapper {
                width: 100%;
                max-width:600px;
                margin:auto;               
                font-size:13px;
                line-height:24px;
                font-family: Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;
                color:#000;
                text-transform: uppercase;
                text-align: center;
            }
            .wrapper > div {                
                height: auto;
                float: left;
                margin-bottom: 15px;
                width: 100%;
            }
            img {max-width: 100%;}
            .email-wrapper {                
                background-color: #67cba2;                
                font-weight: bold;
            }
            .email-wrapper div {                
                height: auto;
                margin: 0 auto;
                margin-bottom: 15px;
                width: 90%;                
            }
            .big {                
                font-size: 22px;
                color: #333;
                font-weight: bold;
                line-height: 34px;
            }            
            .footer, .footer a, .footer a:hover, .footer a:focus, .footer a:active {                
                color: #999;
                font-size: 12px;
                font-weight: bold;
                text-decoration: none;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <div style="height:20px; width:100%; background-color:#3b6b9e;">
                
            </div>
            
            <div class="email-wrapper" style="background-color:#fff;">
                <div style="width:100%;">
                    <img src="'.$this->config->item('base_url_views').'image/logo.png" >
                </div>
                <div>
                    <div>
                        Dear '.$this->input->post("company_name").',
                    </div>

                    <div>                        
                        Thanks so much for joining us. You are on your way to super-shopping experience and much more!
                    </div>

                   

                    <div>
                        
                    </div>
                </div>
            </div>
            <div class="big">
                Happy Shopping at ETM!
            </div>
                     
        </div>
    </body>
</html>';
				//echo $message; die;
				$to = $this->input->post('email_id'); 				
				$subject  = 'Thank you for Registering with ETM'; 
				$this->mailsend($to,$subject,$message);
					
				/* SMS CODE START*/
				
					$mobile = str_replace("-","",$userdata->tel_no);
					$MSG="Thank you for registering with ETMcart. Your username & password has been sent through a mail to your registered Email id.";
					
					$this->sms($mobile,$MSG);
				/* SMS CODE END */		
				
					redirect($this->config->item('base_url').'welcome/register_success', 'location');
	}
		$this->load->view('vendor_register',$data);
	}
	function buyer_register()
	{
		$data['err_msg'] = '';	
		if($this->input->post("action")=="registration")
			{
				
				foreach($_POST as $key => $value)  
				{	
					$data[$key]=$this->input->post($key);
				}
				$content['company_name']  = $data['company_name']; 
				$content['registered_address'] = $data['registered_address'];
				$content['address']  = $data['address'];
				$content['tel_no']  = $data['tel_no'];
				$content['tel_no_a']  = $data['tel_no_a'];
				$content['Fax_No']  = $data['Fax_No'];
				
				$content['email_id']  = $data['email_id']; 
				$content['password'] = $data['password'];
				$content['Website']  = $data['Website'];
				
				/* $content['Vat_Tin_No']  = $data['Vat_Tin_No'];
				$content['CST_No']  = $data['CST_No'];*/
				
				
				$content['Service_Tax_no']  = $data['Service_Tax_no']; 
				$content['Excise_Reg_No'] = $data['Excise_Reg_No'];
				$content['Gumasta_Lisence_No']  = $data['Gumasta_Lisence_No'];
				$content['Contact_Person1']  = $data['Contact_Person1'];
				$content['Contact_Person2']  = $data['Contact_Person2'];
				
				
				$content['Distributor_Wholeseller']  = $data['Distributor_Wholeseller']; 
				$content['Business_Area'] = $data['Business_Area'];
				$content['Bank_Name']  = $data['Bank_Name'];
				$content['Account_Holder_Name']  = $data['Account_Holder_Name'];
				$content['Account_No']  = $data['Account_No'];
				
				
				$content['IFSC_Code']  = $data['IFSC_Code']; 
				$content['No_of_years_in_Business'] = $data['No_of_years_in_Business'];
				$content['List_of_Customers']  = $data['List_of_Customers'];
				$content['pancardnumber']  = $data['pancardnumber'];
				$content['flage']  = $data['flage'];
				
				$content['pincode']="";
				
				
				$id = $this->home_model->adduser($content);
				$userdata = $this->home_model->userdata($id);
				$this->load->library('session');
				$newuserdata = array(				
						'userid'  => $userdata->id,
                        'username'  => $userdata->company_name,
						'emailid'  => $userdata->email_id,
						'flag'=> $userdata->flage,
						'logged_in' => true
						);
                
				//$check = $this->session->set_userdata($newuserdata);
				
				$message='<!doctype html>
		<html>
			<head>
        <meta charset="utf-8">
        <title>Registration Email</title>

        <style>            
            .wrapper {
                width: 100%;
                max-width:600px;
                margin:auto;               
                font-size:13px;
                line-height:24px;
                font-family: Helvetica Neue, Helvetica, Helvetica, Arial, sans-serif;
                color:#000;
                text-transform: uppercase;
                text-align: center;
            }
            .wrapper > div {                
                height: auto;
                float: left;
                margin-bottom: 15px;
                width: 100%;
            }
            img {max-width: 100%;}
            .email-wrapper {                
                background-color: #67cba2;                
                font-weight: bold;
            }
            .email-wrapper div {                
                height: auto;
                margin: 0 auto;
                margin-bottom: 15px;
                width: 90%;                
            }
            .big {                
                font-size: 22px;
                color: #333;
                font-weight: bold;
                line-height: 34px;
            }            
            .footer, .footer a, .footer a:hover, .footer a:focus, .footer a:active {                
                color: #999;
                font-size: 12px;
                font-weight: bold;
                text-decoration: none;
            }
        </style>
    </head>

    <body>
        <div class="wrapper">
            <div style="height:20px; width:100%; background-color:#3b6b9e;">
                
            </div>
            
            <div class="email-wrapper" style="background-color:#fff;">
                <div style="width:100%;">
                    <img src="'.$this->config->item('base_url_views').'image/logo.png" >
                </div>
                <div>
                    <div>
                        Dear '.$this->input->post("company_name").',
                    </div>

                    <div>                        
                        Thanks so much for joining us. You are on your way to super-shopping experience and much more!
                    </div>

                   

                    <div>
                        
                    </div>
                </div>
            </div>
            <div class="big">
                Happy Shopping at ETM!
            </div>
                     
        </div>
    </body>
</html>';
					
					$to = $this->input->post('email_id'); 				
					$subject  = 'Thank you for Registering with ETM'; 
					$this->mailsend($to,$subject,$message);
					
					/* SMS CODE START*/
					$mobile = str_replace("-","",$userdata->tel_no);
					$MSG="Thank you for registering with ETMcart. Your username & password has been sent through a mail to your registered Email id.";
					$this->sms($mobile,$MSG);
					/* SMS CODE END */
					
					
					
					redirect($this->config->item('base_url').'welcome/register_success', 'location');
	}
		$this->load->view('buyer_register',$data);
	}
	function register_success()
	{
		$data['err_msg'] = '';	
		$this->load->view('register_success',$data);
	}
	
	function mailsend($to,$subject,$message)
	{
		error_reporting(E_STRICT);
        include("phpmailer/class.phpmailer.php");
        $mail             = new PHPMailer();
        $body             = eregi_replace("[\]",'',$message);
        $mail->IsSMTP();
        $mail->SMTPAuth   = true;                  // enable SMTP authentication
        $mail->SMTPSecure = "ssl";                 // sets the prefix to the servier
        $mail->Host       = "smtp.gmail.com";      // sets GMAIL as the SMTP server
        $mail->Port       = 465;                   // set the SMTP port for the GMAIL server
        $mail->SMTPDebug = 1;
        $mail->Username   = "amvipravin@gmail.com";    // GMAIL username
        $mail->Password   = "amvi@123";     // GMAIL password
        $mail->From       = "info@etm.com";
        $mail->FromName   = "ETM";
        $mail->Subject    = $subject;
        $mail->MsgHTML($body);
		$mail->AddAddress($to, "");
		$mail->addCC('amvisolution@gmail.com');
		//$mail->addCC('sales@biostadtonline.com');
		//$mail->addCC('customercare@biostadtonline.com');
        $mail->IsHTML(true); 
        if(!$mail->Send()) {
          //echo "Mailer Error: " . $mail->ErrorInfo;
        } else {
           //echo "Message sent!";
        } 
		
  }
  function check_email()
	{
		$email_id = $this->input->post("email_id");
		if (isset($_POST["editid"])){
			$editid = $this->input->post("editid");
		}else{ $editid = ""; }
		
			if($response = $this->home_model->check_email($email_id,$editid)) 
			{
				 echo 'false';
			}else
			{
				 echo 'true';
			}
		
	}
	function sms($mobile,$message)
	{
					
					$request =""; //initialise the request variable
					$param["method"]= "sendMessage";
					$param["send_to"] = $mobile;
					$param["msg"] = $message;
					$param["userid"] = "2000170728";
					$param["password"] = "ugkIPI492";
					$param["v"] = "1.1";
					$param["msg_type"] = "TEXT"; //Can be "FLASH”/"UNICODE_TEXT"
					
					$param["auth_scheme"] = "PLAIN";
					//Have to URL encode the values
					foreach($param as $key=>$val) {
					$request.= $key."=".urlencode($val);
					//we h
					
					$request.= "&";
					//append the ampersand (&) sign after each
					
					}
					$request = substr($request, 0, strlen($request) - 1);
					//remove final (&) sign from the request
					$url ="http://enterprise.smsgupshup.com/GatewayAPI/rest?".$request;
					$ch = curl_init($url);
					curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
					$curl_scraped_page = curl_exec($ch);
					curl_close($ch);
					
	}	
}
