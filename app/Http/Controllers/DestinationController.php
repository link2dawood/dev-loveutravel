<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Model\Destination;
use App\Imports\DestinationImport;
use Maatwebsite\Excel\Facades\Excel;
class DestinationController extends Controller
{
    public function import(Request $request)
    {
        if ($request->isMethod('POST')) {
            ini_set('max_execution_time', '8000000');
            // set_time_limit(600);
            $file = $request->file('file');
            \Log::info('File uploaded:', ['file' => $file]);

            if ($file && $file->isValid()) {
                $filePath = $file->getRealPath();
                \Log::info('File path:', ['path' => $filePath]);

                if (is_file($filePath)) {
                    Excel::import(new DestinationImport, $filePath);
                    return response()->json([
                        'flag' => true,
                        'msg' => 'File imported successfully.',
                        'action' => 'reload'
                    ]);
                } else {
                    \Log::error('Uploaded file is not a valid file.');
                    return response()->json([
                        'flag' => false,
                        'msg' => 'Uploaded file is not a valid file.',
                        'action' => 'reload'
                    ]);
                }
            } else {
                \Log::error('File upload error.');
                return response()->json([
                    'flag' => false,
                    'msg' => 'File upload error.',
                    'action' => 'reload'
                ]);
            }
        }

        return view('admin.destinationimport');
    }
}
