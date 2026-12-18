<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublicSite\StoreContactRequest;
use App\Models\ContactMessage;
use App\Models\Gallery;
use Illuminate\Http\JsonResponse;

class PublicController extends Controller
{
    public function gallery(): JsonResponse
    {
        $images = Gallery::where('status', 'Live')->latest('id')->get();

        return response()->json([
            'code' => '1',
            'data' => $images,
        ]);
    }

    public function sendMessage(StoreContactRequest $request): JsonResponse
    {
        $validated = $request->validated();

        ContactMessage::create([
            'date' => now()->toDateString(),
            'name' => $validated['name'],
            'mobile' => $validated['mobile'],
            'subject' => $validated['subject'] ?? '',
            'area' => $validated['area'] ?? '0',
            'msg' => $validated['msg'] ?? '',
            'status' => 'New',
        ]);

        return response()->json([
            'code' => '1',
            'message' => 'Message Sent Successfully',
        ], 201);
    }
}
