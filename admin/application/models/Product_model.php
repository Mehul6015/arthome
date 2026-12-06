<?php
	class Product_model extends CI_Model {
	private $_data = array();
	function __construct() {
		parent::__construct();
	}
	
	  function lists($num, $offset, $content) 
	{
		
		if($offset == '')
		{
			$offset = '0';
		}
		
		$sql = "SELECT * FROM product where id <> 0 ";
		
		if($num!='' || $offset!='')
			{
				$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
			}
			
		 
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT * FROM product  WHERE id <> 0";
	 
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result_array();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	
	 function lists1($num, $offset, $content) 
	{
		
		if($offset == '')
		{
			$offset = '0';
		}
		
		$sql = "SELECT pro.*,attr.size as size_name FROM product pro 
		LEFT JOIN product_attribute attr ON attr.p_id = pro.id 
		where attr.qty <= 5  ";
		
		if($num!='' || $offset!='')
			{
				$sql .=	"  order by pro.id desc limit ".$offset." , ".$num." ";
			}
			
		 
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT pro.*,attr.size as size_name FROM product pro 
		LEFT JOIN product_attribute attr ON attr.p_id = pro.id 
		where attr.qty <= 5 ";
	 
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result_array();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	
	
function add($content)
 	{	
		$L_strErrorMessage='';	
		$data['name'] = $content['name'];
		$data['product_code'] = $content['product_code'];
		if($content['category_id']!='')	
		{	
			$data['category_id']    = implode(',',$content['category_id']);	
		}
		if($content['product_id']!='')	
		{	
			$data['product_id']    = implode(',',$content['product_id']);	
		}
		// if($content['skintype_id']!='')	
		// {	
		// 	$data['skintype_id']    = implode(',',$content['skintype_id']);	
		// }
		// if($content['skinconcern_id']!='')	
		// {	
		// 	$data['skinconcern_id']    = implode(',',$content['skinconcern_id']);	
		// }
		$data['page_url'] = $content['page_url'];
		$data['description'] = $content['description'];
		$data['gst'] = $content['gst'];
		// $data['craft_description']=$content['craft_description'];
		$data['search_tag']=$content['search_tag'];
		// $data['meta_title'] = $content['meta_title'];
		// $data['meta_keyword'] = $content['meta_keyword'];
		// $data['meta_desc'] = $content['meta_desc'];
		// $data['search_keywords'] = $content['search_keywords'];
		// $data['brand_id'] = $content['brand_id'];
		// if($content['customization']==1){
		// 	$data['customization']=$content['customization'];
		// } else {
		// 	$data['customization'] = 0;
		// }
		
		// $data['customization_name_prize'] = $content['customization_name_prize'];
		// $data['customization_design_prize']=$content['customization_design_prize'];
		
		$data['discount'] = $content['discount'];
		// $data['item_length']=$content['item_length'];
		// $data['item_width'] = $content['item_width'];
		// $data['item_height']=$content['item_height'];
		// $data['item_weight_gram'] = $content['item_weight_gram'];
		// $data['item_pck_length']=$content['item_pck_length'];
		// $data['item_pck_width'] = $content['item_pck_width'];
		// $data['item_pck_height']=$content['item_pck_height'];
		// $data['package_gram'] = $content['package_gram'];
		// $data['material']=$content['material'];
		// $data['no_of_item'] = $content['no_of_item'];
		// $data['no_of_piece']=$content['no_of_piece'];
		// $data['item_per_inner_pack'] = $content['item_per_inner_pack'];
		// $data['inner_pack_per_master']=$content['inner_pack_per_master'];
		// $data['no_of_boxes'] = $content['no_of_boxes'];
		// $data['bullet_points']=$content['bullet_points'];
		// $data['warranty_desc']=$content['warranty_desc'];
		// if($content['image'] !="")
		// {
		// 	$data['image'] = $content['image'];
		// }
		
		$this->_data = $data;
		if ($this->db->insert('product', $this->_data))
			{
				$id = $this->db->insert_id();
		
			if(count($_POST['size']) > 0 && $_POST['size']!='')
			{  
					for($i=0;$i<count($_POST['size']);$i++) {
					
							$content1['p_id']   = $id; 
							$content1['size']   = $_POST['size'][$i];
							$content1['colour']   = $_POST['colour'][$i];
							$content1['price']  = $_POST['price'][$i];
							$content1['qty']    = $_POST['qty'][$i];
							$content1['item_length']=$_POST['item_length'][$i];
							$content1['item_width'] = $_POST['item_width'][$i];
							$content1['item_height']=$_POST['item_height'][$i];
							$content1['item_weight_gram'] = $_POST['item_weight_gram'][$i];
							$content1['item_pck_length']=$_POST['item_pck_length'][$i];
							$content1['item_pck_width'] = $_POST['item_pck_width'][$i];
							$content1['item_pck_height']=$_POST['item_pck_height'][$i];
							$content1['package_gram'] = $_POST['package_gram'][$i];
							$content1['material']=$_POST['material'][$i];
							$content1['no_of_item'] = $_POST['no_of_item'][$i];
							$content1['no_of_piece']=$_POST['no_of_piece'][$i];
							$content1['item_per_inner_pack'] = $_POST['item_per_inner_pack'][$i];
							$content1['inner_pack_per_master']=$_POST['inner_pack_per_master'][$i];
							$content1['no_of_boxes'] = $_POST['no_of_boxes'][$i];
							// $content1['bullet_points']=$_POST['bullet_points'][$i];
							$this->insert_attribute($content1);
					}	
			}
			
			return $id;
		 	}else
			{
				return false;
			}
	}   
		
		
		  
	  function insert_attribute($content)  
		{
		$data['p_id']=$content['p_id'];
		$data['size']  = $content['size'];	
		$data['colour']  = $content['colour'];
		$data['price'] = $content['price'];
		$data['qty'] = $content['qty'];
		$data['item_length']=$content['item_length'];
		$data['item_width'] = $content['item_width'];
		$data['item_height']=$content['item_height'];
		$data['item_weight_gram'] = $content['item_weight_gram'];
		$data['item_pck_length']=$content['item_pck_length'];
		$data['item_pck_width'] = $content['item_pck_width'];
		$data['item_pck_height']=$content['item_pck_height'];
		$data['package_gram'] = $content['package_gram'];
		$data['material']=$content['material'];
		$data['no_of_item'] = $content['no_of_item'];
		$data['no_of_piece']=$content['no_of_piece'];
		// $data['item_per_inner_pack'] = $content['item_per_inner_pack'];
		// $data['inner_pack_per_master']=$content['inner_pack_per_master'];
		$data['no_of_boxes'] = $content['no_of_boxes'];
		// $data['bullet_points']=$content['bullet_points'];
		$this->_data = $data;
		if ($this->db->insert('product_attribute', $this->_data))	
		{
			return true;
		} 
		else 
		{
			return false;
		}
	}
	
	 function alldata($table_name)
		{
			$query = $this->db->get($table_name);
			if ($query->num_rows() > 0)	{
				$result = $query->result();
				return $result;
			} else {
				return false;
			}
		}	
		
	function category($id)
	{
		$this->db->where('group_id = ',$id);
 		$query = $this->db->get('category');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}	
	function subcategory($id)
	{
		$this->db->where('category_id = ',$id);
 		$query = $this->db->get('subcategory');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}	
	function get($id){
		$this->db->where('id = ',$id);
		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}	
		
		
		
	function coupanattr($id){
		
			$query = "SELECT * from tbl_coupan where id= '".$id."'";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}
	}
	
	
	function delete_sizechart($id){
		
		$query = "update product set chart_image = '' where id= '".$id."'";
		$result = $this->db->query($query);
		
		if ($result > 0)
		{
			
			return $result;
		}
	}
	 
	
	function edit($id, $content) 
	{
						
		$data['name'] = $content['name'];
		$data['product_code'] = $content['product_code'];
		if($content['category_id']!='')	
		{	
			$data['category_id']    = implode(',',$content['category_id']);	
		}
		if($content['product_id']!='')	
		{	
			$data['product_id']    = implode(',',$content['product_id']);	
		}
		// if($content['skintype_id']!='')	
		// {	
		// 	$data['skintype_id']    = implode(',',$content['skintype_id']);	
		// }
		// if($content['skinconcern_id']!='')	
		// {	
		// 	$data['skinconcern_id']    = implode(',',$content['skinconcern_id']);	
		// }
		$data['page_url'] = $content['page_url'];
		$data['description'] = $content['description'];
		$data['gst'] = $content['gst'];
		// $data['craft_description']=$content['craft_description'];
		// $data['brand_id'] = $content['brand_id'];
		$data['search_tag']=$content['search_tag'];
		// if($content['customization']==1){
		// 	$data['customization']=$content['customization'];
		// } else {
		// 	$data['customization'] = 0;
		// }
		// $data['customization_name_prize'] = $content['customization_name_prize'];
		// $data['customization_design_prize']=$content['customization_design_prize'];
		$data['typeofbottle'] = $content['typeofbottle'];
		$data['texture']=$content['texture'];
		
		// $data['meta_title'] = $content['meta_title'];
		// $data['meta_keyword'] = $content['meta_keyword'];
		// $data['meta_desc'] = $content['meta_desc'];
		// $data['search_keywords'] = $content['search_keywords'];
		$data['discount'] = $content['discount'];
		// $data['item_length']=$content['item_length'];
		// $data['item_width'] = $content['item_width'];
		// $data['item_height']=$content['item_height'];
		// $data['item_weight_gram'] = $content['item_weight_gram'];
		// $data['item_pck_length']=$content['item_pck_length'];
		// $data['item_pck_width'] = $content['item_pck_width'];
		// $data['item_pck_height']=$content['item_pck_height'];
		// $data['package_gram'] = $content['package_gram'];
		// $data['material']=$content['material'];
		// $data['no_of_item'] = $content['no_of_item'];
		// $data['no_of_piece']=$content['no_of_piece'];
		// $data['item_per_inner_pack'] = $content['item_per_inner_pack'];
		// $data['inner_pack_per_master']=$content['inner_pack_per_master'];
		// $data['no_of_boxes'] = $content['no_of_boxes'];
		// $data['bullet_points']=$content['bullet_points'];
		// $data['warranty_desc']=$content['warranty_desc'];
		// if($content['image'] !="")
		// {
		// 	$data['image'] = $content['image'];
		// }

		
		$this->_data = $data;
		$this->db->where('id', $id);
		if ($this->db->update('product', $this->_data))	{
			
			
			
			if($_POST['size1'] !='' && count($_POST['size1']) > 0 )
			{  
		
		
					for($i=0;$i<count($_POST['size1']);$i++) {
					
					if($_POST['size1'][$i] !='' )
					{
							$content2['p_id']   = $id; 
							$content2['price']   = $_POST['price1'][$i];
							$content2['colour']   = $_POST['colour1'][$i];
							$content2['size'] = $_POST['size1'][$i];
							$content2['qty'] = $_POST['qty1'][$i];
							$content2['item_length']=$_POST['item_length1'][$i];
							$content2['item_width'] = $_POST['item_width1'][$i];
							$content2['item_height']=$_POST['item_height1'][$i];
							$content2['item_weight_gram'] = $_POST['item_weight_gram1'][$i];
							$content2['item_pck_length']=$_POST['item_pck_length1'][$i];
							$content2['item_pck_width'] = $_POST['item_pck_width1'][$i];
							$content2['item_pck_height']=$_POST['item_pck_height1'][$i];
							$content2['package_gram'] = $_POST['package_gram1'][$i];
							$content2['material']=$_POST['material1'][$i];
							$content2['no_of_item'] = $_POST['no_of_item1'][$i];
							$content2['no_of_piece']=$_POST['no_of_piece1'][$i];
							// $content2['item_per_inner_pack'] = $_POST['item_per_inner_pack1'][$i];
							// $content2['inner_pack_per_master']=$_POST['inner_pack_per_master1'][$i];
							$content2['no_of_boxes'] = $_POST['no_of_boxes1'][$i];
							// $content2['bullet_points']=$_POST['bullet_points1'][$i];
							$this->insert_attribute($content2);
					}
					}	
			}
			
			if(count($_POST['sizeu']) > 0 && $_POST['sizeu']!='' )
			{  	 
					for($i=0;$i<count($_POST['sizeu']);$i++) 
					{ 
				
							$content1['p_id']   = $id; 
							$content1['sizeu']   =$_POST['sizeu'][$i];
							$content1['colouru']   = $_POST['colouru'][$i];
							$content1['priceu'] = $_POST['priceu'][$i];
							$content1['qtyu'] = $_POST['qtyu'][$i];
							$content1['item_lengthu']=$_POST['item_lengthu'][$i];
							$content1['item_widthu'] = $_POST['item_widthu'][$i];
							$content1['item_heightu']=$_POST['item_heightu'][$i];
							$content1['item_weight_gramu'] = $_POST['item_weight_gramu'][$i];
							$content1['item_pck_lengthu']=$_POST['item_pck_lengthu'][$i];
							$content1['item_pck_widthu'] = $_POST['item_pck_widthu'][$i];
							$content1['item_pck_heightu']=$_POST['item_pck_heightu'][$i];
							$content1['package_gramu'] = $_POST['package_gramu'][$i];
							$content1['materialu']=$_POST['materialu'][$i];
							$content1['no_of_itemu'] = $_POST['no_of_itemu'][$i];
							$content1['no_of_pieceu']=$_POST['no_of_pieceu'][$i];
							// $content1['item_per_inner_packu'] = $_POST['item_per_inner_packu'][$i];
							// $content1['inner_pack_per_masteru']=$_POST['inner_pack_per_masteru'][$i];
							$content1['no_of_boxesu'] = $_POST['no_of_boxesu'][$i];
							// $content1['bullet_pointsu']=$_POST['bullet_pointsu'][$i];
							$content1['updateid1xxx'] = $_POST['updateid1xxx'][$i];
						
							$this->update_attribute($content1);
					} 
					
			}
			
			

		return true;
		} else {
			return false;
		}
	}
		
	
	function update_attribute($content)
	{
		
		$data1['p_id']=$content['p_id'];
		
		$data1['size']  = $content['sizeu'];	
		$data1['colour']  = $content['colouru'];
		$data1['price'] = $content['priceu'];
		$data1['qty'] = $content['qtyu'];
		$data1['item_length']=$content['item_lengthu'];
		$data1['item_width'] = $content['item_widthu'];
		$data1['item_height']=$content['item_heightu'];
		$data1['item_weight_gram'] = $content['item_weight_gramu'];
		$data1['item_pck_length']=$content['item_pck_lengthu'];
		$data1['item_pck_width'] = $content['item_pck_widthu'];
		$data1['item_pck_height']=$content['item_pck_heightu'];
		$data1['package_gram'] = $content['package_gramu'];
		$data1['material']=$content['materialu'];
		$data1['no_of_item'] = $content['no_of_itemu'];
		$data1['no_of_piece']=$content['no_of_pieceu'];
		// $data1['item_per_inner_pack'] = $content['item_per_inner_packu'];
		// $data1['inner_pack_per_master']=$content['inner_pack_per_masteru'];
		$data1['no_of_boxes'] = $content['no_of_boxesu'];
		// $data1['bullet_points']=$content['bullet_pointsu'];
		$this->db->where('id =',$content['updateid1xxx']);
			
		if ($this->db->update('product_attribute', $data1))	
		{
			return true;
		} else {
			return false;
		}
	}
	
		function presult($id)
	{
		$query = "SELECT * from product where id = '".$id."'";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->row();
			return $result;
		}
	}
	
	function productimages($id)
	{
		$query = "SELECT * from product_image where pid = '".$id."'";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}
	}
	
	function add_product_image($content)  
	{
		$data['pid']           = $content['pid'];
		$data['image']         = $content['image'];
		
		$this->_data = $data;

		if ($this->db->insert('product_image', $this->_data))	{
			return true;
		} else {
			return false;
		}
	}
  
  
  function setbaseimg($id,$pid)
	{
		$query2 = "update product_image set baseimage = '0'  where pid = '".$pid."'";
		$result2 = $this->db->query($query2);
		
		$query = "update product_image set baseimage = '1'  where id = '".$id."'";
		$result = $this->db->query($query);
		return true;
	}

	function setcolor1($id,$pid,$color_id)
	{
		$query2 = "update product_image set backimage = '".$color_id."' where pid = '".$pid."' and id = '".$id."' ";
		$result2 = $this->db->query($query2);
		
		// $query = "update product_image set baseimage = '1'  where id = '".$id."'";
		// $result = $this->db->query($query);
		return true;
	}

	function removeimage($id)
	{
		$this->db->where('id = ',$id);
		if ($this->db->delete('product_image'))	{
			return true;
		} else {
			return false;
		}
	}
	
	function deletes($id) 
	{
 		$this->db->where('id = ',$id);
		if ($this->db->delete('product'))	{
			return true;
		} else {
			return false;
		}
	}
	
	function updateorder($id,$val){
		$query2 = "update product_image set image_index = '".$val."'  where id = '".$id."'";
		$result2 = $this->db->query($query2);
	}
	  function getsubcate_name($id)
	{
 		$this->db->where('id = ',$id);
		$query = $this->db->get('subcategory');
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->subcategoryname;
			return $result;
		}
		else
		{
			return false;
		}
	}
	
	function allsubcategory($id='')
	{
		if($id!='')
		{
			$this->db->where('categoryid = ',$id);
			
		}
 		$query = $this->db->get('subcategory');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	function getcate_name($id)
	{
 		$this->db->where('id = ',$id);
		$query = $this->db->get('category');
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->categoryname;
			return $result;
		}
		else
		{
			return false;
		}
	}
	function updatestatus($id,$is_active)
	{
	$sql= " update tbl_coupan set enabled= '".$is_active."' where id='".$id."' ";
		if ($query = $this->db->query($sql))	{
			return true;
		} else {
			return false;
			}
	
	}
	 function is_add($name)
	{
		$this->db->where('code',$name);
		$query = $this->db->get('tbl_coupan');
		if($query->num_rows() > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
		
	}
	
	
	function is_exist($name1,$id)
	{
		$this->db->where('id != ',$id);
		$this->db->where('code',$name1);
		$query = $this->db->get('tbl_coupan');
		if($query->num_rows() > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
	
	function allcolour(){
		
		$query = $this->db->get('colour');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	
	function allproduct()
	{		
		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	
	function addition_item($id)
	{
 		$this->db->where('p_id = ',$id);
		$query = $this->db->get('product_attribute');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	
	function allproduct_diff($id)
	{
 		$this->db->where('id != ',$id);
		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	
	function removeattriute($product_id,$id)
	 {
 		$this->db->where('p_id = ',$product_id);
		$this->db->where('id = ',$id);
		if ($this->db->delete('product_attribute'))	
		{
			return true;
		} else {
			return false;
		}
	}
	
	
	function featured_product($pid,$value)
	{
		
		$query = "update product set set_home = '".$value."' where id = '".$pid."'";
		//echo $query; die;
		$result = $this->db->query($query);
		return true;
	}

	function best_selling_pro($pid,$value)
	{
		
		$query = "update product set best_selling = '".$value."' where id = '".$pid."'";
		//echo $query; die;
		$result = $this->db->query($query);
		return true;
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
	
	function get_subcate_name($id)
	{
 		$this->db->where('id = ',$id);
		$query = $this->db->get('subcategory');
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->name;
			return $result;
		}
		else
		{
			return false;
		}
	}
	
	
	function get_size_name($id)
	{
 		$this->db->where('id = ',$id);
		$query = $this->db->get('size');
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->name;
			return $result;
		}
		else
		{
			return false;
		}
	}
	function commangetid($table_name,$columname,$return,$id)
	{
 		$this->db->where($columname,$id);
		$query = $this->db->get($table_name);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->$return;
			return $result;
		}
		else
		{
			return false;
		}
	}
	function get_id($model_number)
	{
		$query = "SELECT * from product where product_code = '".$model_number."'";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->row();
			return $result;
		}else
		{
			return false;
		}
	}
	function get_id_atrribute($model_number)
	{
		$query = "SELECT * from product_attribute where id = '".$model_number."'";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->row();
			return $result;
		}else
		{
			return false;
		}
	}
	function adddata($content)
	{
					
						$data=array(
								'name'=>$content['name'],
								'group_id'=>$content['group_id'], 
								'category_id'=>$content['category_id'],
								'subcatefory_id'=>$content['subcatefory_id'],
								'fabric_id'=>$content['fabric_id'],
								'neck_id'=>$content['neck_id'],
								'fit_id'=>$content['fit_id'],
								'occasion_id'=>$content['occasion_id'],
								'sleeve_id'=>$content['sleeve_id'],
								'pattern_id'=>$content['pattern_id'],
								'model_wearing_size'=>$content['model_wearing_size'],
								'model_wearing_fir'=>$content['model_wearing_fir'],	
								'model_height'=>$content['model_height'],
								/*'description'=>$content['description'],
								'wash_and_care'=>$content['wash_and_care'],
								'specification'=>$content['specification'],*/
								'discount'=>$content['discount'],
								'meta_title'=>$content['meta_title'],
								'meta_keyword'=>$content['meta_keyword'],
								'meta_desc'=>$content['meta_desc'],
								'search_keywords'=>$content['search_keywords'],
								'diff_color'=>$content['diff_color'],
						);
		if($content['listimage'] !="")
		{
			$data["image"] = $content['listimage'];
		}			
		$this->db->where('product_code',$content['product_code']);
		$query=$this->db->update('product',$data);
		if($query)
		{
			return true;
		}else
		{
			return false;
		}
	}
		function adddata_atribute($content)
		{
				$data=array(
					'price'=>$content['price'], 
					'qty'=>$content['qty'],
					);	
			$this->db->where('id',$content['id']);
			$query=$this->db->update('product_attribute',$data);
			if($query)
			{
				return true;
			}else
			{
				return false;
			}
		}
	function insert($content)
	{
					$data =	array(
								'name'=>$content['name'],
								'product_code'=>$content['product_code'],
								'group_id'=>$content['group_id'], 
								'category_id'=>$content['category_id'],
								'subcatefory_id'=>$content['subcatefory_id'],
								'fabric_id'=>$content['fabric_id'],
								'neck_id'=>$content['neck_id'],
								'fit_id'=>$content['fit_id'],
								'occasion_id'=>$content['occasion_id'],
								'sleeve_id'=>$content['sleeve_id'],
								'pattern_id'=>$content['pattern_id'],
								'model_wearing_size'=>$content['model_wearing_size'],
								'model_wearing_fir'=>$content['model_wearing_fir'],	
								'model_height'=>$content['model_height'],
								'description'=>$content['description'],
								'wash_and_care'=>$content['wash_and_care'],
								/* 'specification'=>$content['specification'], */
								'discount'=>$content['discount'],
								'image'=>$content['image'],
								'meta_title'=>$content['meta_title'],
								'meta_keyword'=>$content['meta_keyword'],
								'meta_desc'=>$content['meta_desc'],
								'search_keywords'=>$content['search_keywords'],
								'diff_color'=>$content['diff_color'],
								'image'=>$content['listimage'],
						);	
		$query=$this->db->insert('product',$data);
		if($query)
		{
			$id = $this->db->insert_id();
			if($content["product_size"] !="")
			{
				
						if($content['product_color'] !="")
						{
							$query_color = "SELECT * from colour WHERE colour ='".$content['product_color']."'";
							$result_color = $this->db->query($query_color);
							if($result_color->num_rows() > 0)
							{
								$color_id=$result_color->row()->id;
							}else
							{
								$color_id=0;
							}
						}else{  $color_id=0; }
					$sizeid = explode(',',$content["product_size"]);
					foreach($sizeid as $sid){
					$this->product_attribute($id,$sid,$content["product_price"],$color_id);
					}
			}
			if(isset($content["detailimages"]))
			{
				foreach($content["detailimages"] as $imagesss)
				{
					$images['pid']           = $id;
					$images['image']         = $imagesss;
					$this->add_product_image($images);
				}
			}
		}
		else
		{
			return false;
		}
	}
	function product_attribute($id,$product_size,$product_price,$color_id)
	{
		$query = "SELECT * from size WHERE name = '$product_size'";
		$result = $this->db->query($query);
		if($result->num_rows() > 0)
		{
				$attribute["p_id"] =$id;
				$attribute["size"] =$result->row()->id;
				$attribute["price"] =$product_price;
				$attribute["colour"] =$color_id;
				$this->db->insert('product_attribute',$attribute);
		}else
		{
			return false;
		}
	}
	function getattributes()
	{
		$query = "SELECT pa.*,p.name as productname,s.name as sizename,c.colour as colourname,p.product_code as productcode from product_attribute as pa 
				  LEFT JOIN product as p ON p.id=pa.p_id 
				  LEFT JOIN size as s ON s.id=pa.size
				  LEFT JOIN colour as c ON c.id=pa.colour where p.id = pa.p_id order by p.id  ";

		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}
	}
	function download_product()
	{
		$query = "SELECT * FROM product";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}
	}
	
	function get_fabric_name($id)
	{
		$sql   = "SELECT name FROM fabric where id IN (".$id.") order by name asc "; 
		$result = $this->db->query($sql);
		if($result->num_rows() > 0){
			
			$occasion_array = array();
			foreach($result->result() as $occasion_arrau)
			{
				$occasion_array[] = $occasion_arrau->name;
			}
			
			return implode(',',$occasion_array); 
			
		} else {
			return false;
		}	
	}
	
}
?>