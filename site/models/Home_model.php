<?php
class Home_Model extends CI_Model 
{
	function __construct() 
	{
		parent::__construct();
	}

	function banner(){
		$sql = "SELECT * FROM banner order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function delete_address($id) 
	{
 		$this->db->where('id = ',$id);
		if ($this->db->delete('address_book'))	{
			return true;
		} else {
			return false;
		}
	}

	function remove_wishlist($id) 
	{
 		// $this->db->where('id = ',$id);
		 $sql = "DELETE  FROM wishlist where id  = '".$id."' and userid = '".$this->session->userdata('userid')."' ";	
		$query = $this->db->query($sql);
		
		// return true
	}

	function show_product_size($size_id,$product_id)
	{	
		
		$sql = "SELECT * FROM product_attribute where p_id  = '".$product_id."' and colour = '".$size_id."' ";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		} 
	}

	function product_attribute_table($id, $price)
	{
		$sql = "SELECT * FROM product_attribute where p_id ='".$id."' and price ='".$price."' ";
 		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}else{
			return false;
		}
	}

	function get_user_address($id)
	 {
		$strQuery="SELECT * from address_book where id = ".$id." and  user_id=".$this->session->userdata('userid')."";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->row(); 
			return  $arrRes;
		}
	}


	function all_product(){
		$sql = "SELECT * FROM product order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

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

	function home_product(){
		$sql = "SELECT * FROM product where set_home = 1 order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function category(){
		$sql = "SELECT * FROM category order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}
	
	function category_home_data(){
		 $sql = "SELECT * FROM category where set_home = 1 order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function get_categoryname($id)
	{
		$sql = "SELECT * FROM category where id='".$id."'";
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

	function all_brands(){
		$sql = "SELECT * FROM brand order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function product($id)
	{
		$sql = "SELECT * FROM product where page_url='".$id."'";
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

	function get_all_productimage($id)
	{
		$sql = "SELECT * FROM product_image where pid='".$id."' order by id desc ";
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


	function product_attribute($id)
	{
		$sql = "SELECT * FROM product_attribute where p_id='".$id."'";
 		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		}else{
			return false;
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

	function colorname($id)
	{
		$sql = "SELECT * FROM colour where id='".$id."'";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->colour;
			return $result;
		}else
		{
			return false;
		}
	}

	function get_brand_id($id)
	{
		$sql = "SELECT * FROM brand where page_url='".$id."'";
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

	function get_product_by_brand($id)
	{
		$sql = "SELECT * FROM product where brand_id='".$id."' order by id desc";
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

	function get_category_id($id)
	{
		$sql = "SELECT * FROM category where page_url='".$id."'";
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
	
	function get_product_by_category($id)
	{
		$sql = "SELECT * FROM product where FIND_IN_SET($id,category_id) order by id desc";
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

	function skin_type(){
		$sql = "SELECT * FROM colour order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function skin_concern(){
		$sql = "SELECT * FROM pincode order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function get_cate_name($id)
	{
 		
		$query = "SELECT * from category where id IN($id)";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}else
		{
			return false;
		}
	}

	function addtowishlistajax($id)
    	{
       	 $sql = "select * from wishlist where userid ='".$this->session->userdata('userid')."' and pid = '".$id."'";
		$query = $this->db->query($sql);
		//print_r($query);
		
		if ($query->num_rows() == 0)
		{
			 $sql = "INSERT INTO `wishlist` (`userid`, `pid`,`added_date`) VALUES ('".$this->session->userdata('userid')."', '".$id."','".date('Y-m-d')."');";
			 $query = $this->db->query($sql);
			 return '1';
		} else{
			return '0';
		}
	}

	function get_related_product_by_category($catid)
	{
		$sql = "SELECT * FROM product where id IN($catid) ";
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

	function checkemail($mobile, $email)
		{
			$sql = "select * from user where (email = '".$email."' ) or mobile = '".$mobile."' ";
			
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

	function add_user($content)
			{
			    $data['fname'] = $content['name'];
			    if ($content['email']) {
			     	$data['email'] = $content['email'];
			     } 
				 
				$data['password'] = $content['password'];
				$data['mobile'] = $content['mobile'];
				
				
				// $data['gest_user'] = $content['type'];
				
				$data['date_added'] = date('Y-m-d');
				$this->_data = $data;
				if ($this->db->insert('user', $this->_data))	
				{		
					return $this->db->insert_id();
				} 
				else
				{
					return false;
				}
			}

			public function checkLogin($data)
    	{
		$sql = "select * from user where (email = '".$data['email']."') AND password = '".$data['password']."' ";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return $result->result_array();
		} else {
			return "0";
		}
	}

	function userlogin($arrContent)
		{

			$sql = "select * from user where (email = '".$arrContent['email']."' ) AND password = '".$arrContent['password']."' ";
			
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

		function wishlist_productlist($id)
		{
			$sql = "SELECT * FROM product where id ='".$id."' order by id desc ";
			$query = $this->db->query($sql);
			if ($query->num_rows() > 0)
			{
				$result = $query->row();
				return $result;
			}else{
				return false;
			}
		}

		function product_size_by_price($price,$id)
	{
		$sql = "SELECT * FROM product_attribute where p_id='".$id."' and price='".$price."' ";
 		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->size;
			return $result;
		}else{
			return false;
		}
	}

	function best_selling_product(){
		$sql = "SELECT * FROM product where best_selling = 1 order by id DESC";
		$query=$this->db->query($sql);

		if($query->num_rows()>0)

		{
			$result= $query->result();
			return $result;
		}

		else

		{
			return false;
		}
	}

	function user_detail(){
		$sql = "SELECT * FROM user where id ='".$this->session->userdata('userid')."'";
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

	function my_booking($uid)
	{
		
		$sql = "select * from ci_orders where user_id = '".$uid."' and payment_status = 'Success' order by order_id DESC";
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

	function get_subtotal($order_id)
	{
		$this->db->where('order_id', $order_id);
		$item_list = $this->db->get('ci_order_item')->result_array();
		$total = 0;
		$additonal_cost = 0;
		foreach ($item_list as &$item) {
			$this->db->where('id', $item['product_id']);
			$product = $this->db->get('product')->result_array(); 
			$total += $item['product_item_price']*$item['product_quantity'];

		}	  
		return $total;
	}

	function update_profile($data)
	{
				$content['fname']  = $data['fname']; 
				$content['dob'] = $data['dob'];
				$content['mobile']  = $data['mobile'];	
				$this->db->where('id', $this->session->userdata('userid'));	
				  if ($this->db->update('user', $content))
					 {		
					return true;	
					}else{ 					  
					return false;	 
				}
					
	}

	function getadd($id)
	 {
		$strQuery="SELECT * from address_book where user_id=".$id."";
		$result = $this->db->query($strQuery);
		if($result->num_rows()>0)
		{
			 $arrRes=$result->result(); 
			return  $arrRes;
		}
	}

	function all_product_listing($skin_type , $skin_concern, $price,$search, $sort_bys, $price_range, $category, $brand, $best_sellings){
		//echo $sort_bys; 
		// $sql = "SELECT p.* FROM product p where p.id <> 0";
		$sql = "SELECT p.*,( select price from product_attribute where p_id = p.id order by price asc limit 1 ) as `minprice` from product p INNER JOIN product_attribute pa ON pa.p_id=p.id where p.id <> 0 ";

		if(!empty($search)){
			$sql .=" and p.name LIKE '%".$search."%' or p.search_tag LIKE '%".$search."%' ";
		}

		if(!empty($skin_type)){
			$skin_type    = implode(',',$skin_type);
			$sql .=" and p.skintype_id IN($skin_type)";
		}
		
		if(!empty($skin_concern)){
			$skin_concern    = implode(',',$skin_concern);
			$sql .=" and p.skinconcern_id IN($skin_concern)";
		}

		if(!empty($category)){
			// $skin_concern    = implode(',',$skin_concern);
			$sql .=" and FIND_IN_SET($category,p.category_id)";
		}

		if(!empty($brand)){
			// $skin_concern    = implode(',',$skin_concern);
			$sql .=" and p.brand_id = '".$brand."'";
		}

		if(!empty($best_sellings)){
			// $skin_concern    = implode(',',$skin_concern);
			$sql .=" and p.best_selling = 1 ";
		}

		if(!empty($price_range)){
			$price_rag= explode(",",$price_range);
			$sql .=" and ( ( select min(price) from product_attribute where p_id = p.id ) >= ".$price_rag[0]." AND ( select min(price) from product_attribute where p_id = p.id ) <= ".$price_rag[1]." ) "; 
		}
			
		$searchContent = $sort_bys !="";
		switch ($searchContent) {
			
			case $sort_bys == 'low-to-high':
				$sql .=  "Group by p.id order by `minprice` ASC";
				break;
			case $sort_bys == 'high_to_low':
				$sql .=  "Group by p.id order by `minprice` DESC";
				break;
			
			default:
			
					 $sql .=  "  Group by p.id ORDER BY id";	
									      
					 }	
									      

		$query=$this->db->query($sql);


		if($query->num_rows()>0)

		{

			$result= $query->result();

			return $result;

		}

		else

		{

			return false;

		}

	}

	function get_order_by_item($uid)
	{
		
		$sql = "select * from ci_order_item where order_id = '".$uid."' order by order_id DESC";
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

	function get_delivery_address($uid)
	{
		
		$sql = "select * from ci_shipping_address where order_id = '".$uid."' order by order_id DESC";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			return  $query->row(); 
			
		}
		else
		{
			return false;
		}
	}

	function get_order_status($uid)
	{
		
		$sql = "select * from ci_orders where order_id = '".$uid."' ";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			return  $query->row(); 
			
		}
		else
		{
			return false;
		}
	}

	function cms_detail($uid)
	{
		
		$sql = "select * from cms where id = '".$uid."' ";
		$query = $this->db->query($sql);
		if($query->num_rows() > 0)
		{
			return  $query->row(); 
			
		}
		else
		{
			return false;
		}
	}

	function checkemailadd($email)

		{

			$sql = "select * from user where email = '".$email."' ";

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

		function userdata_forgot($id)

		{

		$this->db->select('*');

		$this->db->where(array('email' => $id));

		$query = $this->db->get('user');



		if($query->num_rows() > 0)

		{

			$result = $query->row();

			return $result;

		}else{

				return false;

		}

		}

		function checkreview($data){
		
		$user = $this->session->userdata('userid');
		
		$productid = $data['productid'];
		
		$sql = "SELECT * FROM review_front where userid = '".$user."' and pid = '".$productid."'";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		} else
		{
			return false;
		}
	}

	function add_review($data)
	{
		$content['pid']  = $data['productid'];
		$content['user_name']  = $data['fname'];
		$content['comment']  = $data['review_msg'];
		$content['ratting']  = $data['ratting'];
		$content['userid']  = $this->session->userdata('userid');
		$content['added_date']  = date("Y-m-d");
		if ($this->db->insert('review_front',$content))
		{
			return true;	
		}else
		{
			return false;
		}
	}

	function get_reviewdata($id){
		
		$sql = "SELECT * FROM review_front where  pid = '".$id."' and status=1  ORDER by id DESC ";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		} else
		{
			return false;
		}
	}

	function get_system(){
		
		$sql = "SELECT * FROM other ";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		} else
		{
			return false;
		}
	}

	function super_deal(){
		
		$sql = "SELECT * FROM media order by id desc ";
		
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->result();
			return $result;
		} else
		{
			return false;
		}
	}

	public function checknewsletters($email)
    	{
		$sql = "select * from subscribe where email = '".$email."'";
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			return true;
		} else {
			return false;
		}
	}

	function addnewsletters($email) 
	{
		$contant['email']  = $email;
		$this->_data = $contant;
		if ($this->db->insert('subscribe', $this->_data)){
			return true;
		} else {
			return false;
		}		
	}

	
}