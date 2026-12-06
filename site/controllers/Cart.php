<?php
class Cart extends CI_Controller {

	private $_data = array();
	function __construct() {
		parent::__construct();				
		$this->load->model('cart_model');
		// $this->load->model('home_Model');
		date_default_timezone_set('Asia/Kolkata');
	}
	function index()
	{
		$data['err_msg'] = '';
		$data['selectcoupan'] = $this->cart_model->selectcoupan();	
		$data['is_home'] = false;
		$this->session->set_userdata('redirect_url','shopping-cart');
		$this->load->view('shopping-cart',$data);
	}

	function show_size_from_colour()
	{
		$front_base_url = "http://".$_SERVER['HTTP_HOST']."/brandstore/";
		$color_id = $_POST['color_id'];
		$product_id = $_POST['product_id'];
		$data = $this->cart_model->show_product_size($color_id,$product_id);

		
		$returnValue['price'] = $data->price;
		$returnValue['item_length'] = $data->item_length;
		$returnValue['item_width'] = $data->item_width;
		$returnValue['item_height'] = $data->item_height;
		$returnValue['item_weight_gram'] = $data->item_weight_gram;
		$returnValue['item_pck_length'] = $data->item_pck_length;
		$returnValue['item_pck_width'] = $data->item_pck_width;
		$returnValue['item_pck_height'] = $data->item_pck_height;
		$returnValue['package_gram'] = $data->package_gram;
		$returnValue['material'] = $data->material;
		$returnValue['no_of_item'] = $data->no_of_item;
		$returnValue['no_of_piece'] = $data->no_of_piece;
		$returnValue['item_per_inner_pack'] = $data->item_per_inner_pack;
		$returnValue['inner_pack_per_master'] = $data->inner_pack_per_master;
		$returnValue['no_of_boxes'] = $data->no_of_boxes;
		$returnValue['bullet_points'] = $data->bullet_points;

		echo json_encode($returnValue);

		// $html = '<select id="size_value" Onchange="get_price_from_size('.$product_id.',this.value,'.$color_id.');" class="color-drop">';
		// $html .= "<option value=''>Select Size</option>";
		// if($data!=''){
		// for($i=0;$i<count($data);$i++)
		// {
			
		// 	$html .= "<option value='".$data[$i]->size."' >".$this->cart_model->sizename($data[$i]->size) ."</option>";
		// }
		// }
		// $html .="</select>";
		

                
		// $returnValue['image'] = $html1;
		// $returnValue['size'] = $html;
		
		// echo json_encode($returnValue);
	}

	function show_price_ss()
	{
		$size_id = $_POST['size_id'];
		$product_id = $_POST['product_id'];
		$color = $_POST['color'];
		$data = $this->cart_model->show_price_pro($size_id,$product_id,$color);

		$returnValue['price'] = $data->price;
		$returnValue['item_length'] = $data->item_length;
		$returnValue['item_width'] = $data->item_width;
		$returnValue['item_height'] = $data->item_height;
		$returnValue['item_weight_gram'] = $data->item_weight_gram;
		$returnValue['item_pck_length'] = $data->item_pck_length;
		$returnValue['item_pck_width'] = $data->item_pck_width;
		$returnValue['item_pck_height'] = $data->item_pck_height;
		$returnValue['package_gram'] = $data->package_gram;
		$returnValue['material'] = $data->material;
		$returnValue['no_of_item'] = $data->no_of_item;
		$returnValue['no_of_piece'] = $data->no_of_piece;
		$returnValue['item_per_inner_pack'] = $data->item_per_inner_pack;
		$returnValue['inner_pack_per_master'] = $data->inner_pack_per_master;
		$returnValue['no_of_boxes'] = $data->no_of_boxes;
		$returnValue['bullet_points'] = $data->bullet_points;

		echo json_encode($returnValue);

		
	}
	function show_price_inner()
	{
		$color_id = $_POST['color_id'];
		$size_id = $_POST['size_id'];
		$product_id = $_POST['product_id'];
		$data = $this->cart_model->show_price_inner($color_id,$size_id,$product_id);
		$html = "".$data."";
		echo $html;
	}
	function show_color()
	{
		$product_id = $_POST['product_id'];
		$id = $_POST['id'];
		$data = $this->cart_model->show_color($id,$product_id);	
		$html ='';
		if($data !='' && count($data) >0){ foreach($data as $data1)
			{
				$onclick='onclick="colour_id('.$data1->id.','.$product_id.');"';
				$html .='<li><img class="img-responsive test_color" '.$onclick.' id="active'.$data1->id.'"  src="'.$this->config->item("base_url_views").'images/prd/a.jpg"><div class="titleSmalLink text-uppercase"><a at="'.$data1->colour.'" id="colorname'.$data1->id.'">'.$data1->colour.'</a></div> </li>';
			}											
		echo $html;
		}
	}
	function show_color_list()
	{
		$product_id = $_POST['product_id'];
		$id = $_POST['id'];
		$discount = $_POST['discount'];
		
		$data = $this->cart_model->show_color($id,$product_id);	
		$html ='';
		if($data !='' && count($data) >0){ foreach($data as $data1)
			{
				$onclick='onclick="colour_id('.$data1->id.','.$product_id.','.$discount.');"';
				$html .='<li><img class="img-responsive test_color" '.$onclick.' id="active'.$data1->id.$product_id.'"  src="'.$this->config->item("base_url_views").'images/prd/a.jpg"><div class="titleSmalLink text-uppercase"><a at="'.$data1->colour.'" id="colorname'.$data1->id.$product_id.'">'.$data1->colour.'</a></div> </li>';
			}											
		echo $html;
		}
	}
	function checkpincode()
	{
		$pincode = $_POST['pincode'];
		$data = $this->cart_model->checkpincode($pincode);	
		echo $data;
	}

