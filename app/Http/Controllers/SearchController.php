<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function __invoke()
    {
        $jobs = Job::with(['employer','tags'])
        ->where('title', 'Like', '%' . request('q') . '%')
        ->get();
        return view('results', ['jobs' => $jobs]);
    }
}
