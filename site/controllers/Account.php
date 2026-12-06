<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
	class Account extends CI_Controller 
	{
	function __construct() {
		parent::__construct();		
		$this->load->model('account_model');
		//include("phpmailer/class.phpmailer.php");
		/*if($this->session->userdata('userid') == ''){
			redirect($this->config->item('base_url'));
		}*/
		include("phpmailer/PHPMailer.php");
		include("phpmailer/SMTP.php");
		include("phpmailer/POP3.php");
		
	}
	function index()
	{
        
		$data['err_msg'] = '';	
		if($this->input->post("action")=="update_profile")
			{
				foreach($_POST as $key => $value)  
				{	
					$data[$key]=$this->input->post($key);
				}
				$content['fname']  = $data['fname']; 
				$content['dob'] = $data['dob'];
				$content['mobile']  = $data['mobile'];	
				$this->account_model->update_profile($content);
				$this->session->set_flashdata('contact_succsess','Profile updated successfully');
				redirect($this->config->item('base_url').'my-account', 'location');
			}
			
		if($this->input->post("action")=="update_address")
			{
				foreach($_POST as $key => $value)  
				{	
					$data[$key]=$this->input->post($key);
				}
				$content['add_first_name']  = $data['add_first_name']; 
				$content['add_last_name'] = $data['add_last_name'];
				$content['add_phone']  = $data['add_phone'];
				$content['add_email']  = $data['add_email'];
				$content['add_address']  = $data['add_address'];
				$content['add_country']  = $data['add_country'];
				$content['add_state']  = $data['add_state'];
				$content['add_city']  = $data['add_city'];
				$content['add_pincode']  = $data['add_pincode'];				
				$this->account_model->update_address($content);
				$this->session->set_flashdata('profile_update','Address updated successfully');
				redirect($this->config->item('base_url').'account', 'location');
			}
		
		
		$data['profile'] = $this->account_model->getuserdata($this->session->userdata('userid'));
		$data['allwishlist'] = $this->account_model->wishlist($this->session->userdata('userid'));
		$data['order_detail'] = $this->account_model->order_detail($this->session->userdata('userid'));
		$data['order_detail_deliver'] = $this->account_model->order_detail_deliver($this->session->userdata('userid'));
		$data['returnandexchange'] = $this->account_model->returnandexchange($this->session->userdata('userid'));
		
		$this->load->view('my-account',$data);
    }

    


    function update_track($trackid)

    {
        
        $datas['tracks_data'] = $this->account_model->get_product($trackid);

        // echo "<pre>"; print_r($data['tracks']); echo "</pre>"; 
        $form_field = $data = array(
              
            'name' => '', 
            'category_id' => '',
            'description' => '',
            'price' =>'',
            'meta_desc' => '',
            'search_keywords' => '',
            'mood' => '',
            'album' => '',
            
        );
       if($this->input->post('action') == 'updatetracks') 
        { 
            foreach($form_field as $key => $value)
            {   
                $data[$key]=$this->input->post($key);   
            }

            if($_FILES['image']['name'] != ''){ 
                $tmp_name1 =  $_FILES['image']['tmp_name'];  
                $rootpath1 =  $this->config->item('upload')."music/listimg/";
                $remove_space = str_replace(' ', '-',$_FILES['image']['name']);
                $logoname = time().$remove_space;
                move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
                $tmp_path = $this->config->item('upload')."music/listimg/".$logoname;
                $image_thumb= $this->config->item('upload')."music/listimg/medium/".$logoname; 
                
                $height=300;
                $width=300;
                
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
 
                $tmp_path = $this->config->item('upload')."music/listimg/".$logoname;
                $image_thumb= $this->config->item('upload')."music/listimg/large/".$logoname; 
                
                
                $height=720;
                $width=625;
                
                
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


                $tmp_path = $this->config->item('upload')."music/listimg/".$logoname;
                $image_thumb= $this->config->item('upload')."music/listimg/small/".$logoname; 
                
                $height=50;
                $width=50;
                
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
                $data["image"] = $logoname;
            }


            if($_FILES['song_file']['name'] != ''){ 
                $tmp_name1 =  $_FILES['song_file']['tmp_name'];  
                $rootpath1 =  $this->config->item('upload')."music/song/";
                $remove_space = str_replace(' ', '-',$_FILES['song_file']['name']);
                $logoname = time().$remove_space;
                move_uploaded_file( $tmp_name1 , $rootpath1.$logoname );
                $tmp_path = $this->config->item('upload')."music/song/".$logoname;
                $image_thumb= $this->config->item('upload')."music/song/medium/".$logoname; 
                
                $data["song_file"] = $logoname;
            }
            
            $this->account_model->edit($data, $trackid);
        $this->session->set_flashdata('contact_succsess','Track Edit Successfully');
        redirect($this->config->item('base_url').'artist-tracks');
        }

        $this->load->view('edit-artist-tracks', $datas);

    }

    
    
public function cancel_product($order_item_id,$orderid)
	{
        $this->account_model->cancel_product($order_item_id,$orderid);
        $this->account_model->add_qty($order_item_id,$orderid);
		$data["order1"] = $this->account_model->getOrders($orderid);
		// $total=0;
		// foreach ($data["order1"] as $item){
		// 	if($item->is_cancel==0)
		// 	{
		// 		$total += $item->product_item_price*$item->product_quantity;
		// 	}
		// }
		
		// $this->account_model->cancel_ordertable($orderid,$total);
		$data["cancelid"] = $order_item_id;
		$message = $this->load->view('emailer/order-cancelled/index.php',$data,true);
		
		$to = 'patelnikul321@gmail.com';
		$subject  = 'Order Canceled - Classic steels';
		$addcc = array($this->session->userdata('email'),'info@classicsteelsmumbai.com','classicsteels.in@gmail.com');
		$AddAttachment=array();
		$sen = $this->mailsent($to,$subject,$message,$addcc,$AddAttachment);
		$this->session->set_flashdata('profile_update','Product Canceled successfully.');
		redirect($this->config->item('base_url').'account');
	}
	
	function delete_wishlist($deleteid){ 
		$data['L_strErrorMessage'] = "";
		$data['err_msg'] = ""; 
		if($this->account_model->delete_wishlist($deleteid)) 
		{

		}
        $this->session->set_flashdata('contact_succsess', 'Product removed from Wishlist Successfully!');
            redirect($this->config->item('base_url').'wishlist');
		
        $this->load->view('wishlist', $data);
	}
    function delete($deleteid){ 
        $data['L_strErrorMessage'] = "";
        $data['err_msg'] = ""; 
        if($this->account_model->delete_track($deleteid)) 
        {
            $this->session->set_flashdata('contact_succsess', 'Track removed Successfully!');
        }
        redirect($this->config->item('base_url').'artist-tracks');
    }

	function return_order()
	{
		if($this->input->post("action")=="update_return")
			{
				
				$content['order_id']  = $this->input->post("order_id");
				$content['return_id']  = $this->input->post("return_id");
				$content['return_reasons']  = $this->input->post("return_reasons");
				$content['return_comment']  = $this->input->post("return_comment");
				$data = $this->account_model->order_product_item($this->input->post("return_id"));
				
				$message ='';
			$message .='<!doctype html>
<html>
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
            }
            .text-center {
                text-align: center;                
            }
            .email-wrapper {
                padding:5px;
                border:1px solid #ccc;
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
        <div class="wrapper">
            <div class="logo">
                <img src="'.$this->config->item('base_url_views').'images/logo.png" >
            </div>
            <div class="email-wrapper">

                <table style="border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="10">                    
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="5">
                                <tr>
                                    <td style="font-size:18px;">
                                        Return Request
                                    </td>
                                </tr>
                                <tr>
                                    <td>Order <a style="text-decoration:none; color:#cc0000;" href="#">#'.$content['order_id'].'</a></td>                                   
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="5">                    
                                <tr>
                                    <td style="font-size:18px;">Hello </td>
                                </tr>
                                <tr>
                                    <td style="line-height:20px;">
                                        Request for return.
                                    </td> 
                                </tr>
								
								 <tr>
                                    <td style="line-height:20px;">
                                        Reasons :'.$content['return_reasons'].'
                                    </td> 
                                </tr>
								
								 <tr>
                                    <td style="line-height:20px;">
                                        Comment : '.$content['return_comment'].'
                                    </td> 
                                </tr>
                            </table>
                        </td>
                    </tr>
                   
                    
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="5">                    
                                <tr>
                                    <td align="center" style="font-size:18px;">Product Details</td>
                                </tr>
                               
                                <tr>
                                    <td>
                                        <table style="border-top:1px solid #ccc; border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="8">
                                            <!--loop tr-->';
											
                                            $message .='<tr style="border-bottom:1px solid #ccc;">
											
                                                <td align="center">';     
												$message .='<img src="'.$this->config->item('http_host').'/upload/products/medium/'.$data->base_image.'" alt="" title="" height="50" width="50">';
                                                $message .='</td>
                                                <td>
                                                    '.$data->order_item_name.'
                                                </td>
												<td>
                                                    '.$data->size_name.'
                                                </td>
												<td>
                                                    '.$data->colour_name.'
                                                </td>
												<td>
                                                    '.$data->product_quantity.'
                                                </td>
                                                <td align="right">
                                                    '.number_format(($data->product_item_price * $data->product_quantity),2).'
                                                </td>
                                            </tr>';
                                            $message .='<!--loop tr-->
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    
                    <tr>
                        <td>We hope to see you again soon!</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">www.earthwear.in/</td>
                    </tr>
                </table>
            </div>
            <!--<div class="footer">
				F-19, Nanddham Industrial Estate, Marol Maroshi Road, Andheri East, Mumbai- 400059
                <br>
                Tel: 022-65560001 &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; email: info@purpletuche.com
                <br>
                For further queries, you can email us at info@purpletuche.com
            </div>-->
        </div>
    </body>
</html>';
					$to = $this->session->userdata('email'); 				
					$subject  = 'Order Return Request'; 
					$addcc = array('info@classicsteelsmumbai.com','classicsteels.in@gmail.com');
					$AddAttachment=array();
					$this->mailsent($to,$subject,$message,$addcc,$AddAttachment);
					$this->account_model->update_return_order($content);
					$this->session->set_flashdata('profile_update','Your request has been sent successfully.');
					redirect($this->config->item('base_url').'account', 'location');
			}
	}
	
	function exchange_order()
	{
		if($this->input->post("action")=="update_exchange")
			{
				$content['order_id']  = $this->input->post("order_id");
				$content['exchange_id']  = $this->input->post("exchange_id");
				$content['exchange_comment']  = $this->input->post("exchange_comment");
				$content['size']  = $this->input->post("size".$this->input->post("order_id"));
				$this->account_model->update_exchange_order($content);
				$sizename =$this->account_model->order_size($this->input->post("size".$this->input->post("order_id")));
				
				$data = $this->account_model->order_product_item($this->input->post("exchange_id"));
				
				$message ='';
			$message .='<!doctype html>
<html>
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
            }
            .text-center {
                text-align: center;                
            }
            .email-wrapper {
                padding:5px;
                border:1px solid #ccc;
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
        <div class="wrapper">
            <div class="logo">
                <img src="'.$this->config->item('base_url_views').'images/logo/earthwear_new_logo.png" >
            </div>
            <div class="email-wrapper">

                <table style="border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="10">                    
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="5">
                                <tr>
                                    <td style="font-size:18px;">
                                        Exchange Request
                                    </td>
                                </tr>
                                <tr>
                                    <td>Order <a style="text-decoration:none; color:#cc0000;" href="#">#'.$content['order_id'].'</a></td>                                   
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="5">                    
                                <tr>
                                    <td style="font-size:18px;">Hello </td>
                                </tr>
                                <tr>
                                    <td style="line-height:20px;">
                                        Request for Exchange.
                                    </td> 
                                </tr>
								
								 <tr>
                                    <td style="line-height:20px;">
                                        Size :'.$sizename.'
                                    </td> 
                                </tr>
								
								 <tr>
                                    <td style="line-height:20px;">
                                        Comment : '.$content['exchange_comment'].'
                                    </td> 
                                </tr>
                            </table>
                        </td>
                    </tr>
                   
                    
                    <tr>
                        <td>
                            <table width="100%" border="0" cellspacing="0" cellpadding="5">                    
                                <tr>
                                    <td align="center" style="font-size:18px;">Product Details</td>
                                </tr>
                               
                                <tr>
                                    <td>
                                        <table style="border-top:1px solid #ccc; border-collapse:collapse;" width="100%" border="0" cellspacing="0" cellpadding="8">
                                            <!--loop tr-->';
											
                                            $message .='<tr style="border-bottom:1px solid #ccc;">
											
                                                <td align="center">';     
												$message .='<img src="'.$this->config->item('http_host').'/upload/products/medium/'.$data->base_image.'" alt="" title="" height="50" width="50">';
                                                $message .='</td>
                                                <td>
                                                    '.$data->order_item_name.'
                                                </td>
												<td>
                                                    '.$data->size_name.'
                                                </td>
												<td>
                                                    '.$data->colour_name.'
                                                </td>
												<td>
                                                    '.$data->product_quantity.'
                                                </td>
                                                <td align="right">
                                                    '.number_format(($data->product_item_price * $data->product_quantity),2).'
                                                </td>
                                            </tr>';
                                            $message .='<!--loop tr-->
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    
                    <tr>
                        <td>We hope to see you again soon!</td>
                    </tr>
                    <tr>
                        <td style="font-weight:bold;">www.earthwear.in/</td>
                    </tr>
                </table>
            </div>
            <!--<div class="footer">
				F-19, Nanddham Industrial Estate, Marol Maroshi Road, Andheri East, Mumbai- 400059
                <br>
                Tel: 022-65560001 &nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp; email: info@purpletuche.com
                <br>
                For further queries, you can email us at info@purpletuche.com
            </div>-->
        </div>
    </body>
</html>';

					$to = $this->session->userdata('email'); 				
					$subject  = 'Order Exchange Request'; 
					$addcc = array('contactus@earthwear.in','support@earthwear.in','earthwear@rediffmail.com');
					$AddAttachment = array();
					$this->mailsent($to,$subject,$message,$addcc,$AddAttachment);
					$this->account_model->update_exchange_order($content);
					$this->session->set_flashdata('profile_update','Your request has been sent successfully.');
					redirect($this->config->item('base_url').'account', 'location');

			}
	}
	
	
function selectsize()
	{
				$order_id = $this->input->post("order_id");
				$html = '<div class="form-group">Your Size: '.$this->input->post("size").'<br>';		
				$all_size = $this->account_model->productsize($this->input->post("id"));
				if($all_size !="" && count($all_size)> 0)
				{
					foreach($all_size as $sizename)
					{
						$html .= '<label class="radio-inline">
									<input type="radio" name="size'.$order_id.'" value="'.$sizename->sizeid.'" style="height: auto;width: auto;">'.$sizename->name.'
								 </label>';
					}
				}
				$html .= '</div>';	
			echo $html; 
	}
function mailsent($to,$subject,$message,$addcc,$AddAttachment)
	{
		error_reporting(E_STRICT);
		

			$mail = new PHPMailer(true);
			try {
			//Server settings
			// $mail->SMTPDebug = 2;                                       // Enable verbose debug output
			// $mail->isSMTP();                                            // Set mailer to use SMTP
			$mail->Host       = 'smtp.gmail.com';  // Specify main and backup SMTP servers
			$mail->SMTPAuth   = true;                                   // Enable SMTP authentication
			$mail->Username   = 'nikul@vishwainfoways.com';                     // SMTP username
			$mail->Password   = 'vishwa@#9580';                               // SMTP password
			$mail->SMTPSecure = "ssl";         // Enable TLS encryption, `PHPMailer::ENCRYPTION_SMTPS` also accepted
			$mail->Port       = 465;                                    // TCP port to connect to

			//Recipients
			$mail->setFrom('info@earthwear.in', 'Earthwear');
			$mail->addAddress($to, "");     // Add a recipient
			if($addcc !='' && count($addcc)>0)
			{
				foreach($addcc as $key=>$value)
				{	
					$mail->addCC($value);	
				}
			}
			if($AddAttachment !='' && count($AddAttachment)>0)
			{
				foreach($AddAttachment as $key=>$value)
				{	
					if($value !='')
					{
						$mail->addAttachment($value);
					}
				}
			}
			// Content
			$mail->isHTML(true);                                  // Set email format to HTML
			$mail->Subject = $subject;
			$mail->Body    = $message;

			$mail->send();
			//echo 'Message has been sent';
		} catch (Exception $e) {
			echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
		}
	}	
	
	function checkold_pass()
	{
		$email = $_POST['old_password'];
		$data = $this->account_model->check_pass($email);
		if($data !=""){
			echo "0"; die;
		}else
		{
			echo "1"; die;
		}
	}
	
	function update_password(){
		foreach($_POST as $key => $value)  
				{	
					$data[$key]=$this->input->post($key);
				}
				$content['new_password']  = $data['new_password']; 
				$content['confirm_password'] = $data['confirm_password'];
								
				$this->account_model->update_password($content);
				$this->session->set_flashdata('contact_succsess','Password updated successfully');
            redirect($this->config->item('base_url').'profile');
	}

    function download($files){
       $file = $this->config->item('front_base_url').'upload/music/song/'.$files;
       // $url =   $base_url; echo $path; echo $file;  
    


       $filetype=filetype($file);

       $filename=basename($file);

       header ("Content-Type: ".$filetype);

       header ("Content-Length: ".filesize($file));

       header ("Content-Disposition: attachment; filename=".$filename);

       readfile($file); 
                        redirect($this->config->item('base_url').'orders');
    }

    function order_received()
    {
        $data['sdate']=$start_date = $_POST['start_date'];
        $data['edate']=$end_date = $_POST['end_date'];
        $data['err_msg'] = ''; 
        if($this->input->post("action")=="order_sell")
            { 
                $data['my_track'] = $this->account_model->get_all_tracks();
        
        foreach ($data['my_track'] as $key => $tracks) {
            $data['booking'] = $this->account_model->get_date_by_sell_track($tracks->id, $start_date, $end_date); 
            
         }
            } else {
        
        $data['my_track'] = $this->account_model->get_all_tracks();
        
        foreach ($data['my_track'] as $key => $tracks) {
            $data['booking'] = $this->account_model->get_all_sell_track($tracks->id); 
            
         } }
        $this->load->view('order-received',$data);
    }
}

/* End of file welcome.php */

/* Location: ./system/application/controllers/welcome.php */

