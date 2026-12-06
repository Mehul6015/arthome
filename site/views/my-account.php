<?php include("includes/header.php"); ?>

<style>
 .btn-info1{    border-color: #000000;
    background-color: #000000;
    color: #FFFFFF;
    padding: 5px 22px;
    margin-top: 10px;}   
.btn-info1:hover{ color: #FFFFFF;}
.nw-btn{background-color: #000;
    color: #fff;
    border-radius: 30px;
    padding: 10px 20px;}
.btn-r{display: flex;}
.btn-r label {padding-left:5px;}
.new-add{    margin-top: 30px;margin-bottom: 20px;}
.view-mod{border: none;
    background-color: #fff;}
.modal-dialog{padding: 20px;
    width: 1024px;
    max-width: 100%;    margin: 0 auto;}
.prod{    width: 100%;
    display: table;}
.pro-p-d{display: inline-flex;padding: 16px 0px;    width: 100%;}
.product-detna p{margin: 0;}
.product-deliver p{margin: 0;}
.pro-total p{margin: 0;}
.pro-total p span{color: #000;
    font-weight: 600;}
.pro-total{    margin-top: 20px;    margin-top: 20px;
    border-top: 1px solid #ddd;
    padding-top: 18px;}
    
</style>

<div class="offcanvas-overlay"></div>
   

 <!-- My Account Section Start -->

    <div class="section section-padding">

        <div class="container">

            <div class="row learts-mb-n30">



                <!-- My Account Tab List Start -->

                <div class="col-lg-4 col-12 learts-mb-30">

                    <div class="myaccount-tab-list nav">

                        <a href="#dashboad" class="active" data-toggle="tab">Dashboard <i class="far fa-home"></i></a>

                        <a href="#orders" data-toggle="tab">Orders <i class="far fa-file-alt"></i></a>

                        <!-- <a href="#download" data-toggle="tab">Download <i class="far fa-arrow-to-bottom"></i></a> -->

                        <a href="#address" data-toggle="tab">Address <i class="far fa-map-marker-alt"></i></a>

                        <a href="#account-info" data-toggle="tab">Account Details <i class="far fa-user"></i></a>

                        <a href="<?php echo $base_url; ?>logout">Logout <i class="far fa-sign-out-alt"></i></a>

                    </div>

                </div>

                <!-- My Account Tab List End -->



                <!-- My Account Tab Content Start -->

                <div class="col-lg-8 col-12 learts-mb-30">

                    <div class="tab-content">



                        <!-- Single Tab Content Start -->

                        <div class="tab-pane fade show active" id="dashboad">

                            <div class="myaccount-content dashboad">

                                <p>Hello <strong><?php echo $user->fname; ?></strong> (not <strong><?php echo $user->fname; ?></strong>? <a href="<?php echo $base_url; ?>logout">Log out</a>)</p>

                                <p>From your account dashboard you can view your <span>recent orders</span>, manage your <span>shipping and billing addresses</span>, and <span>edit your password and account details</span>.</p>

                            </div>

                        </div>

                        <!-- Single Tab Content End -->



                        <!-- Single Tab Content Start -->

                        <div class="tab-pane fade" id="orders">

                            <div class="myaccount-content order">

                                <div class="table-responsive">

                                    <table class="table">

                                        <thead>

                                            <tr>

                                                <th>Order</th>

                                                <th>Date</th>

                                                <th>Status</th>

                                                <th>Total</th>

                                                <th>Action</th>

                                            </tr>

                                        </thead>

                                        <tbody>
                                            <?php foreach ($order as $key => $orders) {
                                             ?>
                                            <tr>

                                                <td><?php echo $orders->order_number; ?></td>

                                                <td><?php $order_date = strtotime( $orders->cdate );
                                    echo $mysqldate = date( 'F d, Y', $order_date ); ?></td>

                                                <td><?php if($orders->order_status=="P"){echo "Pending";}
                                                          if($orders->order_status=="C"){echo "Cancel";} ?></td>

                                                <td><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $orders->order_total; ?></td>

                                                <td><button type="button" class="view-mod" data-toggle="modal" data-target="#myModal1<?php echo $orders->order_number; ?>">View</button></td>

                                            </tr>
                                        <?php } ?>
                                            <!-- <tr>

                                                <td>2</td>

                                                <td>July 22, 2018</td>

                                                <td>On Track</td>

                                                <td><i class="fa fa-inr" aria-hidden="true"></i> 591.00</td>

                                                <td><a href="shopping-cart.html">View</a></td>

                                            </tr> -->

                                            <!-- <tr>

                                                <td>3</td>

                                                <td>June 12, 2017</td>

                                                <td>Delivered</td>

                                                <td><i class="fa fa-inr" aria-hidden="true"></i> 1500.00</td>

                                                <td><a href="shopping-cart.html">View</a></td>

                                            </tr> -->

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                        <!-- Single Tab Content End -->



                        <!-- Single Tab Content Start -->

                      <!--   <div class="tab-pane fade" id="download">

                            <div class="myaccount-content download">

                                <div class="table-responsive">

                                    <table class="table">

                                        <thead>

                                            <tr>

                                                <th>Product</th>

                                                <th>Date</th>

                                                <th>Expire</th>

                                                <th>Download</th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            <tr>

                                                <td>Plum</td>

                                                <td>Aug 22, 2018</td>

                                                <td>Yes</td>

                                                <td><a href="#"><i class="far fa-arrow-to-bottom mr-1"></i> Download File</a></td>

                                            </tr>

                                            <tr>

                                                <td>Earth Rhythm</td>

                                                <td>Sep 12, 2018</td>

                                                <td>Never</td>

                                                <td><a href="#"><i class="far fa-arrow-to-bottom mr-1"></i> Download File</a></td>

                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div> -->

                        <!-- Single Tab Content End -->



                        <!-- Single Tab Content Start -->

                        <div class="tab-pane fade" id="address">

                            <div class="myaccount-content address">

                                <p>The following addresses will be used on the checkout page by default.</p>

                                <div class="row learts-mb-n30">
                                    <?php foreach ($address as $key => $all_address) {

                                      ?>

                                    <div class="col-md-6 col-12 learts-mb-30">

                                        <h4 class="title">Address<?php echo $key+1; ?></h4>

                                        <address>

                                            <p><strong><?php echo $all_address->first_name; ?></strong></p>
                                            
                                              <p><strong><?php echo $all_address->city; ?></strong></p>
                                              
                                              <p><strong><?php echo $all_address->state; ?></strong></p>

                                            <p><?php echo $all_address->address1; ?>, <?php echo $all_address->address2; ?> </p>
                                            
                                                 <p><?php echo $all_address->post_code; ?></p>

                                            <p>Mobile: <?php echo $all_address->phone_number; ?></p>

                                        </address>
                                        
                                          <!-- <button type="button" class="btn btn-info1" data-toggle="collapse" data-target="#demo">Edit</button> -->
                                          
                                          
                                              <a href="<?php echo $base_url; ?>home/delete_address/<?php echo $all_address->id; ?>" class="btn btn-info1">Delete</a>
                                         

                                    </div>
                                    
                                                     
                                    <?php } ?>
                                    <!-- <div class="col-md-6 col-12 learts-mb-30">

                                        <h4 class="title">Address 2</h4>

                                              <address>

                                            <p><strong>Test</strong></p>
                                            
                                              <p><strong>Mumbai</strong></p>
                                              
                                              <p><strong>Maharashta</strong></p>

                                            <p>Lorem ipsum dolor sit amet, Lorem ipsum </p>
                                            
                                                 <p>400037</p>

                                            <p>Mobile: 9874563210</p>

                                        </address>
                                        
                                        
                                         <button type="button" class="btn btn-info1" data-toggle="collapse" data-target="#demo1">Edit</button>
                                         
                                          <button type="button" class="btn btn-info1">Delete</button>

                                    </div> -->
                                    
                                    
                                    
                                    
                                    
                                         <div id="demo" class="collapse">
   <div class="account-details-form">
<div class="container">
    <h4 style="    margin-bottom: 16px;">Edit Address</h4><span class="btn-r"> 
        <input type="radio" id="male" name="gender" value="male">
  <label for="male">Same As Billing Address</span>
                                    <form action="#">

                                        <div class="row learts-mb-n30">

                                        <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdFirstName">FIrst Name <abbr class="required">*</abbr></label>
                        <input type="text" id="bdFirstName">
                    </div>

                                    <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdLastName">Last Name <abbr class="required">*</abbr></label>
                        <input type="text" id="bdLastName">
                    </div>

                                          <div class="col-12 learts-mb-20">
                        <label for="bdCompanyName">Company name (optional)</label>
                        <input type="text" id="bdCompanyName">
                    </div>

                                               <div class="col-12 learts-mb-20">
                        <label for="bdCountry">Country <abbr class="required">*</abbr></label>
                        <select id="bdCountry1" class="select2-basic">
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
                            <option value="IN" selected>India</option>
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
                        <input type="text" id="bdAddress1" placeholder="House number and street name">
                    </div>
                                            
                                              <div class="col-12 learts-mb-20">
                        <label for="bdAddress2" class="sr-only">Apartment, suite, unit etc. (optional)</label>
                        <input type="text" id="bdAddress2" placeholder="Apartment, suite, unit etc. (optional) ">
                    </div>

<div class="col-12 learts-mb-20">
                        <label for="bdTownOrCity">Town / City <abbr class="required">*</abbr></label>
                        <input type="text" id="bdTownOrCity">
                    </div>
                    
                    
                      <div class="col-12 learts-mb-20">
                        <label for="bdDistrict">District <abbr class="required">*</abbr></label>
                        <select id="bdDistrict1" class="select2-basic">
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
                        </select>
                    </div>
                    
                      <div class="col-12 learts-mb-20">
                        <label for="bdPostcode">Postcode / ZIP (optional)</label>
                        <input type="text" id="bdPostcode">
                    </div>
                    
                      <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdEmail">Email address <abbr class="required">*</abbr></label>
                        <input type="text" id="bdEmail">
                    </div>
                    
                    <div class="col-md-6 col-12 learts-mb-30">
                        <label for="bdPhone">Phone <abbr class="required">*</abbr></label>
                        <input type="text" id="bdPhone">
                    </div>
                    
                      <div class="col-12 learts-mb-40">
                        <a href="#" class="nw-btn">SAVE AND CONTINUE</a>
                    </div>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    

                                        </div>
</div>
                                    </form>

                                </div>
  </div>
              
                                    
                                    
                                    
                                    
                                    
                                         <div id="demo1" class="collapse">
   <div class="account-details-form">
<div class="container">
    <h4 style="    margin-bottom: 16px;">Edit Address</h4><span class="btn-r"> <input type="radio" id="male" name="gender" value="male">
  <label for="male">Same As Billing Address</span>
                                    <form action="#">

                                        <div class="row learts-mb-n30">

                                        <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdFirstName">FIrst Name <abbr class="required">*</abbr></label>
                        <input type="text" id="bdFirstName">
                    </div>

                                    <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdLastName">Last Name <abbr class="required">*</abbr></label>
                        <input type="text" id="bdLastName">
                    </div>

                                          <div class="col-12 learts-mb-20">
                        <label for="bdCompanyName">Company name (optional)</label>
                        <input type="text" id="bdCompanyName">
                    </div>

                                               <div class="col-12 learts-mb-20">
                        <label for="bdCountry">Country <abbr class="required">*</abbr></label>
                        <select id="bdCountry" class="select2-basic">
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
                            <option value="IN" selected>India</option>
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
                        <input type="text" id="bdAddress1" placeholder="House number and street name">
                    </div>
                                            
                                              <div class="col-12 learts-mb-20">
                        <label for="bdAddress2" class="sr-only">Apartment, suite, unit etc. (optional)</label>
                        <input type="text" id="bdAddress2" placeholder="Apartment, suite, unit etc. (optional) ">
                    </div>

<div class="col-12 learts-mb-20">
                        <label for="bdTownOrCity">Town / City <abbr class="required">*</abbr></label>
                        <input type="text" id="bdTownOrCity">
                    </div>
                    
                    
                      <div class="col-12 learts-mb-20">
                        <label for="bdDistrict">District <abbr class="required">*</abbr></label>
                        <select id="bdDistrict" class="select2-basic">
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
                        </select>
                    </div>
                    
                      <div class="col-12 learts-mb-20">
                        <label for="bdPostcode">Postcode / ZIP (optional)</label>
                        <input type="text" id="bdPostcode">
                    </div>
                    
                      <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdEmail">Email address <abbr class="required">*</abbr></label>
                        <input type="text" id="bdEmail">
                    </div>
                    
                    <div class="col-md-6 col-12 learts-mb-30">
                        <label for="bdPhone">Phone <abbr class="required">*</abbr></label>
                        <input type="text" id="bdPhone">
                    </div>
                    
                      <div class="col-12 learts-mb-40">
                        <a href="#" class="nw-btn">SAVE AND CONTINUE</a>
                    </div>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    

                                        </div>
</div>
                                    </form>

                                </div>
  </div>

                                </div>

                            </div>
                            
                            
                            
                            <div class="new-add">
                               
                                     <button type="button" class="btn btn-info1" data-toggle="collapse" data-target="#demo3">Add Address</button>
                               
                            </div>
                            
                            
                             <div id="demo3" class="collapse">
   <div class="account-details-form">
<div class="container">
<span class="btn-r"> <input type="radio" id="male" name="gender" value="male">
  <label for="male">Same As Billing Address</span>
                                    <form action="#">

                                        <div class="row learts-mb-n30">

                                        <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdFirstName">FIrst Name <abbr class="required">*</abbr></label>
                        <input type="text" id="bdFirstName">
                    </div>

                                    <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdLastName">Last Name <abbr class="required">*</abbr></label>
                        <input type="text" id="bdLastName">
                    </div>

                                          <div class="col-12 learts-mb-20">
                        <label for="bdCompanyName">Company name (optional)</label>
                        <input type="text" id="bdCompanyName">
                    </div>

                                               <div class="col-12 learts-mb-20">
                        <label for="bdCountry">Country <abbr class="required">*</abbr></label>
                        <select id="bdCountry4" class="select2-basic">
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
                            <option value="IN" selected>India</option>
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
                        <input type="text" id="bdAddress1" placeholder="House number and street name">
                    </div>
                                            
                                              <div class="col-12 learts-mb-20">
                        <label for="bdAddress2" class="sr-only">Apartment, suite, unit etc. (optional)</label>
                        <input type="text" id="bdAddress2" placeholder="Apartment, suite, unit etc. (optional) ">
                    </div>

<div class="col-12 learts-mb-20">
                        <label for="bdTownOrCity">Town / City <abbr class="required">*</abbr></label>
                        <input type="text" id="bdTownOrCity">
                    </div>
                    
                    
                      <div class="col-12 learts-mb-20">
                        <label for="bdDistrict">District <abbr class="required">*</abbr></label>
                        <select id="bdDistrict4" class="select2-basic">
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
                        </select>
                    </div>
                    
                      <div class="col-12 learts-mb-20">
                        <label for="bdPostcode">Postcode / ZIP (optional)</label>
                        <input type="text" id="bdPostcode">
                    </div>
                    
                      <div class="col-md-6 col-12 learts-mb-20">
                        <label for="bdEmail">Email address <abbr class="required">*</abbr></label>
                        <input type="text" id="bdEmail">
                    </div>
                    
                    <div class="col-md-6 col-12 learts-mb-30">
                        <label for="bdPhone">Phone <abbr class="required">*</abbr></label>
                        <input type="text" id="bdPhone">
                    </div>
                    
                      <div class="col-12 learts-mb-40">
                        <a href="#" class="nw-btn">SAVE AND CONTINUE</a>
                    </div>
                    
                    
                    
                    
                    
                    
                    
                    
                    
                    

                                        </div>
</div>
                                    </form>

                                </div>
  </div>

                        </div>

                        <!-- Single Tab Content End -->



                        <!-- Single Tab Content Start -->

                        <div class="tab-pane fade" id="account-info">

                            <div class="myaccount-content account-details">

                                <div class="account-details-form">

                                    <form id="editprofile"  action="<?php echo $base_url;?>home/update_User_profile" enctype="multipart/form-data" method="post">
  <input type="hidden" name="action" value="update_profile">

                                        <div class="row learts-mb-n30">

                                            <div class="col-md-6 col-12 learts-mb-30">

                                                <div class="single-input-item">

                                                    <label for="first-name">Name <abbr class="required">*</abbr></label>

                                                    <input type="text" id="first-name" name="fname" value="<?php echo $user->fname; ?>">

                                                </div>

                                            </div>

                                            <div class="col-md-6 col-12 learts-mb-30">

                                                <div class="single-input-item">

                                                    <label for="last-name">Phone No <abbr class="required">*</abbr></label>

                                                    <input type="text" id="last-name" name="mobile" value="<?php echo $user->mobile; ?>">

                                                </div>

                                            </div>

                                        

                                            <div class="col-6 learts-mb-30">

                                                <label for="email">Email Address <abbr class="required">*</abbr></label>

                                                <input type="email" id="email" readonly value="<?php echo $user->email; ?>">

                                            </div>

											<div class="col-6 learts-mb-30">

                                                <label for="email">Date Of Birth <abbr class="required">*</abbr></label>

                                        <input type="date" id="date" name="dob" value="<?php echo $user->dob; ?>">

                                            </div>

                                         <!--    <div class="col-12 learts-mb-30 learts-mt-30">

                                                <fieldset>

                                                    <legend>Password change</legend>

                                                    <div class="row learts-mb-n30">

                                                        <div class="col-12 learts-mb-30">

                                                            <label for="current-pwd">Current password (leave blank to leave unchanged)</label>

                                                            <input type="password" id="current-pwd">

                                                        </div>

                                                        <div class="col-12 learts-mb-30">

                                                            <label for="new-pwd">New password (leave blank to leave unchanged)</label>

                                                            <input type="password" id="new-pwd">

                                                        </div>

                                                        <div class="col-12 learts-mb-30">

                                                            <label for="confirm-pwd">Confirm new password</label>

                                                            <input type="password" id="confirm-pwd">

                                                        </div>

                                                    </div>

                                                </fieldset>

                                            </div> -->
                                            <span id="error_msg3" class="error alert-message valierror " style="display:none;margin-bottom:15px;"></span>
                                            <div class="col-12 learts-mb-30">

                                                <button onClick="javascript:profile_form_vali(); return false;" class="btn btn-dark btn-outline-hover-dark">Save Changes</button>

                                            </div>

                                        </div>

                                    </form>

                                </div>

                            </div>

                        </div> <!-- Single Tab Content End -->



                    </div>

                </div> <!-- My Account Tab Content End -->

            </div>

        </div>

    </div>
    <div class="sticky-bar-chat">
                            <a target="blank" href="https://api.whatsapp.com/send?phone=9925370017"><i class="fa fa-whatsapp" aria-hidden="true"></i></a>
                        </div>
    <?php include("includes/footer.php"); ?>

    <script>
function profile_form_vali()
{   
    var fname = $("#first-name").val();
    if(fname == ''){
       
        
        $('#error_msg3').html("Please Enter Name");        
        $('#error_msg3').show().delay(0).fadeIn('show');
        $('#error_msg3').show().delay(2000).fadeOut('show');
        return false;
    }
     
        $('#editprofile').submit();
}
</script>

    <?php if($this->session->flashdata('contact_succsess') !=""){  ?>

<script>    


    jQuery(document).ready(function(){
    jQuery('#success_profile1').html("<?php echo $this->session->flashdata('contact_succsess'); ?>");

    $("#success_profile1").css("display","block");
    $("#success_profile1").addClass("success");
    $('#success_profile1').show().delay(0).fadeIn('slow');
    $('#success_profile1').hide().delay(2000).fadeOut('slow');


});

</script>




<?php } ?>