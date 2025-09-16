<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Http\Requests\MessageRequest;

class MessageController extends Controller
{
    /**
     * Stores a new message from a public user.
     *
     * @param  \App\Http\Requests\MessageRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(MessageRequest $request)
    {
        Message::create($request->validated());
        return response()->json(['success' => true, 'message' => 'تم إرسال رسالتك بنجاح!']);
    }
}
