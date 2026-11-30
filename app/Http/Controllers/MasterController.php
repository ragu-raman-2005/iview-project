<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use App\Models\Master;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
class MasterController extends Controller
{
    public function master_create(Request $request)
    {
         Master::create($request->all());
         return response()->json(['success' => 'Master saved successfully.']);
    }
    public function master_list()
    {
        $data['master'] = Master::all();
        return response()->json($data);
    }
    public function master_get(Request $request)
    {
        $master_id = $request->master_id;
        $data['master'] = Master::find($master_id);
        return response()->json($data);
    }
    public function master_update(Request $request)
    {
        $master_id = $request->id;
        $data = Master::find($master_id);
        $data->master_for = $request->master_for_edit;
        $data->master_value = $request->master_value_edit;
        $data->checkbox_value1 = $request->checkbox_value1_edit;
        $data->checkbox_value2 = $request->checkbox_value2_edit;
        $data->save();
        $message = ['status' => 'Master-data Updated Successfully'];
        return response()->json($message);
    }
    public function master_delete(Request $request)
    {
        $master = Master::find($request->master_id)->delete();
        $message = ['status' => 'Master-data Deleted Successfully'];
        return response()->json($message);
    }
    public function get_masterfor_details(Request $req)
    {
        if($req->master_for==1){
            try {
                $department = Master::where('master_for', $req->master_for)->where('master_value','!=','Admin')->orderBy('created_at', 'desc');
                return Datatables::of($department)
                    ->addColumn('master_for', function ($department) {
                        $master_for = '';
                        $master_for .= $department->master_for;
                        return $master_for . '';
                    })
                    ->addColumn('master_value', function ($department) {
                        $master_value = '';
                        $master_value .= ucfirst($department->master_value);
                        return $master_value . '';
                    })
                    ->addColumn('action', function ($department) {
                        $btn = '<a href="" data-toggle="tooltip"  data-id="' . $department->id . '" data-original-title="Edit" id="edit_master_data" class="edit btn btn-primary btn-sm editCustomer">Edit</a>';

                        // $btn = $btn . ' <a href="" data-toggle="tooltip"  data-id="' . $department->id . '" data-original-title="Delete"  id="delete_master_data" class="btn btn-danger btn-sm deleteCustomer">Delete</a>';
                        return $btn;
                    })
                    ->rawColumns(array("master_for", "master_value","action"))
                    ->make(true);
            } catch (QueryException $e) {
                echo "Bad Request";
                dd();
            }
        }else{
            try {
                $department = Master::where('master_for', $req->master_for)->orderBy('created_at', 'desc');
                return Datatables::of($department)
                    ->addColumn('master_for', function ($department) {
                        $master_for = '';
                        $master_for .= $department->master_for;
                        return $master_for . '';
                    })
                    ->addColumn('master_value', function ($department) {
                        $master_value = '';
                        $master_value .= ucfirst($department->master_value);
                        return $master_value . '';
                    })
                    ->addColumn('checkbox_value1', function ($department) {
                        $master_value = '';
                        $master_value .= ucfirst($department->checkbox_value1);
                        return $master_value . '';
                    })
                    ->addColumn('checkbox_value2', function ($department) {
                        $master_value = '';
                        $master_value .= ucfirst($department->checkbox_value2);
                        return $master_value . '';
                    })
                    ->addColumn('action', function ($department) {
                        $btn = '<a href="" data-toggle="tooltip"  data-id="' . $department->id . '" data-original-title="Edit" id="edit_master_data" class="edit btn btn-primary btn-sm editCustomer">Edit</a>';
                        $btn = $btn . ' <a href="" data-toggle="tooltip"  data-id="' . $department->id . '" data-original-title="Delete"  id="delete_master_data" class="btn btn-danger btn-sm deleteCustomer">Delete</a>';
                        return $btn;
                    })
                    ->rawColumns(array("master_for", "master_value","checkbox_value1","checkbox_value2","action"))
                    ->make(true);
            } catch (QueryException $e) {
                echo "Bad Request";
                dd();
            }
        }
     }
}
