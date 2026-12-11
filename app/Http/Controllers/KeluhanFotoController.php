<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KeluhanFotoController extends Controller
{
    public function show(Request $request, Complaint $complaint)
    {
        return app(ComplaintFotoController::class)($request, $complaint);
    }
}
