<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    protected ContactService $contactService;

    public function __construct(ContactService $contactService)
    {
        $this->contactService = $contactService;
    }

    /**
     * Store a newly created contact in storage.
     *
     * @param StoreContactRequest $request
     * @return JsonResponse
     */
    public function store(StoreContactRequest $request): JsonResponse
    {
        try {
            $contact = $this->contactService->createContact($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Contact form submitted successfully',
                'data' => $contact
            ], 201);

        } catch (Exception $e) {
            Log::error('API Error in ContactController@store: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit contact form',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get all contacts
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        try {
            $contacts = $this->contactService->getAllContacts();

            return response()->json([
                'success' => true,
                'data' => $contacts
            ]);

        } catch (Exception $e) {
            Log::error('API Error in ContactController@index: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve contacts',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}
