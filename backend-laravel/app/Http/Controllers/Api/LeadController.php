<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Traits\LogsActivity;

class LeadController extends Controller
{
    use LogsActivity;

    /**
     * Public endpoint - Store lead from landing page (no auth required)
     */
    public function publicStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255',
            'institution' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $lead = Lead::create($request->all());

        // Log activity without user (public submission)
        $this->logActivity(
            action: 'create',
            modelType: 'Lead',
            modelId: $lead->id,
            description: "Lead registered from landing page with ID {$lead->id}",
            changes: ['new' => $lead->toArray()]
        );

        return response()->json([
            'success' => true,
            'message' => 'Thank you for registering! We will contact you soon.',
            'data' => $lead
        ], 201);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Lead::query();

        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('phone', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('institution', 'LIKE', "%{$searchTerm}%");
            });
        }

        // Get per_page from request or default to 10
        $perPage = $request->get('per_page', 10);

        $leads = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $leads
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|string|email|max:255',
            'institution' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $lead = Lead::create($request->all());

        // Log activity
        $this->logCreate('Lead', $lead->id, $lead->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Lead created successfully',
            'data' => $lead
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lead = Lead::find($id);

        if (!$lead) {
            return response()->json([
                'success' => false,
                'message' => 'Lead not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $lead
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $lead = Lead::find($id);

        if (!$lead) {
            return response()->json([
                'success' => false,
                'message' => 'Lead not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'string|max:255',
            'phone' => 'string|max:20',
            'email' => 'string|email|max:255',
            'institution' => 'string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Store old data for logging
        $oldData = $lead->toArray();

        $lead->update($request->all());

        // Log activity
        $this->logUpdate('Lead', $lead->id, $oldData, $lead->fresh()->toArray());

        return response()->json([
            'success' => true,
            'message' => 'Lead updated successfully',
            'data' => $lead
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $lead = Lead::find($id);

        if (!$lead) {
            return response()->json([
                'success' => false,
                'message' => 'Lead not found'
            ], 404);
        }

        // Store data for logging before deletion
        $leadData = $lead->toArray();

        $lead->delete();

        // Log activity
        $this->logDelete('Lead', $id, $leadData);

        return response()->json([
            'success' => true,
            'message' => 'Lead deleted successfully'
        ], 200);
    }
}
