@extends('layouts.front')
@section('content')
{{-- @dd($booking) --}}
<meta name="csrf-token" content="{{ csrf_token() }}">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://checkout.airwallex.com/assets/elements.bundle.min.js"></script>
<style type="text/css" media="screen">
form {
	min-width: 500px;
	align-self: center;
	box-shadow: 0px 0px 0px 0.5px rgba(50, 50, 93, 0.1),
	0px 2px 5px 0px rgba(50, 50, 93, 0.1), 0px 1px 1.5px 0px rgba(0, 0, 0, 0.07);
	border-radius: 7px;
	padding: 40px;
}

.hidden {
	display: none;
}

#payment-message {
	color: rgb(105, 115, 134);
	font-size: 16px;
	line-height: 20px;
	padding-top: 12px;
	text-align: center;
}

#payment-element {
	margin-bottom: 24px;
}

/* Buttons and links */
.button {
	background: linear-gradient(to right, #7469B6 0%, #3e6bca 100%);
	font-family: Arial, sans-serif;
	color: #ffffff;
	border-radius: 4px;
	border: 0;
	padding: 12px 16px;
	font-size: 16px;
	font-weight: 600;
	cursor: pointer;
	display: block;
	transition: all 0.2s ease;
	box-shadow: 0px 4px 5.5px 0px rgba(0, 0, 0, 0.07);
	width: 100%;
}
.button:hover {
	filter: contrast(115%);
}
.button:disabled {
	opacity: 0.5;
	cursor: default;
}

/* spinner/processing state, errors */
.spinner,
.spinner:before,
.spinner:after {
	border-radius: 50%;
}
.spinner {
	color: #ffffff;
	font-size: 22px;
	text-indent: -99999px;
	margin: 0px auto;
	position: relative;
	width: 20px;
	height: 20px;
	box-shadow: inset 0 0 0 2px;
	-webkit-transform: translateZ(0);
	-ms-transform: translateZ(0);
	transform: translateZ(0);
}
.spinner:before,
.spinner:after {
	position: absolute;
	content: "";
}
.spinner:before {
	width: 10.4px;
	height: 20.4px;
	background: #5469d4;
	border-radius: 20.4px 0 0 20.4px;
	top: -0.2px;
	left: -0.2px;
	-webkit-transform-origin: 10.4px 10.2px;
	transform-origin: 10.4px 10.2px;
	-webkit-animation: loading 2s infinite ease 1.5s;
	animation: loading 2s infinite ease 1.5s;
}
.spinner:after {
	width: 10.4px;
	height: 10.2px;
	background: #5469d4;
	border-radius: 0 10.2px 10.2px 0;
	top: -0.1px;
	left: 10.2px;
	-webkit-transform-origin: 0px 10.2px;
	transform-origin: 0px 10.2px;
	-webkit-animation: loading 2s infinite ease;
	animation: loading 2s infinite ease;
}

@-webkit-keyframes loading {
	0% {
		-webkit-transform: rotate(0deg);
		transform: rotate(0deg);
	}
	100% {
		-webkit-transform: rotate(360deg);
		transform: rotate(360deg);
	}
}
@keyframes loading {
	0% {
		-webkit-transform: rotate(0deg);
		transform: rotate(0deg);
	}
	100% {
		-webkit-transform: rotate(360deg);
		transform: rotate(360deg);
	}
}

@media only screen and (max-width: 600px) {
	form {
		width: 80vw;
		min-width: initial;
	}
}
#card {
	border: 1px solid #612fff;
	border-radius: 5px;
	padding: 5px 10px;
	width: 700px;
	box-shadow: #612fff 0px 0px 0px 1px;
	min-height: 40px;
	display: flex;
	justify-content: center;
	align-items: center;
}

#dropIn {
	display: none;
}
#loading {
	width: 48px;
	height: 48px;
	border: 5px solid #000000;
	border-bottom-color: transparent;
	border-radius: 50%;
	display: block;
	margin: auto;
	box-sizing: border-box;
	animation: rotation 1s linear infinite;
}

