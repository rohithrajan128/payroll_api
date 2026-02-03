<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Log;

class LeadComments extends Model
{
    use HasFactory;

    public $table = 'lead_comments';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'title',
        'comment',
        'lead_id',
        'status',
        'created_by',
        'updated_by',

    ];

    protected $appends = ['creator_data'];


    public function getCreatorDataAttribute()
    {
        $data = HrEmployee::where('id',$this->created_by)->first(['id','firstname','lastname','empno','personal_email'])->setAppends([]);
        return $data;
    }
}
