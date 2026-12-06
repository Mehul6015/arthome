<?php
class User_model extends Model
{
	function user_model()
	{
		parent::model();
	}
	
	function mylastaddress($id){
		$sql = "Select * from ci_ship_address where cus_id = '".$id."' order by id desc limit 0,1";
		
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
	}

	function adduserexternal($data){
		$this->db->select(' ci_registration.* ');
		$this->db->where(array('email' => $data['txtemail'],'deleted' => "0"));
		$query = $this->db->get('ci_registration');

		if($query->num_rows() > 0)
		{
			return $query->row(); 
		}
		else
		{
			$content['fname'] = $data['txtname'];
			$content['email'] = $data['txtemail'];
			$content['pass'] = $data['password'];
			$content['facebook'] = '1';
	 		$content['added_date'] = date('Y-m-d H:i:s');
			$this->db->insert('ci_registration',$content);
			$id = $this->db->insert_id();

			$this->db->select(' ci_registration.* ');
			$this->db->where(array('id' => $id,'deleted' => "0"));
			$query = $this->db->get('ci_registration');
			return $query->row(); 
		}
	}

	function adduser($data)
	{
		//print_r($data);die;
		$content['fname'] = $data['txtname'];
		$content['email'] = $data['txtemail'];
		$content['pass'] = $data['txtpassword'];
		//$content['mobile'] = $data['mobile'];
		//$content['captcha'] = $data['captcha'];
		//$content['country'] = $data['country'];
 		$content['added_date'] = date('Y-m-d H:i:s');
		$this->db->insert('ci_registration',$content);
		return $this->db->insert_id();
	}
	
	function addtestimonails($data){
		$content['keyword'] = $data['message'];
		$content['user_id'] = $data['userid'];
		$content['added_date'] = $data['addeddate'];
		$content['fname'] = $this->session->userdata('fname');
	
		$this->db->insert('testimonails',$content);
		return $this->db->insert_id();
	}
	
	
	function updateuser($data){
			 
			$content['pass'] = $data['password'];
				
			$this->db->where('id', $this->session->userdata('cust'));
			return $this->db->update('ci_registration',$content);
	}

	function checkvalidemail($arrContent){
			$this->db->select(' ci_registration.id,ci_registration.email ');
			$this->db->where(array('email' => $arrContent['txtemail'],'deleted' => "0"));
			$query = $this->db->get('ci_registration');
			if($query->num_rows() > 0)
			{
				return $query->row(); 
			}
			else
			{
				return false;
			}
	}

	function userdetails($id)
	{
		$sql = "select * from ci_registration where id = '".$id."'";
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

function subscribeorderdetails($id)
	{
		$sql = "select * from ci_subscribe_order where is_active = 1 and user_id = '".$id."' order by order_id DESC ";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
	}
	function userbyemail($id)
	{
		$sql = "select * from ci_registration where email = '".$id."'";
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
	function userfacebook($data)
	{
		//print_r($data);die();
		$content['email'] = $data['email'];
		$content['fname']    = $data['name'];
		//$content['birthdate'] = $data['birthdate'];
		$content['pass'] = time();
		$content['mobile'] = $data['mobile'];
		$content['added_date'] = date('Y-m-d H:i:s');
		 
		$this->db->insert('ci_registration',$content);
		return $this->db->insert_id();
	}
	function orderdetails($id)
	{
		//$sql = "select * from ci_orders where user_id = '".$id."' AND order_status = 'C' order by order_id desc";
		$sql = "select * from ci_orders where user_id = '".$id."' order by order_id desc";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
	}
	function gettotalorderitem($id)
	{
		//$sql = "select * from ci_orders where user_id = '".$id."' AND order_status = 'C' order by order_id desc";
		$sql = "select * from ci_order_item where order_id = '".$id."' ";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->num_rows(); 
		}
		else
		{
			return false;
		}
	}
	function mywishlist($id){
		$sql = "select w.* from wishlist w
			where w.userid = '".$id."'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
	}
	function myfeedback($id){
		$sql = "select w.*, c.title from feedback w
		        left join ci_product c ON c.product_id = w.pid
			    where w.userid = '".$id."'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
	}

	function allproduct($id){
		$sql = "select c.* from ci_orders w
		        left join ci_order_item c ON c.order_id = w.order_number
			    where w.user_id = '".$id."' order by c.order_id desc";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
	}
	function product_image($id){
		$sql = "select * from  tbl_product_image where pid = '".$id."' and baseimage='1'";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result->image;
		}
		else
		{
			return false;
		}

	}
	function product_feedback($pid,$userid,$orderid){
		$sql = "select * from feedback where userid = '".$userid."' and pid='".$pid."' and orderid='".$orderid."'";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
		else
		{
			return false;
		}

	}
	function myreviews($id){
		$sql = "select * from review where userid = '".$id."'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
				return $query->result();
		}
		else
		{
			return false;
		}

	}
	
	function countryname($id){
		$sql = "select * from country1 where id = '".$id."'";
		$query = $this->db->query($sql);
		return $query->row()->countryname; 
   	}

	function allcountry(){
		$sql = "select * from country1 where exlude  = 0 order by countryname asc";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
 	}

	function listfeedback(){
		$sql = "select f.*, p.title,p.producturl, u.fname, c.countryname from feedback f 
				inner join ci_product p ON p.product_id = f.pid
				inner join ci_registration u ON u.id = f.userid
				left join country1 c ON c.id = u.country
		        where f.status  = 1 order by f.id desc";

		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			return $query->result(); 
		}
		else
		{
			return false;
		}
	}

	function removewishlist($id){
		$sql = "Delete from wishlist where id = '".$id."' limit 1";
		$query = $this->db->query($sql);
	}
	
	function add_feedback($contant) 
	{
		
		$data['userid']  = $this->session->userdata('cust');
		//$data['country']  = $contant['country'];
		//$data['name']  = $contant['name'];
		$data['rating']  = $contant['ratting'];
		$data['message'] = $contant['comment'];
		$data['addeddate'] = $contant['added_date'];
		$data['orderid'] = $contant['orderid'];
		$data['pid'] = $contant['pid'];
		$this->_data = $data;
		if ($this->db->insert('feedback', $this->_data))	{
			return true;
		} else {
			return false;
		}
	}
	function producturl($pid){
		$sql = "SELECT * FROM  ci_product where product_id = '".$pid."'";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result->producturl;
		}
	}
	
	function getallproductsize($id){
	$sql = "SELECT * FROM add_prod_price where pid='".$id."' ";
		
		$query = $this->db->query($sql);

		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}
	}
	

}
