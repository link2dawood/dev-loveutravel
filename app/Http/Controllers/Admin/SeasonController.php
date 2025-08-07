<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Season;
use App\Models\Hotels;
use App\Models\HotelRooms;
class SeasonController extends Controller
{
    private $type   =  "seasons";
    private $singular = "Season";
    private $plural = "Seasons";
    private $view = "admin.seasons.";
    private $db_key   =  "id";
    private $action   =  "season";
    private $perpage   =  10;
    private $directory  =   '\public\images/';
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function search($records,$request,&$data)
    {
        /*
        SET DEFAULT VALUES
        */
        if($request->perpage)
        $this->perpage  =   $request->perpage;
        $data['sindex']     = ($request->page != NULL)?($this->perpage*$request->page - $this->perpage+1):1;
        /*
        FILTER THE DATA
        */
        $params = [];
        if($request->cons_id) {
            $params['cons_id'] = $request->cons_id;
            $records = $records->where("cons_id",$params['cons_id']);
        }
        if($request->is_active) {
            $params['is_active'] = $request->is_active;
            $records = $records->where("is_active",$params['is_active']);
        }

        $data['request'] = $params;
        return $records;
    }
    public function index(Request $request)
    {
        $data = array(
            "page_title" => $this->plural . " List",
            "page_heading" => $this->plural . ' List',
            "breadcrumbs" => array("#" => $this->plural . " List"),
            "action" => url('admin/' . $this->action),
            "module" => ['type' => $this->type, 'singular' => $this->singular, 'plural' => $this->plural, 'view' => $this->view, 'action' => 'admin/' . $this->action, 'db_key' => $this->db_key],
            "active_module" => "seasons"
        );

        /*
        GET RECORDS
        */
        $records = new Season;
        $records = $records::with('hotel_rooms.hotel');
        $records = $this->search($records, $request, $data);

        /*
        GET TOTAL RECORD BEFORE PAGINATE
        */
        $data['count'] = $records->count();

        /*
        PAGINATE THE RECORDS
        */
        $records = $records->paginate($this->perpage);
        $data['total'] = $records->total();
        $data['perPage'] = $records->perPage();
        $data['currentPage'] = $records->currentPage();
        $records->appends($request->all())->links();
        $links = $records->links();
        $records = $records->toArray();
        $records['pagination'] = $links;

        /*
        ASSIGN DATA FOR VIEW
        */
        $data['seasons'] = $records;

        return view($this->view . 'list', $data);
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
                $data[$value] = (int)str_replace(['(','$',')',' ','-','_',','], '', $data[$value]);
            }

        }
    }
    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $this->cleanData($data);
            $Season = new Season;
            $Season->insert($data);
            $response = ['flag' => true, 'msg' => $this->singular . ' is added successfully.', 'action' => 'reload'];
            echo json_encode($response);
            return redirect(url('admin/season'));
        }

        $data = [
            "page_title" => "Add " . $this->singular,
            "page_heading" => "Add " . $this->singular,
            "breadcrumbs" => ["dashboard" => "Dashboard", "#" => $this->plural . " List"],
            "action" => url('admin/' . $this->action . '/create'),
            "module" => [
                'type' => $this->type,
                'singular' => $this->singular,
                'plural' => $this->plural,
                'view' => $this->view,
                'action' => 'admin/' . $this->action,
                'db_key' => $this->db_key
            ],
        ];
        $data['row'] = Hotels::all();
        $data['rooms'] = HotelRooms::all();
        return view($this->view . 'create', $data);
    }
    public function edit(Request $request,$id = NULL)
    {
        $data   = array();
        if ($request->isMethod('post')) {
            $data = $request->all();  // Get all the request data initially
            // Do not reassign $data here
            $this->cleanData($data);
            $seasons = Season::find($id);
            $seasons->update($data);

            $response = array('flag' => true, 'msg' => $this->singular . ' is updated successfully.', 'action' => 'reload');
            echo json_encode($response);
            return redirect(url('admin/season'));
        }

        $data   = array(
            "page_title"=>"Edit ".$this->singular,
            "page_heading"=>"Edit ".$this->singular,
            "breadcrumbs"=>array("dashboard"=>"Dashboard","#"=>$this->plural." List"),
            "action"=> url('admin/'.$this->action.'/edit/'.$id),
            "module"=>['type'=>$this->type,'singular'=>$this->singular,'plural'=>$this->plural,'view'=>$this->view,'action'=>'admin/'.$this->action,'db_key'=>$this->db_key]
        );
        $data['row']      = Season::find($id)->toArray();
         $data['hotels'] = Hotels::get();
        $data['rooms'] = HotelRooms::get();
        return view($this->view.'edit',$data);
    }
    public function delete($id) {
        $item = Season::find($id);
        $item->delete();
        $response = array('flag'=>true,'msg'=>$this->singular.' has been deleted.');
        echo json_encode($response); return redirect()->back();
    }
}
