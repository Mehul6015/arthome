<?php
class Cart_model extends CI_Model 
{
	function __construct()
	{
		parent::__construct();
	}

	function show_product_size($size_id,$product_id)
	{	
		
		$sql = "SELECT * FROM product_attribute where p_id  = '".$product_id."' and colour = '".$size_id."' ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		} 
	}

	function show_price_pro($size_id,$product_id,$color)
	{	
		
		$sql = "SELECT * FROM product_attribute where p_id  = '".$product_id."' and size = '".$size_id."' and colour = '".$color."' ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		} 
	}

	function sizename($id)
	{
		$sql = "SELECT * FROM size where id='".$id."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->name;
			return $result;
		}else
		{
			return false;
		}
	}

	function get_productimage($id)
	{
		$sql = "SELECT * FROM product_image where pid='".$id."' and baseimage = 1 ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}else
		{
			return false;
		}
	}

	function get_image_from_color($color,$pid)
	{
		$sql = "SELECT * FROM product_image where pid='".$pid."' and backimage = '".$color."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}else
		{
			return false;
		}
	}

	function product_minprice($id)
	{
		$sql = "SELECT min(price) as product_minprice FROM product_attribute where p_id='".$id."'";
 		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->product_minprice;
			return $result;
		}else{
			return false;
		}
	}

	function get_wishlist()
	{
		$sql = "SELECT * FROM wishlist where userid ='".$this->session->userdata('userid')."' order by id desc ";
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
	
	function show_price_inner($color_id,$size_id,$product_id)
	{	
		
		$sql = "SELECT * FROM product_attribute where p_id  = ".$product_id." and size = ".$size_id." and colour = ".$color_id."";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->price;
			return $result;
		} 
	}
	
	function show_color($id,$product_id)
	{
		$sql = "SELECT c.* FROM product_attribute as p LEFT JOIN colour as c ON c.id=p.colour where p.p_id  = ".$product_id." and p.size = ".$id." group by c.id ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		} 
	}
	
	function checkpincode($pincode)
	{
		$sql = "SELECT * FROM pincode where pincode =".$pincode." ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			return 1;
		}else
		{
			return 0;
		} 
	}
	function get_size($id)
	{ 
		$sql = "SELECT * from size where id = ".$id." ";
 		$query = $this->db->query($sql); 
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->name;
			return $result;
		}else{
			return false;
		}
	}
	
	function getcolour_name($id)
	{ 
	
	    $sql = "SELECT * from colour where id = '".$id."' ";
 		$query = $this->db->query($sql); 
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->colour;
			return $result;
		}
		else
		{
			return false;
		} 
	}
	function show_stock($size_id,$product_id)
	{
		$sql = "SELECT * FROM product_attribute where p_id  = ".$product_id." and size = ".$size_id;
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		} 
	}
	function minprice($product_id)
	{

		$sql = "SELECT min(price) as price FROM product_attribute where p_id  = '".$product_id."' ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->price;
			return $result;
		} 
	}
	function minstock($product_id)
	{
		$sql = "SELECT *,min(price) as price FROM product_attribute where p_id  = ".$product_id." ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		} 
	}
	
	function prodetails($id)
	{
		$sql = "SELECT * from product where id=".$id." ";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
	}
	
	function checkstock($id)
	{
		$sql = "SELECT * FROM product_attribute where id  = ".$id." ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		} 
	}
	function selectcoupancode($id){
		$sql = "SELECT * FROM tbl_coupan where start_date <= '".date("Y-m-d")."' and end_date >= '".date("Y-m-d")."' and code='".$id."' and enabled =1";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}else
		{
			return false;
		}
	}
	function genre_pro_count($id){
		$sql = "SELECT count(id) as totalgenre,name FROM product where category_id = $id";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->row();
			return $result;
		}

		else

		{
			return false;
		}
	}
	function sos_artist_detail($id){
		$sql = "SELECT * FROM user where id =$id";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->row();
			return $result;
		}

		else

		{
			return false;
		}
	}
	function selectcoupan(){
		$sql = "SELECT * FROM tbl_coupan where start_date <= '".date("Y-m-d")."' and end_date >= '".date("Y-m-d")."' and enabled =1 and display_front=1";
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
	
	function checkemail($email)
		{
			$this->db->select('user.id,user.email');
			$this->db->where(array('email' => $email,'gest_user' =>0));
			$query = $this->db->get('user');
			if($query->num_rows() > 0)
			{
				return $query->row(); 
			}
			else
			{
				return false;
			}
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
	function getcoupon_order($code)
	{	
		$sql = "SELECT * from ci_orders where coupon_code='".$code."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{	
			$result = $query->num_rows();
			return $result;
		}else
		{
			return 0;
		}
	}
	function getcoupon_order_user($code,$userid)
	{	
		$sql = "SELECT * from ci_orders where coupon_code='".$code."' and user_id='".$userid."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{	
			$result = $query->num_rows();
			return $result;
		}else
		{
			return 0;
		}
	}
	function getsystmdata($id)
	{	
		$sql = "SELECT * from system where id='".$id."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{	
			$result = $query->row();
			return $result;
		}else
		{
			return false;
		}
	}
	
	function build_sorter($key)
	{
			/*return function ($a, $b) use ($key) {
				return strnatcmp($a[$key], $b[$key]);
			};*/
	}
	function category_name($id)
	{	
		$sql = "SELECT * from category where id='".$id."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{	
			$result = $query->row()->name;
			return $result;
		}else
		{
			return false;
		}
	}
	function checkpincode_checkout($pincode,$payment_method)
	{
		if($payment_method == 1)
		{
			$is_cashon = 'and is_cashon !=1';
		}else
		{
			$is_cashon = '';
		}
		$sql = "SELECT * FROM pincode where pincode =".$pincode." ".$is_cashon;	
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			return 1;
		}else
		{
			return 0;
		} 
	}
	
}
?>