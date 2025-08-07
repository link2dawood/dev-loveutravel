<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use League\Csv\Reader;
use League\Csv\Statement;
use App\Models\VatriousHotel;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;


class ImportHotelsChunk implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $fileName;
    protected $chunkSize = 1000;

    public function __construct($fileName)
    {
        $this->fileName = $fileName;
    }

    public function handle()
    {
        $path = storage_path("app/imports/{$this->fileName}");
        $csv = Reader::createFromPath($path, 'r');
        $csv->setHeaderOffset(0);
        $csv->setDelimiter('|');

        $totalRows = $csv->count();
        $chunks = ceil($totalRows / $this->chunkSize);

        for ($i = 0; $i < $chunks; $i++) {
            $offset = $i * $this->chunkSize;
            $records = (new Statement())
                ->offset($offset)
                ->limit($this->chunkSize)
                ->process($csv);

            $this->processChunk($records);
        }

        Storage::disk('local')->delete('imports/' . $this->fileName);
    }

    protected function processChunk($records)
    {
        DB::beginTransaction();
        try {
            $data = [];
            foreach ($records as $record) {
                $data[] = [
                    'HotelID' => addslashes($record['HotelID']),
                    'Name' => addslashes($record['Name']),
                    'CountryID' => addslashes($record['CountryID']),
                    'DestinationID' => addslashes($record['DestinationID']),
                    'ZoneID' => addslashes($record['ZoneID']),
                    'CategoryID' => addslashes($record['CategoryID']),
                    'Address' => addslashes($record['Address']),
                    'ZipCode' => addslashes($record['ZipCode']),
                    'City' => addslashes($record['City']),
                    'Phone' => addslashes($record['Phone']),
                    'Fax' => addslashes($record['Fax']),
                    'Email' => addslashes($record['Email']),
                    'URLWeb' => addslashes($record['URLWeb']),
                    'Latitude' => addslashes($record['Latitude']),
                    'Longitude' => addslashes($record['Longitude']),
                    'Roulette' => addslashes($record['Roulette']),
                ];
            }

            VatriousHotel::upsert($data, ['HotelID'], [
                'Name', 'CountryID', 'DestinationID', 'ZoneID', 'CategoryID', 'Address', 'ZipCode', 'City', 'Phone', 'Fax', 'Email', 'URLWeb', 'Latitude', 'Longitude', 'Roulette'
            ]);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Error processing CSV chunk: " . $e->getMessage());
            throw $e;
        }
    }
}
