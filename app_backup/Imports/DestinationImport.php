<?php

namespace App\Imports;

use App\Models\Destination;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
class DestinationImport implements ToModel, WithHeadingRow
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // \Log::info('Row data:', $row);

        // return new Destination([
        //     'HotelID' => $row['HotelID'],
        //     'CharacteristicID' => $row['CharacteristicID'],
        //     'Type' => $row['Type'],
        //     'Name' => $row['Name'],
        //     'Value' => $row['Value'],
        //     'AdditionalCharges' => $row['AdditionalCharges']
        // ]);


        $data = $row->toArray();

        Log::info('Importing characteristic row:', $data);

        DB::table('veturis_characteristics')->insertOrIgnore([
            'HotelID'           => $data['HotelID'] ?? null,
            'CharacteristicID'  => $data['CharacteristicID'] ?? null,
            'Type'              => $data['Type'] ?? null,
            'Name'              => $data['Name'] ?? null,
            'Value'             => $data['Value'] ?? null,
            'AdditionalCharges' => $data['AdditionalCharges'] ?? 0,
        ]);



    }
}
