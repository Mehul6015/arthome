<?php
class Account_model extends CI_Model 
{
	function __construct()
	{
		parent::__construct();
	}
	
	function getuserdata($uid)
	{	
		$sql = "SELECT * from user where id='".$uid."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
	}

	function my_booking($uid)
	{
		
		$sql = "select * from ci_orders where user_id = '".$uid."' order by order_id DESC";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			return  $query->result(); 
			
		}
		else
		{
			return false;
		}
	}

	function my_booking_by_date($uid, $sdate, $edate)
	{
		
		$sql = "select * from ci_orders where user_id = '".$uid."' and cdate >= '".$sdate."' and cdate <= '".$edate."' order by order_id DESC";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			return  $query->result(); 
			
		}
		else
		{
			return false;
		}
	}
	
	
	function order_detail($uid)
	{	
		$sql = "SELECT * from ci_orders where user_id='".$uid."' and order_status != 'D' and order_status != 'C'  and (payment_status='-' or payment_status='Success') order by order_id desc";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}
	function getOrders($orderid)
	{	
		$sql = "SELECT * from ci_order_item where order_id='".$orderid."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_blog()
	{	
		$sql = "SELECT * from blog order by id desc";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_mood()
	{	
		$sql = "SELECT * from mood ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_all_tracks()
	{	
		$artist = $this->session->userdata('userid');
		$sql = "SELECT * from product where artist_id = '".$artist."' ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_all_wishlist()
	{	
		$artist = $this->session->userdata('userid');
		$sql = "SELECT * from wishlist where userid = '".$artist."' ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_product($id)
	{	
		
		$sql = "SELECT * from product where id = '".$id."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
	}

	function add($content)
 	{	
 		// echo $this->session->userdata('userid'); exit();

		$L_strErrorMessage='';	
		// $data['type'] = $content['type'];
		$data['name'] = $content['name'];
		// $data['status'] = $content['status'];
		$data['category_id'] = $content['category_id'];
		$data['price'] = $content['price'];
		$data['description'] = $content['description'];
		
		
		// $data['meta_title'] = $content['meta_title'];
		// $data['meta_keyword'] = $content['meta_keyword'];
		 $data['meta_desc'] = $content['meta_desc'];
		 $data['mood'] = $content['mood'];
		 $data['album'] = $content['album'];
		$data['search_keywords'] = $content['search_keywords'];
		$data['artist_id'] = $this->session->userdata('userid');
		
		if($content['image']!='')
		{
			$data['image'] = $content['image'];
		}

		if($content['song_file']!='')
		{
			$data['song_file'] = $content['song_file'];
		}
		
		$this->_data = $data;
		if ($this->db->insert('product', $this->_data))
			{
				return true;
		 	}else
			{
				return false;
			}
	} 

	function edit($content, $tid)
 	{	
 		// echo $this->session->userdata('userid'); exit();

		$L_strErrorMessage='';	
		// $data['type'] = $content['type'];
		$data['name'] = $content['name'];
		// $data['status'] = $content['status'];
		$data['category_id'] = $content['category_id'];
		$data['price'] = $content['price'];
		$data['description'] = $content['description'];
		
		
		// $data['meta_title'] = $content['meta_title'];
		// $data['meta_keyword'] = $content['meta_keyword'];
		 $data['meta_desc'] = $content['meta_desc'];
		 $data['mood'] = $content['mood'];
		 $data['album'] = $content['album'];
		$data['search_keywords'] = $content['search_keywords'];
		$data['artist_id'] = $this->session->userdata('userid');
		
		if($content['image']!='')
		{
			$data['image'] = $content['image'];
		}

		if($content['song_file']!='')
		{
			$data['song_file'] = $content['song_file'];
		}
		
		$this->_data = $data;
		$this->db->where('id', $tid);
		if ($this->db->update('product', $this->_data))	{
			return true;
        } 
        else 
        {
			return false;
		}
	}

	function getAllCategory()
	{	
		$sql = "SELECT * from category ORDER BY id DESC";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function edit_user_profile($content) 
	{
						
		$data['fname'] = $content['name'];
		$data['mobile'] = $content['mobile'];
		$data['dob'] = $content['dob'];
		$data['address1'] = $content['address1'];
		$data['address2'] = $content['address2'];
		$data['country'] = $content['country'];
		$data['state'] = $content['state'];
		$data['city'] = $content['city'];
		
		$data['postcode'] = $content['postcode'];
		$data['twitter'] = $content['twitter'];
		$data['facebook'] = $content['facebook'];
		$data['instagram'] = $content['instagram'];
		$data['youtube'] = $content['youtube'];
		$data['linkdin'] = $content['linkdin'];
		$data['pinterest'] = $content['pinterest'];
		$data['paypalemail'] = $content['paypalemail'];
		$data['taxno'] = $content['taxno'];
		$data['about'] = $content['about'];

		
		if($content['image']!='')
		{
			$data['user_image'] = $content['image'];
		}

		$this->_data = $data;
		$this->db->where('id', $this->session->userdata('userid'));
		if ($this->db->update('user', $this->_data))	{
			return true;
        } 
        else 
        {
			return false;
		}
	}
	
	
	function order_detail_deliver($uid)
	{	
	
		//$sql = "SELECT * from ci_orders where `status_date` >= DATE_SUB(CURDATE(), INTERVAL 15 DAY) and user_id='".$uid."' and order_status = 'D' and order_status = 'C' and (payment_status='-' or payment_status='Success') order by order_id desc";
		$sql = "SELECT * from ci_orders  WHERE user_id='".$uid."' and order_status = 'D' OR order_status = 'C' and (payment_status='-' or payment_status='Success') order by order_id desc";
		//$sql = "SELECT c.*,ci.* from ci_orders as c
			//	LEFT JOIN ci_order_item as ci ON c.order_id=ci.order_id where `status_date` >= DATE_SUB(CURDATE(), INTERVAL 15 DAY) and c.user_id='".$uid."' and c.order_status = 'D' and ( ci.is_return = 0 AND ci.is_exchnage =0) and (c.paymentmode=1 or c.payment_status='Success') and ci.is_cancel = 0 order by c.order_id desc";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}
	
	function returnandexchange($uid)
	{	
		$sql = "SELECT c.*,ci.* from ci_orders as c
				LEFT JOIN ci_order_item as ci ON c.order_id=ci.order_id where c.user_id='".$uid."' and c.order_status = 'D' and ( ci.is_return = 1 OR ci.is_exchnage =1) and (c.paymentmode=1 or c.payment_status='Success') order by c.order_id desc";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}
	
	function order_product($uid)
	{	
		$sql = "SELECT * from ci_order_item where order_id='".$uid."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_all_sell_track($uid)
	{	
		$sql = "SELECT * from ci_order_item where product_id='".$uid."' order by order_item_id desc ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function get_date_by_sell_track($uid, $sdate, $edate)
	{	
		$sql = "SELECT * from ci_order_item where product_id='".$uid."' and cdate >= '".$sdate."' and cdate <= '".$edate."' order by order_item_id desc ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}

	function order_product_return($uid)
	{	
		$sql = "SELECT * from ci_order_item where order_id='".$uid."' and (is_return=1 or is_exchnage=1)";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}
	
	function order_product_item($id)
	{	
		$sql = "SELECT itm.*,u.email from ci_order_item as itm LEFT JOIN user as u ON u.id=itm.user_info_id where itm.order_item_id='".$id."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
	}
	
	
	
	
	function wishlist($uid)
	{	
		$sql = "SELECT p.*,w.id as wish_id,( select min(price) from product_attribute where p_id = p.id ) as `minprice`,IFNULL(im.image,'noimage.jpg') as base_image FROM product p LEFT JOIN product_image im ON im.pid=p.id and im.baseimage=1 INNER JOIN wishlist w on w.pid=p.id 
		where w.userid=".$uid." order by w.id desc";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}
	
	
	function update_address($data)
	{
			$content['add_first_name']  = $data['add_first_name']; 
			$content['add_last_name'] = $data['add_last_name'];
			$content['add_phone']  = $data['add_phone'];
			$content['add_email']  = $data['add_email'];
			$content['add_address']  = $data['add_address'];
			$content['add_country']  = $data['add_country'];
			$content['add_state']  = $data['add_state'];
			$content['add_city']  = $data['add_city'];			
			$content['add_pincode']  = $data['add_pincode'];
			
			$this->db->where('id', $this->session->userdata('userid'));	
			  if ($this->db->update('user', $content))
				  {		
			  return true;	
			  }else{ 	
			  return false;	 
			  }
					
	}
	function update_return_order($data)
	{
				$content['return_reasons']  = $data["return_reasons"];
				$content['return_comment']  = $data["return_comment"];
				$content['is_return']  = 1;
			
				$this->db->where('order_item_id',$data["return_id"]);	
					if($this->db->update('ci_order_item', $content))
					{		
						return true;	
					}else{ 	
						return false;	 
					}
					
	}
	function update_exchange_order($data)
	{
				$content['exchange_comment']  = $data["exchange_comment"];
				$content['size_exchnage']  = $data["size"];
				$content['is_exchnage']  = 1;
				$this->db->where('order_item_id',$data["exchange_id"]);	
					if($this->db->update('ci_order_item', $content))
					{		
						return true;	
					}else{ 	
						return false;	 
					}
					
	}
	
	function delete_wishlist($deleteid) {

		$query2 = "delete from wishlist where  pid = '".$deleteid."'  and userid = '".$this->session->userdata('userid')."'";
		$result2 = $this->db->query($query2);
	}
		
 		

	function delete_track($deleteid) {
		
 		$this->db->where('id = ',$deleteid);
		if ($this->db->delete('product'))	{
			return true;
		} else {
			return false;
		}
	}
	
	function productsize($id)
	{	
		$sql = "SELECT a.*,s.name,s.id as sizeid FROM product_attribute a LEFT JOIN ci_order_item it ON it.product_id=a.p_id LEFT JOIN size s ON s.id=a.size where it.order_item_id=".$id." and it.size_id != s.id GROUP by s.id";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}else
		{
			return false;
		}
	}
	
	
	function order_size($id)
	{	
		$sql = "SELECT * from size where id ='".$id."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->name;
			return $result;
		}
	}
	public function cancel_product($order_item_id,$orderid)
	{
			$this->db->set('is_cancel',1);
			$this->db->where('order_item_id', $order_item_id);
			$this->db->update('ci_order_item');
			return $this->db->affected_rows();

	}

	public function add_qty($order_item_id,$orderid) {		
		$sql = "select product_id, product_quantity, size_id, colour_id from ci_order_item where order_item_id = $order_item_id  AND order_id = $orderid";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0) {
			$product_quantity = $query->row()->product_quantity;
			$product_id = $query->row()->product_id;
			$sizeid = $query->row()->size_id;
			$colourid = $query->row()->colour_id;
			$sql1 = "select qty from product_attribute where p_id = $product_id  AND size = $sizeid AND colour = $colourid";
			$query1 = $this->db->query($sql1);
			if($query1->num_rows() > 0) {
				$qty = $query1->row()->qty;
				$updated_qty = $qty + $product_quantity;
				$query2 = "update product_attribute set qty = $updated_qty where p_id = $product_id  AND size = $sizeid AND colour = $colourid";
				$result2 = $this->db->query($query2);
				return true;
			} else {
				return false;
			}			
		}else {
			return false;
		}
	}

	public function cancel_ordertable($orderid,$total)
	{
		$query = "update ci_orders set order_total =".$total."+shippingcost,coup_name='',coupondiscount='',coupon_code='' where order_id = '".$orderid."'";
		$result = $this->db->query($query);
		return true;
	}
	
	public function product_image($productid)
    {
        $this->db->where('id = ',$productid);
		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->row()->image;
			return $result;
		} else {
			return false;
		}
    }
	
	function check_pass($password)
		{
			$sql = "SELECT * FROM user where password= '".$password."' AND id='".$this->session->userdata('userid')."' ";
			$query = $this->db->query($sql);
			if($query->num_rows() > 0)
			{
				return $query->row(); 
			}
			else
			{
				return false;
			}
		}
		function update_password($data)
	{
			$content['password']  = $data['new_password']; 
			// $content['confirm_password'] = $data['confirm_password'];
			
			$this->db->where('id', $this->session->userdata('userid'));	
			  if ($this->db->update('user', $content))
				  {		
			  return true;	
			  }else{ 	
			  return false;	 
			  }
					
	}

}
?>