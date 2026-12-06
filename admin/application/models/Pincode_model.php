<?php
	class Pincode_model extends CI_Model {
		private $table_name ="pincode";
	private $_data = array();
	function __construct() {
		
		parent::__construct();
	}
	  function get_user($id){
		  $this->db->where('id = ',$id);
		  $query = $this->db->get('admin_user');	
		  if ($query->num_rows() > 0)	{	
		  $result = $query->result();	
		  return $result;	
		  } else {		
		  return false;	
		  }	
		  }
		  
		  function edit_pass($content) {	
		  $data['password']  = $content['newpassword'];	 
		  $this->_data = $data;	
		  $this->db->where('id', $this->session->userdata('adminId'));	
		  if ($this->db->update('admin_user', $this->_data))
			  {			return true;	
		  } else {			return false;	
		  }	}
		  
	function add($content) 
	{
		$L_strErrorMessage='';
				
		$data['pincode'] = $content['name'];
		if($content['is_cashon']){
		$data['is_cashon'] = $content['is_cashon'];
		}else
		{
			$data['is_cashon']=0;
		}		
		$this->_data = $data;
		if ($this->db->insert($this->table_name, $this->_data))	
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
		$data['pincode'] = $content['name'];
		if($content['is_cashon']){
			$data['is_cashon'] = $content['is_cashon'];
		}else
		{
			$data['is_cashon']=0;
		}	
		$this->_data = $data;
		$this->db->where('id', $id);
		if ($this->db->update($this->table_name, $this->_data))	{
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
		
		$sql = "SELECT * FROM ".$this->table_name." where id <> 0 ";
		if($content['categoryname'] != '') 
		{
			$sql .=	" AND  (name like '%".$content['categoryname']."%' ) "; 
		}
		if($num!='' || $offset!='')
		{
			$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
		}
		
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT * FROM  ".$this->table_name."  WHERE id <> 0";
		if($content['categoryname'] !='')
		{
			$sql_count .= " AND `name` like '".$content['categoryname']."%'";
		}
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	
 
	
	function deletes($id) 
	{
 		$this->db->where('id = ',$id);
		if ($this->db->delete($this->table_name))	{
			return true;
		} else {
			return false;
		}
	}
	

	function get_category($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get($this->table_name);
		if($query->num_rows() > 0)
		{
			return $query->row();
		}
		else
		{
			return false;
		}
	}
function is_already_exist_add($user)
	{
		$this->db->where('email',$user['email']);
		$query = $this->db->get('user');
		if($query->num_rows() > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}	
function is_already_exist_edit($user,$id)
	{
		$this->db->where('id !=',$id);
		$this->db->where('email',$user['email']);
		$query = $this->db->get('user');
		if($query->num_rows() > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
		
	}
function updatestatus($id,$is_active){	$sql= " update user set active_deactive= '".$is_active."' where id='".$id."' ";		if ($query = $this->db->query($sql))	{			return true;		} else {			return false;			}	}	

function is_add($name)
	{
		$this->db->where('pincode',$name);
		$query = $this->db->get($this->table_name);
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
		$this->db->where('pincode',$name1);
		$query = $this->db->get($this->table_name);
		if($query->num_rows() > 0)
		{
			return true;
		}
		else
		{
			return false;
		}
	}
function edit_pincode($content) 
	{
		if($content['is_cashon']){
			$data['is_cashon'] = $content['is_cashon'];
		}else
		{
			$data['is_cashon']=0;
		}	
		$this->_data = $data;
		$this->db->where('pincode',$content['name']);
		if ($this->db->update($this->table_name, $this->_data))	{
			return true;
		} else {
			return false;
		}
	}	
}
?>