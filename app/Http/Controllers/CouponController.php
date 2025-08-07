<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $coupons = Coupon::all();
        return view('admin.coupons.list',compact('coupons'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        
        return view('admin.coupons.create');
    }

    public function cleanData(&$data)
    {
        $unset = ['q', '_token'];
        foreach ($unset as $value) {
            if (array_key_exists($value, $data)) {
                unset($data[$value]);
            }
        }
        $int = ['Price'];
        foreach ($int as $value) {
            if (array_key_exists($value, $data)) {
                $data[$value] = (int) str_replace(['(', 'Rs', ')', ' ', '-', '_', ','], '', $data[$value]);
            }

        }
    }
    public function store(Request $request)
{
    $data = $request->all();
    $this->cleanData($data);

    $obj = new Coupon();
    $obj->create($data);

    return response()->json([
        'flag' => true,
        'msg' => 'Coupon is added successfully.',
        'redirect' => url('/admin/coupons')
    ]);
}




    public function edit($id)
    {
       $coupon = Coupon::find($id);
       return view('admin.coupons.edit',compact('coupon'));

    }


    public function update(Request $request, $id)
    {
        $obj = Coupon::find($id);
        $data = $request->all();
        unset($data['_token']);
        $obj->update($data);
        return redirect(url('/admin/coupons'));
    }

    public function delete($id)
    {
        $coupon = Coupon::find($id);
        $coupon->delete();
        return redirect()->back(); 
    }

    public function apply_coupon(Request $request)
    {
        $coupon = Coupon::where('code', $request->code)
            ->where('quantity','>', 0)
            ->whereDate('expire_date', '>=', Carbon::now())
            ->first();
    
        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired coupon',
                'discount' => 0,
            ]);
        }
    
        $discountAmount = 0;
        $message = '';
        $success = false;
    
        if ($coupon->type === 'fixed') {
            if ($request->total_amount >= $coupon->amount) {
                $discountAmount = $coupon->amount;
                $message = 'Fixed coupon applied successfully';
                $success = true;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Total amount is too low for this coupon',
                    'discount' => 0,
                ]);
            }
        } else if ($coupon->type === 'percentage') {
            $discountAmount = round(($request->total_amount * $coupon->amount) / 100, 2);
            $message = 'Percentage coupon applied successfully';
            $success = true;
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Unsupported coupon type',
                'discount' => 0,
            ]);
        }
    
        // Save coupon details in session if success is true
        if ($success) {
            Session::put('applied_coupon', [
                'code' => $coupon->code,
                'discount' => $discountAmount,
                'type' => $coupon->type,
            ]);
        }
    
        return response()->json([
            'success' => true,
            'message' => $message,
            'discount' => $discountAmount,
        ]);
    }




    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */


    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Coupon  $coupon
     * @return \Illuminate\Http\Response
     */

}
