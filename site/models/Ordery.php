<?php
class Ordery extends Model
{
	function Ordery()
	{
		parent::model();
	}

	
	function getorderdetails($id)
	{
			$query = "Select oi.*, o.*, p.*, pih.image from ci_order_item oi 
				  INNER Join ci_product p on p.product_id = oi.product_id 
				  INNER Join ci_orders o on o.order_id = oi.order_id
				  Left Join tbl_product_image pih on pih.pid = p.product_id AND pih.baseimage = '1'	
				  WHERE o.order_id = '".$id."' ";
			
			$result = $this->db->query($query);
			if($result->num_rows() > 0)
			{ 
				$res=$result->result_array(); 
				return $res;
			}
	}
	function subscribeorderdetails($id)
	{
		$sql = "select * from ci_subscribe_order where order_id = '".$id."'";
		$query = $this->db->query($sql);

		if($query->num_rows() > 0)
		{
			return $query->row(); 
		}
		else
		{
			return false;
		}
	}
	function getsystemvariable(){
		$id = '1';
		$this->db->where('id = ',$id);
		$query = $this->db->get('systems');
		if ($query->num_rows() > 0)	{
			$result = $query->row();
			return $result;
		} else {
			return false;
		}
	}
	function shippingdetails($id){
		$query="SELECT * from ci_ship_address where orderid = '".$id."'";
		$result = $this->db->query($query);
		if($result->num_rows()>0)
		{ //echo "if"; exit;
				$res=$result->row(); 
				return $res;
		}	
	}
	function shippingdetails1($id,$ty){
		$query="SELECT * from ci_ship_address where orderid = '".$id."' and order_type='".$ty."'";
		$result = $this->db->query($query);
		if($result->num_rows()>0)
		{ //echo "if"; exit;
				$res=$result->row(); 
				return $res;
		}	
	}
	function getsubplnaname($id){
		$query="SELECT * from subscribe where id = '".$id."'";
		$result = $this->db->query($query);
		if($result->num_rows()>0)
		{ //echo "if"; exit;
				$res=$result->row(); 
				return $res;
		}	
	} 
	
	function getsub_orderdetails($id){
		/*$query = "Select oi.*, o.*, p.*, pih.image from ci_order_item oi 
				  INNER Join ci_product p on p.product_id = oi.product_id 
				  INNER Join ci_orders o on o.order_id = oi.order_id
				  Left Join tbl_product_image pih on pih.pid = p.product_id AND pih.baseimage = '1'	
				  WHERE o.order_id = '".$id."' ";*/
		$query="SELECT * from ci_subscribe_order where order_id = '".$id."'";
		$result = $this->db->query($query);
			if($result->num_rows() > 0)
			{ 
				$res=$result->result_array(); 
				return $res;
			}
	} 
	
	function getbaseimage($id){
		$query="SELECT * from tbl_product_image where pid = '".$id."' AND baseimage = '1'";
		$result = $this->db->query($query);
		if($result->num_rows()>0)
		{ //echo "if"; exit;
				$res=$result->row()->image; 
				return $res;
		}	
	}

	function get_prod_attr($id){

		$this->db->where('id = ',$id);
		$query = $this->db->get('systems');
		if ($query->num_rows() > 0)	{
			$result = $query->result();
			return $result;
		} else {
			return false;
		}
	}


/*******************************************************************************************************************/



	function comments($data,$tabname)
	{
	
		if($tabname=="ci_comment ")
		{
				if($data['chknotify']=="on")
				{
					$data['notify']=1;
					unset($data['chknotify']);
				}
				if($data['chkvisible']=="on")
				{
					$data['visible']=1;
					unset($data['chkvisible']);
				}
		}

		$data['commtdate']=date("Y-m-d ").$data['time'];
		$data['disdate']=date("F j, Y,").$data['time'];
		unset($data['time']);
		if( $this->db->insert($tabname, $data))
		{
			$this->db->from($tabname);
			$query = $this->db->get();
			if($query->num_rows()>0)
			{
				return $query->result_array();
			}
		}

	}

