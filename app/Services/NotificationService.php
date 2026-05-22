<?php

namespace App\Services;

use App\Models\Notifikasi;
use App\Models\User;
use Illuminate\Support\Collection;

class NotificationService
{
    public function send(User $user, string $type, string $title, ?string $body = null, array $data = [], ?string $link = null): Notifikasi
    {
        return Notifikasi::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'body' => $body,
            'message' => $body,
            'link' => $link,
            'data' => $data ?: null,
        ]);
    }

    public function sendMany(iterable $users, string $type, string $title, ?string $body = null, array $data = []): void
    {
        foreach ($users as $user) {
            if ($user instanceof User) {
                $this->send($user, $type, $title, $body, $data);
            }
        }
    }

    public function unreadCount(User $user): int
    {
        return Notifikasi::where('user_id', $user->id)->whereNull('read_at')->count();
    }

    public function latest(User $user, int $limit = 5): Collection
    {
        return Notifikasi::where('user_id', $user->id)->latest()->limit($limit)->get();
    }

    public function markAsRead(User $user, ?int $notificationId = null): int
    {
        return Notifikasi::where('user_id', $user->id)
            ->when($notificationId, fn ($query) => $query->whereKey($notificationId))
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
