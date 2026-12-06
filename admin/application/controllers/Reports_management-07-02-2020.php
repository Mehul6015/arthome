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
		
		$per_page = '1';
		$perpage = '3';
		//below is used in all perpose
		$return = $this->reports_management_model->lists($this->uri->segment(3), $data);
		
		$data['result'] = $return['result'];
		$config['total_rows'] = $return['count'];
		//echo "<pre>";print_r($data);break;
		$this->pagination->initialize($config);
		$this->load->view('list_reports_sales', $data);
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
		$return = $this->reports_management_model->lists($this->uri->segment(3),$content);
		$orders_list = $return['result'];
		$output = 'Bill No,DATE,Customer Name,PRODUCT NAME,PRODUCT CODE,CATEGORY,SUB CATEGORY,COLOR,SIZE,MRP,TOTAL';
		$output .="\n";
		if($orders_list != '' && count($orders_list) > 0) {
			$i=1;
		foreach($orders_list as $orders) {
			 $product_detail= $this->reports_management_model->product_detail($orders->product_id);
				if($orders->status == 'P')
					{
						$flage =  'Pending';					
					}
						else if($orders->status == 'R')
					{
						$flage =  'Processing';	
					} 
						else if($orders->status == 'S')
					{
						$flage =  'Shipped';	
					} 
						else if($orders->status == 'D')
					{
						$flage =  'Delivered';	
					} else 
					{
						$flage =  'Canceled';	
					}
			
			$product_item_price = number_format($orders->product_item_price);
			
			$product_code="-";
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
			$total = ($orders->product_item_price*$orders->product_quantity);
		$output .= '"'.$orders->order_id.'","'.$mysqldate.'","'.$orders->user_name.'","'.$orders->order_item_name.'","'.$product_code.'","'.$category_name.'","'.$subcategory_name.'","'.$orders->colour_name.'","'.$orders->size_name.'","'.$orders->product_item_price.'","'.$total.'"';  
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
