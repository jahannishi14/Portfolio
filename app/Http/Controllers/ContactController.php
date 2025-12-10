<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        Message::create($request->all());
        return back()->with('success', 'Message sent successfully');
    }
}
