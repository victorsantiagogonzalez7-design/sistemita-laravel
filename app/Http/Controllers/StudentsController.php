<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StudentsController extends Controller
{
    protected $apiUrl = 'http://localhost:8000/api/students';

    public function index()
    {
        $response = Http::get($this->apiUrl);
        $students = $response->json();

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
{
    Http::post($this->apiUrl, [
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,       
        'language' => $request->language, 
    ]);

    return redirect()->route('students.index');
}

    public function edit($id)
    {
        $response = Http::get($this->apiUrl . '/' . $id);
        $student = $response->json();

        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
{
    Http::put($this->apiUrl . '/' . $id, [
        'name' => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
        'language' => $request->language,
    ]);

    return redirect()->route('students.index');
}

    public function destroy($id)
    {
        Http::delete($this->apiUrl . '/' . $id);

        return redirect()->route('students.index');
    }

    public function show($id)
    {
        return redirect()->route('students.edit', $id);
    }
    
    
}