<?php
defined('BASEPATH') OR exit('No direct script aess allowed');
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class Billship extends CI_Controller 
{
	private $_data = array();
	function __construct()
	{
		parent::__construct();
		$this->load->model('bilship_model');	
		$this->load->model('home_model');
		//include("phpmailer/class.phpmailer.php");
			/* if($this->session->userdata('userid') == ''){
			 redirect($this->config->item('base_url'));
			}*/
		include("phpmailer/PHPMailer.php");
		include("phpmailer/SMTP.php");
		include("phpmailer/POP3.php");
		$this->load->library('paypal_lib');
		//include("phpmailer/class.phpmailer.php");
	}
	function checkout()
	{	
	// echo "<pre>"; print_r($this->session->userdata()); echo "</pre>";
	// exit;
		$id = $this->input->post("payment");
		
		if($id == '1'){
			$order_status = 'P';
			$paymentmode = $id;
			$list_order_status = '0';
			$payment_status = '-';
			$payment_mode = "COD";
		}else {
			$order_status = 'P';
			$paymentmode = $id;
			$list_order_status = '0';
			$payment_status = 'FAILED';
			$payment_mode = "ONLINE PAYMENT";	
		}		
		
			$billaddress=array(			
					'first_name' 	=> $this->input->post("first_name"),
					'last_name'		=> $this->input->post("last_name"),
					'address1'      => $this->input->post("address1"),
					'address2'      => $this->input->post("address2"),
					'city'   		=> $this->input->post("city"),
					'post_code'     => $this->input->post("zip_code"),
					'country'      	=> $this->input->post("country"),
					 'state' 		=> $this->input->post("state"),
					'phone_number' 	=> $this->input->post("phone_number"),
					'email_address' => $this->input->post("email_address"),
					'ordernotes' => $this->input->post("ordernotes"),
					'company'      	=> $this->input->post("company_name"),
			);
							

		
		
			$intOrderNumber=$this->bilship_model->getOrderNumber(); 
			$order_number = array('order_number'=>$intOrderNumber);
			$this->session->set_userdata($order_number);
			
							$userid=$this->session->userdata('userid');
							
							$bill_address_id = $this->bilship_model->add_billaddress($userid,$billaddress);	
							$getadd=$this->bilship_model->getadd($bill_address_id);
							
							if($this->input->post("same_address") !=1)
							{
								$shiaddress=array(			
								'first_name' 	=> $getadd->first_name,
								'last_name'		=> $getadd->last_name,
								'company'      	=> $getadd->company,
								'address1'      => $getadd->address1,
								'address2'      => $getadd->address2,
								'city'   		=> $getadd->city,
								'post_code'     => $getadd->post_code,
								'country'      	=> $getadd->country,
								 'state' 		=> $getadd->state,
								'phone_number'  => $getadd->phone_number,
								'email_address' => $getadd->email_address,
								'bill_first_name' 	=>$getadd->first_name,
								'bill_last_name'		=> $getadd->last_name,
								'bill_address1'      => $getadd->address1,
								'bill_city'   		=> $getadd->city,
								'bill_post_code'     => $getadd->post_code,
								'bill_country'      	=> $getadd->country,
								 'bill_state' 		=> $getadd->state,
								'bill_phone_number' 	=> $getadd->phone_number,
								'bill_email_address' => $getadd->email_address,
								);
							}else
							{
								$shiaddress=array(			
								'first_name' 	=> $getadd->first_name,
								'last_name'		=> $getadd->last_name,
								'company'      	=> $getadd->company,
								'address1'      => $getadd->address1,
								'address2'      => $getadd->address2,
								'city'   		=> $getadd->city,
								'post_code'     => $getadd->post_code,
								'country'      	=> $getadd->country,
								 'state' 		=> $getadd->state,
								'phone_number'  => $getadd->phone_number,
								'email_address' => $getadd->email_address,
								'bill_first_name' 	=> $getadd->first_name,
								'bill_last_name'	=> $getadd->last_name,
								'bill_address1'     => $getadd->address1,
								'bill_city'   		=> $getadd->city,
								'bill_post_code'    => $getadd->post_code,
								'bill_country'      => $getadd->country,
								 'bill_state' 		=> $getadd->state,
								'bill_phone_number' => $getadd->phone_number,
								'bill_email_address'=> $getadd->email_address,
								);
							}
							
					$this->bilship_model->addaddress($userid,$shiaddress);
					
					if($this->session->userdata('coupancode') !='')
					{
						$coupanname=$this->session->userdata('coupanname');
						$coupancode=$this->session->userdata('coupancode');
					}else{
						$coupanname="";
						$coupancode="";
					}
					

					$content=array(
					'user_id'				=> $this->session->userdata('userid'),
					'order_number'			=> $intOrderNumber,
					'order_invoice'			=> $intOrderNumber,
					'user_info_id'			=> $this->session->userdata('userid'),
					'order_total'			=> $this->session->userdata('total_amount'),
					'shippingcost'			=> 0,
					'order_currency'		=> 'INR',
					'order_status'			=> $order_status,
					'paymentmode'			=> $paymentmode,
					'payment_status'		=> $payment_status,
					'cdate'					=> date('Y-m-d H:i:s'),
					 'coupondiscount'		=> $this->session->userdata('discount_amount'),
					'coup_name' 			=> $coupanname,
					'coupon_code'			=> $coupancode,
					'ip_address'			=> $_SERVER['REMOTE_ADDR'],
					'list_order_status'		=> $list_order_status,
					
					);
							
			$arrOrderId=$this->bilship_model->saveOrderInDatabase($content,$this->session->userdata('order_number')); 
				$i=1;
			$message ='';
			$message .='<!doctype html>
<html lang="en">
	<body style="margin: 0;font-family: Arial, Helvetica, sans-serif;">
		<div style="max-width:630px;margin: 0 auto;border: thin solid #f3f0f0;">
			<header style="text-align:center;"><meta http-equiv="Content-Type" content="text/html; charset=euc-jp">
				<a href="'.$this->config->item('base_url').'"><img style="max-width:100%;display: block;text-align:center;" src="'.$this->config->item('base_url_views').'images/logo/logo-1.png"></a>
			</header>
			<div style="background:#ababab;padding: 7% 8% 6%;">
				<p style="font-size: 17px;letter-spacing: 0.5px;text-align:center;line-height: 30px;color:#fff;margin:0;">
					Hi, Your order number <strong>'.$this->session->userdata('order_number').'</strong> has been<br>
					successfully placed.
				</p>
			</div>
			
			
			<div style="background:#EDEDED;padding: 20px 7%;font-size: 14px;text-align: left;">
				<div style="width:55%;background:#EDEDED;text-align: left;display: inline-block;margin-bottom: 10px;">
					<p style="margin:0">
						<strong>Order Details</strong><br>
						Order No.: '.$this->session->userdata('order_number').'<br><br>
						Payment Mode: '.$payment_mode.'<br>
					</p>
				</div>
				<div style="width:44%;background:#EDEDED;text-align: left;display: inline-block;margin-bottom: 10px;">
					<p style="padding-left:7%;margin:0">
					<strong>Delivery Details</strong><br>
					'.$shiaddress['first_name'].' '.$shiaddress['last_name'].'<br>
					'.$shiaddress['address1'].' ,'.$shiaddress['city'].','.$shiaddress['state'].','.$shiaddress['country'].'- '.$shiaddress['post_code'].'
					</p>
				</div>
			</div>
			
			<div style="padding: 0px 30px;">
				<p style="text-align: left;text-align: left;border-bottom: 2px solid #727171;padding-bottom: 4px;"><strong>Item(s) in Your Order</strong></p>
				<table style="border-collapse: collapse;width: 100%;">';
			
				$pvalue = '0';
				$userid =  $this->session->userdata('userid');
				foreach($this->cart->contents() as $arrRowDeailts )  
				{
						
					$totalgst='0';
					$arrProddetails = $this->bilship_model->getproddetails($arrRowDeailts['id']);
					//print_r($arrRowDeailts);
					$arrData=array(
						'order_id'			=> $arrOrderId,
						'user_info_id'		=> $userid,
						'product_id'		=> $arrRowDeailts['id'],
						'order_item_code'	=> "",
						'order_item_name'	=> $arrRowDeailts['name'],
						'product_quantity'	=> $arrRowDeailts['qty'],
						'product_item_price'=> $arrRowDeailts['price'],
						 'size_id'			=> $arrRowDeailts['options']['size_id'],
						 'size_name'			=> $arrRowDeailts['options']['size_name'],
						// 'colour_id'			=> $arrRowDeailts['options']['colour_id'],
						// 'colour_name'		=> $arrRowDeailts['options']['colour_name'],
						 'base_image'		=> $arrRowDeailts['image'],
						'cdate'=> date('Y-m-d'),
					 );
					 
					$this->bilship_model->saveOrderFromCart($arrData);
                      $message .='<tr style="border-bottom: 2px solid #CCCECF;">
						<td style="width: 85px;padding-bottom: 10px;vertical-align: top;"><img src="'.$this->config->item('upload').'/products/small/'.$arrRowDeailts["image"].'" style="width:85px;height:97px;border: 2px solid gray;" /></td>
						<td style="text-align: left;vertical-align: top;padding-left: 15px;padding-bottom: 10px;">
							<p style="margin: 0;"><strong>'.$arrRowDeailts['name'].'</strong></p>
							<p style="margin: 0;"><span style="color:gray;"> <span style="color:gray;">Quantity:</span> '.$arrRowDeailts['qty'].'</p><br>
						</td>
						<td style="vertical-align: top;width: 150px;text-align: right;padding-bottom: 10px;">Rs.: '.number_format(($arrRowDeailts['price'] * $arrRowDeailts['qty']),2); 
						/* $message .='&nbsp; <del style="color:gray;">Rs.: 1599</del></td>';*/
					$message .='</tr>';
					$i++;
					$pvalue = ($pvalue +  (($arrRowDeailts['price']) * $arrRowDeailts['qty']));
					
					
				}
					$message .='<tr style="border-bottom: 2px solid #CCCECF;color: #808080;">
						<td style="text-align:left;" colspan="2">Price</td>
						<td style="text-align:right;">Rs.: '.number_format($pvalue,2).'</td>
					</tr>';
					
					if($coupancode != "")  {
					$message .='<tr style="border-bottom: 2px solid #CCCECF;color: #808080;">
						<td style="text-align:left;" colspan="2">Voucher Discount</td>
						<td style="text-align:right;">-Rs.: '.number_format($this->session->userdata('discount_amount'),2).'</td>
					</tr>';
					}
					
					if($this->session->userdata('shippingcost') != "0"){
					$message .='<tr style="color: #808080;">
						<td style="text-align:left;" colspan="2">Shipping</td>
						<td style="text-align:right;">+Rs.: '.number_format($this->session->userdata('shippingcost'),2).'</td>
					</tr>';
					}
					
					$message .='<tr style="border-bottom: 1px solid #000;border-top: 1px solid #000;font-weight: bold;">
						<td style="text-align:left;" colspan="2">Total</td>
						<td style="text-align:right;">Rs.: '.number_format($this->session->userdata('total_amount'),2).'</td>
					</tr>
				</table>
			</div>
			
	
			
		</div>
	</body>
</html>';
			
			$this->data['getuserdetail'] = $this->bilship_model->getuserdetail($this->session->userdata('userid'));
 			$this->session->set_flashdata('success_message','Your Order has been Placed successfully. Thank you.');	
			if($id == '1') {
				foreach($this->cart->contents() as $arrRowDeailts )  
				{
					$this->bilship_model->updatestock($arrRowDeailts['id'],$arrRowDeailts['qty']);
						$arrData1[]=array(
								'product_id'=> $arrRowDeailts['id'],
								'order_item_name'=> $arrRowDeailts['name'],
								'product_item_price'=> $arrRowDeailts['price'],
 							);		
				}
				
				$shiadd =$this->bilship_model->getorderadd($this->session->userdata('order_number'),$this->session->userdata('userid'));
				
				/*$content1['product_details']=$arrData1;
				$content1['shiaddress']=$shiadd;
				$content1['email']=$this->session->userdata('email');
				$content1['tottalproduct']=count($this->cart->contents());
				$content1['orderid']=$this->session->userdata('order_number');
				$content1['is_cod']=true;
				$content1['total_amount']=$this->session->userdata('total_amount');
				$this->shipment_delhivery($content1);*/
				
				$headers = "MIME-Version: 1.0" . "\r\n";
				$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
				
				// More headers
				$headers .= 'From: arthomeluxuryhomedecor.com <arthomeluxuryhomedecor@gmail.com>' . "\r\n";
				
						$to = $this->session->userdata('email');
						$subject  = 'Thank you for shopping with Arthome Decor'; 
						//$addcc = array('');
						$AddAttachment=array();
						// $this->mailsent($to,$subject,$message,$addcc,$AddAttachment);
						// echo $subject;
						// echo $message;
						// echo $headers;
						mail("arthomeluxuryhomedecor@gmail.com",$subject,$message,$headers);	
						mail($to,$subject,$message,$headers);
						// mail("himanshupatel7383@gmail.com",$subject,$message,$headers);
						// mail($to,$subject,$message,$headers);					

						// if($this->session->userdata("mobile") !="")
						// {
						// 	$mobile=$this->session->userdata("mobile");
						// 	$sms='Hi '.$this->session->userdata("fname").',Your order number '.$this->session->userdata("order_number").' has been successfully placed. It is expected to be delivered within 5-7 business days. Your delivery address is: '.$shiaddress['address1'].' ,'.$shiaddress['city'].','.$shiaddress['state'].','.$shiaddress['country'].'- '.$shiaddress['post_code'];
						// 	$this->sms($mobile,$sms);
						// }

			$this->cart->destroy();
			if($this->session->userdata('gest_login')==1)
			{
				$this->session->sess_destroy();  
			}
			redirect($this->config->item('base_url').'billship/thanks');
			}else{ 
				redirect($this->config->item('base_url').'billship/rozarpay');
			}
	}

	function rozarpay()	{	
		$data['err_msg'] = "";		
		$data['amount'] = ($this->session->userdata('total_amount') * 100);	
		$data['name']   = $this->session->userdata('name');	
		$data['email']  = $this->session->userdata("email");	
		$this->load->view('rozarpay.php',$data);
	}

	function rozarpayupdate($id)
	   {	
			$intOrderNumber  = $this->session->userdata('order_number');
			$data['payment_status'] ='Success';	
			$data['transactionid'] =$id;	
			$data['orderid'] = $intOrderNumber;	
			$this->bilship_model->rozarpayupdate($data);
			$this->success($intOrderNumber);
			//redirect($this->config->item('base_url').'billship/thanks/'.$intOrderNumber);	
		
		}
	
	/*paypal start*/
	function paypal(){

		 // Set variables for paypal form 
		 $returnURL = base_url().'paypal/success'; //payment success url 
		 $cancelURL = base_url().'paypal/cancel'; //payment cancel url 
		 $notifyURL = base_url().'paypal/ipn'; //ipn url 
		 $intOrderNumber=$this->bilship_model->getOrderNumber();
		 // Get product data from the database 
		 //$product = $this->product->getRows($id); 
		  
		 // Get current user ID from the session (optional) 
		 $userID = $this->session->userdata('userid'); 
		 $productname ="";
		 foreach($this->cart->contents() as $arrRowDeailts )  
				{
						
					$totalgst='0';
					$arrProddetails = $this->bilship_model->getproddetails($arrRowDeailts['id']);
					
					$productname .= $arrProddetails->name . ','; 
				}
		
				$productname = trim($productname, ',');    // remove trailing comma
		 
		
		 // Add fields to paypal form 
		 $this->paypal_lib->add_field('return', $returnURL); 
		 $this->paypal_lib->add_field('cancel_return', $cancelURL); 
		 $this->paypal_lib->add_field('notify_url', $notifyURL); 
		 $this->paypal_lib->add_field('item_name', $productname); 
		 $this->paypal_lib->add_field('custom', $userID); 
		 $this->paypal_lib->add_field('item_number',  $intOrderNumber); 
		 $this->paypal_lib->add_field('amount',  $this->session->userdata('total_amount')); 
		  
		 // Render paypal form 
		 $this->paypal_lib->paypal_auto_form(); 	
}
	function shipment_delhivery($content)
	{
		$codamount= '';
		$payment_mode ='Pre­paid';
		if(isset($content['is_cod']) && $content['is_cod']==true)
		{
			$codamount = $content['total_amount'];
			$payment_mode ='COD';
		}
		
		
				$qc[] = array(
						'color' 	=> '',
						'reason' 	=> '',
						'images' 	=> '',
						'count' 	=> '',
						'descr' 	=> '',
						'ean' 		=> '',
						'imei' 		=> '',
						'brand' 	=> '',
						'pcat' 		=> '',
						'si' 		=> '',
				);
					
									 
				$shipme[] = array(
								'waybill' 				=> '',
								'client' 				=> 'STATUS SURFACE',
								'name' 					=> $content['shiaddress']->first_name.', '.$content['shiaddress']->last_name,
								'order' 				=> $content['orderid'],
								'products_desc' 		=> '',
								'order_date' 			=> date("Y-m-d h:i:s"),
								'payment_mode' 			=> $payment_mode,/*  Pre­paid, COD, Pickup, REPL or Cash */
								'total_amount' 			=> $content['total_amount'],
								'cod_amount' 			=> $codamount,
								'weight' 				=> '100.0 gm',
								
								'add' 					=> $content['shiaddress']->address1.', '.$content['shiaddress']->address2,
								'city' 					=> $content['shiaddress']->city,
								 'state' 				=> $content['shiaddress']->state,
								'country' 				=> 'india',
								'phone' 				=> $content['shiaddress']->phone_number,
								'pin' 					=> $content['shiaddress']->post_code,
								
				                'tax_value' 			=> '',
								'consignee_gst_amount' 	=> '',
								'seller_tin' 			=> '',
								'integrated_gst_amount' => '',
								'ewbn' 					=> '',
								'seller_gst_amount' 	=> '',
								'seller_inv' 			=> '',
								'commodity_value' 		=> '',
								'return_state' 			=> '',
								'document_number' 		=> '',
								'od_distance' 			=> '',
								'consignee_gst_tin' 	=> '',
								'sales_tax_form_ack_no' => '',
								'document_type' 		=> '',
								'seller_gst_tin' 		=> '',
								'seller_cst' 			=> '',
								'seller_name' 			=> '',
								'return_city' 			=> '',
								'return_phone' 			=> '',
								'client_gst_tin' 		=> '',
								'qc' 					=> $qc,
								'product_quantity' 		=> '',
								'category_of_goods' 	=> '',
								'return_country' 		=> '',
								'shipment_width' 		=> '',
								'document_date' 		=> '',
								'taxable_amount' 		=> '',
								'hsn_code' 				=> '',
								'gst_cess_amount' 		=> '',
								'consignee_tin' 		=> '',
								'return_add' 			=> '',
								'seller_add' 			=> '',
								'return_pin' 			=> '',
								'extra_parameters' 		=> array(
																'return_reason' => '',
															 ),
								'return_name' 			=> '',
								'supply_sub_type' 		=> '',
								'quantity' 				=> '',
					);
			$data = array(
					'shipments' => $shipme,
					'pickup_location' => array(
									'city' 		=> 'Mumbai',
									'name' 		=> 'STATUS SURFACE',
									'pin' 		=> '400066',
									'country' 	=> 'India',
									'phone' 	=> '9920462079',
									'add' 		=> '108, Hariom Plaza, Near Omkareshwar Temple, Opp National Park, Borivali East',
									'state' 	=> 'Maharashtra',
								),			
					);
		   $post = json_encode($data);
		   header('Content-Type: application/json');
		   $ch = curl_init('https://track.delhivery.com/api/cmu/create.json'); 
		   curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json' , 'Authorization: Token af28250e38791afef0d5796eeecb9e03bc281b77')); 
		   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		   curl_setopt($ch, CURLOPT_POST, 1); 
		   curl_setopt($ch, CURLOPT_POSTFIELDS, 'format=json&data='.$post); 
		   curl_setopt($ch, CURLOPT_FOLLOWLOCATION, 1);
		   $result = curl_exec($ch); 
		   curl_close($ch); 
		   $returndata =  json_decode($result); 
		   if($returndata->success== true && isset($returndata->packages) && $returndata->packages !="" && count($returndata->packages) > 0)
		   {
						if(isset($returndata->packages[0]->status) && $returndata->packages[0]->status=='Success')
						{
							$ship['ShipmentId']  	= $returndata->packages[0]->waybill; 
							$ship['ShipmentLabel'] 	= '';	
							$response = $this->bilship_model->insert_shipment($ship,$content['orderid']);
						}
		   }
	}
	
	/* ccavanue Start */
	function payu() {
		$this->load->view('ccavanue/payment');	
	}
	function ccavanue() {
		$this->load->view('ccavanue/finalstep');	
	}
	function decrypt($encryptedText,$key)
	{
		$secretKey = $this->hextobin(md5($key));
		$initVector = pack("C*", 0x00, 0x01, 0x02, 0x03, 0x04, 0x05, 0x06, 0x07, 0x08, 0x09, 0x0a, 0x0b, 0x0c, 0x0d, 0x0e, 0x0f);
		$encryptedText=$this->hextobin($encryptedText);
	  	$openMode = mcrypt_module_open(MCRYPT_RIJNDAEL_128, '','cbc', '');
		mcrypt_generic_init($openMode, $secretKey, $initVector);
		$decryptedText = mdecrypt_generic($openMode, $encryptedText);
		$decryptedText = rtrim($decryptedText, "\0");
	 	mcrypt_generic_deinit($openMode);
		return $decryptedText;
		
	}
	function hextobin($hexString) 
   	 { 
        	$length = strlen($hexString); 
        	$binString="";   
        	$count=0; 
        	while($count<$length) 
        	{       
        	    $subString =substr($hexString,$count,2);           
        	    $packedString = pack("H*",$subString); 
        	    if ($count==0)
		    {
				$binString=$packedString;
		    } 
        	    
		    else 
		    {
				$binString.=$packedString;
		    } 
        	    
		    $count+=2; 
        	} 
  	        return $binString; 
    }
	/* ccavanue End */ 
	
	function success($order_id)
	{
		
			// $workingKey='1D1C1CD6947CCF792333F492A8E1B83D';
			// $encResponse=$_POST["encResp"]; 			
			// $rcvdString=$this->decrypt($encResponse,$workingKey);	
			
			// $decryptValues=explode('&',$rcvdString);
			// $dataSize=sizeof($decryptValues);
			
			$order_status="Success";
			$transactionid="";
			$response_message="";
			$payment_mode="";
			// for($i = 0; $i < $dataSize; $i++) 
			// {
			// 	$information=explode('=',$decryptValues[$i]);
			// 	if($i==3){
			// 		$order_status=$information[1];
			// 	}
			// 	if($i==1){
			// 		$transactionid=$information[1];
			// 	}
			// 	if($i==5){
			// 		$payment_mode=$information[1];
			// 	}
			// 	if($i==8)	{
			// 		$response_message=$information[1];
			// 	} 
			// }
					$updaterecord=array(
							'transactionid'=> $transactionid,
							'payment_status'=> $order_status,
							'order_status'=> 'P',
							'response_message'=> $response_message,
							'paymentmode'=> $payment_mode
						);
			$checktxnid = $this->bilship_model->check_txnid($order_id);
			$additionalamt = '0'; 
			
			if($checktxnid != ''){ 
					$this->bilship_model->updatepaymentstatus($order_id,$updaterecord['transactionid'],$updaterecord['payment_status'],$updaterecord['order_status'],$updaterecord['response_message']); 
					$productdetailmail = '';			
					$i=1;
					$shiaddress =$this->bilship_model->getorderadd($order_id,$this->session->userdata('userid'));
					
				$message ='';
				$message .='<!doctype html>
<html lang="en">
	<body style="margin: 0;font-family: Arial, Helvetica, sans-serif;">
		<div style="max-width:630px;margin: 0 auto;border: thin solid #f3f0f0;">
		<header style="text-align:center;">
		<a href="'.$this->config->item('base_url').'"><img style="max-width:100%;display: block;text-align:center;" src="'.$this->config->item('base_url_views').'images/logo/logo-1.png"></a>
	</header>
			<div style="background:#ababab;padding: 7% 8% 6%;">
				<p style="font-size: 17px;letter-spacing: 0.5px;text-align:center;line-height: 30px;color:#fff;margin:0;">
					Hi, Your order number <strong>'.$this->session->userdata('order_number').'</strong> has been<br>
					successfully placed.
				</p>
			</div>
			<img style="display:block;max-width:100%;" src="'.$this->config->item('base_url_views').'emailer/order-place/order_details.jpg">
			
			<div style="background:#EDEDED;padding: 20px 7%;font-size: 14px;text-align: left;">
				<div style="width:55%;background:#EDEDED;text-align: left;display: inline-block;margin-bottom: 10px;">
					<p style="margin:0">
						<strong>Order Details</strong><br>
						Order No.: '.$this->session->userdata('order_number').'<br><br>
						Payment Mode: ONLINE PAYMENT<br>
					</p>
				</div>
				<div style="width:44%;background:#EDEDED;text-align: left;display: inline-block;margin-bottom: 10px;">
					<p style="padding-left:7%;margin:0">
					<strong>Delivery Details</strong><br>
					'.$shiaddress->first_name.' '.$shiaddress->last_name.'<br>
					'.$shiaddress->address1.' ,'.$shiaddress->city.','.$shiaddress->state.','.$shiaddress->country.'- '.$shiaddress->post_code.'
					</p>
				</div>
			</div>
			
			<div style="padding: 0px 30px;">
				<p style="text-align: left;text-align: left;border-bottom: 2px solid #727171;padding-bottom: 4px;"><strong>Item(s) in Your Order</strong></p>
				<table style="border-collapse: collapse;width: 100%;">';
											$pvalue = '0';
				$userid =  $this->session->userdata('userid');
				foreach($this->cart->contents() as $arrRowDeailts )  
				{
							 $message .='<tr style="border-bottom: 2px solid #CCCECF;">
						<td style="width: 85px;padding-bottom: 10px;vertical-align: top;"><img src="'.$this->config->item('http_host').'upload/products/small/'.$arrRowDeailts['image'].'" style="width:85px;height:97px;border: 2px solid gray;" /></td>
						<td style="text-align: left;vertical-align: top;padding-left: 15px;padding-bottom: 10px;">
							<p style="margin: 0;"><strong>'.$arrRowDeailts['name'].'</strong></p>
							<p style="margin: 0;"><span style="color:gray;">Size:</span> '.$arrRowDeailts['options']['size_name'].' | <span style="color:gray;">Quantity:</span> '.$arrRowDeailts['qty'].'</p><br>
						</td>
						<td style="vertical-align: top;width: 150px;text-align: right;padding-bottom: 10px;">Rs.: '.number_format(($arrRowDeailts['price'] * $arrRowDeailts['qty']),2); 
						/* $message .='&nbsp; <del style="color:gray;">Rs.: 1599</del></td>';*/
					$message .='</tr>';
					$i++;
					$pvalue = ($pvalue +  (($arrRowDeailts['price']) * $arrRowDeailts['qty']));
					
					
				}
                      $message .='<tr style="border-bottom: 2px solid #CCCECF;color: #808080;">
						<td style="text-align:left;" colspan="2">Price</td>
						<td style="text-align:right;">Rs.: '.number_format($pvalue,2).'</td>
					</tr>';
					
					if($this->session->userdata('coupancode') != ""){
					$message .='<tr style="border-bottom: 2px solid #CCCECF;color: #808080;">
						<td style="text-align:left;" colspan="2">Voucher Discount</td>
						<td style="text-align:right;">-Rs.: '.number_format($this->session->userdata('discount_amount'),2).'</td>
					</tr>';
					}
					if($this->session->userdata('shippingcost') != "0"){
					$message .='<tr style="color: #808080;">
						<td style="text-align:left;" colspan="2">Shipping</td>
						<td style="text-align:right;">+Rs.: '.number_format($this->session->userdata('shippingcost'),2).'</td>
					</tr>';
					}
					$message .='<tr style="border-bottom: 1px solid #000;border-top: 1px solid #000;font-weight: bold;">
						<td style="text-align:left;" colspan="2">Total</td>
						<td style="text-align:right;">Rs.: '.number_format($this->session->userdata('total_amount'),2).'</td>
					</tr>
				</table>
			</div>
			
			
			
		</div>
	</body>
</html>';		
										$to = $this->session->userdata('email');
										 if($order_status == "Success") { 
											// $subject = "Thank you for shopping with speed of sound"; 
											// $to = $this->session->userdata('email');
											// $addcc = array('amvisolution@gmail.com');
											// $AddAttachment=array();
											// $this->mailsent($to,$subject,$message,$addcc,$AddAttachment);
											$headers = "MIME-Version: 1.0" . "\r\n";
											$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
											
											// More headers
											$headers .= 'From: arthomeluxuryhomedecor.com<arthomeluxuryhomedecor@gmail.com>' . "\r\n";
											
													// $to = $this->session->userdata('email');
													$subject  = 'Thank you for shopping with Arthome decor'; 
													//$addcc = array('');
													$AddAttachment=array();
													//$this->mailsent($to,$subject,$message,$addcc,$AddAttachment);
													// echo $subject;
													// echo $message;
													// echo $headers;
													mail("arthomeluxuryhomedecor@gmail.com",$subject,$message,$headers);	
													mail($to,$subject,$message,$headers);
											if($this->session->userdata("mobile") !="")
											{
												$mobile=$this->session->userdata("mobile");
												// $sms='Hi '.$this->session->userdata("fname").',Your order number '.$this->session->userdata("order_number").' has been successfully placed. It is expected to be delivered within 5-7 business days. Your delivery address is: '.$shiaddress->address1.' ,'.$shiaddress->city.','.$shiaddress->state.','.$shiaddress->country.'- '.$shiaddress->post_code;
												// $this->sms($mobile,$sms);
											}
										} 				
			} 
		
		if($order_status == "Success"){	
			foreach($this->cart->contents() as $arrRowDeailts )  
				{
					$this->bilship_model->updatestock($arrRowDeailts['options']['attribute_id'],$arrRowDeailts['qty']);
				}
				redirect($this->config->item('base_url').'Billship/thanks'); 	
		}else
		{
			redirect($this->config->item('base_url').'Billship/failure');			   
		}	
	}
	
	function thanks(){
		$data['err_msg'] = '';
		$this->cart->destroy();
		$this->session->unset_userdata('coupancode');
		$this->session->unset_userdata('coupancode');
		if($this->session->userdata('gest_login')==1)
			{
				$this->session->sess_destroy(); 
				redirect($this->config->item('base_url').'Billship/thanks');	
			}
		$data['message'] = 	"Thank you for Order. Your order will be delivered soon";
		$this->load->view('thankyou',$data);	
	}
	function failure()
	{
		$data['err_msg'] = '';
		$data['message'] = 	"Your Order has been FAILED.";
		$this->load->view('thankyou',$data);	
	}
	function mailsent($to,$subject,$message,$addcc,$AddAttachment)
	{
		error_reporting(E_STRICT);
        $mail             = new PHPMailer(true);
        $body             = $message;
        $mail->IsSMTP();
        $mail->SMTPAuth   = true;                  // enable SMTP authentication
        $mail->SMTPSecure = "ssl";                 // sets the prefix to the servier
        $mail->Host       = "smtp.gmail.com";      // sets GMAIL as the SMTP server
        $mail->Port       = 465;                   // set the SMTP port for the GMAIL server
        //$mail->SMTPDebug = 1;
        $mail->Username   = "amvi.himanshu@gmail.com";    // GMAIL username
        $mail->Password   = "amvi@123";     // GMAIL password
        $mail->From       = "statusquo.in";
        $mail->FromName   = "Status Quo";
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
	
	function sms($mobile,$message)
	{		
			  $curl = curl_init();
			  curl_setopt_array($curl, array(
			  CURLOPT_URL => "http://api.msg91.com/api/sendhttp.php?sender=MSGIND&route=4&mobiles=$mobile&authkey=173181AJs9dvKRsD59ae7972&country=91&message=$message",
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
	
function convert_number_to_words($number)
{
   
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary  = array(
        0                   => 'Zero',
        1                   => 'One',
        2                   => 'Two',
        3                   => 'Three',
        4                   => 'Four',
        5                   => 'Five',
        6                   => 'Six',
        7                   => 'Seven',
        8                   => 'Eight',
        9                   => 'Nine',
        10                  => 'Ten',
        11                  => 'Eleven',
        12                  => 'Twelve',
        13                  => 'Thirteen',
        14                  => 'Fourteen',
        15                  => 'Fifteen',
        16                  => 'Sixteen',
        17                  => 'Seventeen',
        18                  => 'Eighteen',
        19                  => 'Nineteen',
        20                  => 'Twenty',
        30                  => 'Thirty',
        40                  => 'Fourty',
        50                  => 'Fifty',
        60                  => 'Sixty',
        70                  => 'Seventy',
        80                  => 'Eighty',
        90                  => 'Ninety',
        100                 => 'Hundred',
        1000                => 'Thousand',
        1000000             => 'Million',
        1000000000          => 'Billion',
        1000000000000       => 'Trillion',
        1000000000000000    => 'Quadrillion',
        1000000000000000000 => 'Quintillion'
    );
   
    if (!is_numeric($number)) {
        return false;
    }
   
    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }

    if ($number < 0) {
        return $negative . $this->convert_number_to_words(abs($number));
    }
   
    $string = $fraction = null;
   
    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }
   
    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . $this->convert_number_to_words($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = $this->convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= $this->convert_number_to_words($remainder);
            }
            break;
    }
   
    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = array();
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }
   
    return $string;
		}
		
		
		
}