@keyframes rotation {
	0% {
		transform: rotate(0deg);
	}
	100% {
		transform: rotate(360deg);
	}
}
</style>
<div class="container">
	<div class="row">
		<div class="col-lg-8 col-md-12">
			<div class="card">
				<div class="card-header">
					<h5>Choose your payment option</h5>
				</div>
				<div class="card-body">
					<div class="row">
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="first_name_1">First Name <span class="text-danger">*</span></label>
								<input type="text" id="first_name_1" class="form-control" placeholder="First Name" name="first_name">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="last_name_1">Last Name <span class="text-danger">*</span></label>
								<input type="text" id="last_name_1" class="form-control" placeholder="Last Name" name="last_name">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="email_1">Email Address <span class="text-danger">*</span></label>
								<input type="email" id="email_1" class="form-control" placeholder="Enter email address" name="email">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="exampleInputEmail1">Country <span class="text-danger">*</span></label>
								<select id="country_1" name="country" class="form-control">
									<option value="Afghanistan">Afghanistan</option>
									<option value="Åland Islands">Åland Islands</option>
									<option value="Albania">Albania</option>
									<option value="Algeria">Algeria</option>
									<option value="American Samoa">American Samoa</option>
									<option value="Andorra">Andorra</option>
									<option value="Angola">Angola</option>
									<option value="Anguilla">Anguilla</option>
									<option value="Antarctica">Antarctica</option>
									<option value="Antigua and Barbuda">Antigua and Barbuda</option>
									<option value="Argentina">Argentina</option>
									<option value="Armenia">Armenia</option>
									<option value="Aruba">Aruba</option>
									<option value="Australia">Australia</option>
									<option value="Austria">Austria</option>
									<option value="Azerbaijan">Azerbaijan</option>
									<option value="Bahamas">Bahamas</option>
									<option value="Bahrain">Bahrain</option>
									<option value="Bangladesh">Bangladesh</option>
									<option value="Barbados">Barbados</option>
									<option value="Belarus">Belarus</option>
									<option value="Belgium">Belgium</option>
									<option value="Belize">Belize</option>
									<option value="Benin">Benin</option>
									<option value="Bermuda">Bermuda</option>
									<option value="Bhutan">Bhutan</option>
									<option value="Bolivia">Bolivia</option>
									<option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
									<option value="Botswana">Botswana</option>
									<option value="Bouvet Island">Bouvet Island</option>
									<option value="Brazil">Brazil</option>
									<option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
									<option value="Brunei Darussalam">Brunei Darussalam</option>
									<option value="Bulgaria">Bulgaria</option>
									<option value="Burkina Faso">Burkina Faso</option>
									<option value="Burundi">Burundi</option>
									<option value="Cambodia">Cambodia</option>
									<option value="Cameroon">Cameroon</option>
									<option value="Canada">Canada</option>
									<option value="Cape Verde">Cape Verde</option>
									<option value="Cayman Islands">Cayman Islands</option>
									<option value="Central African Republic">Central African Republic</option>
									<option value="Chad">Chad</option>
									<option value="Chile">Chile</option>
									<option value="China">China</option>
									<option value="Christmas Island">Christmas Island</option>
									<option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
									<option value="Colombia">Colombia</option>
									<option value="Comoros">Comoros</option>
									<option value="Congo">Congo</option>
									<option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
									<option value="Cook Islands">Cook Islands</option>
									<option value="Costa Rica">Costa Rica</option>
									<option value="Cote D'ivoire">Cote D'ivoire</option>
									<option value="Croatia">Croatia</option>
									<option value="Cuba">Cuba</option>
									<option value="Cyprus">Cyprus</option>
									<option value="Czech Republic">Czech Republic</option>
									<option value="Denmark">Denmark</option>
									<option value="Djibouti">Djibouti</option>
									<option value="Dominica">Dominica</option>
									<option value="Dominican Republic">Dominican Republic</option>
									<option value="Ecuador">Ecuador</option>
									<option value="Egypt">Egypt</option>
									<option value="El Salvador">El Salvador</option>
									<option value="Equatorial Guinea">Equatorial Guinea</option>
									<option value="Eritrea">Eritrea</option>
									<option value="Estonia">Estonia</option>
									<option value="Ethiopia">Ethiopia</option>
									<option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
									<option value="Faroe Islands">Faroe Islands</option>
									<option value="Fiji">Fiji</option>
									<option value="Finland">Finland</option>
									<option value="France">France</option>
									<option value="French Guiana">French Guiana</option>
									<option value="French Polynesia">French Polynesia</option>
									<option value="French Southern Territories">French Southern Territories</option>
									<option value="Gabon">Gabon</option>
									<option value="Gambia">Gambia</option>
									<option value="Georgia">Georgia</option>
									<option value="Germany">Germany</option>
									<option value="Ghana">Ghana</option>
									<option value="Gibraltar">Gibraltar</option>
									<option value="Greece">Greece</option>
									<option value="Greenland">Greenland</option>
									<option value="Grenada">Grenada</option>
									<option value="Guadeloupe">Guadeloupe</option>
									<option value="Guam">Guam</option>
									<option value="Guatemala">Guatemala</option>
									<option value="Guernsey">Guernsey</option>
									<option value="Guinea">Guinea</option>
									<option value="Guinea-bissau">Guinea-bissau</option>
									<option value="Guyana">Guyana</option>
									<option value="Haiti">Haiti</option>
									<option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
									<option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
									<option value="Honduras">Honduras</option>
									<option value="Hong Kong">Hong Kong</option>
									<option value="Hungary">Hungary</option>
									<option value="Iceland">Iceland</option>
									<option value="India">India</option>
									<option value="Indonesia">Indonesia</option>
									<option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
									<option value="Iraq">Iraq</option>
									<option value="Ireland">Ireland</option>
									<option value="Isle of Man">Isle of Man</option>
									<option value="Israel">Israel</option>
									<option value="Italy">Italy</option>
									<option value="Jamaica">Jamaica</option>
									<option value="Japan">Japan</option>
									<option value="Jersey">Jersey</option>
									<option value="Jordan">Jordan</option>
									<option value="Kazakhstan">Kazakhstan</option>
									<option value="Kenya">Kenya</option>
									<option value="Kiribati">Kiribati</option>
									<option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
									<option value="Korea, Republic of">Korea, Republic of</option>
									<option value="Kuwait">Kuwait</option>
									<option value="Kyrgyzstan">Kyrgyzstan</option>
									<option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
									<option value="Latvia">Latvia</option>
									<option value="Lebanon">Lebanon</option>
									<option value="Lesotho">Lesotho</option>
									<option value="Liberia">Liberia</option>
									<option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
									<option value="Liechtenstein">Liechtenstein</option>
									<option value="Lithuania">Lithuania</option>
									<option value="Luxembourg">Luxembourg</option>
									<option value="Macao">Macao</option>
									<option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
									<option value="Madagascar">Madagascar</option>
									<option value="Malawi">Malawi</option>
									<option value="Malaysia">Malaysia</option>
									<option value="Maldives">Maldives</option>
									<option value="Mali">Mali</option>
									<option value="Malta">Malta</option>
									<option value="Marshall Islands">Marshall Islands</option>
									<option value="Martinique">Martinique</option>
									<option value="Mauritania">Mauritania</option>
									<option value="Mauritius">Mauritius</option>
									<option value="Mayotte">Mayotte</option>
									<option value="Mexico">Mexico</option>
									<option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
									<option value="Moldova, Republic of">Moldova, Republic of</option>
									<option value="Monaco">Monaco</option>
									<option value="Mongolia">Mongolia</option>
									<option value="Montenegro">Montenegro</option>
									<option value="Montserrat">Montserrat</option>
									<option value="Morocco">Morocco</option>
									<option value="Mozambique">Mozambique</option>
									<option value="Myanmar">Myanmar</option>
									<option value="Namibia">Namibia</option>
									<option value="Nauru">Nauru</option>
									<option value="Nepal">Nepal</option>
									<option value="Netherlands">Netherlands</option>
									<option value="Netherlands Antilles">Netherlands Antilles</option>
									<option value="New Caledonia">New Caledonia</option>
									<option value="New Zealand">New Zealand</option>
									<option value="Nicaragua">Nicaragua</option>
									<option value="Niger">Niger</option>
									<option value="Nigeria">Nigeria</option>
									<option value="Niue">Niue</option>
									<option value="Norfolk Island">Norfolk Island</option>
									<option value="Northern Mariana Islands">Northern Mariana Islands</option>
									<option value="Norway">Norway</option>
									<option value="Oman">Oman</option>
									<option value="Pakistan">Pakistan</option>
									<option value="Palau">Palau</option>
									<option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
									<option value="Panama">Panama</option>
									<option value="Papua New Guinea">Papua New Guinea</option>
									<option value="Paraguay">Paraguay</option>
									<option value="Peru">Peru</option>
									<option value="Philippines">Philippines</option>
									<option value="Pitcairn">Pitcairn</option>
									<option value="Poland">Poland</option>
									<option value="Portugal">Portugal</option>
									<option value="Puerto Rico">Puerto Rico</option>
									<option value="Qatar">Qatar</option>
									<option value="Reunion">Reunion</option>
									<option value="Romania">Romania</option>
									<option value="Russian Federation">Russian Federation</option>
									<option value="Rwanda">Rwanda</option>
									<option value="Saint Helena">Saint Helena</option>
									<option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
									<option value="Saint Lucia">Saint Lucia</option>
									<option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
									<option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
									<option value="Samoa">Samoa</option>
									<option value="San Marino">San Marino</option>
									<option value="Sao Tome and Principe">Sao Tome and Principe</option>
									<option value="Saudi Arabia">Saudi Arabia</option>
									<option value="Senegal">Senegal</option>
									<option value="Serbia">Serbia</option>
									<option value="Seychelles">Seychelles</option>
									<option value="Sierra Leone">Sierra Leone</option>
									<option value="Singapore">Singapore</option>
									<option value="Slovakia">Slovakia</option>
									<option value="Slovenia">Slovenia</option>
									<option value="Solomon Islands">Solomon Islands</option>
									<option value="Somalia">Somalia</option>
									<option value="South Africa">South Africa</option>
									<option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
									<option value="Spain">Spain</option>
									<option value="Sri Lanka">Sri Lanka</option>
									<option value="Sudan">Sudan</option>
									<option value="Suriname">Suriname</option>
									<option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
									<option value="Swaziland">Swaziland</option>
									<option value="Sweden">Sweden</option>
									<option value="Switzerland">Switzerland</option>
									<option value="Syrian Arab Republic">Syrian Arab Republic</option>
									<option value="Taiwan">Taiwan</option>
									<option value="Tajikistan">Tajikistan</option>
									<option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
									<option value="Thailand">Thailand</option>
									<option value="Timor-leste">Timor-leste</option>
									<option value="Togo">Togo</option>
									<option value="Tokelau">Tokelau</option>
									<option value="Tonga">Tonga</option>
									<option value="Trinidad and Tobago">Trinidad and Tobago</option>
									<option value="Tunisia">Tunisia</option>
									<option value="Turkey">Turkey</option>
									<option value="Turkmenistan">Turkmenistan</option>
									<option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
									<option value="Tuvalu">Tuvalu</option>
									<option value="Uganda">Uganda</option>
									<option value="Ukraine">Ukraine</option>
									<option value="United Arab Emirates">United Arab Emirates</option>
									<option value="United Kingdom">United Kingdom</option>
									<option value="United States">United States</option>
									<option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
									<option value="Uruguay">Uruguay</option>
									<option value="Uzbekistan">Uzbekistan</option>
									<option value="Vanuatu">Vanuatu</option>
									<option value="Venezuela">Venezuela</option>
									<option value="Viet Nam">Viet Nam</option>
									<option value="Virgin Islands, British">Virgin Islands, British</option>
									<option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
									<option value="Wallis and Futuna">Wallis and Futuna</option>
									<option value="Western Sahara">Western Sahara</option>
									<option value="Yemen">Yemen</option>
									<option value="Zambia">Zambia</option>
									<option value="Zimbabwe">Zimbabwe</option>
								</select>
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="phone_1">Telephone (mobile number preferred) <span class="text-danger">*</span></label>
								<input type="tel" id="phone_1" class="form-control" placeholder="Phone" name="phone">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="postcode_1">Postal Code <span class="text-danger">*</span></label>
								<input type="text" id="postcode_1" class="form-control" placeholder="Postal Code" name="postcode">
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="card mt-3">
				<div class="card-header">
					<h5>Guest Inforamtion</h5>
				</div>
				<div class="card-body">
					<div class="row">
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="first_name_2">First Name <span class="text-danger">*</span></label>
								<input type="text" id="first_name_2" class="form-control" placeholder="First Name" name="first_name">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="last_name_2">Last Name <span class="text-danger">*</span></label>
								<input type="text" id="last_name_2" class="form-control" placeholder="Last Name" name="last_name">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="email_2">Email Address <span class="text-danger">*</span></label>
								<input type="email" id="email_2" class="form-control" placeholder="Enter email address" name="email">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="exampleInputEmail1">Country <span class="text-danger">*</span></label>
								<select id="country_2" name="country" class="form-control">
									<option value="Afghanistan">Afghanistan</option>
									<option value="Åland Islands">Åland Islands</option>
									<option value="Albania">Albania</option>
									<option value="Algeria">Algeria</option>
									<option value="American Samoa">American Samoa</option>
									<option value="Andorra">Andorra</option>
									<option value="Angola">Angola</option>
									<option value="Anguilla">Anguilla</option>
									<option value="Antarctica">Antarctica</option>
									<option value="Antigua and Barbuda">Antigua and Barbuda</option>
									<option value="Argentina">Argentina</option>
									<option value="Armenia">Armenia</option>
									<option value="Aruba">Aruba</option>
									<option value="Australia">Australia</option>
									<option value="Austria">Austria</option>
									<option value="Azerbaijan">Azerbaijan</option>
									<option value="Bahamas">Bahamas</option>
									<option value="Bahrain">Bahrain</option>
									<option value="Bangladesh">Bangladesh</option>
									<option value="Barbados">Barbados</option>
									<option value="Belarus">Belarus</option>
									<option value="Belgium">Belgium</option>
									<option value="Belize">Belize</option>
									<option value="Benin">Benin</option>
									<option value="Bermuda">Bermuda</option>
									<option value="Bhutan">Bhutan</option>
									<option value="Bolivia">Bolivia</option>
									<option value="Bosnia and Herzegovina">Bosnia and Herzegovina</option>
									<option value="Botswana">Botswana</option>
									<option value="Bouvet Island">Bouvet Island</option>
									<option value="Brazil">Brazil</option>
									<option value="British Indian Ocean Territory">British Indian Ocean Territory</option>
									<option value="Brunei Darussalam">Brunei Darussalam</option>
									<option value="Bulgaria">Bulgaria</option>
									<option value="Burkina Faso">Burkina Faso</option>
									<option value="Burundi">Burundi</option>
									<option value="Cambodia">Cambodia</option>
									<option value="Cameroon">Cameroon</option>
									<option value="Canada">Canada</option>
									<option value="Cape Verde">Cape Verde</option>
									<option value="Cayman Islands">Cayman Islands</option>
									<option value="Central African Republic">Central African Republic</option>
									<option value="Chad">Chad</option>
									<option value="Chile">Chile</option>
									<option value="China">China</option>
									<option value="Christmas Island">Christmas Island</option>
									<option value="Cocos (Keeling) Islands">Cocos (Keeling) Islands</option>
									<option value="Colombia">Colombia</option>
									<option value="Comoros">Comoros</option>
									<option value="Congo">Congo</option>
									<option value="Congo, The Democratic Republic of The">Congo, The Democratic Republic of The</option>
									<option value="Cook Islands">Cook Islands</option>
									<option value="Costa Rica">Costa Rica</option>
									<option value="Cote D'ivoire">Cote D'ivoire</option>
									<option value="Croatia">Croatia</option>
									<option value="Cuba">Cuba</option>
									<option value="Cyprus">Cyprus</option>
									<option value="Czech Republic">Czech Republic</option>
									<option value="Denmark">Denmark</option>
									<option value="Djibouti">Djibouti</option>
									<option value="Dominica">Dominica</option>
									<option value="Dominican Republic">Dominican Republic</option>
									<option value="Ecuador">Ecuador</option>
									<option value="Egypt">Egypt</option>
									<option value="El Salvador">El Salvador</option>
									<option value="Equatorial Guinea">Equatorial Guinea</option>
									<option value="Eritrea">Eritrea</option>
									<option value="Estonia">Estonia</option>
									<option value="Ethiopia">Ethiopia</option>
									<option value="Falkland Islands (Malvinas)">Falkland Islands (Malvinas)</option>
									<option value="Faroe Islands">Faroe Islands</option>
									<option value="Fiji">Fiji</option>
									<option value="Finland">Finland</option>
									<option value="France">France</option>
									<option value="French Guiana">French Guiana</option>
									<option value="French Polynesia">French Polynesia</option>
									<option value="French Southern Territories">French Southern Territories</option>
									<option value="Gabon">Gabon</option>
									<option value="Gambia">Gambia</option>
									<option value="Georgia">Georgia</option>
									<option value="Germany">Germany</option>
									<option value="Ghana">Ghana</option>
									<option value="Gibraltar">Gibraltar</option>
									<option value="Greece">Greece</option>
									<option value="Greenland">Greenland</option>
									<option value="Grenada">Grenada</option>
									<option value="Guadeloupe">Guadeloupe</option>
									<option value="Guam">Guam</option>
									<option value="Guatemala">Guatemala</option>
									<option value="Guernsey">Guernsey</option>
									<option value="Guinea">Guinea</option>
									<option value="Guinea-bissau">Guinea-bissau</option>
									<option value="Guyana">Guyana</option>
									<option value="Haiti">Haiti</option>
									<option value="Heard Island and Mcdonald Islands">Heard Island and Mcdonald Islands</option>
									<option value="Holy See (Vatican City State)">Holy See (Vatican City State)</option>
									<option value="Honduras">Honduras</option>
									<option value="Hong Kong">Hong Kong</option>
									<option value="Hungary">Hungary</option>
									<option value="Iceland">Iceland</option>
									<option value="India">India</option>
									<option value="Indonesia">Indonesia</option>
									<option value="Iran, Islamic Republic of">Iran, Islamic Republic of</option>
									<option value="Iraq">Iraq</option>
									<option value="Ireland">Ireland</option>
									<option value="Isle of Man">Isle of Man</option>
									<option value="Israel">Israel</option>
									<option value="Italy">Italy</option>
									<option value="Jamaica">Jamaica</option>
									<option value="Japan">Japan</option>
									<option value="Jersey">Jersey</option>
									<option value="Jordan">Jordan</option>
									<option value="Kazakhstan">Kazakhstan</option>
									<option value="Kenya">Kenya</option>
									<option value="Kiribati">Kiribati</option>
									<option value="Korea, Democratic People's Republic of">Korea, Democratic People's Republic of</option>
									<option value="Korea, Republic of">Korea, Republic of</option>
									<option value="Kuwait">Kuwait</option>
									<option value="Kyrgyzstan">Kyrgyzstan</option>
									<option value="Lao People's Democratic Republic">Lao People's Democratic Republic</option>
									<option value="Latvia">Latvia</option>
									<option value="Lebanon">Lebanon</option>
									<option value="Lesotho">Lesotho</option>
									<option value="Liberia">Liberia</option>
									<option value="Libyan Arab Jamahiriya">Libyan Arab Jamahiriya</option>
									<option value="Liechtenstein">Liechtenstein</option>
									<option value="Lithuania">Lithuania</option>
									<option value="Luxembourg">Luxembourg</option>
									<option value="Macao">Macao</option>
									<option value="Macedonia, The Former Yugoslav Republic of">Macedonia, The Former Yugoslav Republic of</option>
									<option value="Madagascar">Madagascar</option>
									<option value="Malawi">Malawi</option>
									<option value="Malaysia">Malaysia</option>
									<option value="Maldives">Maldives</option>
									<option value="Mali">Mali</option>
									<option value="Malta">Malta</option>
									<option value="Marshall Islands">Marshall Islands</option>
									<option value="Martinique">Martinique</option>
									<option value="Mauritania">Mauritania</option>
									<option value="Mauritius">Mauritius</option>
									<option value="Mayotte">Mayotte</option>
									<option value="Mexico">Mexico</option>
									<option value="Micronesia, Federated States of">Micronesia, Federated States of</option>
									<option value="Moldova, Republic of">Moldova, Republic of</option>
									<option value="Monaco">Monaco</option>
									<option value="Mongolia">Mongolia</option>
									<option value="Montenegro">Montenegro</option>
									<option value="Montserrat">Montserrat</option>
									<option value="Morocco">Morocco</option>
									<option value="Mozambique">Mozambique</option>
									<option value="Myanmar">Myanmar</option>
									<option value="Namibia">Namibia</option>
									<option value="Nauru">Nauru</option>
									<option value="Nepal">Nepal</option>
									<option value="Netherlands">Netherlands</option>
									<option value="Netherlands Antilles">Netherlands Antilles</option>
									<option value="New Caledonia">New Caledonia</option>
									<option value="New Zealand">New Zealand</option>
									<option value="Nicaragua">Nicaragua</option>
									<option value="Niger">Niger</option>
									<option value="Nigeria">Nigeria</option>
									<option value="Niue">Niue</option>
									<option value="Norfolk Island">Norfolk Island</option>
									<option value="Northern Mariana Islands">Northern Mariana Islands</option>
									<option value="Norway">Norway</option>
									<option value="Oman">Oman</option>
									<option value="Pakistan">Pakistan</option>
									<option value="Palau">Palau</option>
									<option value="Palestinian Territory, Occupied">Palestinian Territory, Occupied</option>
									<option value="Panama">Panama</option>
									<option value="Papua New Guinea">Papua New Guinea</option>
									<option value="Paraguay">Paraguay</option>
									<option value="Peru">Peru</option>
									<option value="Philippines">Philippines</option>
									<option value="Pitcairn">Pitcairn</option>
									<option value="Poland">Poland</option>
									<option value="Portugal">Portugal</option>
									<option value="Puerto Rico">Puerto Rico</option>
									<option value="Qatar">Qatar</option>
									<option value="Reunion">Reunion</option>
									<option value="Romania">Romania</option>
									<option value="Russian Federation">Russian Federation</option>
									<option value="Rwanda">Rwanda</option>
									<option value="Saint Helena">Saint Helena</option>
									<option value="Saint Kitts and Nevis">Saint Kitts and Nevis</option>
									<option value="Saint Lucia">Saint Lucia</option>
									<option value="Saint Pierre and Miquelon">Saint Pierre and Miquelon</option>
									<option value="Saint Vincent and The Grenadines">Saint Vincent and The Grenadines</option>
									<option value="Samoa">Samoa</option>
									<option value="San Marino">San Marino</option>
									<option value="Sao Tome and Principe">Sao Tome and Principe</option>
									<option value="Saudi Arabia">Saudi Arabia</option>
									<option value="Senegal">Senegal</option>
									<option value="Serbia">Serbia</option>
									<option value="Seychelles">Seychelles</option>
									<option value="Sierra Leone">Sierra Leone</option>
									<option value="Singapore">Singapore</option>
									<option value="Slovakia">Slovakia</option>
									<option value="Slovenia">Slovenia</option>
									<option value="Solomon Islands">Solomon Islands</option>
									<option value="Somalia">Somalia</option>
									<option value="South Africa">South Africa</option>
									<option value="South Georgia and The South Sandwich Islands">South Georgia and The South Sandwich Islands</option>
									<option value="Spain">Spain</option>
									<option value="Sri Lanka">Sri Lanka</option>
									<option value="Sudan">Sudan</option>
									<option value="Suriname">Suriname</option>
									<option value="Svalbard and Jan Mayen">Svalbard and Jan Mayen</option>
									<option value="Swaziland">Swaziland</option>
									<option value="Sweden">Sweden</option>
									<option value="Switzerland">Switzerland</option>
									<option value="Syrian Arab Republic">Syrian Arab Republic</option>
									<option value="Taiwan">Taiwan</option>
									<option value="Tajikistan">Tajikistan</option>
									<option value="Tanzania, United Republic of">Tanzania, United Republic of</option>
									<option value="Thailand">Thailand</option>
									<option value="Timor-leste">Timor-leste</option>
									<option value="Togo">Togo</option>
									<option value="Tokelau">Tokelau</option>
									<option value="Tonga">Tonga</option>
									<option value="Trinidad and Tobago">Trinidad and Tobago</option>
									<option value="Tunisia">Tunisia</option>
									<option value="Turkey">Turkey</option>
									<option value="Turkmenistan">Turkmenistan</option>
									<option value="Turks and Caicos Islands">Turks and Caicos Islands</option>
									<option value="Tuvalu">Tuvalu</option>
									<option value="Uganda">Uganda</option>
									<option value="Ukraine">Ukraine</option>
									<option value="United Arab Emirates">United Arab Emirates</option>
									<option value="United Kingdom">United Kingdom</option>
									<option value="United States">United States</option>
									<option value="United States Minor Outlying Islands">United States Minor Outlying Islands</option>
									<option value="Uruguay">Uruguay</option>
									<option value="Uzbekistan">Uzbekistan</option>
									<option value="Vanuatu">Vanuatu</option>
									<option value="Venezuela">Venezuela</option>
									<option value="Viet Nam">Viet Nam</option>
									<option value="Virgin Islands, British">Virgin Islands, British</option>
									<option value="Virgin Islands, U.S.">Virgin Islands, U.S.</option>
									<option value="Wallis and Futuna">Wallis and Futuna</option>
									<option value="Western Sahara">Western Sahara</option>
									<option value="Yemen">Yemen</option>
									<option value="Zambia">Zambia</option>
									<option value="Zimbabwe">Zimbabwe</option>
								</select>
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="phone_2">Telephone (mobile number preferred) <span class="text-danger">*</span></label>
								<input type="tel" id="phone_2" class="form-control" placeholder="Phone" name="phone">
							</div>
						</div>
						<div class="col-lg-6 col-md-12">
							<div class="form-group">
								<label for="postcode_2">Postal Code <span class="text-danger">*</span></label>
								<input type="text" id="postcode_2" class="form-control" placeholder="Postal Code" name="postcode">
							</div>
						</div>
					</div>
				</div>
			</div>
			<script>
				document.addEventListener('DOMContentLoaded', function() {
				    // Get all the input elements
				    const firstName1 = document.getElementById('first_name_1');
				    const lastName1 = document.getElementById('last_name_1');
				    const email1 = document.getElementById('email_1');
				    const phone1 = document.getElementById('phone_1');
				    const country_1 = document.getElementById('country_1');
				    const postcode_1 = document.getElementById('postcode_1');

				    const firstName2 = document.getElementById('first_name_2');
				    const lastName2 = document.getElementById('last_name_2');
				    const email2 = document.getElementById('email_2');
				    const phone2 = document.getElementById('phone_2');
				    const country_2 = document.getElementById('country_2');
				    const postcode_2 = document.getElementById('postcode_2');

				    const firstName3 = document.getElementById('first_name_3');
				    const lastName3 = document.getElementById('last_name_3');
				    const email3 = document.getElementById('email_3');
				    const phone3 = document.getElementById('phone_3');
				    const country_3 = document.getElementById('country_3');
				    const postcode_3 = document.getElementById('postcode_3');

				    // Add event listeners to the first set of inputs
				    firstName1.addEventListener('input', function() {
				    	firstName2.value = firstName1.value;
				    	firstName3.value = firstName1.value;
				    });

				    lastName1.addEventListener('input', function() {
				    	lastName2.value = lastName1.value;
				    	lastName3.value = lastName1.value;
				    });

				    email1.addEventListener('input', function() {
				    	email2.value = email1.value;
				    	email3.value = email1.value;
				    });

				    phone1.addEventListener('input', function() {
				    	phone2.value = phone1.value;
				    	phone3.value = phone1.value;
				    });
				    country_1.addEventListener('input', function() {
				    	country_2.value = country_1.value;
				    	country_3.value = country_1.value;
				    });
				    postcode_1.addEventListener('input', function() {
				    	postcode_2.value = postcode_1.value;
				    	postcode_3.value = postcode_1.value;
				    });
				});
			</script>	
			<div class="card mt-3">
				<div class="card-header">
					<h5>Choose your payment option </h5>
				</div>
				{{-- @dd($hotelcode) --}}
				@php
				$currency = session('currency', @$currency);
				$exchangeRate = session('exchange_rate', 1);
				
				if($currency == request()->currency){
					$exchangeRate =  1;
				}else{
					$exchangeRate = $exchangeRate;
				}
				$convertedPrice = @$room_price * $exchangeRate;
				
				$totalpricenew = $convertedPrice;

								$coupon = session('applied_coupon');
