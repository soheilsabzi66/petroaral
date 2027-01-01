<?php
namespace App\Http\Controllers;

class PageController extends Controller
{
    public function about() { return view('about'); }
    public function values() { return view('values'); }
    public function services() { return view('services'); }
}