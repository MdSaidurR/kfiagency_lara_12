<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Manpower;
use Illuminate\Support\Facades\Mail;
use App\Mail\InquiryNotification;

class ManpowerController extends Controller
{
    public function store(Request $request)
        {
            $request->validate([
                'company_name'     => 'required|string|max:255',
                'industry'         => 'required|string|max:255',
                'company_location' => 'required|string|max:255',
                'contact_name'     => 'required|string|max:255',
                'designation'      => 'nullable|string|max:255',
                'contact_email'    => 'required|email|max:255|unique:manpowers,contact_email',
                'contact_phone'    => 'required|string|max:50|unique:manpowers,contact_phone',
                'manpower_type'    => 'nullable|array',
                'manpower_type.*'  => 'string|max:100',
                'number_workers'   => 'nullable|string|max:50',
                'additional_notes' => 'nullable|string',
                'consent'          => 'required|accepted',
            ]);

            $inquiry = new Manpower();
            $inquiry->company_name     = $request->company_name;
            $inquiry->industry         = $request->industry;
            $inquiry->company_location = $request->company_location;
            $inquiry->contact_name     = $request->contact_name;
            $inquiry->designation      = $request->designation;
            $inquiry->contact_email    = $request->contact_email;
            $inquiry->contact_phone    = $request->contact_phone;
            $inquiry->manpower_type    = $request->has('manpower_type') ? implode(',', $request->manpower_type) : null;
            $inquiry->number_workers   = $request->number_workers;
            $inquiry->additional_notes = $request->additional_notes;
            $inquiry->consent          = $request->has('consent') ? 1 : 0;

            $inquiry->save();

             Mail::to('info@kfi.agency')->send(new InquiryNotification($inquiry));

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your inquiry. Our team will contact you within 24 hours'
            ]);
        }


         public function index(Request $request)
        {

            $query = Manpower::query();
            if ($request->filled('keyword')) {
                $query->where('company_name', 'company_name', '%' . $request->keyword . '%');
            }

            $manpower = $query->latest('id')->paginate(20);

            return view('admin.manpower.list', compact('manpower'));
        }

}
