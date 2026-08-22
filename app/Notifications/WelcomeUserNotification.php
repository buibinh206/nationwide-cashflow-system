<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WelcomeUserNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct()
    {
        //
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
        return (new MailMessage)
                    ->subject('Chào mừng bạn đến với NATIONWIDE BANK')
                    ->greeting('Xin chào ' . $notifiable->name . ',')
                    ->line('Cảm ơn bạn đã tin tưởng và đăng ký tài khoản tại Hệ Thống Quản Lý Dòng Tiền - NATIONWIDE BANK.')
                    ->line('Tài khoản của bạn đã được khởi tạo thành công với vai trò "Giao dịch viên - Thủ quỹ".')
                    ->line('Chúng tôi cam kết mang lại nền tảng bảo mật cấp độ cao và tối ưu nhất cho nghiệp vụ ngân hàng của bạn.')
                    ->action('Truy cập hệ thống ngay', url('/'))
                    ->line('Nếu bạn có bất kỳ thắc mắc nào, vui lòng liên hệ với bộ phận hỗ trợ kỹ thuật của chúng tôi.')
                    ->salutation('Trân trọng, Đội ngũ NATIONWIDE BANK');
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
