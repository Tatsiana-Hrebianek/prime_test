<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class UsersExport implements FromCollection, WithHeadings, WithEvents
{
    public function collection()
    {
        return User::orderBy('id')->get()->map(function($u){
            return [
                'id' => $u->id,
                'name' => $u->name,
                'email' => $u->email,
                'last_login_at' => $u->last_login_at ? $u->last_login_at->toDateTimeString() : null
            ];
        });
    }

    public function headings(): array
    {
        return ['ID','ФИО','E-mail','Дата последнего входа'];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                $highestRow = $sheet->getHighestRow();
                $highestColumn = $sheet->getHighestColumn();

                // рамки для всех ячеек
                $sheet->getStyle("A1:{$highestColumn}{$highestRow}")->getBorders()
                    ->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

                // жирный заголовок
                $sheet->getStyle('A1:'.$highestColumn.'1')->getFont()->setBold(true);

                // добавим гиперссылки в столбец C (E-mail) — начиная со строки 2
                for ($row = 2; $row <= $highestRow; $row++) {
                    $cell = 'C'.$row;
                    $email = $sheet->getCell($cell)->getValue();
                    if ($email) {
                        $sheet->getCell($cell)->getHyperlink()->setUrl('mailto:'.$email);
                    }
                }
            },
        ];
    }
}
