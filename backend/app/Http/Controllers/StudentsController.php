<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StudentsService;
use App\Models\Students;

class StudentsController extends Controller
{
    public function __construct(
        protected StudentsService $studentService
    ) {
        
    }
    public function save(Request $request){
        $data = $this->studentService->SaveStudent($request->all());
        return response()->json($data, 201);
    }

    public function getData(){
        $data = Students::get();
        return response()->json($data,200);

    }

    public function Update(Request $request){
     $data = Students::find($request->id);
     if(is_null($data)){
          return response()->json(['message' => 'Student Not Found', 404]);
        }
        $this->studentService->UpdateStudent($data,$request->all());

        return response()->json($data,200);    
        
    }

    public function Delete($id){
       $data = $this->studentService->DeleteStudent($id);
       return response()->json($data,200);
    }
}