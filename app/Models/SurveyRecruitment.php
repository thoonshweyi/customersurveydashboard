<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SurveyRecruitment extends Model
{
    use HasFactory;
    protected $table = "survey_recruitments";
    protected $primaryKey = "id";
    protected $fillable = [
        'survey_response_id',
        'status',
        'message',
        'errors',
        'success',
        'request',
        'response',
    ];
}