	function removeproduct_ajax($remove)
		{
			$data = array('rowid'=>$remove , 'qty' => 0);
			$this->cart->update($data); 
			echo '1';
		}

		function header_wishlist_count()
		{
			$data = $this->cart_model->get_wishlist();

			echo count($data);
		}

	function addtocart()
	{ 
		
			$pid = $this->input->post('product');
			$qty = $this->input->post('qty') ;
			$size_id = $this->input->post('sizecode') ;
			$colorcode = $this->input->post('colorcode') ;
			// $details = $this->cart_model->prodetails($pid);
			$customize_name = $this->input->post('customize_name') ;
			$customiza_design = $this->input->post('customiza_design');
			

			if($size_id !='')
			{
				$get_size = $this->cart_model->get_size($size_id);		
					
					$price = $actualprice = $this->cart_model->show_price_pro($size_id , $pid,$colorcode);
					$price = $price->price;
					$stock = $this->cart_model->show_stock($size_id,$pid);
					
					// $colour=$stock->colour;	
					// $colourname = $this->cart_model->getcolour_name($stock->colour);
			}else{
					$get_size="none";
					// $colourname="none";
					$size_id=0;		
					// $colour=0;	
					$price = $actualprice  = $this->cart_model->minprice($pid);

					$stock = $this->cart_model->minstock($pid);
			}
			$details = $this->cart_model->prodetails($pid);
			
			$product_image = $this->cart_model->get_productimage($pid);

			if($product_image->image !="")
			{
				$image= $product_image->image;
			}else{
				$image= "product-noimage.jpg";
			}				
			
			if($details->discount > 0)
			{
				$price = $price - round($price * ($details->discount/100));
			}
			if($details->customization_name_prize) {
				$customization_name_prize = $details->customization_name_prize;
			} else {
				$customization_name_prize = 0;
			}
			if($details->customization_design_prize) {
				$customization_design_prize = $details->customization_design_prize;
			} else {
				$customization_design_prize = 0;
			}
			if($details->customization == 1) {
				if($customize_name == "undefined" || $customize_name == "") {
				$customize_names = "";
			} else {
				$customize_names = $customize_name;
				$price = $price + $customization_name_prize;
			} 
			if($customiza_design == "undefined" || $customiza_design == "") {
				$customize_designs = "";
			} else {
				$customize_designs = $customiza_design;
				$price = $price + $customization_design_prize;
			} 
			}


			if($this->cart->total_items() > 0){
				
					foreach($this->cart->contents() as $items)  
					{
						if($items['id']==$details->id && $items['options']['size_id']==$size_id ){
							$cartqty=$items['qty'];
						}
					}
			}
			//  $systmdata = $this->cart_model->getsystmdata(1);
			//  if($systmdata !="" && ($systmdata->buy_get_free==1 || $systmdata->discount_product==1))
			//  {
			// 	 $price = $actualprice;
			//  }
			// $cartdiscount = ($actualprice-$price);
			if($this->cart->total_items() > 0){ 

				$in_cart = array();
				// Fetch data for all products in cart
				foreach ($this->cart->contents() as $item)
				{
					$in_cart[$item['id']] = $item['qty'];
					$in_cart[$item['options']['size_id']] = $item['options']['size_id'];
					$in_cart[$item['options']['color_code']] = $item['options']['color_code'];
				}
			  }
			if($this->cart->total_items() > 0){ 	
				foreach($this->cart->contents() as $items) {
					if($items['id']==$details->id){
						$cartqty=$items['qty'];
					}
				}
		}
		if (array_key_exists($pid, $in_cart) && array_key_exists($size_id, $in_cart) && array_key_exists($colorcode, $in_cart)){
			echo "incart";
		}else{
			if($stock->qty >= ($qty+$cartqty))
			{
					$data['cartprod'] = array(
						'id'      => $details->id,
						'qty'     => $qty,
						'price'   => $price, 
						'name'    => $details->name,
						'image' =>	$image,
						'customize_names' =>$customize_names,
						'customize_designs' =>$customize_designs,
						'customization_name_prize' =>	$customization_name_prize,
						'customization_design_prize' =>	$customization_design_prize,
						'options' => array('size_id'=>$size_id,'size_name'=>$get_size,'base_image'=>$image,'attribute_id'=>$stock->id,'category_id'=>$details->category_id,
						// 'cartdiscount'=>$cartdiscount,
						'actualprice'=>$actualprice,'color_code'=>$colorcode)
					);
				$this->cart->insert($data);
				echo $this->cart->total_items();
			}else
			{
				echo "nostock";
			} }
			
	}
	
	
	
