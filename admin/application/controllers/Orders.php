<?php
class Orders extends CI_Controller
{
    private $data = array();
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('adminId') == null) {
            redirect($this->config->item('base_url'));
        }
        parse_str($_SERVER['QUERY_STRING'], $_GET);
        $this->load->model('orders_model');
    }

    public function lists($status='')
    {
        $this->data['orders_list'] = $this->orders_model->getOrders($id='',$status);
        $this->load->view('list_order', $this->data);
    }

	
	  public function lists_experiance()
    {
        $this->data['get_experiance_order'] = $this->orders_model->get_experiance_order();
        $this->load->view('list_experiance_order', $this->data);
    }
	
	
	public function view_experiance_orders($order_id)
    {
		$data['order'] = $this->orders_model->get_experiance_order_detail($order_id);
		
        $this->load->view('view_experiance_orders', $data);
    }
	
    public function detail($order_id)
    {
		$order = $this->orders_model->getOrders($order_id);
		$this->data['order'] = $order[0];
		$this->data['totol_words'] = $this->convert_number_to_words(round($order[0]['order_total']));
        $this->load->view('view_orders', $this->data);
    }
	public function Invoice($order_id)
	{
		$order = $this->orders_model->getOrders($order_id);
		$this->data['order'] = $order[0];
		$this->data['totol_words'] = $this->convert_number_to_words(round($order[0]['order_total']));
		  
        $this->load->view('view_invoice', $this->data);
	}
	public function packing_slip()
	{
		 $this->load->view('packing_slip');
	}
   function changeStatusmail($orderid)
   {
		$status=$this->input->post("status");
		$trackadd=$this->input->post("tracking");
		
	   	if($request=$this->orders_model->status($orderid,$status,$trackadd))
		{
				$order1 = $this->orders_model->getOrders($orderid);
				$data["order"]=$order1[0];
				
				if($status=='S'){	
						$message =  $this->load->view('emailer/order-shipped/index.php',$data,true);
				}
				if($status=='D'){	
						$message =  $this->load->view('emailer/order-delivered/index.php',$data,true);	
				}
				if($status=='C'){	
						$message =  $this->load->view('emailer/order-cancelled/index.php',$data,true);	
				}	
				
				
 					
				/* $productdetailmail = '';	
				$i=1;
				$productdetailmail .= "<table cellpadding='5' style='border-top:2px solid #000;width: 600px;text-align: center;'>";
				$productdetailmail .= "<tr>
							<th>Sr.No</th>
							<th>Product Name</th>
							<th>Quantity</th>
							<th>Price</th> 
							<th>Total</th> 	
							</tr>";
				$pvalue = '0';
			
				foreach($order['items'] as $items)  
				{
					
					$productdetailmail .= " 
						<tr>
							<td>".$i."</td>
							<td>".$items['order_item_name']."</td>
							<td>".$items['product_quantity']."</td>
							<td> ".number_format($items['product_item_price'])."</td>";

						
					$i++;
					$pvalue=($pvalue+(($items['product_item_price'])*$items['product_quantity']));
					$productdetailmail .= " 
					<td> ".number_format(($items['product_item_price']) * $items['product_quantity'])."</td>";
					$productdetailmail .= "</tr>
					";	
				}
		
				$productdetailmail .= "</table></br></br>";	

				$message = '<div style="width:600px; height:auto; margin:0 auto;">
				<img src="'.$this->config->item('base_url_views').'images/logo/logo.jpg" style="height:auto; margin-left:170px;">
					<p>Hello '.$order['user_name'].',</p>';
					
				if($status=='P'){	
				$message .= '<p>Your Order No '.$orderid.' is being processed. Your Tracking Detail is '.$trackadd.'</p>';
				}
				if($status=='S'){	
				$message .= '<p>Your Order No '.$orderid.' is being Shipped. Your Tracking Detail is '.$trackadd.'</p>';
				}
				if($status=='D'){	
				$message .= '<p>Your Order No '.$orderid.' is being Delivered. Your Tracking Detail is '.$trackadd.'</p>';
				}
				if($status=='C'){	
				$message .= '<p>Your Order No '.$orderid.' is being Canceled. Your Tracking Detail is '.$trackadd.'</p>';
				}	
				$message .= '<p> Order ID: '.$orderid.'</p>';
				
				$message .= $productdetailmail; 
				$message .= "  
				</br></br>								
				<table align='right'> 		 	 
				<tr><td>Sub Total Amount: </td><td>".number_format($pvalue)."</td></tr>";
				if($order['coupondiscount'] !='' && $order['coupondiscount'] != '0'){
					$message .= "<tr><td>Coupon Discount: </td><td>".number_format($order['coupondiscount'])."</td></tr>";
				}
				$message .= "<tr><td>Total Amount: </td><td>".number_format($order['order_total'])."</td></tr>";
				
				$message .= '</table> ';	 
				$message .= "<table> 
					<tr>
				</br></br></br></br></br>
					<td>						
					<table> 
						<th align='left'>Shipping Address: </th>
						<tr><td><b>Name</b> : ".$order['user_name']." </td></tr>
						<tr><td>".$order['address1'].",</td></tr>
						<tr><td> ".$order['city'].",</td></tr>
						<tr><td> ".$order['state']."-".$order['post_code'].",</td></tr>
						<tr><td> ".$order['country'].".</td></tr>
						<tr><td>Mo - ".$order['phone_number']."</td></tr>
						
					</table>
					</td>
				</tr>
				</table>";
			
			$message .='
			</div>					 
			</div>'; */
				
			$to=$data["order"]["user_email"];
			
			if($status=='P'){	
					$subject  = 'Pending Order';
				}
			/*if($status=='S'){	
					$subject  = 'Shipped Order';
					if($data["order"]["user_mobile"] !="")
					{
						$mobile = $data["order"]["user_mobile"];
						$sms='Hi '.$data["order"]["user_name"].', your product has been shipped. You will receive your product within 5-7 business days.';
						$this->sms($mobile,$sms);
					}
				}
			if($status=='D'){	
					$subject  = 'Delivered Order';
					if($data["order"]["user_mobile"] !="")
					{
						$mobile = $data["order"]["user_mobile"];
						$sms='Hi '.$data["order"]["user_name"].', your product has been delivered. We hope you enjoyed shopping with us. Continue your shopping with latest collection @ Our Shop www.earthwear.in';
						$this->sms($mobile,$sms);
					}
				}
			if($status=='C'){	
			$subject  = 'Canceled Order ';
						if($data["order"]["user_mobile"] !="")
						{
							$mobile = $data["order"]["user_mobile"];
							$sms='Hi '.$data["order"]["user_name"].', your product has been Canceled.';
							$this->sms($mobile,$sms);
						}
				}
				*/

				
			if($status =='S' || $status =='D' || $status =='C'){
						
				$subject = "Your order status updated";
			$headers  = 'MIME-Version: 1.0' . "\r\n";
			$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
			$headers .= 'From: arthomeluxuryhomedecor.com <arthomeluxuryhomedecor@gmail.com>' . "\r\n" .
						'Reply-To: arthomeluxuryhomedecor@gmail.com' . "\r\n" .
						'X-Mailer: PHP/' . phpversion();
			mail($to, $subject, $message, $headers);
			mail('arthomeluxuryhomedecor@gmail.com', $subject, $message, $headers);
				
				
			}	
 			$this->session->set_flashdata('L_strErrorMessage','Your Order Status Update  successfully.');
			}
			else
			{
				$this->session->set_flashdata('flashError','Some Errors prevented from Adding!!!!');
			}
	   //redirect($this->config->item('base_url').'orders/lists');
	   redirect($this->config->item('base_url').'orders/detail/'.$orderid);
	   
   }
    public function changeStatus()
    {
        $order_id     = $this->input->get('order_id');
        $order_status = $this->input->get('order_status');
        $order        = $this->orders_model->setOrderStatus($order_id, $order_status);
        echo $order;
    }
  
    public function changeItemStatus()
    {
        $order_item_id      = $this->input->get('order_item_id');
        $order_item_status  = $this->input->get('order_item_status');
        $order_item         = $this->orders_model->changeItemStatus($order_item_id, $order_item_status);
        echo $order_item;
    }
	public function cancel_product($order_item_id,$orderid)
	{
		$this->orders_model->cancel_product($order_item_id,$orderid);
		$order1 = $this->orders_model->getOrders($orderid);
		$total=0;
		foreach ($order1[0]['items'] as $item) {
			if($item['is_cancel']==0)
			{
				$total += $item['product_item_price']*$item['product_quantity'];
			}
		}
		$this->orders_model->cancel_ordertable($orderid,$total);
		$this->session->set_flashdata('L_strErrorMessage','Product Canceled successfully.');
		redirect($this->config->item('base_url').'orders/detail/'.$orderid);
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

function deleteOrders()
	{
		if(isset($_POST['selected']) && count($_POST['selected']) > 0) {
			foreach($_POST['selected'] as $selCheck) {
				if($this->orders_model->deletes($selCheck) && $this->orders_model->deletes_order_item($selCheck)) {
					$this->session->set_flashdata('L_strErrorMessage','Order Deleted Successfully!!!!');
				}  
				else 
				{
						$this->session->set_flashdata('flashError','Some Errors prevented from Deleting!!!!');
						exit;
				}
			}
		}
		redirect($this->config->item('base_url').'orders/lists');
	}
/*function sms($mobile,$message)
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
	}	*/
}