<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ValidationDemoController extends Controller
{
    public function showForm()
    {
        return view('validation_demo');
    }

    public function submitForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:3|max:50',
            'email' => 'required|email',
            'age' => 'nullable|integer|min:18',
            'photo' => 'nullable|image|max:2048'
        ]);

        // For demo, redirect back with a translatable success message
        return back()->with('success', __('validation.success'))->withInput();
    }
}