if($coupon){
	$coupondiscount = $coupon['discount'];
	$code = $coupon['code'];
}else{
	$coupondiscount = 0;
	$code = '';
}



				$commission = App\Models\Commission::get()->first();
				if($commission == null){
                   $TotalCommissionAmount = 0 ;
				}else{
					if($commission->type == 'percentage'){
						$TotalCommissionAmount = ($totalpricenew * $commission->commission) / 100;

					}else{
						$TotalCommissionAmount = $commission->commission;
					}

					$newGrandamount = $convertedPrice + $TotalCommissionAmount;

				}
			  
            $price_nights = $newGrandamount; 
			$TotalAmount = $price_nights - $coupondiscount;
				
				@endphp
				{{-- {{ $currency }} {{ number_format($convertedPrice, 2) }} --}}
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<div id="card-container" style="display: none">
								<input type="hidden" name="obj" value="{{@$obj}}">
								<input type="hidden" name="DATOS" value="{{@$DATOS}}">
								<input type="hidden" name="rooms" value="{{@$rooms}}">
								<input type="hidden" name="price" value="{{@number_format($TotalAmount, 2)}}">
								<input type="hidden" name="currency" value="{{@$currency}}">
								<input type="hidden" name="address" value="{{@$address}}">
								<input type="hidden" name="date" value="{{@$date}}">
								<input type="hidden" name="adults" value="{{@$adults}}">
								<input type="hidden" name="roomtype" value="{{@$roomtype}}">
								<input type="hidden" name="hotel_name" value="{{@$hotel_name}}">
								<input type="hidden" name="first_name" value="" id="first_name_3">
								<input type="hidden" name="last_name" value="" id="last_name_3">
								<input type="hidden" name="email" value="" id="email_3">
								<input type="hidden" name="phone" value="" id="phone_3">
								<input type="hidden" name="country" value="" id="country_3">
								<input type="hidden" name="postcode" value="" id="postcode_3">
								<span id="loading"></span>
								<div id="dropIn"></div>
								<p id="input-error" style="color: red"></p>
								<!-- <button id="submit" disabled="true">Submit</button> -->
							</div>
							<p id="error"></p>
							<p id="success" style="display: none">Payment Successful!</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-lg-4 col-md-12">
			<div class="card">
				<div class="card-body">
					<h5>{{@$hotel_name}}</h5>
					<p style="font-size: 14px;">{{@$address}}</p>
				</div>
			</div>
			
			<div class="card mt-3">
				<div class="card-body">
					<div class="d-flex justify-content-between">
						<div>
							<h5 style="font-size: 16px;">{{@$date}}</h5>
						</div>
						<div>
							<h5 style="font-size: 16px;">{{@$nights}} nights</h5>
						</div>
					</div>
					<div>
						<!-- <h5 style="font-size: 16px;">{{@$rooms}} x {{@$roomtype}}</h5> -->
					</div>
					<hr>
					<div>
						<h5 style="font-size: 14px;">{{@$rooms}} room, {{@$adults}} adults</h5>
						<h5 style="font-size: 14px;">Max: {{@$adults}} adults</h5>
					</div>

				</div>
			</div>
			{{-- <div class="card mt-3">
				<div class="card-body">
					<h6>Coupons applied</h6>
					<div class="form-group">
						<input type="radio" id="exampleInputEmail1">
						<label for="exampleInputEmail1">Instant discount</label>
					</div>
					<small>PKR 3,763.52 off your total price</small>
				</div>
			</div> --}}
			<div class="card mt-3">
				<div class="card-body">
					<div class=""> 
						<b>Well done!</b> You're getting this property's lowest price!
					</div>
				</div>
			</div>
			<div class="card mt-3">

				<div class="card-body">
					
					{{-- <p class="badge badge-danger">3% OFF TODAY</p> --}}
					<div class="d-flex justify-content-between">
						<p style="font-size: 13px;">Original price ({{@$rooms}} room x {{@$nights}} nights)</p>
						<p style="font-size: 13px;">{{@$currency}} {{number_format($price_nights, 2)}}</p>
					</div>
					<div class="d-flex justify-content-between">
						<p style="font-size: 13px;">Our price </p>
						<p style="font-size: 13px;">{{@$currency}} {{number_format($price_nights, 2)}}</p>
					</div>
					<div class="d-flex justify-content-between">
						<p style="font-size: 13px;">Room price ({{@$rooms}} rooms x {{@$nights}} nights)</p>
						<p style="font-size: 13px;">{{@$currency}} {{number_format($price_nights, 2)}}</p>
					</div>
					<div class="d-flex justify-content-between">
						<p style="font-size: 13px;">Coupon Discount</p>
						<p style="font-size: 13px;">{{ $currency }} {{ number_format($coupondiscount, 2) }}</p>
					</div>
				</div>
			</div>
						<div class="card mt-3">
				 <div class="card-body">
					  <div class="d-flex justify-content-between">
					       <div>
							<p style="font-size: 14px;"><b>Coupon</b></p>
						   </div>
					  </div>
					  @if($coupon)
					  <div>
						  <button type="button" id="CouponRemoveBtn" class="mt-4 btns border-0 btn-lg btn-block" style="font-size:16px;">Remove Coupon</button>
						</div>
						@else
						<div>
							<input type="hidden" id="GrandTotalInput" class="form-control" value="{{@$price_nights}}" placeholder="Enter Coupon">
							<input type="text" id="CouponInput" class="form-control" placeholder="Enter Coupon">
						   <button type="button" id="CouponApplyBtn" class="mt-4 btns border-0 btn-lg btn-block" style="font-size:16px;">Apply Now</button>
						  </div>
					  @endif
	
			
				</div>
			</div>
			<div class="card mt-3">
				<div class="card-body">
					<div class="d-flex justify-content-between">
						<div>
							<p style="font-size: 14px;"><b>Total Price</b></p>
						</div>
						<div>
							<p style="font-size: 14px;"><b>{{@$currency}} {{number_format($TotalAmount, 2)}}</b></p>
						</div>
					</div>
					{{-- <b>Included in price: Tax 16%</b>
					<button type="submit" class="mt-4 btns border-0 btn-lg btn-block" style="font-size: 20px;">Complete Booking</button> --}}
				</div>
			</div>
		</div>
	</div>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    $('#CouponApplyBtn').click(function () {
        var code = $('#CouponInput').val().trim();
        var total_amount = $('#GrandTotalInput').val().trim();


        if (code !== '') {
            $.ajax({
                url: "{{ url('/admin/apply_coupon') }}", // Blade syntax to get URL
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}', // Required for Laravel POST
                    code: code,
					total_amount:total_amount
                },
                success: function (response) {
					if (response.success) {
        location.reload(); // Reload the page if success
    } else {
        alert('Error: ' + response.message); // Show alert if not successful
    }
                },
                error: function (xhr) {
                    // Handle error (optional)
                    alert('Error applying coupon');
                }
            });
        } else {
            alert('Please enter a coupon code');
        }
    });
	$('#CouponRemoveBtn').click(function () {
        $.ajax({
            url: "{{ url('/admin/remove_coupon') }}",
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                if (response.success) {
                    location.reload(); // Reload the page
                }
            },
            error: function () {
                alert('Something went wrong');
            }
        });
    });
