<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use GuzzleHttp\Exception\RequestException;
use Psr\Http\Message\ResponseInterface;
use Mtownsend\XmlToArray\XmlToArray;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;
use App\Models\Booking;
use App\Mail\Voucher;
use Illuminate\Support\Facades\Mail;
class VoucherController extends Controller
{
    public function show(Request $request, $id){
        $soapRequest = [
            'AgencyId' => '150335',
            'UserName' => 'EETSXMLTEST',
            'PassWord' => 'CSP3WLZ7PD38',
            'headers' => [
                'Content-Type' => 'application/soap+xml',
            ],
            'body' => <<<XML
                <?xml version="1.0" encoding="utf-8"?>
                <soap12:Envelope xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xmlns:xsd="http://www.w3.org/2001/XMLSchema" xmlns:soap12="http://www.w3.org/2003/05/soap-envelope">
                    <soap12:Body>
                        <MakeRequest xmlns="http://www.goglobal.travel/">
                            <requestType>8</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>VOUCHER_DETAILS_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main Version="2.3">
                                        <GoBookingCode>{$id}</GoBookingCode>
                                        <GetEmergencyPhone>true</GetEmergencyPhone>
                                    </Main>
                                </Root>
                            ]]></xmlRequest>
                        </MakeRequest>
                    </soap12:Body>
                </soap12:Envelope>
                XML,
            ];
             try {
                $client = new Client();
                $response = $client->request('POST', 'https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
                $xmlContent = $response->getBody()->getContents();
                // dd($xmlContent);
                Log::info('Hotel Detail SOAP Response:', ['content' => $xmlContent]);
                if ($response->getStatusCode() === 200) {
                    $xmlResponse = XmlToArray::convert($xmlContent);
                    if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                        $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                        $innerXml = simplexml_load_string($xmlResult);
                                // dd($innerXml);
                        if ($innerXml !== false) {
                            if (isset($innerXml->Main)) {
                                 $hotel = [
                                    'HotelSearchCode' => (string) $innerXml->Main->HotelSearchCode,
                                ];
                                return route(url('/admin'));
                            }
                        }
                    }
                }

            }
            catch (\Exception $e) {
                dd($e->getMessage());
            }
    }
    public function send(Request $request, $id){
       $data['booking'] = Booking::where('GoBookingCode', $id)->first();
       $email = Booking::where('GoBookingCode', $id)->get('email');
       $booking = $data['booking'];
       \Mail::to($email)->send(new Voucher($booking));
       return redirect()->back();
    }
}
