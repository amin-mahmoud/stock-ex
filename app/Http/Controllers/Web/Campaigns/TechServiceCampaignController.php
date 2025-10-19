<?php

namespace App\Http\Controllers\Web\Campaigns;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TechService;
use Illuminate\Support\Facades\Validator;

class TechServiceCampaignController extends Controller
{
    public function index(Request $request)
    {
        return view('web-views.campaign.tech-service.index');
    }

    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:15',
            'details' => 'required|string|max:1000',
        ]);

        // Check if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Create and save the TechService entry
        $techService = TechService::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'details' => $request->details,
        ]);

        // Return a success response
        return response()->json([
            'status' => 'success',
            'message' => 'Data saved successfully',
            'data' => $techService
        ]);
    }

}
