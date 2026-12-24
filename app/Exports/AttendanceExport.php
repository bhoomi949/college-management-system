<?php

namespace App\Exports;

use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AttendanceExport implements FromArray, WithStyles, WithEvents
{
    public function array(): array
    {
        // Get all students
        $students = Student::orderBy('first_name', 'asc')->get();

        // Get all attendance records
        $attendance = Attendance::orderBy('attendance_date', 'asc')->get();

        // Get unique dates
        $dates = $attendance
            ->pluck('attendance_date')
            ->unique()
            ->values();



        $attendanceData = [];

        foreach ($attendance as $record) {

            $date = Carbon::parse($record->attendance_date)
                ->format('Y-m-d');

            $attendanceData[$record->student_id][$date]
                = $record->status;
        }

        /* Header */

        $header = ['Student Name'];

        foreach ($dates as $date) {

            $header[] = Carbon::parse($date)
                ->format('d-M');
        }

        $header[] = 'Attendance %';

        $rows = [];

        $rows[] = $header;

        /* Student rows  */

        foreach ($students as $student) {

            $row = [];

            $row[] = $student->first_name;

            $totalDays = $dates->count();
            $presentDays = 0;

            foreach ($dates as $date) {

                $dateKey = Carbon::parse($date)
                    ->format('Y-m-d');

                $status =
                    $attendanceData[$student->id][$dateKey]
                    ?? '';

                if ($status === 'Present') {

                    $row[] = 'P';

                    $presentDays++;

                } elseif ($status === 'Absent') {

                    $row[] = 'A';

                } else {

                    // No attendance record
                    $row[] = '';
                }
            }

            /* Attendance percentage */

            if ($totalDays > 0) {

                $percentage = round(
                    ($presentDays / $totalDays) * 100
                );

                $row[] = $percentage . '%';

            } else {

                $row[] = '0%';
            }

            $rows[] = $row;
        }

        return $rows;
    }

    /* Excel styling    */

    public function styles(Worksheet $sheet)
    {
        return [

            // Header
            1 => [
                'font' => [
                    'bold' => true,
                ],

                'alignment' => [
                    'horizontal' => 'center',
                    'vertical' => 'center',
                ],
            ],

        ];
    }

    /* Additional Excel formatting */

    public function registerEvents(): array
    {
        return [

            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                // Get highest column
                $highestColumn =
                    $sheet->getHighestColumn();

                // Header width
                $sheet
                    ->getColumnDimension('A')
                    ->setWidth(25);

                // Date columns
                for (
                    $column = 'B';
                    $column <= $highestColumn;
                    $column++
                ) {

                    $sheet
                        ->getColumnDimension($column)
                        ->setWidth(12);
                }

                // Center attendance cells
                $highestRow =
                    $sheet->getHighestRow();

                $sheet
                    ->getStyle(
                        'B1:' . $highestColumn . $highestRow
                    )
                    ->getAlignment()
                    ->setHorizontal('center');

                // Freeze student name/header
                $sheet->freezePane('B2');
            },
        ];
    }
}