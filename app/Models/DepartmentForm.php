<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DepartmentForm extends Model
{
    use HasFactory;
    protected $table = "department_forms";
    protected $primaryKey = "id";
    protected $fillable = [
        'department_id',
        'form_id'
    ];

}
