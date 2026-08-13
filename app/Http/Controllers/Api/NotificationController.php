<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $notifications = $request->user()->notifications()->paginate(20);

        return response()->json([
            'data' => $notifications,
        ]);
    }

    public function markAsRead(Request $request): JsonResponse
    {
        $request->validate([
            'id' => 'nullable|string',
        ]);

        $query = $request->user()->unreadNotifications();

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        $query->update(['read_at' => now()]);

        return response()->json([
            'message' => 'Notifikasi ditandai sudah dibaca',
        ]);
    }
}
