<?php
	class Testimonials_model extends CI_Model 
	{
	private $_data = array();
	function __construct() 
	{
		parent::__construct();
	}

	  function add($content) 
	{
		$L_strErrorMessage='';
	
		$data['customer_name'] = $content['title'];	
		// $data['banner_image'] = $content['banner_image'];
		$data['image'] = $content['image']; 
		$data['description'] = $content['description'];
     
				$this->_data = $data;
		if ($this->db->insert('testimonials', $this->_data))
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
			$data['customer_name'] = $content['title'];
			$data['description'] = $content['description'];	
				    
        if($content['image'] !='')
        {
            $data['image'] = $content['image'];
        }
        // if($content['banner_image'] !='')
        // {
        //     $data['banner_image'] = $content['banner_image'];
        // }

		$this->db->where('id', $id);
		if ($this->db->update('testimonials', $data))
		{
			return true;
		} 
		else 
		{
			return false;
		}

		

		
	}

	function updateorder($id,$val){
		$content['set_order'] = $val;
		$this->db->where('id',$id);
		return $this->db->update('testimonials', $content);	
	}
	
    function lists($num, $offset, $content)
	{
		if($offset == '')
		{
			$offset = '0';
		}
	
		$sql = "SELECT * FROM testimonials where id <> 0 order by id desc ";
		$query = $this->db->query($sql);
		$sql_count = "SELECT * FROM testimonials WHERE id <> 0  order by id desc ";
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
		
	    return $ret;
	}

	function deletes($id)
	{
 		$this->db->where('id = ',$id);
		if ($this->db->delete('testimonials'))
		{
			return true;
		} 
		else 
		{
			return false;
		}
	}
	
	function get_user($id)
	{
		$this->db->where('id = ',$id);
		$query = $this->db->get('testimonials');
		if ($query->num_rows() > 0)	
		{
			$result = $query->result();
			return $result;
		} 
		else 
		{
			return false;
		}
	}

}
?>