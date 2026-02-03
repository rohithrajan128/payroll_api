<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;


class ExpenseTransaction extends Model
{
    use HasFactory,Sluggable;
    public $table = 'expense_transaction';
    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $fillable = [
        'id',
        'emp_id',
        'org_id',
        'site_id',
        'categories_id',
        'amount',
        'transaction_date',       
        'transactions_description',       
        'transactions_image',           
        'json_image',           
        'created_at',
        'updated_at',
    ];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => ['amount'],
            ],
        ];
    }

    public function categories_datails()
    {
        return $this->hasOne('App\Models\Assets', 'id', 'categories_id');

    }
   
}