<?php
class Orders_model extends CI_Model
{
    private $data = array();

    public function __construct()
    {
        parent::__construct();
    }

 public function getOrders($order_id = '',$status ='')
    {
			$this->db->join('user','ci_orders.user_id = user.id', 'left');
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
							
		if ($status != '') {
            if($status == 'SUCCESS' OR $status == 'FAILED'){ 
				$this->db->where('ci_orders.payment_status',$status);
			}else{
				$this->db->where('ci_orders.order_status',$status);
			}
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
	public function getOrdersitem($order_id = '')
    {
         $this->db->where('order_id', $order_id);
        $result = $this->db->get('order_item')->result_array();

        if ($result != null) {
            return $result[0];
        }
        return null;
    }
	public function getamount($order_id)
    {
        $this->db->where('order_id = ',$order_id);
		$query = $this->db->get('ci_order_item');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->product_item_price;
			return $result;
		} else {
			return false;
		}
    }
	public function getpname($productid)
    {
        $this->db->where('product_id = ',$productid);
		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->product_name;
			return $result;
		} else {
			return false;
		}
    }
	public function product_image($productid)
    {
        $sql = "SELECT * FROM product_image where pid='".$productid."' and baseimage = 1 ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)	{
			$result = $query->row()->image;
			return $result;
		} else {
			return false;
		}
    }
	public function gift_image($productid)
    {
        $this->db->where('id = ',$productid);
		$query = $this->db->get('gift');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->image;
			return $result;
		} else {
			return false;
		}
    }
	public function getcityname($productid)
    {
        $this->db->where('city_id = ',$productid);
		$query = $this->db->get('city');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->city_name;
			return $result;
		} else {
			return false;
		}
    }
	
	public function getstatename($productid)
    {
        $this->db->where('sid = ',$productid);
		$query = $this->db->get('state');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->sname;
			return $result;
		} else {
			return false;
		}
    }
	
	
	public function getcountryname($productid)
    {
        $this->db->where('cid = ',$productid);
		$query = $this->db->get('country');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->countryname;
			return $result;
		} else {
			return false;
		}
    }
	
	
	 public function status($order_id, $order_status,$trackadd)
    {
		
		
		$data=array(
            'order_status'=>$order_status,
			 'trackadd'=>$trackadd,
			 'status_date'=>date('Y-m-d'),
            );
        $this->db->where('order_id',$order_id);
        
        if($this->db->update('ci_orders',$data))
			{
			return true;
			} 
			else 
			{
			return false;
			}
    }
    public function setOrderStatus($order_id, $order_status)
    {
        $this->db->set('payment_status', $order_status);
        $this->db->where('id', $order_id);
        $this->db->update('order');
        return $this->db->affected_rows();
    }

    public function changeItemStatus($order_item_id, $order_item_status)
    {
        $this->db->set('status', $order_item_status);
        $this->db->where('id', $order_item_id);
        $this->db->update('tbl_order_items');
        return $this->db->affected_rows();
    }
  
    
    #private functions
    private function getOrderAddress($user_id, $address_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('id', $address_id);
        $result = $this->db->get('tbl_address_book')->result_array();
        $address = $result[0];

        $this->db->where('city_id', $address['city']);
        $result = $this->db->get('city')->result_array();
        $address['city'] = $result[0]['city_name'];

        $this->db->where('sid', $address['state']);
        $result = $this->db->get('state')->result_array();
        $address['state'] = $result[0]['sname'];

        $this->db->where('cid', $address['country']);
        $result = $this->db->get('country')->result_array();
        $address['country'] = $result[0]['countryname'];

        $this->db->where('id', $address['pincode']);
        $result = $this->db->get('pincodedata')->result_array();
        $address['pincode'] = $result[0]['pincode'];

        return $address;
    }
	public function getmodelname($model)
    {
        $this->db->where('id = ',$model);
		$query = $this->db->get('model');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->name;
			return $result;
		} else {
			return "No Model";
		}
    }
	
	
	function  get_experiance_order()
	{
		$this->db->order_by("id", "desc");
		$query = $this->db->get('ci_orders_experiences');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	
	function  get_experiance_order_detail($id)
	{
		$this->db->where('id = ',$id);
		$query = $this->db->get('ci_orders_experiences');
		if ($query->num_rows() > 0)	{
			$result = $query->row();
			return $result;
		} else {
			return false;
		}
	}
	function  product_detail($id)
	{
		$this->db->where('id = ',$id);
		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->product_code;
			return $result;
		} else {
			return "-";
		}
	}
	public function cancel_product($order_item_id,$orderid)
	{
			$this->db->set('is_cancel',1);
			$this->db->where('order_item_id', $order_item_id);
			$this->db->update('ci_order_item');
			return $this->db->affected_rows();
	}
	public function cancel_ordertable($orderid,$total)
	{
		$query = "update ci_orders set order_total =".$total."+shippingcost,coup_name='',coupondiscount='',coupon_code='' where order_id = '".$orderid."'";
		$result = $this->db->query($query);
		return true;
	}
	
		function deletes($id) 
	{
 		$this->db->where('order_id = ',$id);
		if ($this->db->delete('ci_orders'))	{
			return true;
		} else {
			return false;
		}
	}
	
	function deletes_order_item($id) 
	{
 		$this->db->where('order_id = ',$id);
		if ($this->db->delete('ci_order_item'))	{
			return true;
		} else {
			return false;
		}
	}
	
	
		
	
	
}
