<?php include("includes/header.php"); ?>

<style>
.default-chk{    display: flex;    margin-top: 15px;
}
.check-out-default p{    font-weight: 500;}
.check-out-default{    margin-bottom: 30px;}
</style>

<div class="offcanvas-overlay"></div>



   



 <!-- Checkout Section Start -->

    <div class="section section-padding" style="padding-bottom:0;">

        <div class="container">
 <form class="form-horizontal" action="<?php echo $base_url; ?>billship/checkout" id="checkout" method="POST">
            <!-- <div class="checkout-coupon">

                <p class="coupon-toggle">Have a coupon? <a href="#checkout-coupon-form" data-toggle="collapse">Click here to enter your code</a></p>

                <div id="checkout-coupon-form" class="collapse">

                    <div class="coupon-form">

                        <p>If you have a coupon code, please apply it below.</p>

                       

                            <input class="learts-mb-10" type="text" placeholder="Coupon code">

                            <button class="btn btn-dark btn-outline-hover-dark learts-mb-10">apply coupon</button>

                       

                    </div>

                </div>

            </div> -->

            <div class="section-title2">

                <h2 class="title">Billing details</h2>

            </div>

	 <div class="check-out-default">
		 <div class="row">
            <?php foreach ($address as $key => $all_address) {
               // echo "<pre>"; print_r($all_address);
              ?>
		 <div class="col-md-4 col-12 learts-mb-30">

                                        <h4 class="title">Address <?php echo $key + 1; ?></h4>
			 <div class="default-chk">
			  <input type="radio" id="<?php echo $all_address->id; ?>" onchange="get_address(this.value);" name="default_add" value="<?php echo $all_address->id; ?>">
  <label for="html">Use as Checkout Address</label>
			 </div>

                                        <address>

                                            <p><?php echo $all_address->first_name; ?></p>
                                            
                                              <p><?php echo $all_address->address1; ?></p>
                                              
                                              <p><?php echo $all_address->address2; ?></p>

                                            <p><?php echo $all_address->city; ?></p>
                                            
                                                 <p><?php echo $all_address->post_code; ?></p>

                                            <p>Mobile: <?php echo $all_address->phone_number; ?></p>

                                        </address>
                                        
                                          
                                         

                                    </div>
                                <?php } ?>
		  <!-- <div class="col-md-4 col-12 learts-mb-30">

                                        <h4 class="title">Address2</h4>
			 <div class="default-chk">
			  <input type="radio" id="html" name="fav_language" value="HTML">
  <label for="html">Use as Checkout Address</label>
			 </div>

                                        <address>

                                            <p>vishal</p>
                                            
                                              <p>ghg</p>
                                              
                                              <p>BD-34</p>

                                            <p>ghg,  </p>
                                            
                                                 <p>565777</p>

                                            <p>Mobile: 7738367274</p>

                                        </address>
                                        
                                          
                                         

                                    </div> -->
		  <!-- <div class="col-md-4 col-12 learts-mb-30">

                                        <h4 class="title">Address3</h4>
			 <div class="default-chk">
			  <input type="radio" id="html" name="fav_language" value="HTML">
  <label for="html">Use as Checkout Address</label>
			 </div>

                                        <address>

                                            <p>vishal</p>
                                            
                                              <p>ghg</p>
                                              
                                              <p>BD-34</p>

                                            <p>ghg,  </p>
                                            
                                                 <p>565777</p>

                                            <p>Mobile: 7738367274</p>

                                        </address>
                                        
                                          
                                         

                                    </div> -->
	 </div>
	 </div>

			<div class="row">

			<div class="col-lg-6 col-12 learts-mb-20">

			   <form action="#" class="checkout-form learts-mb-50">

                <div class="row">

                    <div class="col-md-6 col-12 learts-mb-20">

                        <label for="bdFirstName">FIrst Name <abbr class="required">*</abbr></label>

                        <input type="text" name="first_name" id="checkout_first_name" value="">

                    </div>

                    <div class="col-md-6 col-12 learts-mb-20">

                        <label for="bdLastName">Last Name <abbr class="required">*</abbr></label>

                        <input type="text" name="last_name" id="checkout_last_name">

                    </div>

                  <!--   <div class="col-12 learts-mb-20">

                        <label for="bdCompanyName">Company name (optional)</label>

                        <input type="text" id="bdCompanyName">

                    </div> -->

                    <div class="col-12 learts-mb-20">

                        <label for="bdCountry">Country <abbr class="required">*</abbr></label>

                        <select id="checkout_country" name="country" class="select2-basic">

                            <option value="">Select a country…</option>

                            <option value="AX">Åland Islands</option>

                            <option value="AF">Afghanistan</option>

                            <option value="AL">Albania</option>

                            <option value="DZ">Algeria</option>

                            <option value="AS">American Samoa</option>

                            <option value="AD">Andorra</option>

                            <option value="AO">Angola</option>

                            <option value="AI">Anguilla</option>

                            <option value="AQ">Antarctica</option>

                            <option value="AG">Antigua and Barbuda</option>

                            <option value="AR">Argentina</option>

                            <option value="AM">Armenia</option>

                            <option value="AW">Aruba</option>

                            <option value="AU">Australia</option>

                            <option value="AT">Austria</option>

                            <option value="AZ">Azerbaijan</option>

                            <option value="BS">Bahamas</option>

                            <option value="BH">Bahrain</option>

                            <option value="BD">Bangladesh</option>

                            <option value="BB">Barbados</option>

                            <option value="BY">Belarus</option>

                            <option value="PW">Belau</option>

                            <option value="BE">Belgium</option>

                            <option value="BZ">Belize</option>

                            <option value="BJ">Benin</option>

                            <option value="BM">Bermuda</option>

                            <option value="BT">Bhutan</option>

                            <option value="BO">Bolivia</option>

                            <option value="BQ">Bonaire, Saint Eustatius and Saba</option>

                            <option value="BA">Bosnia and Herzegovina</option>

                            <option value="BW">Botswana</option>

                            <option value="BV">Bouvet Island</option>

                            <option value="BR">Brazil</option>

                            <option value="IO">British Indian Ocean Territory</option>

                            <option value="BN">Brunei</option>

                            <option value="BG">Bulgaria</option>

                            <option value="BF">Burkina Faso</option>

                            <option value="BI">Burundi</option>

                            <option value="KH">Cambodia</option>

                            <option value="CM">Cameroon</option>

                            <option value="CA">Canada</option>

                            <option value="CV">Cape Verde</option>

                            <option value="KY">Cayman Islands</option>

                            <option value="CF">Central African Republic</option>

                            <option value="TD">Chad</option>

                            <option value="CL">Chile</option>

                            <option value="CN">China</option>

                            <option value="CX">Christmas Island</option>

                            <option value="CC">Cocos (Keeling) Islands</option>

                            <option value="CO">Colombia</option>

                            <option value="KM">Comoros</option>

                            <option value="CG">Congo (Brazzaville)</option>

                            <option value="CD">Congo (Kinshasa)</option>

                            <option value="CK">Cook Islands</option>

                            <option value="CR">Costa Rica</option>

                            <option value="HR">Croatia</option>

                            <option value="CU">Cuba</option>

                            <option value="CW">Curaçao</option>

                            <option value="CY">Cyprus</option>

                            <option value="CZ">Czech Republic</option>

                            <option value="DK">Denmark</option>

                            <option value="DJ">Djibouti</option>

                            <option value="DM">Dominica</option>

                            <option value="DO">Dominican Republic</option>

                            <option value="EC">Ecuador</option>

                            <option value="EG">Egypt</option>

                            <option value="SV">El Salvador</option>

                            <option value="GQ">Equatorial Guinea</option>

                            <option value="ER">Eritrea</option>

                            <option value="EE">Estonia</option>

                            <option value="ET">Ethiopia</option>

                            <option value="FK">Falkland Islands</option>

                            <option value="FO">Faroe Islands</option>

                            <option value="FJ">Fiji</option>

                            <option value="FI">Finland</option>

                            <option value="FR">France</option>

                            <option value="GF">French Guiana</option>

                            <option value="PF">French Polynesia</option>

                            <option value="TF">French Southern Territories</option>

                            <option value="GA">Gabon</option>

                            <option value="GM">Gambia</option>

                            <option value="GE">Georgia</option>

                            <option value="DE">Germany</option>

                            <option value="GH">Ghana</option>

                            <option value="GI">Gibraltar</option>

                            <option value="GR">Greece</option>

                            <option value="GL">Greenland</option>

                            <option value="GD">Grenada</option>

                            <option value="GP">Guadeloupe</option>

                            <option value="GU">Guam</option>

                            <option value="GT">Guatemala</option>

                            <option value="GG">Guernsey</option>

                            <option value="GN">Guinea</option>

                            <option value="GW">Guinea-Bissau</option>

                            <option value="GY">Guyana</option>

                            <option value="HT">Haiti</option>

                            <option value="HM">Heard Island and McDonald Islands</option>

                            <option value="HN">Honduras</option>

                            <option value="HK">Hong Kong</option>

                            <option value="HU">Hungary</option>

                            <option value="IS">Iceland</option>

                            <option value="India" selected>India</option>

                            <option value="ID">Indonesia</option>

                            <option value="IR">Iran</option>

                            <option value="IQ">Iraq</option>

                            <option value="IE">Ireland</option>

                            <option value="IM">Isle of Man</option>

                            <option value="IL">Israel</option>

                            <option value="IT">Italy</option>

                            <option value="CI">Ivory Coast</option>

                            <option value="JM">Jamaica</option>

                            <option value="JP">Japan</option>

                            <option value="JE">Jersey</option>

                            <option value="JO">Jordan</option>

                            <option value="KZ">Kazakhstan</option>

                            <option value="KE">Kenya</option>

                            <option value="KI">Kiribati</option>

                            <option value="KW">Kuwait</option>

                            <option value="KG">Kyrgyzstan</option>

                            <option value="LA">Laos</option>

                            <option value="LV">Latvia</option>

                            <option value="LB">Lebanon</option>

                            <option value="LS">Lesotho</option>

                            <option value="LR">Liberia</option>

                            <option value="LY">Libya</option>

                            <option value="LI">Liechtenstein</option>

                            <option value="LT">Lithuania</option>

                            <option value="LU">Luxembourg</option>

                            <option value="MO">Macao</option>

                            <option value="MG">Madagascar</option>

                            <option value="MW">Malawi</option>

                            <option value="MY">Malaysia</option>

                            <option value="MV">Maldives</option>

                            <option value="ML">Mali</option>

                            <option value="MT">Malta</option>

                            <option value="MH">Marshall Islands</option>

                            <option value="MQ">Martinique</option>

                            <option value="MR">Mauritania</option>

                            <option value="MU">Mauritius</option>

                            <option value="YT">Mayotte</option>

                            <option value="MX">Mexico</option>

                            <option value="FM">Micronesia</option>

                            <option value="MD">Moldova</option>

                            <option value="MC">Monaco</option>

                            <option value="MN">Mongolia</option>

                            <option value="ME">Montenegro</option>

                            <option value="MS">Montserrat</option>

                            <option value="MA">Morocco</option>

                            <option value="MZ">Mozambique</option>

                            <option value="MM">Myanmar</option>

                            <option value="NA">Namibia</option>

                            <option value="NR">Nauru</option>

                            <option value="NP">Nepal</option>

                            <option value="NL">Netherlands</option>

                            <option value="NC">New Caledonia</option>

                            <option value="NZ">New Zealand</option>

                            <option value="NI">Nicaragua</option>

                            <option value="NE">Niger</option>

                            <option value="NG">Nigeria</option>

                            <option value="NU">Niue</option>

                            <option value="NF">Norfolk Island</option>

                            <option value="KP">North Korea</option>

                            <option value="MK">North Macedonia</option>

                            <option value="MP">Northern Mariana Islands</option>

                            <option value="NO">Norway</option>

                            <option value="OM">Oman</option>

                            <option value="PK">Pakistan</option>

                            <option value="PS">Palestinian Territory</option>

                            <option value="PA">Panama</option>

                            <option value="PG">Papua New Guinea</option>

                            <option value="PY">Paraguay</option>

                            <option value="PE">Peru</option>

                            <option value="PH">Philippines</option>

                            <option value="PN">Pitcairn</option>

                            <option value="PL">Poland</option>

                            <option value="PT">Portugal</option>

                            <option value="PR">Puerto Rico</option>

                            <option value="QA">Qatar</option>

                            <option value="RE">Reunion</option>

                            <option value="RO">Romania</option>

                            <option value="RU">Russia</option>

                            <option value="RW">Rwanda</option>

                            <option value="ST">São Tomé and Príncipe</option>

                            <option value="BL">Saint Barthélemy</option>

                            <option value="SH">Saint Helena</option>

                            <option value="KN">Saint Kitts and Nevis</option>

                            <option value="LC">Saint Lucia</option>

                            <option value="SX">Saint Martin (Dutch part)</option>

                            <option value="MF">Saint Martin (French part)</option>

                            <option value="PM">Saint Pierre and Miquelon</option>

                            <option value="VC">Saint Vincent and the Grenadines</option>

                            <option value="WS">Samoa</option>

                            <option value="SM">San Marino</option>

                            <option value="SA">Saudi Arabia</option>

                            <option value="SN">Senegal</option>

                            <option value="RS">Serbia</option>

                            <option value="SC">Seychelles</option>

                            <option value="SL">Sierra Leone</option>

                            <option value="SG">Singapore</option>

                            <option value="SK">Slovakia</option>

                            <option value="SI">Slovenia</option>

                            <option value="SB">Solomon Islands</option>

                            <option value="SO">Somalia</option>

                            <option value="ZA">South Africa</option>

                            <option value="GS">South Georgia/Sandwich Islands</option>

                            <option value="KR">South Korea</option>

                            <option value="SS">South Sudan</option>

                            <option value="ES">Spain</option>

                            <option value="LK">Sri Lanka</option>

                            <option value="SD">Sudan</option>

                            <option value="SR">Suriname</option>

                            <option value="SJ">Svalbard and Jan Mayen</option>

                            <option value="SZ">Swaziland</option>

                            <option value="SE">Sweden</option>

                            <option value="CH">Switzerland</option>

                            <option value="SY">Syria</option>

                            <option value="TW">Taiwan</option>

                            <option value="TJ">Tajikistan</option>

                            <option value="TZ">Tanzania</option>

                            <option value="TH">Thailand</option>

                            <option value="TL">Timor-Leste</option>

                            <option value="TG">Togo</option>

                            <option value="TK">Tokelau</option>

                            <option value="TO">Tonga</option>

                            <option value="TT">Trinidad and Tobago</option>

                            <option value="TN">Tunisia</option>

                            <option value="TR">Turkey</option>

                            <option value="TM">Turkmenistan</option>

                            <option value="TC">Turks and Caicos Islands</option>

                            <option value="TV">Tuvalu</option>

                            <option value="UG">Uganda</option>

                            <option value="UA">Ukraine</option>

                            <option value="AE">United Arab Emirates</option>

                            <option value="GB">United Kingdom (UK)</option>

                            <option value="US">United States (US)</option>

                            <option value="UM">United States (US) Minor Outlying Islands</option>

                            <option value="UY">Uruguay</option>

                            <option value="UZ">Uzbekistan</option>

                            <option value="VU">Vanuatu</option>

                            <option value="VA">Vatican</option>

                            <option value="VE">Venezuela</option>

                            <option value="VN">Vietnam</option>

                            <option value="VG">Virgin Islands (British)</option>

                            <option value="VI">Virgin Islands (US)</option>

                            <option value="WF">Wallis and Futuna</option>

                            <option value="EH">Western Sahara</option>

                            <option value="YE">Yemen</option>

                            <option value="ZM">Zambia</option>

                            <option value="ZW">Zimbabwe</option>

                        </select>

                    </div>

                    <div class="col-12 learts-mb-20">

                        <label for="bdAddress1">Street address <abbr class="required">*</abbr></label>

                        <input type="text" id="checkout_address1" name="address1" placeholder="House number and street name">

                    </div>

                    <div class="col-12 learts-mb-20">

                        <label for="bdAddress2" class="sr-only">Apartment, suite, unit etc. (optional)</label>

                        <input type="text" id="checkout_address2" name="address2" placeholder="Apartment, suite, unit etc. (optional) ">

                    </div>

                    <div class="col-12 learts-mb-20">

                        <label for="bdTownOrCity">Town / City <abbr class="required">*</abbr></label>

                        <input type="text" name="city" id="checkout_city">

                    </div>

                    <div class="col-12 learts-mb-20">

                        <label for="bdDistrict">State <abbr class="required">*</abbr></label>
                        <input type="text" name="state" id="state">
                        <!-- <select id="bdDistrict" name="state" id="checkout_district" class="select2-basic">

                            <option value="">Select an option…</option>

                            <option value="BD-05">Bagerhat</option>

                            <option value="BD-01">Bandarban</option>

                            <option value="BD-02">Barguna</option>

                            <option value="BD-06">Barishal</option>

                            <option value="BD-07">Bhola</option>

                            <option value="BD-03">Bogura</option>

                            <option value="BD-04">Brahmanbaria</option>

                            <option value="BD-09">Chandpur</option>

                            <option value="BD-10">Chattogram</option>

                            <option value="BD-12">Chuadanga</option>

                            <option value="BD-11">Cox's Bazar</option>

                            <option value="BD-08">Cumilla</option>

                            <option value="BD-13">Dhaka</option>

                            <option value="BD-14">Dinajpur</option>

                            <option value="BD-15">Faridpur </option>

                            <option value="BD-16">Feni</option>

                            <option value="BD-19">Gaibandha</option>

                            <option value="BD-18">Gazipur</option>

                            <option value="BD-17">Gopalganj</option>

                            <option value="BD-20">Habiganj</option>

                            <option value="BD-21">Jamalpur</option>

                            <option value="BD-22">Jashore</option>

                            <option value="BD-25">Jhalokati</option>

                            <option value="BD-23">Jhenaidah</option>

                            <option value="BD-24">Joypurhat</option>

                            <option value="BD-29">Khagrachhari</option>

                            <option value="BD-27">Khulna</option>

                            <option value="BD-26">Kishoreganj</option>

                            <option value="BD-28">Kurigram</option>

                            <option value="BD-30">Kushtia</option>

                            <option value="BD-31">Lakshmipur</option>

                            <option value="BD-32">Lalmonirhat</option>

                            <option value="BD-36">Madaripur</option>

                            <option value="BD-37">Magura</option>

                            <option value="BD-33">Manikganj </option>

                            <option value="BD-39">Meherpur</option>

                            <option value="BD-38">Moulvibazar</option>

                            <option value="BD-35">Munshiganj</option>

                            <option value="BD-34">Mymensingh</option>

                            <option value="BD-48">Naogaon</option>

                            <option value="BD-43">Narail</option>

                            <option value="BD-40">Narayanganj</option>

                            <option value="BD-42">Narsingdi</option>

                            <option value="BD-44">Natore</option>

                            <option value="BD-45">Nawabganj</option>

                            <option value="BD-41">Netrakona</option>

                            <option value="BD-46">Nilphamari</option>

                            <option value="BD-47">Noakhali</option>

                            <option value="BD-49">Pabna</option>

                            <option value="BD-52">Panchagarh</option>

                            <option value="BD-51">Patuakhali</option>

                            <option value="BD-50">Pirojpur</option>

                            <option value="BD-53">Rajbari</option>

                            <option value="BD-54">Rajshahi</option>

                            <option value="BD-56">Rangamati</option>

                            <option value="BD-55">Rangpur</option>

                            <option value="BD-58">Satkhira</option>

                            <option value="BD-62">Shariatpur</option>

                            <option value="BD-57">Sherpur</option>

                            <option value="BD-59">Sirajganj</option>

                            <option value="BD-61">Sunamganj</option>

                            <option value="BD-60">Sylhet</option>

                            <option value="BD-63">Tangail</option>

                            <option value="BD-64">Thakurgaon</option>

                        </select> -->

                    </div>

                    <div class="col-12 learts-mb-20">

                        <label for="bdPostcode">Postcode / ZIP (optional)</label>

                        <input type="text" name="zip_code" id="checkout_zip_code">

                    </div>

                    <div class="col-md-6 col-12 learts-mb-20">

                        <label for="bdEmail">Email address <abbr class="required">*</abbr></label>

                        <input type="text" name="email_address" id="checkout_email_address">

                    </div>

                    <div class="col-md-6 col-12 learts-mb-30">

                        <label for="bdPhone">Phone <abbr class="required">*</abbr></label>

                        <input type="text" name="phone_number" id="checkout_phone_number">

                    </div>

                  <!--  <div class="col-12 learts-mb-40">

                        <div class="form-check">

                            <input type="checkbox" class="form-check-input" id="exampleCheck1">

                            <label class="form-check-label" for="exampleCheck1">Create an account?</label>

                        </div>

                    </div>-->

                    <div class="col-12 learts-mb-20">

                        <label for="bdOrderNote">Order Notes (optional)</label>

                        <textarea name="order_notes" id="checkout_order_notes" placeholder="Notes about your order, e.g. special notes for delivery."></textarea>

                    </div>

                </div>

            </form>

			</div>

			

			<div class="col-lg-6 col-12 learts-mb-20">

			 <div class="order-review">

                        <table class="table">

                            <thead>

                                <tr>

                                    <th class="name">Product</th>

                                    <th class="total">Subtotal</th>

                                </tr>

                            </thead>

                            <tbody>

                                <?php 
                        $cart_subtotal=0;
                        foreach($this->cart->contents() as $items) {
                            
                          $cart_subtotal = $cart_subtotal + $items['subtotal'];
                          ?>
                            
                                <tr>

                                    <td class="name"><?php echo $items['name']; ?>&nbsp; <strong class="quantity">×&nbsp;<?php echo $items['qty']; ?></strong><br>Size - <?php echo $items['options']['size_name']; ?></td>

                                    <td class="total"><span><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $items['price']; ?></span></td>

                                </tr>
                            <?php } ?>
                                <!-- <tr>

                                    <td class="name">Earth Rhythm&nbsp; <strong class="quantity">×&nbsp;1</strong></td>

                                    <td class="total"><span><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></td>

                                </tr> -->

                                <!-- <tr>

                                    <td class="name">Body Shop&nbsp; <strong class="quantity">×&nbsp;1</strong></td>

                                    <td class="total"><span><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></td>

                                </tr> -->

                            </tbody>

                            <tfoot>
								
							

                                <tr class="subtotal">

                                    <th>Subtotal</th>

                                    <td><span><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $cart_subtotal; ?></span></td>

                                </tr>
                                <?php $discountamount=0; if($this->session->userdata('coupancode') !=''){
                                $coupan_type=$this->session->userdata('coupanvalue'); 
                            if($coupan_type==0){ 
                                $discount=($this->cart->total()*$this->session->userdata('discount')/100);
                                $discountamount = $discount;
                             }
                             else{
                                $discountamount = $this->session->userdata('discount');
                             } 
                         } ?>
                         <tr class="subtotal">

                            <th>Discount</th>

                            <td><span class="amount"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $discountamount; ?></span></td>

                        </tr>

                                <tr class="total">

                                    <th>Total</th>

                                    <td><strong><span><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $totalamount=round($cart_subtotal-$discountamount); ?></span></strong></td>

                                </tr>
                                <?php $this->session->set_userdata("total_amount",$totalamount); ?>
                            </tfoot>

                        </table>

                    </div>

					

					  <div class="order-payment">

                        <div class="payment-method">

                            <div class="accordion" id="paymentMethod">

                              <!--   <div class="card active">

                                    <div class="card-header">

                                        <button data-toggle="collapse" data-target="#checkPayments">Check payments</button>

                                    </div>

                                    <div id="checkPayments" class="collapse show" data-parent="#paymentMethod">

                                        <div class="card-body">

                                            <p>Please send a check to Store Name, Store Street, Store Town, Store State / County, Store Postcode.</p>

                                        </div>

                                    </div>

                                </div> -->

                                <div class="card active">
									<p style="    color: #000;
    font-weight: 500;">Select one payment option</p>

                                    <div class="card-header">

                                       <!--  <button data-toggle="collapse" data-target="#cashkPayments">Cash on delivery </button> -->
                                       <input id="cod" type="radio" name="payment" value="1">&nbsp;Cash on delivery

                                    </div>

                                    <div id="cashkPayments" class="collapse show" data-parent="#paymentMethod">

                                        <div class="card-body">

                                            <p>Pay with cash upon delivery.</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="card">

                                    <div class="card-header">

                                        <!-- <button data-toggle="collapse" data-target="#payPalPayments">PayPal <img src="<?php echo $base_url_views; ?>/images/others/pay-2.png" alt=""></button> -->

                                        <input id="cod" type="radio" name="payment" value="2">&nbsp;Rozarpay <img src="<?php echo $base_url_views; ?>/images/others/pay-2.png" alt=""> 


                                    </div>

                                    <div id="payPalPayments" class="collapse" data-parent="#paymentMethod">

                                        <div class="card-body">

                                            <p>Pay via Rozarpay; you can pay with your credit card or Debit card or Net baniking.</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>
                        <div id="error_checkout" class="error alert-message valierror" style="display:none;color:#fff;"></div>
                        <div class="text-center">

                            <p class="payment-note">Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our privacy policy.</p>

                            <button href="javascript:void(0);" type="button" onclick="checkout();" class="btn btn-dark btn-outline-hover-dark">place order</button>

                        </div>

                    </div>

					

			</div>

			

			</div>

			

			

			

         

           <!--  <div class="section-title2 text-center">

                <h2 class="title">Your order</h2>

            </div> -->

           <!--  <div class="row learts-mb-n30">

                <div class="col-lg-6 order-lg-2 learts-mb-30">

                    <div class="order-review">

                        <table class="table">

                            <thead>

                                <tr>

                                    <th class="name">Product</th>

                                    <th class="total">Subtotal</th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td class="name">Plum&nbsp; <strong class="quantity">×&nbsp;1</strong></td>

                                    <td class="total"><span><i class="fa fa-inr" aria-hidden="true"></i> 463.00</span></td>

                                </tr>

                                <tr>

                                    <td class="name">Earth Rhythm&nbsp; <strong class="quantity">×&nbsp;1</strong></td>

                                    <td class="total"><span><i class="fa fa-inr" aria-hidden="true"></i> 560.00</span></td>

                                </tr>

                                <tr>

                                    <td class="name">Body Shop&nbsp; <strong class="quantity">×&nbsp;1</strong></td>

                                    <td class="total"><span><i class="fa fa-inr" aria-hidden="true"></i> 1596.00</span></td>

                                </tr>

                            </tbody>

                            <tfoot>

                                <tr class="subtotal">

                                    <th>Subtotal</th>

                                    <td><span><i class="fa fa-inr" aria-hidden="true"></i> 2619.00</span></td>

                                </tr>

                                <tr class="total">

                                    <th>Total</th>

                                    <td><strong><span><i class="fa fa-inr" aria-hidden="true"></i> 2619.00</span></strong></td>

                                </tr>

                            </tfoot>

                        </table>

                    </div>

                </div>

                <div class="col-lg-6 order-lg-1 learts-mb-30">

                    <div class="order-payment">

                        <div class="payment-method">

                            <div class="accordion" id="paymentMethod">

                         

                                <div class="card active">

                                    <div class="card-header">

                                        <button data-toggle="collapse" data-target="#cashkPayments">Cash on delivery </button>

                                    </div>

                                    <div id="cashkPayments" class="collapse show" data-parent="#paymentMethod">

                                        <div class="card-body">

                                            <p>Pay with cash upon delivery.</p>

                                        </div>

                                    </div>

                                </div>

                                <div class="card">

                                    <div class="card-header">

                                        <button data-toggle="collapse" data-target="#payPalPayments">PayPal <img src="assets/images/others/pay-2.png" alt=""></button>

                                    </div>

                                    <div id="payPalPayments" class="collapse" data-parent="#paymentMethod">

                                        <div class="card-body">

                                            <p>Pay via PayPal; you can pay with your credit card if you don’t have a PayPal account.</p>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="text-center">

                            <p class="payment-note">Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our privacy policy.</p>

                            <button class="btn btn-dark btn-outline-hover-dark">place order</button>

                        </div>

                    </div>

                </div>

            </div> -->
        </form>
        </div>

    </div>
    <div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=7575800434"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
