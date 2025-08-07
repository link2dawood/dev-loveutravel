<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Tour;
use Storage;
use getID3;
use Illuminate\Support\Facades\File;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image;
class TourController extends Controller
{
    private $type = "tour";
    private $singular = "Tour";
    private $plural = "Tours";
    private $view = "admin.tours.";
    private $db_key = "id";
    private $action = "tour";
    private $perpage = 10;
    private $directory = '\public\images/';
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function search($records, $request, &$data)
    {

        /*
        SET DEFAULT VALUES
        */
        if ($request->perpage)
            $this->perpage = $request->perpage;
        $data['sindex'] = ($request->page != NULL) ? ($this->perpage * $request->page - $this->perpage + 1) : 1;

        /*
        FILTER THE DATA
        */
        $params = [];
        if ($request->cons_id) {
            $params['cons_id'] = $request->cons_id;
            $records = $records->where("cons_id", $params['cons_id']);
        }
        if ($request->is_active) {
            $params['is_active'] = $request->is_active;
            $records = $records->where("is_active", $params['is_active']);
        }

        $data['request'] = $params;
        return $records;
    }
    public function index(Request $request)
    {
        $data = array();
        $data = array(
            "page_title" => $this->plural . " List",
            "page_heading" => $this->plural . ' List',
            "breadcrumbs" => array("#" => $this->plural . " List"),
            "action" => url('admin/' . $this->action),
            "module" => ['type' => $this->type, 'singular' => $this->singular, 'plural' => $this->plural, 'view' => $this->view, 'action' => 'admin/' . $this->action, 'db_key' => $this->db_key],
            "active_module" => "blogs"
        );
        /*
        GET RECORDS
        */
        $records = new Tour;
        $records = $this->search($records, $request, $data);
        /*
        GET TOTAL RECORD BEFORE BEFORE PAGINATE
        */

        $data['count'] = $records->count();

        /*
        PAGINATE THE RECORDS
        */
        $records = $records->paginate($this->perpage);
        $records->appends($request->all())->links();
        $links = $records->links();
        $records = $records->toArray();
        $records['pagination'] = $links;
        $data['tours'] = $records;
        // dd($data);
        return view($this->view . 'list', $data);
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
    public function create(Request $request)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $this->cleanData($data);
            // dd($data);
        // Handling image upload and manipulation
            if ($request->hasFile('featured_img')) {
                $sfile = $request->file('featured_img');
                
            // Store the image in the correct location
                $sfilename = $sfile->store('public/upload');
                
            // Get the absolute path to the stored file
                $imagePath = storage_path('app/public/upload/' . basename($sfilename));

            // Check if the image exists before processing
                if (file_exists($imagePath)) {
                    $img = Image::make($imagePath);
                    
                // Resize and save the image in different sizes
                    $img->fit(370, 250);
                    $img->save(public_path('storage/upload/370x250-' . basename($sfilename)));
                    
                    $img->fit(298, 200);
                    $img->save(public_path('storage/upload/298x200-' . basename($sfilename)));
                    
                    $img->fit(270, 200);
                    $img->save(public_path('storage/upload/270x200-' . basename($sfilename)));
                    
                    $img->fit(198, 200);
                    $img->save(public_path('storage/upload/198x200-' . basename($sfilename)));
                    
                    $img->fit(110, 110);
                    $img->save(public_path('storage/upload/110x110-' . basename($sfilename)));
                    
                // Save the filename in the database
                    $data['featured_img'] = basename($sfilename);
                } else {
                    return response()->json(['error' => 'Image source not readable'], 400);
                }
            }
            
        // Insert data into the blog table
            $Blog = new Tour;
            $Blog->insert($data);

        // Return a response
            $response = array('flag' => true, 'msg' => $this->singular . ' is added successfully.', 'action' => 'reload');
            echo json_encode($response);
            return;
        }

    // Prepare data for the view
        $data = [
            "page_title" => "Add " . $this->singular,
            "page_heading" => "Add " . $this->singular,
            "breadcrumbs" => [
                "dashboard" => "Dashboard",
                "#" => $this->plural . " List"
            ],
            "action" => url('admin/' . $this->action . '/create'),
            "module" => ['type' => $this->type, 'singular' => $this->singular, 'plural' => $this->plural]
        ];

    // Return the view
        return view($this->view . 'create', $data);
    }

    public function edit(Request $request, $id = NULL)
    {
        if ($request->isMethod('post')) {
            $data = $request->all();
            $this->cleanData($data);
            //image
            if ($request->hasFile('featured_img')) {
                $sfile = $request->file('featured_img');
                
            // Store the image in the correct location
                $sfilename = $sfile->store('public/upload');
                
            // Get the absolute path to the stored file
                $imagePath = storage_path('app/public/upload/' . basename($sfilename));

            // Check if the image exists before processing
                if (file_exists($imagePath)) {
                    $img = Image::make($imagePath);
                    
                // Resize and save the image in different sizes
                    $img->fit(370, 250);
                    $img->save(public_path('storage/upload/370x250-' . basename($sfilename)));
                    
                    $img->fit(298, 200);
                    $img->save(public_path('storage/upload/298x200-' . basename($sfilename)));
                    
                    $img->fit(270, 200);
                    $img->save(public_path('storage/upload/270x200-' . basename($sfilename)));
                    
                    $img->fit(198, 200);
                    $img->save(public_path('storage/upload/198x200-' . basename($sfilename)));
                    
                    $img->fit(110, 110);
                    $img->save(public_path('storage/upload/110x110-' . basename($sfilename)));
                    
                // Save the filename in the database
                    $data['featured_img'] = basename($sfilename);
                } else {
                    return response()->json(['error' => 'Image source not readable'], 400);
                }
            } 

            $Blog = Tour::find($id);
            $Blog->update($data);
            $response = array('flag' => true, 'msg' => $this->singular . ' is updated sucessfully.', 'action' => 'reload');
            echo json_encode($response);
            return;
        }
        $data = array(
            "page_title" => "Edit " . $this->singular,
            "page_heading" => "Edit " . $this->singular,
            "breadcrumbs" => array("dashboard" => "Dashboard", "#" => $this->plural . " List"),
            "action" => url('admin/' . $this->action . '/edit/' . $id),
            "module" => ['type' => $this->type, 'singular' => $this->singular, 'plural' => $this->plural]
        );
        $data['row'] = Tour::find($id);
        return view($this->view . 'edit', $data);
    }
    public function update(Request $request, $id = NULL)
    {
        if ($request->input('param')) {
            $data['is_active'] = $request->input('param');
            $this->cleanData($data);
            $Lessons = Tour::find($id);
            $Lessons->update($data);
            $response = array('flag' => true, 'msg' => $this->singular . ' is updated sucessfully.');
            echo json_encode($response);
            return;
        }

    }
    public function delete($id)
    {
        $item = Tour::find($id);
        $item->delete();
        $response = array('flag' => true, 'msg' => $this->singular . ' has been deleted.');
        echo json_encode($response);
        return redirect(url('admin/blogs'));
    }
}
