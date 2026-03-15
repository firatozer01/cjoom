<?php

namespace App\Notifications;

use App\Models\Content;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewAnnouncementNotification extends Notification
{
    use Queueable;

    public function __construct(public Content $content) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'content_id'   => $this->content->id,
            'content_type' => $this->content->type,
            'title'        => $this->content->title,
            'company_id'   => $this->content->company_id,
            'company_name' => $this->content->company->name,
            'company_slug' => $this->content->company->slug,
            'url'          => $this->content->type === 'announcement'
                ? route('announcements.show', $this->content->id)
                : route('videos.show', $this->content->id),
        ];
    }
}