		function getcoupondiscount($order_iddata)
	{
		//echo "hi frm mod"; die;
		$this->db->where('order_id',$order_iddata);
		$objQuery = $this->db->get('ci_orders');
		if($objQuery->num_rows()>0)
		{
			return $objQuery->result_array();
		}	
	}


	function getorder()
	{
		//$this->db->from('ci_order');
		$query =	"SELECT ord.orderid, ord.custid, ord.order_shipstatus,ord.orderdate, 
		concat( cust.firstname, ' ' , cust.lastname ) AS Name, shop.title, cust.email,cust.telephone ,cust.city ,cust.postcode,cust.country,cust.add1,cust.add2,cust.add3,
		orddetails.order_id,orddetails.detail_id,orddetails.prod_id,orddetails.detail_price ,orddetails.detail_qty,orddetails.discount_price,orddetails.net_amt 
		FROM ci_order ord, ci_customer cust, ci_shop shop,ci_orderdetails orddetails
		WHERE ord.custid = cust.custid AND ord.shopid = shop.shopid AND ord.orderid = orddetails.order_id AND ord.deleted='0' 
		LIMIT 0 , 30";
		$order = $this->db->query($query);
		if($order->num_rows()>0)
			{
				return $order->result_array(); 
			}
	}
	
	function getord()
	{
			//$this->db->from('ci_order');
		$query="select ord.* , concat( ship.firstname, ' ' , ship.lastname ) AS ShipName
		FROM ci_orders ord
		LEFT JOIN ci_ship_address ship ON ord.user_id = ship.cus_id WHERE deleted=0 group By order_id ORDER BY order_id DESC" ;
		$order = $this->db->query($query);
		if($order->num_rows()>0)
			{
				return $order->result_array();
			}
	}
	
	function getOrderUserEmailid($intUserId)
	{
		$strQuery="SELECT email FROM ci_registration WHERE custid = ".$intUserId;
		$objOrder = $this->db->query($strQuery);
		if($objOrder->num_rows()>0)
			{
				return $objOrder->result_array();
			}
	}

	function getproductdetails($pid){
		$sql = "SELECT * FROM ci_product where product_id = '".$pid."'";	
		$query = $this->db->query($sql);
		if ($query->num_rows() > 0)
		{
			$result = $query->row();
			return $result;
		}
	}
	function getUsername($intUserId)
	{
		$strQuery="SELECT * FROM ci_registration WHERE custid = ".$intUserId;
		$objOrder = $this->db->query($strQuery);
		if($objOrder->num_rows()>0)
			{
				 $result=$objOrder->result_array();
				 return $result[0]['firstname'].' '.$result[0]['lastname'];
			}
	}

	function getOrderProductDetails($intOrderId)
	{
			//$this->db->from('ci_order');
			$query="select orderItem.*,product.*,img.img_name FROM ci_order_item orderItem
				    LEFT JOIN ci_product product ON orderItem.product_id = product.product_id
					LEft JOIN ci_product_images img ON img.product_id = product.product_id AND img.	is_BaseImage = '1'
				 WHERE orderItem.deleted=0 AND orderItem.order_id = ".$intOrderId." ORDER BY order_item_code ASC " ;
		$order = $this->db->query($query);
		if($order->num_rows()>0)
			{
				return ($order->result_array());
			}
	}

	function getOrderStatus($statuscode="")
	{
		if($statuscode=="")
		{
			$strQuery="SELECT order_status_code,order_status_name FROM ci_order_status " ;
		}
		else
		{
			$strQuery="SELECT order_status_code,order_status_name FROM ci_order_status WHERE order_status_code='".$statuscode."'" ;
		}
		$arrOrder = $this->db->query($strQuery);
		$arrOrderStatus=array();
		if($arrOrder->num_rows()>0)
		{
			foreach($arrOrder->result_array() as $arrStatus)
			{
				$arrOrderStatus[$arrStatus['order_status_code']]= $arrStatus['order_status_name'];
			}
		}
		return $arrOrderStatus;
	}

