<?php

namespace App\Services;

use App\Models\Admin;

class AdminService
{
    public function saveAdmin(array $admin)
    {
        return Admin::create($admin);
    }

    public function GetAdmin(){
      return Admin::all();
    }

}