	function update_header()
	{
				$base_url =$this->config->item("base_url");
				$front_base_url =$this->config->item("front_base_url");
				$http_host =$this->config->item("http_host");
				// $html ="";	
				 
				$html .= '<div class="inner">

            <div class="head">

                <span class="title">Cart</span>

                <button class="offcanvas-close">�</button>

            </div>

            <div class="body customScroll"><ul class="minicart-product-list">';
				foreach($this->cart->contents() as $items) {
					$cart_subtotal = $cart_subtotal + $items['subtotal'];
					 $product_page_url = $this->footer->wishlist_product_list($items['id']); 
					$html .='<li>';
                            if($items['options']['base_image']) { 
                           $html .=' <img src="'. $front_base_url .'upload/products/small/'. $items['options']['base_image']. '" alt="'.$items['name'] .'" height="50" width="50">';
                            } else { 
                            $html .='<img src="'. $base_url_views .'/images/product-noimage.jpg"
                                alt="'. $items['name'] .'" height="50" width="50">';
                             } 
                             $html .='<div class="content"><a href=" '. $base_url . 'product/' .$product_page_url->page_url.'"
                                class="title">'. $items['name'].'</a>
                            <span class="quantity-price">'. $items['qty'] .' x <span class="amount"><i
                                        class="fa fa-inr" aria-hidden="true"></i> '. $items['price'] .'</span></span>
                            <a href="javascript:void(0);" onclick="removeproduct_ajax(\''. $items['rowid'] .'\',\''.$base_url .'\')" class="remove">X</a>
                        </div>
                    </li>';
				}
				$html .='</ul><div class="foot">

                <div class="sub-total">

                    <strong>Subtotal :</strong>

                    <span class="amount"><i class="fa fa-inr"
                            aria-hidden="true"></i>'. $cart_subtotal.'</span>

                </div>

                <div class="buttons">

                    <a href="'.$base_url.'cart" class="btn btn-dark btn-hover-primary">view cart</a>';
                    if($this->session->userdata('userid')) {
                    $html .='<a href="'.$base_url.'checkout" class="btn btn-outline-dark">checkout</a>';
                     } else { 
                    $html .='<a href="'.$base_url.'login" class="btn btn-outline-dark">checkout</a>';
                     } 
                $html .='</div>

                <p class="minicart-message">Free Shipping on all orders over Rs.1000!</p>

            </div>

        </div>';
				
				
			echo $html; 
		}

