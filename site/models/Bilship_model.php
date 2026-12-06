<?php
class Bilship_model extends CI_Model
{
	 
	function __construct()
	{
		parent::__construct();
	}

	function getOrderNumber()
	{
		$strQuery="SELECT MAX(order_id) AS lastOrderNumber FROM ci_orders";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			$arrRes=$result->result_array(); 
			return $arrRes[0]['lastOrderNumber']+1;
		}
	}
	function add_billaddress($user_id,$data) 
	{							
		$content['first_name']  = $data['first_name'];
		$content['last_name']  = $data['last_name'];
		$content['address1']  = $data['address1'];
		$content['address2']  = $data['address2'];
		$content['city']  = $data['city']; 	
		$content['post_code']  =$data['post_code'];		
		$content['country']  =$data['country'];
		 $content['state']  =$data['state'];
		$content['phone_number']  =$data['phone_number'];
		$content['email_address']  =$data['email_address'];
		$content['user_id']  = $user_id;
		$this->_data = $content;
		if ($this->db->insert('address_book',$this->_data))
		{
			$last=$this->db->insert_id();
			return $last;
		}
		else
		{
		   return false;
		} 
		   
	}
	function getadd($id)
	 {
		$strQuery="SELECT * from address_book where id=".$id."";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}
	
	function rozarpayupdate($content) {		
		$data['transactionid']  = $content['transactionid'];	
		$data['payment_status'] = $content['payment_status'];	
		$this->_data = $data;	
		$this->db->where('order_id', $content['orderid']);
		if ($this->db->update('ci_orders', $this->_data))	{	
			return true;	
		} else {			
			return false;		
		}
	 }
	
	function addaddress($user_id,$data) 
	{						
		$content['first_name']  = $data['first_name'];
		$content['last_name']  = $data['last_name'];
		$content['company']  = $data['company'];
		$content['address1']  = $data['address1'];
		$content['address2']  = $data['address2'];
		$content['city']  = $data['city']; 	
		$content['post_code']  =$data['post_code'];		
		$content['country']  =$data['country'];
		 $content['state']  =$data['state'];
		$content['phone_number']  =$data['phone_number'];
		$content['email_address']  =$data['email_address'];								
								
		$content['bill_first_name']  = $data['bill_first_name'];
		$content['bill_last_name']  = $data['bill_last_name'];
		$content['bill_address1']  = $data['bill_address1'];
		$content['bill_city']  = $data['bill_city']; 	
		$content['bill_post_code']  =$data['bill_post_code'];		
		$content['bill_country']  =$data['bill_country'];
		 $content['bill_state']  =$data['bill_state'];
		$content['bill_phone_number']  =$data['bill_phone_number'];
		$content['bill_email_address']  =$data['bill_email_address'];
		
		$content['user_id']  = $user_id;
		$content['order_id'] = $this->session->userdata('order_number');
		$this->_data = $content;
		if ($this->db->insert('ci_shipping_address',$this->_data))
		{
			return true;
		}
		 else
		 {
		   return false;
		  } 
		   
	}
	
	function saveOrderInDatabase($arrData,$intOrderID)
	{
		$this->db->insert('ci_orders',$arrData);
		$intOrderID=$this->db->insert_id();
		return $intOrderID;
	}
	function getproddetails($arrProddetails)
	 {
		$strQuery="SELECT p.*,( select min(price) from product_attribute where p_id = p.id ) as `minprice`,IFNULL(im.image,'noimage.jpg') as base_image FROM product p LEFT JOIN product_image im ON im.pid=p.id and im.baseimage=1 where p.id=$arrProddetails";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}
	
	function saveOrderFromCart($arrData)
	{
		if($this->db->insert('ci_order_item',$arrData))
		{ 
			return true;
		}
		else
		{
			return false;
		}
	}
	function getuserdetail($id)
	 {
		$strQuery="SELECT * from user where id=".$id."";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}
	function defultaddress($id)
	 {
		$strQuery="SELECT * from ci_shipping_address where user_id =".$id." and order_id=".$this->session->userdata('order_number');
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}
	
	function updateOrderDetails($arrData)
	{
		$this->db->where('order_id',$arrData['order_id']);
		if($this->db->update('ci_orders',$arrData))
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	function updatestock($attribute_id,$qty)
	{
			$sql = "Update product_attribute set qty = qty - ".$qty."  where id = '".$attribute_id."'";
			$query = $this->db->query($sql);
	}
	
	function check_txnid($id)
	{
		$sql = "select * from ci_orders where  order_id ='".$id."'";
		 	
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->row()->transactionid; 
		}
		else
		{
			return false;
		}
	}
	function updatepaymentstatus($order_id,$txnid, $payment_status,$order_status,$response_message) 
	{
		$data['transactionid'] = $txnid;
		$data['payment_status'] = $payment_status;
		$data['order_status'] = $order_status;
		$this->_data = $data;
		$this->db->where('order_id', $order_id);
		if ($this->db->update('ci_orders', $this->_data))	{
			return true;
		} else {
			return false;
		}
	}
	
	function getorderadd($orderid,$userid)
	{
		$strQuery="SELECT * from ci_shipping_address where order_id=".$orderid." and  user_id = ".$userid." ";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
		
	}
	
	
 /* my add function */	
	
	
	function getadd_bill($id)
	 {
		$strQuery="SELECT * from address_book where id=".$id."";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}
	
	
	function proimage($product_id)
	{	
		$sql = "SELECT * from product_image where product_id=".$product_id." and baseimage='1'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->image;
			return $result;
		}
	}

	
	function add_user($data) 
	{							
		$content['fname']  = $data['first_name'];
		$content['lname']   = $data['last_name'];
		$content['mobile']=$data['phone_number'];
		$content['email']  =$data['email_address'];
		$content['password']  ='123456';
		
		$content['add_first_name']  = $data['first_name'];
		$content['add_last_name']   = $data['last_name'];
		$content['add_phone']=$data['phone_number'];
		$content['add_email']  =$data['email_address'];
		$content['add_address']    = $data['address1'];
		$content['add_city ']  		= $data['city']; 	
		$content['add_pincode']   = $data['post_code'];		
		$content['add_country']  	= $data['country'];
		// $content['add_state']  		= $data['state'];
		$content['gest_user']  		= 1; 
		$this->_data = $content;
		if ($this->db->insert('user',$this->_data))
		{
			$last=$this->db->insert_id();
			return $last;
		}
		else
		{
		   return false;
		}    
	}
	function get_user($id)
	 {
		$strQuery="SELECT * from user where id=".$id."";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}
	function checkemail($email)
		{
			$this->db->select('user.id,user.email');
			$this->db->where(array('email' => $email,'gest_user' =>1));
			$query = $this->db->get('user');
			if($query->num_rows() > 0)
			{
				return $query->row()->id; 
			}else
			{
				return false;
			}
		}
	function insert_shipment($ship,$orderid)
	{
			$sql = "Update ci_orders set ShipmentId = '".$ship['ShipmentId']."',ShipmentLabel = '".$ship['ShipmentLabel']."'  where order_id = '".$orderid."'";
			$query = $this->db->query($sql);
	}	
}  