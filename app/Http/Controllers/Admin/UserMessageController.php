<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserMessage;
use Illuminate\Http\Request;

class UserMessageController extends Controller
{
    public function index()
    {
        $messages = UserMessage::with('user')->latest('id')->paginate(25);
        $users = User::orderBy('name')->get(['id', 'name', 'phone']);

        return view('admin.user_messages', compact('messages', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'title' => 'nullable|string|max:150',
            'message' => 'required|string|max:2000',
            'type' => 'required|in:info,success,warning,danger',
        ]);

        UserMessage::create([
            'user_id' => $validated['user_id'] ?? null,
            'title' => $validated['title'] ?? null,
            'message' => $validated['message'],
            'type' => $validated['type'],
        ]);

        if ($request->boolean('send_sms')) {
            $smsText = ($validated['title'] ? $validated['title'] . "\n" : '') . $validated['message'];
            if (!empty($validated['user_id'])) {
                $targetUser = \App\Models\User::find($validated['user_id']);
                if ($targetUser && $targetUser->phone) {
                    \App\Services\SmsService::send($targetUser->phone, $smsText);
                }
            }
        }

        return back()->with('success', 'پیام با موفقیت ارسال شد.');
    }

    public function destroy(UserMessage $userMessage)
    {
        $userMessage->delete();
        return back()->with('success', 'پیام حذف شد.');
    }
}
