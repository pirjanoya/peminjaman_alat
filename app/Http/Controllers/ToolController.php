<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use Illuminate\View\View;

class ToolController extends Controller
{
    public function index(): View
    {
        $tools = Tool::all();
        return view('tools.index', compact('tools'));
    }

    public function show(Tool $tool): View
    {
        return view('tools.show', compact('tool'));
    }
}
