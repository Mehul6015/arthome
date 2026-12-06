<?php
	class Media_model extends CI_Model 
	{
	private $_data = array();
	function __construct() 
	{
		parent::__construct();
	}

	  function add($content) 
	{
		$L_strErrorMessage='';
	
		$data['title'] = $content['title'];	
		// $data['banner_image'] = $content['banner_image'];
		$data['image'] = $content['image']; 
		$data['url'] = $content['url'];
     
				$this->_data = $data;
		if ($this->db->insert('media', $this->_data))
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
			$data['title'] = $content['title'];
			$data['url'] = $content['url'];	
				    
        if($content['image'] !='')
        {
            $data['image'] = $content['image'];
        }
        // if($content['banner_image'] !='')
        // {
        //     $data['banner_image'] = $content['banner_image'];
        // }

		$this->db->where('id', $id);
		if ($this->db->update('media', $data))
		{
			return true;
		} 
		else 
		{
			return false;
		}

		

		
	}
	
    function lists($num, $offset, $content)
	{
		if($offset == '')
		{
			$offset = '0';
		}
	
		$sql = "SELECT * FROM media where id <> 0 order by id desc ";
		$query = $this->db->query($sql);
		$sql_count = "SELECT * FROM media WHERE id <> 0  order by id desc ";
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
		
	    return $ret;
	}

	function deletes($id)
	{
 		$this->db->where('id = ',$id);
		if ($this->db->delete('media'))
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
		$query = $this->db->get('media');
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