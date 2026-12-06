<?php
	class Review_model extends CI_Model {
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
		
		$sql = "SELECT * FROM review_front where id <> 0 ";
		if($content['categoryname'] != '') 
		{
			$sql .=	" AND  (name like '%".$content['categoryname']."%' ) "; 
		}
		if($num!='' || $offset!='')
		{
			$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
		}
		
		$query = $this->db->query($sql);
		
		
		
		$sql_count = "SELECT * FROM  review_front  WHERE id <> 0";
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
            if ($this->db->delete('review_front'))	{
                return true;
            } else {
                return false;
            }
        }
		   function getproductname($id)
	{	
		$sql = "SELECT * from product where id='".$id."' ";
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row()->name;
			return $result;
		}
	}
	
		function updatestatus($id,$is_active){	$sql= " update review_front set status= '".$is_active."' where id='".$id."' ";		if ($query = $this->db->query($sql))	{			return true;		} else {			return false;			}	}
}
?>