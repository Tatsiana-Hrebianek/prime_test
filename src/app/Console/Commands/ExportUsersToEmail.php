<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use Illuminate\Support\Facades\Mail;
use App\Mail\UsersExcelMail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ExportUsersToEmail extends Command
{
    protected $signature = 'users:export {email}';
    protected $description = 'Export users to Excel and send to email';

    public function handle()
    {
        $email = $this->argument('email');

        $filename = 'users_export_'.Str::random(6).'.xlsx';        
        $path = storage_path('app/private/'.$filename);

        $this->info("Сохраняем Excel-файл: {$path}");

        try {
            // сохраняем Excel-файл
            Excel::store(new UsersExport(), $filename, 'local');

            //проверяем, что файл реально создан
            if (!file_exists($path)) {
                $this->error("Файл не найден после сохранения: {$path}");
                return Command::FAILURE;
            }

            //Отправляем письмо с вложением
            Mail::to($email)->send(
                (new UsersExcelMail())->attach($path)
            );

            $this->info("Файл успешно отправлен на {$email}");
            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error("Ошибка: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
