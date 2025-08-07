<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\User;
use App\Mail\Contactmail;
use Illuminate\Support\Facades\Mail;
class ContactController extends Controller
{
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
    public function contact(Request $request){
         if($request->isMethod('post')){
            $data = $request->all();
            $this->cleanData($data);
            $obj         = new Contact;
            $obj->insert($data);
            \Mail::to('reservation@loveutravel.com')->send(new Contactmail($data));
            $response = array('flag'=>true,'msg'=>'Request Sent sucessfully.','action'=>'reload');
            echo json_encode($response); return redirect()->back();
        }
    }
}
