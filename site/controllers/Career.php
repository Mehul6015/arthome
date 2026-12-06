<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Career extends CI_Controller {

	private $_data = array();
	function __construct() 
	{
		parent::__construct();
		include("phpmailer/class.phpmailer.php");
	}
	
	function index()
	{
		$this->load->view('career');
	}	
	
	
	function career_form()
			{
				
                $data['err_msg'] = '';
                if($this->input->post('action') == 'career') 
                {
				
					$cname = $this->input->post('careename');
					$careeapply = $this->input->post('careeapply');			
					$remail = $this->input->post('careeemail');			
					$careeresume = $this->input->post('careeresume');			
					$rphone = $this->input->post('careemobile');
					
					$careemsg = $this->input->post('careemsg');
					
					
				if($_FILES['careeresume']['name'] != '') 
				{ 
				$tmp_name1 =  $_FILES['careeresume']['tmp_name'];  
		 		$rootpath1 =  $this->config->item('upload')."career/";
				$logoname1 = str_replace(' ', '_', "detail_".time().$_FILES['careeresume']['name']);
				move_uploaded_file( $tmp_name1 , $rootpath1.$logoname1 );
				$AddAttachment[] = $this->config->item('upload')."career/".$logoname1;
				}
				 else
				 {
					$AddAttachment[] = ''; 
					$logoname1 = '';
				 }
				 
				
				 
                $message = '<div style="width:700px; height:auto; margin:0 auto;">
				<img src="'.$this->config->item("base_url_views").'images/sq_logo_80.jpg" style="margin-left: 15%;">
				
                <p>Career</p>
                <table>
                        <tr><td>Name:</td><td>'.$cname.'</td></tr>
						
						
						<tr><td>Email:</td><td>'.$remail.'</td></tr> 
						<tr><td>Mobile No:</td><td>'.$rphone.'</td></tr>   
						<tr><td>Applying for:</td><td>'.$careeapply.'</td></tr>
						<tr><td>Message:</td><td>'.$careemsg.'</td></tr>    
						 
						 
                </table>
                </div>';
	
	
				$subject = "Career"; 
				$to='amvi.himanshu@gmail.com';
				$addcc = array("amvisolution@gmail.com");
				$this->mailsent($to,$subject,$message,$addcc,$AddAttachment);	
		
		
		
			$usermail = '<div style="width:700px; height:auto; margin:0 auto;">
			
			<img src="'.$this->config->item("base_url_views").'images/sq_logo_80.jpg" style="margin-left: 15%;">
			<p>Hello,</p>
                <p>Thank you. Our Team shall get in touch with you soon</p>
               
                </div>';
				
					
				$subject1 = "Career"; 
				$addcc = array();
				$AddAttachment1 = array();
				$this->mailsent($remail,$subject1,$usermail,$addcc,$AddAttachment1);
				
				$mobile=$rphone;
				$message='Thank you '.$cname.', for showing interest in working with Status Quo. Our team will get back to you after going through your resume.';
				$this->sms($mobile,$message);
		
		$this->session->set_flashdata('career_msg','Our team will evaluate your profile and get back to you');
        redirect($this->config->item('base_url').'career', 'location');
				
		}     
    }	
	
	function sms($mobile,$message)
	{		
			  $curl = curl_init();
			  curl_setopt_array($curl, array(
			  CURLOPT_URL => "http://api.msg91.com/api/sendhttp.php?sender=STATUS&route=4&mobiles=$mobile&authkey=173181AJs9dvKRsD59ae7972&country=91&message=$message",
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => "",
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 30,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => "GET",
			  CURLOPT_SSL_VERIFYHOST => 0,
			  CURLOPT_SSL_VERIFYPEER => 0,
			));
			$response = curl_exec($curl);
			$err = curl_error($curl);
			curl_close($curl);
	}
	function mailsent($to,$subject,$message,$addcc,$AddAttachment)
	{
		error_reporting(E_STRICT);
		
        $mail             = new PHPMailer();
        $body             = eregi_replace("[\]",'',$message);
        $mail->IsSMTP();
        $mail->SMTPAuth   = true;                  // enable SMTP authentication
        $mail->SMTPSecure = "ssl";                 // sets the prefix to the servier
        $mail->Host       = "smtp.gmail.com";      // sets GMAIL as the SMTP server
        $mail->Port       = 465;                   // set the SMTP port for the GMAIL server
        //$mail->SMTPDebug = 1;
        $mail->Username   = "amvi.himanshu@gmail.com";    // GMAIL username
        $mail->Password   = "amvi@123";     // GMAIL password
        $mail->From       = "statusquo.in";
        $mail->FromName   = "StatusQuo";
        $mail->Subject    = $subject;
        $mail->MsgHTML($body);
		$mail->AddAddress($to, "");
		if($addcc !='' && count($addcc)>0)
		{
			foreach($addcc as $key=>$value)
			{	
				$mail->AddCC($value);	
			}
		}
		if($AddAttachment !='' && count($AddAttachment)>0)
		{
			foreach($AddAttachment as $key=>$value)
			{	
				if($value !='')
				{
					$mail->AddAttachment($value);
				}
			}
		}
        $mail->IsHTML(true);
        if(!$mail->Send()) { 
            
        } else {
         
        }
	}
}
