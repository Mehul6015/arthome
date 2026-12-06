<?php
	class Subscribe_model extends CI_Model {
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
		
		$sql = "SELECT * FROM subscribe where id <> 0 ";
	
		if($num!='' || $offset!='')
		{
			$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
		}
		
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT * FROM subscribe WHERE id <> 0";
		
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	
	function deletes($id) 
	{
 		$this->db->where('id = ',$id);
		if ($this->db->delete('subscribe'))	{
			return true;
		} else {
			return false;
		}
	}	
}
?>