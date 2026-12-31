<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $authUser = $request->user();

        $messages = Message::query()
            ->with(['sender:id,name', 'receiver:id,name', 'book:id,title'])
            ->where(function ($query) use ($authUser): void {
                $query->where('sender_id', $authUser->id)
                    ->orWhere('receiver_id', $authUser->id);
            })
            ->latest()
            ->get();

        $conversations = $messages
            ->groupBy(fn (Message $msg): int => $msg->sender_id === $authUser->id ? $msg->receiver_id : $msg->sender_id)
            ->map(function ($group) use ($authUser): array {
                /** @var Message $latest */
                $latest = $group->first();
                $partner = $latest->sender_id === $authUser->id ? $latest->receiver : $latest->sender;
                $unreadCount = $group->where('receiver_id', $authUser->id)->whereNull('read_at')->count();

                return [
                    'partner' => $partner,
                    'latest' => $latest,
                    'unread_count' => $unreadCount,
                ];
            })
            ->values();

        return view('chat.index', [
            'conversations' => $conversations,
        ]);
    }

    public function show(Request $request, User $user): View
    {
        $authUser = $request->user();
        abort_if($user->id === $authUser->id, 403, 'Anda tidak dapat mengirim pesan ke diri sendiri.');

        $bookId = $request->integer('book_id');
        $book = $bookId > 0 ? Book::query()->find($bookId) : null;

        Message::query()
            ->where('sender_id', $user->id)
            ->where('receiver_id', $authUser->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::query()
            ->with(['sender:id,name', 'book:id,title'])
            ->where(function ($query) use ($authUser, $user): void {
                $query->where('sender_id', $authUser->id)->where('receiver_id', $user->id);
            })
            ->orWhere(function ($query) use ($authUser, $user): void {
                $query->where('sender_id', $user->id)->where('receiver_id', $authUser->id);
            })
            ->orderBy('created_at')
            ->get();

        return view('chat.show', [
            'partner' => $user,
            'book' => $book,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        $authUser = $request->user();
        abort_if($user->id === $authUser->id, 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
            'book_id' => ['nullable', 'integer', 'exists:books,id'],
        ]);

        Message::query()->create([
            'sender_id' => $authUser->id,
            'receiver_id' => $user->id,
            'book_id' => $validated['book_id'] ?? null,
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('chat.show', array_filter([
                'user' => $user->id,
                'book_id' => $validated['book_id'] ?? null,
            ]))
            ->with('status', 'Pesan terkirim.');
    }
}
