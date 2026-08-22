<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Lang;

class ResetPasswordNotification extends Notification
{
    use Queueable;

    public $token;

    /**
     * Create a new notification instance.
     */
    public function __construct($token)
    {
        $this->token = $token;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));

        return (new MailMessage)
            ->subject(Lang::get('Yêu cầu thiết lập lại mật khẩu bảo mật'))
            ->greeting('Kính gửi Quý khách/Anh/Chị ' . $notifiable->name . ',')
            ->line(Lang::get('Hệ thống ngân hàng đã nhận được yêu cầu thiết lập lại mật khẩu cho tài khoản của bạn.'))
            ->action(Lang::get('Thiết Lập Lại Mật Khẩu'), $url)
            ->line(Lang::get('Liên kết đặt lại mật khẩu này sẽ hết hạn trong :count phút.', ['count' => config('auth.passwords.'.config('auth.defaults.passwords').'.expire')]))
            ->line(Lang::get('Nếu bạn không yêu cầu đặt lại mật khẩu, vui lòng báo cáo ngay cho bộ phận IT, không có hành động nào khác được yêu cầu.'))
            ->salutation('Trân trọng, Bộ phận IT Ngân hàng');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
