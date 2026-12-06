<?php
	class Cms_model extends CI_Model {
	private $_data = array();
	function __construct() {
		parent::__construct();
	}
	  
	function add($content) 
	{
		$L_strErrorMessage='';

					
			
		$data['name'] = $content['name'];
		
		$data['description'] = $content['description'];
		
		/*$data['image'] = $content['upload'];*/
		
		$this->_data = $data;
		$qry= $this->db->insert('cms', $this->_data);
		
		if ($qry)	
		{
			return true;
		} 
		else 
		{
			return false;
		}
	}
		
	function edit($id, $content) 
	{
	
		$data['name'] = $content['name'];
	
		$data['description'] = $content['description'];		
		
		/*if($content['upload'] != '')
		{
			$data['image'] = $content['upload'];
			}*/
			//print_r($data);die;
		$this->_data = $data;
		$this->db->where('id', $id);
		$arr=	$this->db->update('cms', $this->_data);
		
	
		if ($arr)	
		{
			return true;
		} else {
			return false;
		}
	}
		
	
    function lists($num, $offset, $content) 
	{
		
		if($offset == '')
		{
			$offset = '0';
		}
		
		$sql = "SELECT * FROM cms where id <> 0 ";

		
		if($num!='' || $offset!='')
		{
			$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
		}
		
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT * FROM cms WHERE id <> 0";
		
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	
 
	
	function deletes($id) 
	{
	//print_r($id);die;
 		$this->db->where('id = ',$id);
		if ($this->db->delete('cms'))	
		{
			return true;
		} else {
			return false;
		}
	}
	
	function get_cms($id){
		
		$this->db->where('id = ',$id);
		$query = $this->db->get('cms');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	
	function allcategory($id='')
	{
	
			
		$this->db->where('com_id=',$id);
		$query = $this->db->get('company_milestone');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
	function allsubcategory($id=''){
		if($id !=''){
			$this->db->where('cat_id=',$id);
		}	
		$query = $this->db->get('subcategory');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
function get_subid($id){
		$this->db->where('id',$id);
		$query = $this->db->get('tutorial');
		if ($query->num_rows() > 0)	{
			$result = $query->row();
			return $result;
		} else {
			return false;
		}
	}
function name($column,$table,$return_name,$id){
		$this->db->where($column,$id);
		$query = $this->db->get($table);
		if ($query->num_rows() > 0)	{
			$result = $query->row()->$return_name;
			return $result;
		} else {
			return false;
		}
	}
function allgroup(){
		$query = $this->db->get('groups');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
function allcolor(){
		$query = $this->db->get('color');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}
function allcoloradd($id){
	
		$sql = "SELECT color_id FROM product_color where id <> 0 and product_id='".$id."'";
			$query = $this->db->query($sql);
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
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
function add_product_image($content)  /// Add Pincode  
	{
		$data['pid']           = $content['pid'];
		$data['image']         = $content['image'];
		
		$this->_data = $data;

		if ($this->db->insert('product_image', $this->_data))	
		{
			return true;
		} 
		else 
		{
			return false;
		}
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
function updateorder($id,$val){
		$query2 = "update product_image set image_index = '".$val."'  where id = '".$id."'";
		$result2 = $this->db->query($query2);
	}
function setbaseimg($id,$pid)
	{
		$query2 = "update product_image set baseimage = '0'  where pid = '".$pid."'";
		$result2 = $this->db->query($query2);
		
		$query = "update product_image set baseimage = '1'  where id = '".$id."'";
		$result = $this->db->query($query);
		return true;
	}
function setbackimg($id,$pid)
	{
		$query2 = "update product_image set backimage = '0'  where pid = '".$pid."'";
		$result2 = $this->db->query($query2);
		
		$query = "update product_image set backimage = '1'  where id = '".$id."'";
		$result = $this->db->query($query);
		return true;
	}	
	
	
	
}
?>