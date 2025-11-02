<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UsersExcelMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subject = 'Выгрузка пользователей';

    public function build()
    {
        return $this->view('emails.users_excel')->subject($this->subject);
    }
}
