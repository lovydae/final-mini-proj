<?php

namespace App\Services;

use App\Models\Attendances;

class AttendancesService
{
    public function saveAttendances(array $attendances)
    {
        return Attendances::create($attendances);
    }

    public function GetAttendances(){
      return Attendances::all();
    }

    public function UpdateAttendances($attendances, $newval){
     $data = $attendances->update($newval);
     return $data;
    }

    public function DeleteAttendances($id){
     $data = Attendances::find($id);
     $data->delete();
     return $data;
    }
}
