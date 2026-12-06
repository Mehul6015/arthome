<?php
    class other_model extends CI_Model 
    {
	private $_data = array();
    function __construct() 
    {
		parent::__construct();
	}

    function get_coupan($id)
    {
		$this->db->where('id = ',$id);
		$query = $this->db->get('other');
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
	   
	function add($content)
 	{	
		$L_strErrorMessage='';
		$data['title'] = $content['title'];
		$data['purchase_point'] = $content['purchase_point'];
		$data['used_point'] = $content['used_point'];
        		$data['url'] = $content['url'];
        
		/* $data['cate_id'] = $content['cate_id']; */
		
		$this->_data = $data;
		if ($this->db->insert('other', $this->_data))
			{
				return true;
		 	}else
			{
				return false;
			}
    }
    
   /* function coupanattr($id)
    {
		$query = "SELECT * from tbl_coupan where id= '".$id."'";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}
    }*/
    
    /*function allproduct()
    {
		$query = "SELECT * from product ";
		$result = $this->db->query($query);
		if ($result->num_rows() > 0)
		{
			$result = $result->result();
			return $result;
		}
	}*/
	 
	function edit($id, $content) 
	{
        $data['title'] = $content['title'];
        $data['purchase_point'] = $content['purchase_point'];
		// $data['used_point'] = $content['used_point'];
        // $data['url'] = $content['url'];
        if($content['image']!='')
		{
			$data['image'] = $content['image'];	
		}
		if($content['image1']!='')
		{
			$data['image1'] = $content['image1'];	
		}

		// if($content['image'] !='')
		// {
		// 	$data['image'] = $content['image'];
  //       }
        
		/* $data['cate_id'] = $content['cate_id']; */
		
		$this->_data = $data;
		$this->db->where('id', $id);
        if ($this->db->update('other', $this->_data))	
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
		return $this->db->update('other', $content);	
	}
		
    function lists($num, $offset, $content) 
	{
		
		if($offset == '')
		{
			$offset = '0';
		}
		
		$sql = "SELECT * FROM other where id <> 0 ";
		
		if($num!='' || $offset!='')
			{
				$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
			}
			
		$query = $this->db->query($sql);
		
		/*if($num!='' || $offset!='')
			{
				$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
			}*/
		
		$sql_count = "SELECT * FROM other WHERE id <> 0";

		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result_array();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}
	    
	function deletes($id) 
	{
 		$this->db->where('id = ',$id);
        if ($this->db->delete('other'))	
        {
			return true;
        } 
        else 
        {
			return false;
		}
    }
    
	  /*function getsubcate_name($id)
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
    }*/
    
	 /*function allcategory()
	{
		$this->db->order_by('id', 'desc');
		$query = $this->db->get('category');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
    }*/
    
	/*function allcategory_product($id='')
	{
		if($id!='')
		{
			$this->db->where('category_id = ',$id);
			
		}
 		$query = $this->db->get('product');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
    }*/
    
	/*function getcate_name($id)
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
    }*/
    
	function updatestatus($id,$is_active)
	{
	$sql= " update tbl_coupan set enabled= '".$is_active."' where id='".$id."' ";
        if ($query = $this->db->query($sql))	
        {
			return true;
        } 
        else 
        {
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
	
}
?>