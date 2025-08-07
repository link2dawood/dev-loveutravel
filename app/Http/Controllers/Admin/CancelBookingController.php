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
class CancelBookingController extends Controller
{
   public function index(Request $request, $id)
    {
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
                            <requestType>3</requestType>
                            <xmlRequest><![CDATA[
                                <Root>
                                    <Header>
                                        <Agency>150335</Agency>
                                        <User>EETSXMLTEST</User>
                                        <Password>CSP3WLZ7PD38</Password>
                                        <Operation>BOOKING_CANCEL_REQUEST</Operation>
                                        <OperationType>Request</OperationType>
                                    </Header>
                                    <Main>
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
            // Create a new Guzzle client
            $client = new Client();
            // Send the SOAP request to the endpoint
            $response = $client->post('https://eets.xml.goglobal.travel/xmlwebservice.asmx', $soapRequest);
            // Get the response content
            $xmlContent = $response->getBody()->getContents();
            // Log the response content for debugging
            Log::info('Hotel Cancel SOAP Response:', ['content' => $xmlContent]);

            // Check if the response status is 200 (OK)
            if ($response->getStatusCode() === 200) {
                // Convert the XML response to an array
                $xmlResponse = XmlToArray::convert($xmlContent);

                // Extract the necessary data from the response
                if (isset($xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'])) {
                    $xmlResult = $xmlResponse['soap:Body']['MakeRequestResponse']['MakeRequestResult'];
                    $innerXml = simplexml_load_string($xmlResult);

                    if ($innerXml !== false) {
                        // Check if there's an error in the response
                        if (isset($innerXml->Header->OperationType) && (string)$innerXml->Header->OperationType === 'Error') {
                            $error = isset($innerXml->Main->Error) ? (string)$innerXml->Main->Error : 'Unknown error';
                            // dd($error);
                            Log::error('Hotel Cancel SOAP Error:', ['error' => $error]);
                            return redirect()->back()->with('error', 'Error canceling booking: ' . $error);
                        }

                        // If no error, process the response
                        if (isset($innerXml->Main)) {
                            $bookingStatus = (string) $innerXml->Main->BookingStatus;

                            // Redirect back with a success message including the booking status
                            return redirect()->back()->with('success', 'Booking canceled successfully. Status: ' . $bookingStatus);
                        }
                    }
                }
            }
        } catch (\Exception $e) {
            // Log the exception message
            Log::error('Hotel Cancel SOAP Exception:', ['message' => $e->getMessage()]);
            // Redirect back with an error message
            return redirect()->back()->with('error', 'An error occurred while canceling the booking.');
        }

        // If the response status is not 200 or the XML parsing fails, return an error
        return redirect()->back()->with('error', 'Failed to cancel the booking.');
    }
}
