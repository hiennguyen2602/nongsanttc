<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Policy;
use Illuminate\View\View;

class PolicyController extends Controller
{
    public function show(string $slug): View
    {
        return view('store.policies.show', [
            'policy' => Policy::query()->where('slug', $slug)->firstOrFail(),
        ]);
    }
}
