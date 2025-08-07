<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Jobs\ImportHotelsChunk;

class HotelVetriousController extends Controller
{
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:102400',
        ]);

        $file = $request->file('file');
        $fileName = 'hotel_import_' . time() . '.csv';

        Storage::disk('local')->put('imports/' . $fileName, file_get_contents($file));


        ImportHotelsChunk::dispatch($fileName);

        return redirect()->with('message', 'File upload successful. Processing has begun.');
    }

    public function view()
    {
        return view('import_hotels');
    }
}
