<?php
defined('BASEPATH') OR exit('No direct script access allowed');
	class Mail extends CI_Controller 
	{
		
		
	function __construct() {
		parent::__construct();		
		// $this->load->model('mail_model');
		$this->load->model('home_model');
		include("phpmailer/class.phpmailer.php");
		// if($this->session->userdata('userid') == ''){
		// 	redirect($this->config->item('base_url').'login');
		// }
		
	}

	// function get_appoinment()

	// {
	// 	$data['L_strErrorMessage'] = ''; 
	// 	foreach($_POST as $key => $value)  
	// 	{	
	// 		$data[$key]=$this->input->post($key);
	// 	}
		
	// 	$content['first-name'] = $firstname = $data['first-name'];
	// 	$content['email']  = $email  = $data['email'];
	// 	$content['phone'] = $phone = $data['phone'];
	// 	$content['appointment-date'] = $appointment_date = $data['appointment-date'];
	// 	// $content['message'] = $message = $data['message'];
	// 	$content['appointment-time'] = $appointment_time = $data['appointment-time'];
	// 	$content['massage'] = $massage = $data['massage'];
		
		
	// 	if($this->input->post("action")=="send_appointment_form")
	// 	{   

		
	// 		$subject = "Contact Us - MANGO PARLOUR";
	// 		// $message="Mail From Ncrd";
 //            // Always set content-type when sending HTML email
	// 		$headers = "MIME-Version: 1.0" . "\r\n";
	// 		$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			
	// 		// More headers
	// 		$headers .= 'From: MP<info@mangoparlour.com>' . "\r\n";
			
	// 		mail("amvisolution@gmail.com",$subject,$message,$headers);
 // 			//$this->mailsent("bhavana.mehta@salesprofit.in",$subject,$message);
	// 	}

	// 	$this->session->set_flashdata('contact_succsess','Your Email has been sent successfully');	

	// 	redirect($this->config->item('base_url'));

	// }


	function contact_mail()

	{
		$data['L_strErrorMessage'] = ''; 
		foreach($_POST as $key => $value)  
		{	
			$data[$key]=$this->input->post($key);
		}
		
		$content['first_name'] = $fname = $data['fname'];
		$content['last_name'] = $lname = $data['lname'];
		$content['email']  = $email  = $data['email'];
		$content['comment'] = $subject_user = $data['comment'];
		$content['mobile'] = $phone = $data['mobile'];
		
		
		
		if($this->input->post("action")=="contact_form")
		{   

		
			$subject = "Contact Us - Speed of Sound";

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
			
			<img src="'.$this->config->item('base_url_views').'images/sos-logo.png" style="width: 30%;" >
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
			Please find the below User details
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
			<tr><td width="100px">First Name: </td><td>'.$fname.'</td></tr>
			<tr><td width="100px">Last Name: </td><td>'.$lname.'</td></tr>					
			<tr><td width="100px">Email Id: </td><td>'.$email.'</td></tr>	
			<tr><td width="100px">Phone No: </td><td>'.$phone.'</td></tr>
			<tr><td width="100px"> Subject : </td><td>'.$subject_user.'</td></tr>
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
			// $message="Mail From Mango parlour";
            // Always set content-type when sending HTML email
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			
			// More headers
			$headers .= 'From: SOS<info@speedofsound.com>' . "\r\n";
			
			
			mail("amvisolution@gmail.com",$subject,$message,$headers);
			mail($email,$subject,$message,$headers);
 			//$this->mailsent("bhavana.mehta@salesprofit.in",$subject,$message);
		}

		$this->session->set_flashdata('contact_succsess','Your Email has been sent successfully');	

		redirect($this->config->item('base_url').'contact');

	}

	function subscribe_mail1()

	{
		
		$data['L_strErrorMessage'] = ''; 
		foreach($_POST as $key => $value)  
		{	
			$data[$key]=$this->input->post($key);
		}
		
		$content['email']  = $email  = $data['email'];
		
		if($this->input->post("action")=="subscribe_form")
		{   


			$subject = "Contact Us - Mango parlour";
			 $message="Mail From Mango parlour";
            // Always set content-type when sending HTML email
			$headers = "MIME-Version: 1.0" . "\r\n";
			$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
			
			// More headers
			$headers .= 'From: MP<info@mangoparlour.com>' . "\r\n";
			
			mail("mehul@vishwainfoways.com",$subject,$message,$headers);
 			//$this->mailsent("bhavana.mehta@salesprofit.in",$subject,$message);
		}

		$this->session->set_flashdata('contact_succsess','Your Email has been sent successfully');	

		redirect($this->config->item('base_url'));

	}

}