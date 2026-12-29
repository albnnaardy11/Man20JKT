<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render($request->route()->defaults['component']);
    }
}
