<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    /**
     * Contact page show karna
     */
    public function index()
    {
        return view('layouts.contact');
    }
    
    /**
     * Form submit handle karna
     */
    public function store(Request $request)
    {
        // Step 1: Check incoming data
        \Log::info('Form Data Received:', $request->all());
        
        // Step 2: Validation
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:100',
                'subject' => 'required|string|max:200',
                'message' => 'required|string'
            ], [
                'name.required' => 'Name is required',
                'email.required' => 'Email is required',
                'email.email' => 'Please enter a valid email address',
                'subject.required' => 'Subject is required',
                'message.required' => 'Message is required'
            ]);
            
            \Log::info('Validation Passed');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation Failed:', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        }
        
        // Step 3: Database mein save karna
        try {
            $contact = Contact::create([
                'name' => $request->name,
                'email' => $request->email,
                'subject' => $request->subject,
                'message' => $request->message
            ]);
            
            \Log::info('Contact Saved Successfully', ['id' => $contact->id]);
            
            // Success message ke saath redirect
            return back()->with('success', 'Thank you! Your message has been sent successfully.');
                
        } catch (\Exception $e) {
            // Detailed error logging
            \Log::error('Database Error: ' . $e->getMessage());
            \Log::error('Stack Trace: ' . $e->getTraceAsString());
            
            return back()->with('error', 'Failed to send message. Error: ' . $e->getMessage())->withInput();
        }
    }
}