<?php

namespace App\Http\Controllers;

use App\Jobs\SendMessageJob;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MessageController extends Controller
{
    public function sendSms(Request $request): JsonResponse
    {
        $request->validate([
            'to' => 'required|string',
            'body' => 'required|string',
            'channel' => 'nullable|string',
            'schedule_at' => 'nullable|date',
        ]);

        $message = Message::create([
            'uuid' => Str::uuid()->toString(),
            'app_id' => $request->app->id,
            'type' => 'sms',
            'to' => $request->to,
            'body' => $request->body,
            'channel' => $request->channel ?? 'transactional',
            'scheduled_at' => $request->schedule_at,
        ]);

        dispatch(new SendMessageJob($message))->onQueue('sms');

        return response()->json([
            'id' => $message->id,
            'status' => 'queued',
            'dd' => config('queue.default')
        ]);
    }

    public function sendEmail(Request $request)
    {
        $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string',
            'body' => 'required|string',
        ]);

        $message = Message::create([
            'app_id' => $request->app->id,
            'type' => 'email',
            'to' => $request->to,
            'subject' => $request->subject,
            'body' => $request->body,
        ]);

        dispatch(new SendMessageJob($message))->onQueue('email');

        return response()->json([
            'id' => $message->id,
            'status' => 'queued',
        ]);
    }
}
