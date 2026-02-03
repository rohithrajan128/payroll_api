<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecruitmentConnectNotes extends Model
{
    use HasFactory;

    public $table = 'recruitment_connect_notes';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'comment',
        'connect_id',
        'status',
        'created_by',
        'updated_by',

    ];
    protected $appends = ['notes_by'];

    public function getNotesByAttribute()
    {
        $data = HrEmployee::where('id', $this->created_by)->first(['id', 'firstname', 'lastname'])->setAppends([]);
        return $data['firstname'] . ' ' . $data['lastname'];
    }
}