		function update_header_wishlist()
	{
				$base_url =$this->config->item("base_url");
				$front_base_url =$this->config->item("front_base_url");
				$http_host =$this->config->item("http_host");
				
				 
				$html .= '<div class="inner">

            <div class="head">

                <span class="title">Wishlist</span>

                <button class="offcanvas-close">�</button>

            </div>

            <div class="body customScroll">

                <ul class="minicart-product-list">';
                 $wishlist = $this->footer->user_wishlist($this->session->userdata('userid')); 
                        if(is_array($wishlist))
                            {
                               $wishlist = array_filter($wishlist);
                               $wishlist_count = count($wishlist);
                            }
                            else
                            {
                               $wishlist_count = 0;
                            } 
				foreach ($wishlist as $key => $wishlists) {
                        $wishlist_product = $this->footer->wishlist_product_list($wishlists->pid);
                        $product_image_wishlist = $this->cart_model->get_productimage($wishlist_product->id);
                      $product_price_wishlist = $this->cart_model->product_minprice($wishlist_product->id); 
					$html .='<li>';

                       $html .='<a href="'.$base_url.'product/'.$wishlist_product->page_url.'"
                            class="image">';
                            if($product_image_wishlist->image) { 
                            $html .='<img src="'.$front_base_url.'/upload/products/large/'.$product_image_wishlist->image.'"
                                alt="'.$products->name.'">';
                            } else {
                            $html .='<img src="'.$base_url_views.'/images/product-noimage.jpg"
                                alt="'.$products->name.'">';
                             } 
                             $html .='</a>

                        <div class="content">

                            <a href="'.$base_url.'product/'.$wishlist_product->page_url.'"
                                class="title">'.$wishlist_product->name.'</a>

                            <span class="quantity-price">1 x <span class="amount"><i class="fa fa-inr"
                                        aria-hidden="true"></i>'.$product_price_wishlist.'</span></span>

                            <a href="'.$base_url.'remove-wishlist/'.$wishlist_product->id.'"
                                class="remove">�</a>

                        </div>

                    </li>';
                     } 

                $html .='</ul>

            </div>

            <div class="foot">

                <div class="buttons">

                    <a href="'.$base_url.'wishlist" class="btn btn-dark btn-hover-primary">view wishlist</a>

                </div>

            </div>

        </div>';
				
				
			echo $html; 
		}

function checkout()
		{
			if($this->session->userdata('userid') == ''){
				redirect($this->config->item('base_url')."login");
			}
			
			$data['err_msg'] = '';	
			$data['profile'] = $this->cart_model->getuserdata($this->session->userdata('userid'));
			$data['selectcoupan'] = $this->cart_model->selectcoupan();	
			$data['is_home'] = false;
			$this->session->set_userdata('redirect_url','checkout');
			$this->load->view('checkout',$data);
		}
function removeproduct($remove)
		{
			$data = array('rowid'=>$remove , 'qty' => 0);
			$this->cart->update($data); 
			$this->session->set_flashdata('msg_success','Product Deleted Successfully!');
			redirect($this->config->item('base_url')."cart");
		}
		
		
function checkstock()
		{
			$qty = $this->input->post('qty');
			$stock = $this->cart_model->checkstock($this->input->post('attribute_id'));
			if($stock->qty >= $qty)
			{
				echo "0";
			}else
			{
				echo "nostock";
			}
			
		} 
function changeqty($rowid, $qty)
		{
			$data = array('rowid'=>$rowid , 'qty' => $qty);
			$this->cart->update($data); 
			$this->session->set_flashdata('msg_success','Quantity Update Successfully!');
			redirect($this->config->item('base_url').'cart');
		}

