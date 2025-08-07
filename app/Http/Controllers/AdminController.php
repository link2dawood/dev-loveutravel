<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Term;
use App\Models\Privacy;
use App\Models\About;
use App\Models\ContactUs;
use App\Models\PageImage;
use App\Models\Home;
use App\Mail\SendVoucher;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $hotelbooking = Booking::whereNull('BookingID')->whereNull('GoBookingCode')->get();
        $onbooking = Booking::whereNotNull('BookingID')->get();
        $goglobal = Booking::whereNotNull('GoBookingCode')->get();
        $totalSales = Booking::sum('TotalPrice');
    
        // Monthly Sales Aggregation
        $monthlySales = Booking::select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
            DB::raw("SUM(TotalPrice) as total")
        )
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();
    
        $labels = $monthlySales->pluck('month')->map(function ($month) {
            return Carbon::createFromFormat('Y-m', $month)->format('F Y');
        });
    
        $totals = $monthlySales->pluck('total');
    
        return view('admin.dashboard', [
            'hotelbooking' => $hotelbooking,
            'onbooking' => $onbooking,
            'goglobal' => $goglobal,
            'totalSales' => $totalSales,
            'chartData' => [
                'vetrius' => $hotelbooking->count(),
                'onbooking' => $onbooking->count(),
                'goglobal' => $goglobal->count(),
            ],
            'salesChartLabels' => $labels,
            'salesChartTotals' => $totals
        ]);
    }
    
    // public function index(){
        // $data['hotelbooking'] = Booking::whereNull('BookingID')->whereNull('GoBookingCode')->get();
        // $data['onbooking'] = Booking::whereNotNull('BookingID')->get();
        // $data['booking'] = Booking::whereNotNull('GoBookingCode')->get();
      
        // dd($data);
        // return view('admin.dashboard', $data);
    // }
    public function bookings(){
        $data['onbooking'] = Booking::whereNotNull('BookingID')->get();
        $data['booking'] = Booking::whereNotNull('GoBookingCode')->get();
        $data['hotelbooking'] = Booking::whereNull('BookingID')->whereNull('GoBookingCode')->get();
        return view('admin.bookings', $data);
    }
    public function detail(Request $request, $id){
        // Find the booking record by ID
        $data['booking'] = Booking::find($id);
        return view('admin.vetrious.detail', $data);
    }
    public function voucher(Request $request, $id){
        $data['booking'] = Booking::where('id', $id)->first();
        $email = Booking::where('id', $id)->get('email');
        $booking = $data['booking'];
        \Mail::to($email)->send(new SendVoucher($booking));
        return redirect()->back();
    }
    public function cleanData(&$data) {
        $unset = ['q','_token'];
        foreach ($unset as $value) {
            if(array_key_exists ($value,$data))  {
                unset($data[$value]);
            }
        }
        $int = ['Price'];
        foreach ($int as $value) {
            if(array_key_exists ($value,$data))  {
                $data[$value] = (int)str_replace(['(','Rs',')',' ','-','_',','], '', $data[$value]);
            }
            
        }
    }
    public function home(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            if ($request->hasFile('image')) {
                $property_image = $request->file('image');
                $property_imageName = time() . '_' . $property_image->getClientOriginalName();
                $directory = 'Files';
                $property_image->storeAs($directory, $property_imageName, 'public');
                $url = url('/');
                $property_imagecompleteImagePath = $url . '/' . 'storage/app/public/' . $directory . '/' . $property_imageName;
                $data['image'] = $property_imageName;
            }

            $this->cleanData($data);
            
            // Check if record exists
            $about = Home::first();
            if ($about) {
                // Update existing record
                $about->update($data);
            } else {
                // Insert new record
                Home::create($data);
            }
            
            $response = array('flag' => true, 'msg' => 'Data has been saved successfully.', 'action' => 'reload');
            echo json_encode($response);
            return redirect()->back();
        }
        
        $data = array(
            "action" => url('admin/home'),
            'home' => Home::first(),
        );
        return view('admin.home', $data);
    }
    public function about(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->only(['value']); // Replace 'value' with the actual column name you're using
            if ($request->hasFile('image')) {
                $property_image = $request->file('image');
                $property_imageName = time() . '_' . $property_image->getClientOriginalName();
                $directory = 'Files';
                $property_image->storeAs($directory, $property_imageName, 'public');
                $url = url('/');
                $property_imagecompleteImagePath = $url . '/' . 'storage/app/public/' . $directory . '/' . $property_imageName;
                $data['image'] = $property_imageName;
            }
            $data['value_zh'] = $request->value_zh;
            $this->cleanData($data);
            
            // Check if record exists
            $about = About::first();
            if ($about) {
                // Update existing record
                $about->update($data);
            } else {
                // Insert new record
                About::create($data);
            }
            
            $response = array('flag' => true, 'msg' => 'Data has been saved successfully.', 'action' => 'reload');
            echo json_encode($response);
            return redirect()->back();
        }
        
        $data = array(
            "action" => url('admin/about'),
            'about' => About::first(),
        );
        return view('admin.about', $data);
    }
    public function contact(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->only(['value']); // Replace 'value' with the actual column name you're using
            if ($request->hasFile('image')) {
                $property_image = $request->file('image');
                $property_imageName = time() . '_' . $property_image->getClientOriginalName();
                $directory = 'Files';
                $property_image->storeAs($directory, $property_imageName, 'public');
                $url = url('/');
                $property_imagecompleteImagePath = $url . '/' . 'storage/app/public/' . $directory . '/' . $property_imageName;
                $data['image'] = $property_imageName;
            }

            $this->cleanData($data);
            $data['value_zh'] = $request->value_zh;
            // Check if record exists
            $about = ContactUs::first();
            if ($about) {
                // Update existing record
                $about->update($data);
            } else {
                // Insert new record
                ContactUs::create($data);
            }
            
            $response = array('flag' => true, 'msg' => 'Data has been saved successfully.', 'action' => 'reload');
            echo json_encode($response);
            return redirect()->back();
        }
        
        $data = array(
            "action" => url('admin/contact'),
            'contact' => ContactUs::first(),
        );
        return view('admin.contact', $data);
    }
    public function terms(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->only(['value']); // Replace 'value' with the actual column name you're using
            if ($request->hasFile('image')) {
                $property_image = $request->file('image');
                $property_imageName = time() . '_' . $property_image->getClientOriginalName();
                $directory = 'Files';
                $property_image->storeAs($directory, $property_imageName, 'public');
                $url = url('/');
                $property_imagecompleteImagePath = $url . '/' . 'storage/app/public/' . $directory . '/' . $property_imageName;
                $data['image'] = $property_imageName;
            }
            $this->cleanData($data);
            $data['value_zh'] = $request->value_zh;
            // Check if record exists
            $term = Term::first();
            if ($term) {
                // Update existing record
                $term->update($data);
            } else {
                // Insert new record
                Term::create($data);
            }
            
            $response = array('flag' => true, 'msg' => 'Data has been saved successfully.', 'action' => 'reload');
            echo json_encode($response);
            return redirect()->back();
        }
        
        $data = array(
            "action" => url('admin/terms'),
            'terms' => Term::first(),
        );
        return view('admin.terms', $data);
    }
    
    public function privacy(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->only(['value']); // Replace 'value' with the actual column name you're using
            if ($request->hasFile('image')) {
                $property_image = $request->file('image');
                $property_imageName = time() . '_' . $property_image->getClientOriginalName();
                $directory = 'Files';
                $property_image->storeAs($directory, $property_imageName, 'public');
                $url = url('/');
                $property_imagecompleteImagePath = $url . '/' . 'storage/app/public/' . $directory . '/' . $property_imageName;
                $data['image'] = $property_imageName;
            }
            $this->cleanData($data);
            $data['value_zh'] = $request->value_zh;
            // Check if record exists
            $privacy = Privacy::first();
            if ($privacy) {
                // Update existing record
                $privacy->update($data);
            } else {
                // Insert new record
                Privacy::create($data);
            }
            
            $response = array('flag' => true, 'msg' => 'Data has been saved successfully.', 'action' => 'reload');
            echo json_encode($response);
            return redirect()->back();
        }
        
        $data = array(
            "action" => url('admin/privacy'),
            'privacy' => Privacy::first(),
        );
        return view('admin.privacy', $data);
    }

    public function ImageStore(Request $request){
        $page = $request->page;
        $exist_image = PageImage::where('page_name',$page)->get()->first();
        

        if ($request->hasFile('image')) {
            $property_image = $request->file('image');
            $property_imageName = time() . '_' . $property_image->getClientOriginalName();
            $directory = 'Files';
            $property_image->storeAs($directory, $property_imageName, 'public');
            $url = url('/');
            $property_imagecompleteImagePath = $url . '/' . 'storage/app/public/' . $directory . '/' . $property_imageName;
            $imageName = $property_imageName;
        }
        if($exist_image == null){
            $obj = New PageImage();
            $obj->page_name = $page;
            $obj->image = $imageName; 
            $obj->save();
        }else{
            $exist_image->image = $imageName;
            $exist_image->save();

        } 


        return redirect()->back();
    }
    
}
