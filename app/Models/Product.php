<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    
    // Masukkan 'toko' dan 'stok' ke sini
    protected $fillable = [
    'name',
    'price',
    'toko',   // <--- WAJIB ADA
    'stok',   // <--- WAJIB ADA
    'description',
];
}