	function invoice($orderid)
	{
	//echo $orderid; exit;
			$query =	"SELECT ord.orderid, ord.custid, ord.shopid,ord.order_shipstatus,ord.orderdate,ord.order_paystatus,ord.order_delstatus,ord.paymode,
			concat( cust.firstname, ' ' , cust.lastname ) AS Name, shop.title, cust.email,cust.telephone ,cust.city ,cust.postcode,cust.country,cust.add1,cust.add2,cust.add3,cust.landmark,
			country.country_name,
			 orddetails.order_id,orddetails.detail_id,orddetails.prod_id,orddetails.detail_price ,orddetails.detail_qty,orddetails.discount_price,orddetails.net_amt 
			FROM ci_order ord, ci_customer cust, ci_shop shop,ci_orderdetails orddetails,ci_country country
			WHERE ord.custid = cust.custid AND ord.shopid = shop.shopid AND ord.orderid=".$orderid." AND orddetails.order_id = ".$orderid." AND cust.country=country.country_id LIMIT 0 , 30";

			$order = $this->db->query($query);
			if($order->num_rows()>0)
			{
				return $order->result_array(); 
			}
	}
function deleteall($data)
	{
		foreach($data['selected'] as $key => $value)
		{
			$data=array('deleted'=>'1');	
			$this->db->where('order_id',$value);
			 $this->db->update('ci_orders', $data);
			 //$data=array('deleted'=>'1');	
			 $this->db->where('order_id',$value);
			 $this->db->update('ci_orderdetails', $data);
		}
		return true;
	}
	function updatestatus($arrData)
	{
		$this->db->where(array('order_id'=>$arrData["order_id"],'order_status_code'=>$arrData["order_status_code"]));
		$query = $this->db->get('ci_users_order_status');
		if($query->num_rows()<=0)
		{
			$this->db->insert('ci_users_order_status', $arrData);
			$arrStatus=array('order_status'=>$arrData["order_status_code"],'mdate'=>$arrData["order_status_date"]);
			$this->db->where('order_id',$arrData["order_id"]);
			$this->db->update('ci_orders', $arrStatus);
			return true;
		}
		else
		{
			return false;
		}
	}
	function getListOfOrderStatus($intOrderId)
	{
		$this->db->where('order_id',$intOrderId);
		$objQuery = $this->db->get('ci_users_order_status');
		if($objQuery->num_rows()>0)
		{
			return $objQuery->result_array();
		}
	}

	function proddetails()
	{
		$query="select prod.product_id, prod.title, prod.title,prod.price,
		ordd.itemstatus,ordd.detail_price ,ordd.detail_qty,ordd.discount_price,ordd.taxamt,ordd.taxpercent
		from ci_product prod, ci_orderdetails ordd 
		where prod.product_id= ordd.prod_id LIMIT 0 , 30";
		$order = $this->db->query($query);
			if($order->num_rows()>0)
			{
				return $order->result_array(); 
			}

	}
function getallrecords($tabname)
	{
			$this->db->from($tabname);
			$query = $this->db->get();
			if($query->num_rows()>0)
			{
				return $query->result_array();
			}
	}

