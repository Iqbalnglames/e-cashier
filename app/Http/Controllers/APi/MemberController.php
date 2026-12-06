<?php

namespace App\Http\Controllers\APi;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'wa_number' => 'required'
        ]);
        
        Member::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'berhasil menyimpan member'
        ]);
    }
}
