<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExitInterviewProcess extends Model
{
    use HasFactory;

    public $table = 'exit_interview_process_hr';

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [

        'emp_id',
        'emp_no',
        'question_id',
        'question_ans',
        'status',
        'final_submit',
        'creation_date',
        'updation_date',
        'created_by',
        'updated_by',

    ];

}
