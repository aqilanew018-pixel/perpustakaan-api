<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BelajarController extends Controller
{
   public function index() 
   { 
     $nama = "Aqila"; 
     return view('buku', compact('nama')); 
    } 
}
