<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $table = 'contact';
    protected $primaryKey = 'idContact';
    public $timestamps = false;
    protected $fillable = ['idContact','NomPrenom', 'Email', 'Phone', 'Message'];

}
