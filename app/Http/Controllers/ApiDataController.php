<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiDataController extends Controller
{
    public function index()
    {
        $response = Http::get('http://localhost:16128/get_res_users');

        if ($response->successful()){
            $data = $response->json();
            return view('web_view', compact('data'));
        } else {
            $statusCode = $response->status();
        }
    }
}