	function refund($content)
	{
		//echo "<pre>"; print_r($content); exit;
		$res['total_amt']=0;
		for($i=0;$i<count($content['prodid']);$i++)
		{		
				$data['prodid']=$content['prodid'][$i];
				$data['return_qty']=$content['rtnqty'.$i];
				$data['orderid']=$content['order'][$i]['orderid'];
				$data['custid ']=$content['order'][$i]['custid'];
				$data['storeid ']=$content['order'][$i]['shopid'];
				$data['return_amt']=$content['orddetails'][$i]['price']*$content['rtnqty'.$i];
				if(isset($content['rtnstk'][$i]) || $content['rtnqty'.$i]>0)
				{
					$this->db->insert('ci_refund',$data);
				}
				$con['prod_id']=$data['prodid'];
				$con['order_id']=$data['orderid'];
				//echo  $content['order'][$i]['detail_price'] ; 
				//echo $data['return_amt']; exit;
				$con['detail_price'] = $content['order'][$i]['detail_price'] - $data['return_amt'];
				$con['detail_qty']=$content['order'][$i]['detail_qty'] - $data['return_qty'];
				$con['net_amt']=$con['detail_price']-$content['rowtot'][$i];
				$this->db->where(array('order_id'=>$con['order_id'],'prod_id'=>$con['prod_id']));
				$this->db->update('ci_orderdetails', $con); 
				$res['total_amt']+=$con['net_amt'];
				$res['refund']="1";
				$this->db->where('orderid',$con['order_id']);
				$this->db->update('ci_order', $res); 
				//$q=$this->getallrecords('ci_inventory');
				
				$this->db->where('product_id',$con['prod_id']);
				$this->db->select('qty,manage_stock');
				$query = $this->db->get('ci_inventory');
				if($query->num_rows() > 0)
				{
					$q=$query->result_array();
					//print_r($q); exit;
				}

				if($q[0]['manage_stock']==1)
				{
					//print_r($content);die;
					/*echo $content[$i]['rtnstk'];
					echo "djhfs<br>";
						echo $content['rtnqty'.$i];*/
						//echo $content['rtnstk'][$i] ."dsd".  $content['rtnqty'.$i]; die;
					if(($content['rtnstk'][$i]) && ($content['rtnqty'.$i]>0))
					{
						/*echo $content['rtnqty'.$i];
						echo"svdf<br>".$q[0]['qty']; exit;*/
						$prod['qty']=$q[0]['qty']+$content['rtnqty'.$i];
						$this->db->where('product_id',$content['rtnstk'][$i]);
						$this->db->update('ci_inventory', $prod); 
					}
					
				}
			}
			return true;
		}

	function getord1($where="")
	{			

		$query="select DISTINCT(ship.orderid), ord.* , concat( ship.firstname, ' ' , ship.lastname ) AS ShipName
		FROM ci_orders ord
		INNER JOIN ci_order_item item ON ord.order_id = item.order_id 
		LEFT JOIN ci_ship_address ship ON ord.order_id = ship.orderid WHERE ord.deleted=0 ".$where;

		$result = $this->db->query($query);
		
		if($result->num_rows()>0)
			return $result->num_rows();
		else
			return false;
	}

	function vieworderWithPagination($pg_num,$offset,$where="",$order_by=null)
	{
		if($offset=="" || $offset==0) {
			$offset=0;
		}

	   $query="select DISTINCT(ship.orderid), ord.* , concat( ship.firstname, ' ' , ship.lastname ) AS ShipName 
		FROM ci_orders ord	
		INNER JOIN ci_order_item item ON ord.order_id = item.order_id 
		LEFT JOIN ci_ship_address ship ON ord.order_id = ship.orderid WHERE ord.deleted=0 ".$where;


		if($order_by!=null) {
			$query .=' order by '.$order_by;
		} else {
			$query .= "order by ord.order_id  desc";
		}

		if($pg_num!=0 || $pg_num!="") {
			$query .= " LIMIT ".$offset.",".$pg_num;
		}
		

//echo $query; 
		$result = $this->db->query($query);
		
		if($result->num_rows()>0)
		{
			return $result->result_array();
		}
		else
		{
			return false;
		}
    }


	function getStatusdiscrip($order_status_code)
	{
		$this->db->where('order_status_code',$order_status_code);
		$this->db->from("ci_order_status");
		$orderdstatus=$this->db->get();
		if($orderdstatus->num_rows()>0)								
		{
			$orderd_status = $orderdstatus->row();
			return $orderd_status->order_status_name;
		}	
	}


}
?>
