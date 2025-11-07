<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjem;
use App\Models\Rekber;
use App\Models\Cicilan;
use Carbon\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        // Cukup tampilkan view, data kalender akan diambil via AJAX oleh FullCalendar
        return view('home');
    }
}