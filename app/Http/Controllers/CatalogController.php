<?php
namespace App\Http\Controllers;
use App\Models\Catalog;

class CatalogController extends Controller
{
    public function index()
    {
        $catalogs = Catalog::where('is_active', true)->latest()->get();
        return view('catalogs', compact('catalogs'));
    }
}