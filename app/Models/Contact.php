<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    
    // Table name
    protected $table = 'contacts';
    
    // Mass assignment ke liye fields (IMPORTANT!)
    protected $fillable = [
        'name',
        'email',
        'subject',
        'message'
    ];
    
    // Ya phir guarded use karo (uncomment karke fillable ko comment kar do)
    // protected $guarded = [];
    
    // Timestamps enable hain (created_at, updated_at)
    public $timestamps = true;
}