		function changeqty_ajax()
		{
			$rowid = $this->input->post('rowid');
			$qty = $this->input->post('qty');

			$data = array('rowid'=>$rowid , 'qty' => $qty);
			$this->cart->update($data); 
			$this->session->set_flashdata('msg_success','Quantity Update Successfully!');
			echo "0";
		}
function couponcheck()
	{
				
				$coupan = $this->input->post("coupon");
				
				/* $minimum = $this->input->post("minimum");*/
				
				$select_coupan = $this->cart_model->selectcoupancode($coupan);
				if($select_coupan !=""){
				if($this->session->userdata('coupancode') !=  $coupan)
				{
					$numberofcoupon = $this->cart_model->getcoupon_order($coupan);
					if($select_coupan->no_of_coupons > $numberofcoupon)
					{	
						$numberofcoupon_user = $this->cart_model->getcoupon_order_user($coupan,$this->session->userdata('userid'));
						
					if($select_coupan->no_of_coupons_user > $numberofcoupon_user)
					{
					if($select_coupan !='' && ( strtotime($select_coupan->start_time) <= strtotime("now")  && strtotime($select_coupan->end_time) >= strtotime("now")))
					{ 						
									/*$in_category=array();
									if($this->cart->total_items() > 0)
									{ 
										foreach($this->cart->contents() as $items)  
										{ 	
												$in_category[]=$items["options"]["category_id"];
										}
									}
							$in_category = implode(",",array_unique($in_category));		
							if($select_coupan->category==0 || $select_coupan->category==$in_category)
							{*/
									
				
										$categorycheck=false;
										$minimum=0;
										$in_category = explode(",",$select_coupan->category);
										if($this->cart->total_items() > 0)
    									{ 
    										foreach($this->cart->contents() as $items)  
    										{ 	
														if(in_array($items["options"]["category_id"],$in_category))
														{
															$categorycheck=true;
														}
														if($select_coupan->is_discounted ==0 && $items["options"]["cartdiscount"] == 0)
														{
															$minimum  +=$items['subtotal'];
														}else if($select_coupan->is_discounted ==1)
														{
															$minimum  +=$items['subtotal'];
														}
    										}
    									}
										
    									if($select_coupan->category!="" || $select_coupan->category!=0 || $categorycheck==true)
    									{

											if($minimum >= $select_coupan->minimum_order)
											{
												// echo $select_coupan->minimum_order; exit();
													$coupan_data= array(
														'coupanname'  => $select_coupan->name,
														'coupancode'  => $select_coupan->code,
														'discount'  => $select_coupan->discount,
														'coupanvalue'  => $select_coupan->value,
														'coupancategory'  => $select_coupan->category,
														'minimum_order'  => $select_coupan->minimum_order,
														'is_discounted'  => $select_coupan->is_discounted,
													);	
												$this->session->set_userdata($coupan_data); 
												echo 'success';
											}else
											{
												echo $select_coupan->minimum_order;
											}
								}else
								{
									echo "invalid";
								} 
					}else
					{
						echo "invalid";
					} 
					}else
					{
						echo "invalid";
					}
					}else
					{
						echo "invalid";
					}
				}
				else
				{
					echo "Already";
				}
			}else
			{
						echo "invalid";
			}		
	}

function couponcheck1()
	{
				$coupan = $this->input->post("coupon");
				/* $minimum = $this->input->post("minimum"); */				
				$select_coupan = $this->cart_model->selectcoupancode($coupan);
				if($select_coupan !=""){
				if($this->session->userdata('coupancode') !=  $coupan)
				{
					$numberofcoupon = $this->cart_model->getcoupon_order($coupan);
					if($select_coupan->no_of_coupons > $numberofcoupon)
					{	
						
					if($select_coupan !='' && ( strtotime($select_coupan->start_time) <= strtotime("now")  && strtotime($select_coupan->end_time) >= strtotime("now")))
					{ 						
								/*	$in_category=array();
									if($this->cart->total_items() > 0)
									{ 
										foreach($this->cart->contents() as $items)  
										{ 	
												$in_category[]=$items["options"]["category_id"];
										}
									}
							$in_category = implode(",",array_unique($in_category));		
							if($select_coupan->category==0 || $select_coupan->category==$in_category)
							{*/
										$minimum = 0;
										$categorycheck=false;
										$in_category = explode(",",$select_coupan->category);
										if($this->cart->total_items() > 0)
    									{ 
    										foreach($this->cart->contents() as $items)  
    										{ 	
													if(in_array($items["options"]["category_id"],$in_category))
													{
														$categorycheck=true;
													}
													if($select_coupan->is_discounted ==0 && $items["options"]["cartdiscount"] == 0)
														{
															$minimum  +=$items['subtotal'];
														}else if($select_coupan->is_discounted ==1)
														{
															$minimum  +=$items['subtotal'];
														}
    										}
    									}
										
    									if($select_coupan->category=="" || $select_coupan->category==0 || $categorycheck==true)
    									{
								if($minimum >= $select_coupan->minimum_order)
								{
										$coupan_data= array(
											'coupanname'  => $select_coupan->name,
											'coupancode'  => $select_coupan->code,
											'discount'  => $select_coupan->discount,
											'coupanvalue'  => $select_coupan->value,
											'coupancategory'  => $select_coupan->category,
											'minimum_order'  => $select_coupan->minimum_order,
											'is_discounted'  => $select_coupan->is_discounted,
										);	
									$this->session->set_userdata($coupan_data); 
									echo 'success';
								}else
								{
									echo $select_coupan->minimum_order;
								}
							}else
							{
								echo "invalid";
							} 
					}else
					{
						echo "invalid";
					} 
					
					}else
					{
						echo "invalid";
					}
				}
				else
				{
					echo "Already";
				}
			}else
			{
						echo "invalid";
			}		
	}
function updatetotal()
	{	
			$html='';
			$total = round($this->cart->total()); 
			$discountamount="0";
				if($this->session->userdata('coupancode') !='')
				{
					$coupan_type=$this->session->userdata('coupanvalue'); 
					if($coupan_type==0){ 
						$discount=($total*$this->session->userdata('discount')/100);
						$discountamount = round($discount);
					 }else{
						$discountamount = round($this->session->userdata('discount'));
					 } 
				} 
		if($discountamount !="0")
			{
				$remove	='<a  title="Delete Coupon" onclick="removecoupon();" ><i class="fa fa-trash" aria-hidden="true"></i></a>';
			}else
			{
				$remove	='';
			}
					$html .='<table class="table table-bordered">
					<tr>
						<td>Sub-Total:</td>
						<td>&#8377; '.$total.' </td>
					</tr>';
				
				if($this->session->userdata('coupancode') !='')
				{
						$html .='<tr> <td>Discount:</td><td>- &#8377; '.$discountamount.'  '.$remove.'</td></tr>';
							
							
				}
						$html .='<tr><td>Total:</td><td>&#8377; '.($total-$discountamount).' </td></tr></table>';	
		echo $html;
		
	}
	function removecoupon()
		{	
			 $this->session->unset_userdata('coupanname'); 
			 $this->session->unset_userdata('coupancode'); 
			 $this->session->unset_userdata('discount');
			 $this->session->unset_userdata('coupanvalue'); 
			 $this->session->unset_userdata('discount_amount');
			 $this->session->unset_userdata('coupancategory');
			 $this->session->unset_userdata('minimum_order');
			 $this->session->unset_userdata('is_discounted');
			 echo "0";
		}
	function checkout_guest()
		{
			if($this->session->userdata('userid') != ''){
				redirect($this->config->item('base_url').'cart/checkout');
			}
			$data['err_msg'] = '';	
			$data['selectcoupan'] = $this->cart_model->selectcoupan();	
			$this->load->view('checkout_guest',$data);
		}
	function checkemail()
	{
		$email = $_POST['email'];
		$data = $this->cart_model->checkemail($email);
		if($data !=""){
			echo "0"; die;
		}else
		{
			echo "1"; die;
		}
	}
function checkcartvalue()
		{
			if($this->cart->total_items() > 0){
				echo "1";
			}else{
				echo "0";
			}				
		}
function updatetotalcheckout()
	{	
		
			$taxinclude=0;
			$taxincludes=0;
			$cartdiscount='0';
			$discount_subtotal='0';
			$systmdata = $this->cart_model->getsystmdata(1);
			foreach($this->cart->contents() as $items)  
				{
					
							$cartdiscount +=$items["options"]["cartdiscount"];	
							/*if(1049 >= $items['price'])
							{
									$taxinclude += round(($items['price']*(4.76/100)) * $items['qty']);
							}else
							{
									$taxinclude += round(($items['price']*(10.71/100)) * $items['qty']);
							}*/
							
							/*if($items["options"]["cartdiscount"] !=0 || ($systmdata !="" && ($systmdata->discount_product==1 || $systmdata->buy_get_free==1))){
								if(1049 >= $items['price'])
								{
										$taxinclude += round(($items['price']*(5/100))* $items['qty'],2);
										$taxincludes += round(($items['price']*(5/100))* $items['qty'],2);
										
								}else
								{
										$taxinclude += round(($items['price']*(12/100))* $items['qty'],2);
										$taxincludes += round(($items['price']*(12/100))* $items['qty'],2);
								} 
								
						}else{
							 if(1049 >= $items['price'])
								{
										$taxinclude += round(($items['price']*(4.76/100))* $items['qty'],2);
								}else
								{
										$taxinclude += round(($items['price']*(10.71/100))* $items['qty'],2);
								} 
						}*/
						
						if($this->session->userdata('coupancode') !=''){
								if($this->session->userdata('coupancategory') !="")
								{
									$in_category = explode(",",$this->session->userdata('coupancategory'));
									if(in_array($items["options"]["category_id"],$in_category))
									{
											if($this->session->userdata('is_discounted') ==0 && $items["options"]["cartdiscount"] == 0)
											{
												$discount_subtotal  +=$items['subtotal'];
											}else if($this->session->userdata('is_discounted') ==1)
											{
												$discount_subtotal  +=$items['subtotal'];
											}
										
									}
								}else{
											if($this->session->userdata('is_discounted') ==0 && $items["options"]["cartdiscount"] == 0)
											{
												$discount_subtotal  +=$items['subtotal'];
											}else if($this->session->userdata('is_discounted') ==1)
											{
												$discount_subtotal  +=$items['subtotal'];
											}
								}
							}
				}
				$taxinclude = round($taxinclude);
				$html='';
			
				$total = round($this->cart->total()); 
				$discountamount="0";
				if($this->session->userdata('coupancode') !='')
				{
					$coupan_type=$this->session->userdata('coupanvalue'); 
					if($coupan_type==0){ 
						if($cartdiscount !=0){
							
							/* $discount=(($total+$taxinclude)*$this->session->userdata('discount')/100);*/
							
							$discount=(($discount_subtotal)*$this->session->userdata('discount')/100);
							
						}else
						{
							/* $discount=(($total)*$this->session->userdata('discount')/100); */
							
							$discount=(($discount_subtotal)*$this->session->userdata('discount')/100);
						}
						$discountamount = round($discount);
					 }else{
						$discountamount = round($this->session->userdata('discount'));
					 } 
				} 
				
				$totalamount=($total-$discountamount);
				if($cartdiscount !=0){
						/* $totalamount=round($totalamount+$taxinclude); */
				}
				
						/*if($discountamount !=0 || $cartdiscount !=0){
								if(1049 >= $totalamount)
								{
										$taxinclude = round($totalamount*(5/100));
								}else
								{
										$taxinclude = round($totalamount*(12/100));
								} 
								$totalamount=round($totalamount+$taxinclude);
						}else{
							if(1049 >= $totalamount)
								{
										$taxinclude = round(($totalamount*(4.76/100)));
								}else
								{
										$taxinclude = round(($totalamount*(10.71/100)));
								} 
						}*/
						
									
				
				
				/* */ 
						$freediscount ='';
						$discount_free = 0;
						$totalfreeqty = 0;
						$gstfreetax = 0;
						$free = '';
						$systmdata = $this->cart_model->getsystmdata(1);
						if($systmdata !="" && $systmdata->buy_get_free==1)
						{  
							$freeqty = $totalfreeqty =  floor($this->cart->total_items()/2);
							$sortproduct = array();
							$freeproduct = array();
							if($totalfreeqty !=0)
							{
							if($this->cart->total_items() > 0)
							{
								foreach($this->cart->contents() as $items)
								{			
											$sortproduct[] =	array(
													'id'      => $items["id"],
													'price'     => $items["price"],
													'qty'     => $items["qty"]
												);
										 
								}
							}
								usort($sortproduct, $this->cart_model->build_sorter('price'));
								foreach($sortproduct as $sortproducts)
								{
									if($sortproducts['qty'] <= $freeqty)
									{
										$discount_free += $sortproducts['qty'] * $sortproducts['price'];
										$freeqty -=$sortproducts['qty'];
										
										if(1049 >= $sortproducts['price'])
										{
												$gstfreetax += round(($sortproducts['price']*(5/100))* $sortproducts['qty'],2);
										}else
										{
												$gstfreetax += round(($sortproducts['price']*(12/100))* $sortproducts['qty'],2);
										}
										
									}else if($freeqty !="0")
									{
										$discount_free += $freeqty * $sortproducts['price'];
										
										if(1049 >= $sortproducts['price'])
										{
												$gstfreetax += round(($sortproducts['price']*(5/100))* $freeqty,2);
										}else
										{
												$gstfreetax += round(($sortproducts['price']*(12/100))* $freeqty,2);
										}
										$freeqty -=$freeqty;
									}											
								}
									$free = '(1 + 1 Free)';
									}else
									{
										$discount_free = ($this->cart->total()*20/100);
										$free = '';
									}
						}
						$taxincludes = $taxincludes - $gstfreetax;
						$systmdata = $this->cart_model->getsystmdata(1);	
						/*if($cartdiscount !=0 || ($systmdata !="" && ($systmdata->discount_product==1 || $systmdata->buy_get_free==1))){
							$totalamount=round($totalamount+$taxincludes);
							
						}*/
							
						if($discount_free !="0"){
							$freediscount ='<div class="subtotal"><span class="sub-head">Discount '.$free.':</span> <span class="price-sub">- ₹ '.$discount_free.'</span></div>';
							}else{
						
								$systmdata = $this->cart_model->getsystmdata(1);
								if($systmdata !="" && $systmdata->discount_product==1)
								{ 
									if($this->cart->total_items()==1)
									{
										$discountper = $systmdata->product1;
									}else if($this->cart->total_items()==2)
									{
										$discountper = $systmdata->product2;
									}
									else if($this->cart->total_items()==3)
									{
										$discountper = $systmdata->product3;
									}
									else if($this->cart->total_items() >=4)
									{
										$discountper = $systmdata->product4;
									}
									$discount_free=($this->cart->total()*$discountper/100); 
									
									
									$freediscount ='<div class="subtotal"><span class="sub-head">Discount :</span> <span class="price-sub">- ₹ '.$discount_free.'</span></div>';
						} } 
						$totalamount=round($totalamount-$discount_free);
					if($discount_free !="0")
					{
						$discountamount = $discount_free;
						$totalamount=round($totalamount-$discount_free);
					}
					$this->session->set_userdata("total_amount",$totalamount); 
				/* */ 
				
				/*$html .='<div class="subtotal"><span class="sub-head">Estimated GST:</span> <span class="price-sub">₹ '.round($taxinclude -$gstfreetax).'</span></div>';*/
				
				if($this->session->userdata('coupancode') !='')
				{
						$html .='<div class="subtotal"><span class="sub-head">Coupon Discount:</span> <span class="price-sub">₹ '.$discountamount.' <a  title="Delete Coupon" onclick="removecoupon();" ><i class="fa fa-trash" aria-hidden="true"></i></a></span></div>';		
				}
				
				$html .= $freediscount;
				
				if($totalamount < 1000){  $delivery ="₹ 100"; $deliverycharge = 100; }else{ $delivery ="Free"; $deliverycharge=0;}
				$totalamount=round($totalamount+$deliverycharge);
				$html .='<div class="subtotal"><span class="sub-head">Delivery:</span> <span class="price-sub">'.$delivery.'</span></div><div class="subtotal" style="border-bottom: 1px solid #d4d5d6;padding-bottom: 2px;border-top: 1px solid #d4d5d6;padding-top: 10px;"><span class="sub-head" style="font-weight: bold;">Order Total</span> <span class="price-sub" style="font-weight: bold;">₹ '.$totalamount.'</span></div>';
				
				  $this->session->set_userdata("shippingcost",$deliverycharge);	
				 
				  $this->session->set_userdata("discount_amount",$discountamount);
				  echo $html;
	}
	function checkpincode_checkout()
	{
		$pincode = $_POST['pincode'];
		$payment_method = $_POST['payment_method'];
		$data = $this->cart_model->checkpincode_checkout($pincode,$payment_method);	
		echo $data;
	}
	
	
	function check_stock(){
		
		if($this->cart->total_items() > 0) { 	
				
					$i = 1;
					$arrs = array();
						
				foreach($this->cart->contents() as $items)  
				{ 	?>
                
              <?php  $color = $items['options']['colour_id'];
			 		 $size_id = $items['options']['size_id'];
					 $pid = $items['id'];
					 
                 $stock = $this->cart_model->show_stock($colour,$size_id,$pid); 
					
				 $cartqty=$items['qty'];
				
				if($stock->qty >= $cartqty)
			{
				$res = 1;
				//array_push($arrs,$res);
			}else
			{
				$res = "0";	
				array_push($arrs,array ('response'=>$res,'pname'=>$items['name']));
			}
		}
		
		echo json_encode($arrs);
		
		}
	}
}