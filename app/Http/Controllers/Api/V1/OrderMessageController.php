<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderMessageController extends Controller
{
    public function index(Order $order): JsonResponse
    {
        Gate::authorize('chat', $order);

        $messages = $order->messages()
            ->with('sender:id,name,role')
            ->limit(100)
            ->get()
            ->map(fn (OrderMessage $m) => [
                'id' => $m->id,
                'order_id' => $m->order_id,
                'sender_id' => $m->sender_id,
                'sender_name' => $m->sender->name,
                'sender_role' => $m->sender->role,
                'message' => $m->message,
                'created_at' => $m->created_at?->toIso8601String(),
                'time_label' => $m->created_at?->format('H:i'),
            ])
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pesan order.',
            'data' => $messages,
        ]);
    }

    public function store(Request $request, Order $order): JsonResponse
    {
        Gate::authorize('chat', $order);

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:1000'],
        ]);

        $msg = OrderMessage::create([
            'order_id' => $order->id,
            'sender_id' => $request->user()->id,
            'message' => trim($validated['message']),
        ]);

        $msg->load('sender:id,name,role');

        return response()->json([
            'success' => true,
            'message' => 'Pesan terkirim.',
            'data' => [
                'id' => $msg->id,
                'order_id' => $msg->order_id,
                'sender_id' => $msg->sender_id,
                'sender_name' => $msg->sender->name,
                'sender_role' => $msg->sender->role,
                'message' => $msg->message,
                'created_at' => $msg->created_at?->toIso8601String(),
                'time_label' => $msg->created_at?->format('H:i'),
            ],
        ], 201);
    }
}
