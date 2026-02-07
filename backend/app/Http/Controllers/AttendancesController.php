<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AttendancesService;
use App\Models\Attendances;

class AttendancesController extends Controller
{
    public function __construct(
        protected AttendancesService $attendancesService
    ) {
        
    }
    public function save(Request $request){
        $data = $this->attendancesService->SaveAttendances($request->all());
        return response()->json($data, 201);
    }

    public function getData(){
        $data = Attendances::get();
        return response()->json($data,200);

    }

    public function Update(Request $request){
     $data = Attendances::find($request->id);
     if(is_null($data)){
          return response()->json(['message' => 'Student Not Found', 404]);
        }
        $this->attendancesService->UpdateAttendances($data,$request->all());

        return response()->json($data,200);    
        
    }

    public function Delete($id){
       $data = $this->attendancesService->DeleteAttendances($id);
       return response()->json($data,200);
    }
}