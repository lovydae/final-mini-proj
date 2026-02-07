<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AdminService;
use App\Models\Admin;

class AdminController extends Controller
{
    public function __construct(
        protected AdminService $adminService
    ) {
        
    }
    public function save(Request $request){
        $data = $this->adminService->SaveAdmin($request->all());
        return response()->json($data, 201);
    }

    public function getData(){
        $data = Admin::get();
        return response()->json($data,200);

    }
}