<?php include("includes/footer.php"); ?>
<script type="text/javascript">
    function get_address(addid) {
        
        var url = '<?php echo $base_url ?>home/get_address';
    $.ajax({
    url:url,
    type:'post',
    data:'aid='+addid+'&sid=',
    success:function(msg)
    {
        console.log("msg", msg)
        var new_data = JSON.parse(msg);
        $("#checkout_first_name").val(new_data.fname);
        $("#checkout_last_name").val(new_data.lname);
        $("#checkout_country").val(new_data.country);
        $("#checkout_address1").val(new_data.address1);
        $("#checkout_address2").val(new_data.address2);
        $("#checkout_city").val(new_data.city);
        $("#state").val(new_data.state);
        $("#checkout_zip_code").val(new_data.post_code);
        $("#checkout_email_address").val(new_data.email_address);
        $("#checkout_phone_number").val(new_data.phone_number);
    }
    });
    }
</script>
<script>

    function checkout(){

    

        

        var checkout_first_name = $("#checkout_first_name").val();

        if(checkout_first_name == ''){

            $("#error_checkout").html("Please Enter First Name.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

        var checkout_last_name = $("#checkout_last_name").val();

        if(checkout_last_name == ''){

            $("#error_checkout").html("Please Enter Last Name.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

        var checkout_country = $("#checkout_country").val();

        if(checkout_country == ''){

            $("#error_checkout").html("Please Select Country.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

    // var checkout_company_name = $("#checkout_company_name").val();

    // if(checkout_company_name == ''){

        //  $("#error_checkout").html("Please Enter Company name.");

        //  $('#error_checkout').show().delay(0).fadeIn('show');

        //  $('#error_checkout').show().delay(2000).fadeOut('show');

        //  return false;

        // }

        
        var checkout_address1 = $("#checkout_address1").val();

        if(checkout_address1 == ''){

            $("#error_checkout").html("Please Enter Address1.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }
        



        // var checkout_state = $("#checkout_state").val();

        // if(checkout_state == ''){

        //     $("#error_checkout").html("Please Select State.");

        //     $('#error_checkout').show().delay(0).fadeIn('show');

        //     $('#error_checkout').show().delay(2000).fadeOut('show');

        //     return false;

        // }

    var checkout_city = $("#checkout_city").val();

        if(checkout_city == ''){

            $("#error_checkout").html("Please Enter City.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

    var checkout_zip_code = $("#checkout_zip_code").val();

        if(checkout_zip_code == ''){

            $("#error_checkout").html("Please Enter Zip / Postal Code.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

        

        var em = $("#checkout_zip_code").val();

         var filter=/^[0-9]{6}$/;

        if (!filter.test(em)) { 

        $("#error_checkout").html("Enter Zip Code should be 6 digits");

        $('#error_checkout').show().delay(0).fadeIn('show');

        $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }



        


        



    // var checkout_address2 = $("#checkout_address2").val();

        // if(checkout_address2 == ''){

        //  $("#error_checkout").html("Please Enter Address2.");

        //  $('#error_checkout').show().delay(0).fadeIn('show');

        //  $('#error_checkout').show().delay(2000).fadeOut('show');

        //  return false;

        // }


    var checkout_email_address = $("#checkout_email_address").val();

        if(checkout_email_address == ''){

            $("#error_checkout").html("Please Enter Email Address.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }


        var email = $("#checkout_email_address").val();

         var filter_email=/^([a-zA-Z0-9_\.\-])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;

        if (!filter_email.test(email)) {    

        $("#error_checkout").html("Enter Valid Email Address");

        $('#error_checkout').show().delay(0).fadeIn('show');

        $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

        var checkout_phone_number = $("#checkout_phone_number").val();

        if(checkout_phone_number == ''){

            $("#error_checkout").html("Please Enter Phone Number.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

        var emn = $("#checkout_phone_number").val();

         var filter_number=/^[0-9]{10}$/;

        if (!filter_number.test(emn)) { 

        $("#error_checkout").html("Enter Phone Number should be 10 digits");

        $('#error_checkout').show().delay(0).fadeIn('show');

        $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

        }

        

    var payment_method = $("input[name='payment']:checked").val();  

        

    if(payment_method == '' || payment_method == undefined){

      $("#error_checkout").html("Please Select Payment method.");

            $('#error_checkout').show().delay(0).fadeIn('show');

            $('#error_checkout').show().delay(2000).fadeOut('show');

            return false;

    }

        

        $('#checkout').submit();

    

        // jQuery("#payment_btn").prop("disabled",true);    

    }

</script>