</script>
<script>
  (async () => {
    try {
      const paymentIntentData = await createPaymentIntent();
      let client_secret = paymentIntentData.paymentIntent.client_secret;
      let intent_id = paymentIntentData.paymentIntent.id;

      Airwallex.init({
        env: 'demo',
        origin: window.location.origin,
      });
      const dropIn = Airwallex.createElement('dropIn', {
        intent_id: intent_id,
        client_secret: client_secret,
        currency: 'USD',

      });
      const dropInElement = dropIn.mount('dropIn');

      dropInElement.addEventListener('onReady', (event) => {
        document.getElementById('loading').style.display = 'none';
        document.getElementById('dropIn').style.display = 'block';
        document.getElementById('card-container').style.display = 'block';
      });
      dropInElement.addEventListener('onSuccess', async (event) => {
		  document.getElementById('success').style.display = 'block';
		  console.log('Payment Success:', JSON.stringify(event.detail));
		  try {
		    // Prepare data for AJAX request
		    const paymentData = {
		      intent_id: event.detail.intent.id,
		      amount: event.detail.intent.amount,
		      currency: event.detail.intent.currency,
		      status: event.detail.intent.status,
		      // Add other relevant details if needed
	            DATOS: document.querySelector('input[name="DATOS"]').value,
	            obj: document.querySelector('input[name="obj"]').value,
	            rooms: document.querySelector('input[name="rooms"]').value,
	            price: document.querySelector('input[name="price"]').value,
	            currency: document.querySelector('input[name="currency"]').value,
	            roomtype: document.querySelector('input[name="roomtype"]').value,
	            adults: document.querySelector('input[name="adults"]').value,
	            date: document.querySelector('input[name="date"]').value,
	            address: document.querySelector('input[name="address"]').value,
	            hotel_name: document.querySelector('input[name="hotel_name"]').value,
	            first_name: document.querySelector('input[name="first_name"]').value,
	            last_name: document.querySelector('input[name="last_name"]').value,
	            email: document.querySelector('input[name="email"]').value,
	            phone: document.querySelector('input[name="phone"]').value,
	            country: document.querySelector('input[name="country"]').value
		    };
		    console.log(paymentData,'Dataaa');
		    // Send AJAX request to store payment data
		    // Include CSRF token in the headers
	          const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
			    // await axios.post('/store/paymentdata', paymentData);
			    await axios.post('/bookingdata', paymentData, {
	            headers: {
	              'X-CSRF-TOKEN': csrfToken
	            }
	          });
		    // Serialize paymentData into a query string
			const queryString = new URLSearchParams(paymentData).toString();
			// Redirect to success or thank you page with paymentData as query parameters
			window.location.href = `/thankyou-vetrious?${queryString}`;

		  } catch (error) {
		    console.error('Error storing payment data:', error);
		    document.getElementById('error').style.display = 'block';
		    document.getElementById('error').innerHTML = 'There was an error processing your payment. Please try again.';
		  }
		});


      dropInElement.addEventListener('onError', (event) => {
        const { error } = event.detail;
        document.getElementById('error').style.display = 'block';
        document.getElementById('error').innerHTML = error.message;
        console.error('There was an error', error);
      });

    } catch (error) {
      document.getElementById('loading').style.display = 'none';
      document.getElementById('error').style.display = 'block';
      document.getElementById('error').innerHTML = error.message;
    }
  })();

  // Function to create Payment Intent via AJAX
  async function createPaymentIntent() {
    try {
      const response = await axios.post('/paymentintent');
      // console.log(response.data);
      return response.data;
    } catch (error) {
      console.error('Error during payment intent creation:', error);
      throw error;
    }
  }
</script>
@endsection
