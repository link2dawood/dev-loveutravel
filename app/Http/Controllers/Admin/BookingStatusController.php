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
class BookingStatusController extends Controller
{
    public function index(Request $request, $id){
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
                            <requestType>5</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>BOOKING_STATUS_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main>
                                        <GoBookingCode>GO22910098-24711386-A(INT)</GoBookingCode>
                                        <GoBookingCode>{$id}</GoBookingCode>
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
                Log::info('Hotel Detail SOAP Response:', ['content' => $xmlContent]);
                if ($response->getStatusCode() === 200) {
                    $xmlResponse = XmlToArray::convert($xmlContent);
                    if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                        $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                        $innerXml = simplexml_load_string($xmlResult);
                        if ($innerXml !== false) {
                            if (isset($innerXml->Main)) {
                                 $hotel = [
                                    'GoBookingCode' => (string) $innerXml->Main->GoBookingCode,
                                ];
                                dd($hotel);
                                return view('booking',  $data, ['hotel' => $hotel]);
                            }
                        }
                    }
                }

            }
            catch (\Exception $e) {
                dd($e->getMessage());
            }
    }
}
