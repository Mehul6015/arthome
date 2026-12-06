<?php
$front_base_url = $this->config->item('front_base_url');
$base_url 		= $this->config->item('base_url');
$index_url 		= $this->config->item('index_url');
$findex_url 		= $this->config->item('findex_url');
$base_url_views = $this->config->item('base_url_views');
$http_host = $this->config->item('http_host');
?>
<!DOCTYPE html>
<html>
<head>
<title>SQ Emailer</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif;">
	<div  style="max-width:620px;margin: 0 auto;padding-top:20px;border: thin solid #f3f0f0;">
		<header style="text-align:center;">
			<a href="<?php echo $base_url ;?>"><img style="max-width:100%;display: block;" src="<?php echo $base_url_views; ?>emailer/mailimages/cart_top.png"></a>
		</header>
		<div style="background:#ababab;padding: 5% 3% 5%;text-align:center">
			<p style="font-size: 17px;letter-spacing: 0.2px;text-align:center;line-height: 30px;color:#fff;margin:0;">
				This is in reference to your order no. <strong><?php echo $order1[0]->order_id; ?></strong> that you had
				placed on <strong><?php echo date("d-m-Y",strtotime($order1[0]->cdate)); ?></strong>, while shopping on <strong><a href="<?php echo $base_url ;?>" style="color: #ffffff; text-decoration:none;">www.earthwear.in</a></strong><br>
			</p>
			<h3 style="color:#fff">Your order has been successfully canceled!</h3>
			<p style="font-size: 17px;letter-spacing: 0.5px;text-align:center;line-height: 30px;color:#fff;margin:0;">We would like to inform you that we will be refunding
			the amount in your account,
			which be reflect in your bank account/credit card
			in next 8-10 working days. We'd love to see you soon.</p>			
		</div>
		
		
		<div style="padding: 0px 30px;">
				<p style="text-align: left;text-align: left;border-bottom: 2px solid #727171;padding-bottom: 4px;"><strong>Item(s) in Your Order</strong></p>
				<table style="border-collapse: collapse;width: 100%;">
				<?php	$pvalue = 0; foreach($order1 as $items){
							if($cancelid==$items->order_item_id){
							$pvalue=($pvalue+(($items->product_item_price)*$items->product_quantity)); ?>
					<tr style="border-bottom: 2px solid #CCCECF;">
						<td style="width: 85px;padding-bottom: 10px;vertical-align: top;">
						<?php
					$img= $this->account_model->product_image($items->product_id);
					 if($img !=''){ ?>
					 <img src="<?php echo $http_host; ?>upload/products/listimg/small/<?php echo $img; ?>" style="width:85px;height:97px;border: 2px solid gray;">
					<?php } else { ?>
					<img src="<?php echo $base_url_views; ?>images/noimage.jpg" style="width:85px;height:97px;border: 2px solid gray;" >
					<?php }  ?>
						
						</td>
						<td style="text-align: left;vertical-align: top;padding-left: 15px;padding-bottom: 10px;">
							<p style="margin: 0;"><strong><?php echo $items->order_item_name; ?></strong></p>
							<p style="margin: 0;"><span style="color:gray;">Size:</span> <?php echo $items->size_name; ?> | <span style="color:gray;">Quantity:</span> <?php echo $items->product_quantity; ?></p><br>						
						</td>
						<td style="vertical-align: top;width: 150px;text-align: right;padding-bottom: 10px;">Rs.: <?php echo number_format(($items->product_item_price * $items->product_quantity),2) ?> &nbsp; <!--<del style="color:gray;">Rs.: 1599</del>--></td>
					</tr>
				<?php } } ?>
					
				</table>
			</div>
			
			
			
		<div style="margin-top: 18px;">
			<img style="max-width:100%;margin-bottom:13px;" src="<?php echo $base_url_views; ?>emailer/order-cancelled/ourshop.jpg">
			<a href="<?php echo $base_url ;?>home/shop/?category1[]=28&subcategory1=12"><img style="max-width:100%;width:32%;" src="<?php echo $base_url_views; ?>emailer/mailimages/homes2_1.png"></a>
			<a href="<?php echo $base_url ;?>home/shop/?category1[]=29&subcategory1=13"><img style="max-width:100%;width:32%;" src="<?php echo $base_url_views; ?>emailer/mailimages/homes2_2.png"></a>
			<a href="<?php echo $base_url ;?>home/shop/?category1[]=29&subcategory1=33"><img style="max-width:100%;width:32%;" src="<?php echo $base_url_views; ?>emailer/mailimages/homes2_3.png"></a>
		</div>
		<!--<footer style="background:url('<?php echo $base_url_views; ?>emailer/order-cancelled/footer_bg1.jpg');padding-bottom:5px;">
		
			<div style="text-align:center;border-bottom:1px solid #fff">
				<h3 style="color: #fff;letter-spacing: 1.5px;font-size: 16px;padding-top:10px;">Customer Care</h3>
				
				<p style="color: #fff;font-size: 12px;letter-spacing: 1px;margin-top:-7px;line-height:22px;">
					<a style="color: #fff;font-size: 12px;letter-spacing: 1px;text-decoration: none;" href="tel:+91 2242214600">+91 2242214600</a><br> 
					
					<a style="color: #fff;font-size: 12px;letter-spacing: 1px;text-decoration: none;" href="mailto:info@earthwear.in">info@earthwear.in</a>
				</p>
			</div>
			<div style="text-align: center;margin-top:10px;">
				<a href="https://www.facebook.com/earthwearIndia/"><img style="max-width:100%;margin:0 15px" src="<?php echo $base_url_views; ?>emailer/order-cancelled/facebook.png"></a>
				<a href="https://www.instagram.com/earthwearindia/?hl=en"><img style="max-width:100%;margin:0 15px" src="<?php echo $base_url_views; ?>emailer/order-cancelled/instagram.png"></a>
				<a href="https://twitter.com/earthwearIndia"><img style="max-width:100%;margin:0 15px" src="<?php echo $base_url_views; ?>emailer/order-cancelled/twitter.png"></a>
			</div>
			
		</footer>-->
	</div>

</body>
</html>
