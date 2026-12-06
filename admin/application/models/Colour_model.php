<?php


	class Colour_model extends CI_Model {


	private $_data = array();


	function __construct() {


		parent::__construct();


	}


	  


	function add($content) 


	{


		$L_strErrorMessage='';


		$data['colour'] = $content['colour'];


		// $data['code'] = $content['code'];

		$this->_data = $data;


		if ($this->db->insert('colour', $this->_data))	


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

		$data['colour'] = $content['colour'];
		// $data['code'] = $content['code'];
		
		
		$this->_data = $data;
		$this->db->where('id', $id);

		if ($this->db->update('colour', $this->_data))	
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
		$sql = "SELECT * FROM  colour where id <> 0 ";
		if($content['colour'] != '') 
		{
			$sql .=	" AND  (colour like '%".$content['colour']."%' ) "; 
		}
		if($num!='' || $offset!='')
		{
			$sql .=	"  order by id desc limit ".$offset." , ".$num." ";
		}
		$query = $this->db->query($sql);
		$sql_count = "SELECT * FROM colour  WHERE id <> 0";

		if($content['colour'] !='')
		{
			$sql_count .= " AND `colour` like '".$content['colour']."%'";
		}
		$query1 = $this->db->query($sql_count);
		$ret['result'] = $query->result();
		$ret['count']  = $query1->num_rows();
	    return $ret;
	}


	function deletes($id) 


	{


 		$this->db->where('id = ',$id);


		if ($this->db->delete('colour'))	{


			return true;


		} else {


			return false;


		}


	}


	


	function get_colour($id){


		$this->db->where('id = ',$id);


		$query = $this->db->get('colour');


		if ($query->num_rows() > 0)	{


			$result = $query->result();


			return $result;


		} else {


			return false;


		}


	}


	


	


function is_already_exist_add($category)


	{


		

		$this->db->where('name',$category['category_name']);


		$query = $this->db->get('category');


		if($query->num_rows() > 0)


		{


			return true;


		}


		else


		{


			return false;


		}


		


	}


function is_already_exist_edit($category,$id)


	{


		$this->db->where('id !=',$id);


		

		$this->db->where('name',$category['category_name']);


		$query = $this->db->get('category');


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
