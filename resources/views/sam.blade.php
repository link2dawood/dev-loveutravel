<?php
$xmlRQ = '<?xml version="1.0" encoding="UTF-8"?>
 <SearchAvailabilityRQ version="2.0" language="SPA">
 <Request>
 <HotelList>14742</HotelList>
 <Check_in_date>2024-11-21</Check_in_date>
 <Check_out_date>2024-11-22</Check_out_date>
 <Occupancy>
 <Rooms>1</Rooms>
 <Adults>2</Adults>
 <Children>0</Children>
 </Occupancy>
 </Request>
 </SearchAvailabilityRQ>';
$post_data = array('xmlRQ' => $xmlRQ, 'user'=>'TestVeturisXML',
'password'=>'xmltestveturis','agencyUser'=> 'XMLtestEuropeExpress',
'agencyPassword'=>'i0pYr6xG');
$URL = "https://testxmlservices.veturis.com/xmlWebServices.php";
$ch = curl_init($URL);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$output = curl_exec($ch);
curl_close($ch);
echo ($output);
?>
