<?php
class Reports_management_model extends CI_Model
{
    private $data = array();

    public function __construct()
    {
        parent::__construct();
    }

 public function getOrders($order_id = '',$content,$status ='')
    {
			/*$this->db->join('user','ci_orders.user_id = user.id', 'left');
			$this->db->join('ci_shipping_address','ci_orders.order_id = ci_shipping_address.order_id', 'left');
			$this->db->select('user.email as user_email');
			$this->db->select('user.fname as user_name');
			$this->db->select('user.mobile as user_mobile');
			$this->db->select('user.lname as lname');
			$this->db->select('ci_orders.*');
			$this->db->select('ci_shipping_address.*');
		 
        if ($order_id != '') {
            $this->db->where('ci_orders.order_id', $order_id);
							}
							
		if ($content['status'] != '') {
				$this->db->where('ci_orders.order_status',$content['status']);	
		}				
		if ($content['startdate'] != ''){
				$this->db->where("DATE(`ci_orders`.`cdate`) >= '".date('Y-m-d',strtotime($content['startdate']))."' ");	
		}

		if ($content['enddate'] != ''){
				$this->db->where("DATE(`ci_orders`.`cdate`) <= '".date('Y-m-d',strtotime($content['enddate']))."' ");
		}			
		
		
        $this->db->order_by('ci_orders.order_id', 'DESC');
        $order_list = $this->db->get('ci_orders')->result_array();
		$ordertotal=0;
		$totalorder=0;
        foreach ($order_list as &$order) {
            $this->db->where('order_id', $order['order_id']);
            $item_list = $this->db->get('ci_order_item')->result_array();
            $total = 0;
            $additonal_cost = 0;
            foreach ($item_list as &$item) {
                $this->db->where('id', $item['product_id']);
                $product = $this->db->get('product')->result_array(); 
                $total += $item['product_item_price']*$item['product_quantity'];
            }
			$order['items'] = $item_list;
            $order['sub_total'] = $total;
			$ordertotal += $order['order_total'];
			$totalorder++;
        }
		$data['ordertotal']=$ordertotal;
		$data['order_list']=$order_list;
		$data['totalorder']=$totalorder;
		
        return $data;*/
		$this->db->join('user','ci_orders.user_id = user.id', 'left');
			$this->db->join('ci_shipping_address','ci_orders.order_id = ci_shipping_address.order_id', 'left');
			$this->db->select('user.email as user_email');
			$this->db->select('user.fname as user_name');
			$this->db->select('user.mobile as user_mobile');
			$this->db->select('user.lname as lname');
			$this->db->select('ci_orders.*');
			$this->db->select('ci_shipping_address.*');
	//		$this->db->where('ci_orders.payment_status',"Success");
			$this->db->where("(ci_orders.payment_status='Success' OR ci_orders.payment_status='-')", NULL, FALSE);
//			$this->db->where('ci_orders.payment_status',"-");
			$this->db->where('ci_orders.order_status !=',"C");
		 
        if ($order_id != '') {
            $this->db->where('ci_orders.order_id', $order_id);
			}
							
							
		if($content['status'] != '') 
		{
			$this->db->where('ci_orders.order_status' , $content['status']); 
		}
		
		if($content['startdate'] != '') 
		{
			$this->db->where('ci_orders.cdate >=' , date('Y-m-d',strtotime($content['startdate'])));
		}
		
		if($content['enddate'] != '') 
		{
			$this->db->where('ci_orders.cdate <=' , date('Y-m-d',strtotime($content['enddate'])));
			
		}
							
        $this->db->order_by('ci_orders.order_id', 'DESC');
        $order_list = $this->db->get('ci_orders')->result_array();
			

        foreach ($order_list as &$order) {
            $this->db->where('order_id', $order['order_id']);
            $item_list = $this->db->get('ci_order_item')->result_array();
            $total = 0;
            $additonal_cost = 0;
            foreach ($item_list as &$item) {
                $this->db->where('id', $item['product_id']);
                $product = $this->db->get('product')->result_array(); 
				// if($item['is_cancel']==0)
				// 	{
						$total += $item['product_item_price']*$item['product_quantity'];
					// }
				//$item['product_name'] = $product[0];
				 
				//$pname=$product['product_name']; 
            }
          
			$order['items'] = $item_list;
            $order['sub_total'] = $total;
			
        }
		
        return $order_list;
    }
	
	
	
	function lists($offset, $content) 
	{
		
		if($offset == '')
		{
			$offset = '0';
		}
		
		$sql = "SELECT iteam.*,us.fname as user_name,ord.order_status as status FROM ci_order_item iteam
		
		LEFT JOIN user as us ON us.id=iteam.user_info_id
		
		LEFT JOIN ci_orders as ord ON ord.order_id=iteam.order_id
		
 		where iteam.order_item_id <> 0 and ord.payment_status = 'Success' ";
		
		
		if($content['status'] != '') 
		{
			$sql .=	" AND  (ord.order_status = '".$content['status']."' ) "; 
		}
		
		if($content['startdate'] != '') 
		{
			$sql .=	" AND  (iteam.cdate >= '".date('Y-m-d',strtotime($content['startdate']))."' ) "; 
		}
		
		if($content['enddate'] != '') 
		{
			$sql .=	" AND  (iteam.cdate <= '".date('Y-m-d',strtotime($content['enddate']))."' ) "; 
		}
	
		/*
		if ($content['enddate'] != ''){
				$this->db->where("DATE(`ci_orders`.`cdate`) <= '".date('Y-m-d',strtotime($content['enddate']))."' ");
		}	
		*/
		
			$sql .=	"  order by iteam.order_item_id desc";
		
		
		//echo $sql; die;
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT iteam.*,us.fname as user_name,ord.order_status as status FROM ci_order_item iteam
		
		LEFT JOIN user as us ON us.id=iteam.user_info_id
		
		LEFT JOIN ci_orders as ord ON ord.order_id=iteam.order_id
		
 		where iteam.order_item_id <> 0 and ord.payment_status = 'Success' ";
		
		if($content['status'] != '') 
		{
			$sql_count .=	" AND  (ord.order_status = '".$content['status']."' ) "; 
		}
		
		if($content['startdate'] != '') 
		{
			$sql_count .=	" AND  (iteam.cdate >= '".date('Y-m-d',strtotime($content['startdate']))."' ) "; 
		}
		
		if($content['enddate'] != '') 
		{
			$sql_count .=	" AND  (iteam.cdate <= '".date('Y-m-d',strtotime($content['enddate']))."' ) "; 
		}
	
		
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	function  product_detail($id)
	{
		$sql = "SELECT p.*,c.name as category_name,sc.name as subcategory_name FROM product p
		LEFT JOIN category as c ON c.id=p.category_id
		LEFT JOIN subcategory as sc ON sc.id=p.subcatefory_id
 		where p.id=$id";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)	{
			$result = $query->row();
			return $result;
		} else {
			return false;
		}
	}
	
	
}
