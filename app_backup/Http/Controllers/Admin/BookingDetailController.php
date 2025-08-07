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
class BookingDetailController extends Controller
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
                            <requestType>4</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>BOOKING_SEARCH_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main Version="2.2">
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
                // dd($xmlContent);
                if ($response->getStatusCode() === 200) {
                    $xmlResponse = XmlToArray::convert($xmlContent);
                    if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                        $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                        $innerXml = simplexml_load_string($xmlResult);
                        if ($innerXml !== false) {
                            if (isset($innerXml->Main)) {
                                // dd($innerXml->Main);
                                 $data = [
                                    'GoBookingCode' => (string) $innerXml->Main->GoBookingCode,
                                    'GoReference' => (string) $innerXml->Main->GoReference,
                                    'ClientBookingCode' => (string) $innerXml->Main->ClientBookingCode,
                                    'BookingStatus' => (string) $innerXml->Main->BookingStatus,
                                    'TotalPrice' => (string) $innerXml->Main->TotalPrice,
                                    'Currency' => (string) $innerXml->Main->Currency,
                                    'ArrivalDate' => (string) $innerXml->Main->ArrivalDate,
                                    'CancellationDeadline' => (string) $innerXml->Main->CancellationDeadline,
                                    'Nights' => (string) $innerXml->Main->Nights,
                                    'NoAlternativeHotel' => (string) $innerXml->Main->NoAlternativeHotel,
                                    'Leader' => (string) $innerXml->Main->Leader,
                                    'Nationality' => (string) $innerXml->Main->Nationality,
                                    'HotelId' => (string) $innerXml->Main->HotelId,
                                    'HotelName' => (string) $innerXml->Main->HotelName,
                                    'HotelSearchCode' => (string) $innerXml->Main->HotelSearchCode,
                                    'CityCode' => (string) $innerXml->Main->CityCode,
                                    'RoomType' => (string) $innerXml->Main->RoomType,
                                    'RoomBasis' => (string) $innerXml->Main->RoomBasis,
                                    'Rooms' => $innerXml->Main->Rooms,
                                    'Remark' => (string) $innerXml->Main->Remark,
                                ];
                                // dd($data);
                                return view('admin.bookings.booking_detail',  $data);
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
