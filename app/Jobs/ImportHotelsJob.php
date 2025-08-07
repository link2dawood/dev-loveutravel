<?php

namespace App\Jobs;

use App\Models\VatriousHotel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
class ImportHotelsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $chunk;

    /**
     * Create a new job instance.
     */
    public function __construct(array $chunk)
    {
        $this->chunk = $chunk;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        foreach ($this->chunk as $row) {
            // Insert each row into the database
            VatriousHotel::create([
                'HotelID' => $row['HotelID'],
                'Name' => $row['Name'],
                'CountryID' => $row['CountryID'],
                'DestinationID' => $row['DestinationID'],
                'ZoneID' => $row['ZoneID'],
                'CategoryID' => $row['CategoryID'],
                'Address' => $row['Address'],
                'ZipCode' => $row['ZipCode'],
                'City' => $row['City'],
                'Phone' => $row['Phone'],
                'Fax' => $row['Fax'],
                'Email' => $row['Email'],
                'URLWeb' => $row['URLWeb'],
                'Latitude' => $row['Latitude'],
                'Longitude' => $row['Longitude'],
                'Roulette' => $row['Roulette'],
            ]);
        }
    }
}