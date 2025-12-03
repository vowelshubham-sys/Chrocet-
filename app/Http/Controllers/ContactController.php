<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use Illuminate\Support\Facades\Log;
use Exception;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        
        $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255',
            'message' => 'required'
        ]);
            // dd("store method called!");

        try {
            $contact = Contact::create($request->only('name','email','message'));
            return back()->with('success', 'Message sent!');
        } catch (Exception $e) {
            // log full exception
            Log::error('Contact store failed: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);
            return back()->with('error','Something went wrong, try again later.');
            
        }
    }
}
