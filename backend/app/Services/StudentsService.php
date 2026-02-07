<?php

namespace App\Services;

use App\Models\Students;

class StudentsService
{
    public function saveStudent(array $student)
    {
        return Students::create($student);
    }

    public function GetStudent(){
      return Students::all();
    }

    public function UpdateStudent($student, $newval){
     $data = $student->update($newval);
     return $data;
    }

    public function DeleteStudent($id){
     $data = Students::find($id);
     $data->delete();
     return $data;
    }
}
