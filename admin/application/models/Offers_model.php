<?php
	class Offers_model extends CI_Model {
	private $_data = array();
	function __construct() {
		parent::__construct();
	}
	
	
	function get_category($id)
	{
		$this->db->where('id',$id);
		$query = $this->db->get('system');
		if($query->num_rows() > 0)
		{
			return $query->row();
		}
		else
		{
			return false;
		}
	}
	function edit($id, $content) 
	{	
		$data['buy_get_free'] = $content['buy_get_free'];
		$data['discount_product'] = $content['discount_product'];
		$data['product1'] = $content['product1'];
		$data['product2'] = $content['product2'];
		$data['product3'] = $content['product3'];
		$data['product4'] = $content['product4'];
		
		$this->_data = $data;
		$this->db->where('id', $id);
		if ($this->db->update('system', $this->_data))	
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