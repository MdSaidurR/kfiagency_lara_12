<?php

namespace App\Http\Controllers;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class FrontController extends Controller
{
    public function index()
        {
            $values = Service::where('category','Core_value')
            ->where('status', 'publish')->orderBy('id', 'asc')->limit(3) ->get();
             $services = Service::where('category','Service')
            ->where('status', 'publish')->orderBy('id', 'asc')->limit(6) ->get();
            return view('front.home',compact('values','services'));
        }

    public function send(Request $request)
        {

            $validated = $request->validate([
                'name'        => 'required|string|max:255',
                'email'       => 'required|email',
                'phone'       => 'required|string|max:20',
                'subject'     => 'required|string|max:255',
                'description' => 'required|string',
            ]);

            Mail::to('info@kfi.agency')->send(new ContactMail($validated));


           return response()->json([
                'success' => true,
                'message' => 'Thank you for your inquiry. Our team will contact you within 24 hours'
            ]);


        }

}
