<?php
class Reports_management extends CI_Controller
{
    private $data = array();
    public function __construct()
    {
        parent::__construct();
        if ($this->session->userdata('adminId') == null) {
            redirect($this->config->item('base_url'));
        }
        parse_str($_SERVER['QUERY_STRING'], $_GET);
        $this->load->model('reports_management_model');
    }

    /*public function order()
    {
		$this->data['status'] = $this->input->post('status');
		$this->data['startdate'] = $this->input->post('startdate');
		$this->data['enddate'] = $this->input->post('enddate');
		
		
        $data = $this->reports_management_model->getOrders($id='',$this->data);
		$this->data['orders_list']=$data['order_list'];
		
		//print_r($this->data['orders_list']); die;
		
		$this->data['ordertotal']=$data['ordertotal'];
		$this->data['totalorder']=$data['totalorder'];
		
		$this->load->view('list_reports_sales', $this->data);
    }
	 */
	
	function order()
	{
		$this->load->library('pagination');
		$url_to_paging = $this->config->item('base_url');
		
		$config['base_url'] = $url_to_paging.'category/lists/';
		$config['per_page'] = '10000';
		$config['first_url']='0';
		$data = array();
		//using for searching data...
		$data['startdate'] = $this->input->post('startdate');
		$data['enddate'] = $this->input->post('enddate');
		$data['status'] = $this->input->post('status');
		
		$this->data['startdate'] = $this->input->post('startdate');
		$this->data['enddate'] = $this->input->post('enddate');
		$this->data['status'] = $this->input->post('status');
		
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$this->data['orders_list'] = $this->reports_management_model->getOrders($id='', $data);
		
		//$data['result'] = $return['result'];
		//$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
		$this->load->view('list_reports_sales', $this->data);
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

	function download_report()
	{
		$content['status'] = $this->input->post('status');
		$content['startdate'] = $this->input->post('startdate');
		$content['enddate'] = $this->input->post('enddate');
		$orders_list = $this->reports_management_model->getOrders($id='',$content);
		//$orders_list = $return['result'];
		//echo "<pre>"; print_r($orders_list); echo "</pre>";
		//exit;
		$output = 'Order Id,Order DATE,Customer Name,PAYMENT MODE,Amount,PAYMENT STATUS,ORDER STATUS';
		$output .="\n";
		if($orders_list != '' && count($orders_list) > 0) {
			$i=1;
		foreach ($orders_list as $key => $orders) {
			// $product_detail= $this->reports_management_model->product_detail($orders->product_id);
				 if($orders['order_status'] == 'P')
					{
						$order_status = 'Pending';					
					}
					else if($orders['order_status'] == 'K')
					{
					$order_status = 'Packed';	
					} 
					else if($orders['order_status'] == 'R')
					{
					$order_status = 'Processing';	
					} 
					else if($orders['order_status'] == 'S')
					{
					$order_status = 'Shipped';	
					}
					else if($orders['order_status'] == 'O')
					{
					$order_status = 'Out For Delivery';	
					}					
					else if($orders['order_status'] == 'D')
					{
					$order_status= 'Delivered';	
					}else  
					{
						$order_status = 'Canceled';	
					}
						
			
			//$product_item_price = number_format($orders->product_item_price);
			
			/*$product_code="-";
			$category_name="-";
			$subcategory_name="-";
			if($product_detail !="" ){
				if($product_detail->product_code !="")
				{
					$product_code = $product_detail->product_code;
				}
				$category_name = $product_detail->category_name;
				$subcategory_name = $product_detail->subcategory_name;
			}
			
			$order_date = strtotime( $orders->cdate );
			$mysqldate = date( 'Y-m-d', $order_date );
			$total = ($orders->product_item_price*$orders->product_quantity);*/
			$order_date = strtotime( $orders['cdate'] );
			 $mysqldate = date( 'F d, Y', $order_date );
			 if($orders['paymentmode'] == '1'){  
								$p_mode = 'Cash On Delivery';
							}elseif($orders['paymentmode'] == '2'){ 
								$p_mode =  'Online Payment'; 
							}
							
							if($orders['payment_status']=='-'){ $p_status = "Success"; }else{  $p_status = $orders['payment_status'];	 }
							$amount =number_format($orders['order_total']);
							
		$output .= '"'.$orders['order_id'].'","'.$mysqldate.'","'.$orders['user_name'].'","'.$p_mode.'","'.$amount.'","'.$p_status.'","'.$order_status.'"';  
		$output .="\n";
		$i++; }
		}

    
		$filename = "Sales-report.csv";
		header('Content-type: application/csv');
		header('Content-Disposition: attachment; filename='.$filename);
		echo $output;
		exit;	
		
	}
	
}
