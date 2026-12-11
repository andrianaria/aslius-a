<?php

namespace App\Exports;

use App\Models\PackingLabel;
use App\Models\PackingLabelItem;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class PackingListExport implements FromCollection, WithStyles, ShouldAutoSize, WithEvents
{
    protected $packingLabelId;
    protected $packingLabelNumber;

    public function __construct($packingLabelId)
    {
        $this->packingLabelId = $packingLabelId;
        $this->packingLabelNumber = PackingLabel::find($packingLabelId)->packing_label_number;
    }

    public function collection()
    {
        $packingLabel = PackingLabel::find($this->packingLabelId);
        $items = $packingLabel->packingLabelItems;

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => 'COMMERCIAL INVOICE',
            '9' => '',
            '10' => '',
        ];

        $results[] = $this->createEmptyLine();

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => 'Date:',
            '9' => \Carbon\Carbon::parse($packingLabel->shipping_date)->format('d M y'),
            '10' => '',
        ];

        $results[] = [
            '1' => 'From:',
            '2' => config('rollrock.invoice_sender', 'Roll&Rock'),
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => 'To:',
            '9' => config('rollrock.invoice_recipient', ''),
            '10' => '',
        ];
        $results[] = $this->createEmptyLine();

        $results[] = [
            '1' => '',
            '2' => 'Packing label number',
            '3' => ':',
            '4' => $this->packingLabelNumber,
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => '',
            '9' => '',
            '10' => '',
        ];
        $results[] = [
            '1' => '',
            '2' => 'Logistics Info',
            '3' => ':',
            '4' => $packingLabel->logistics_name,
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => '',
            '9' => '',
            '10' => '',
        ];
        $results[] = [
            '1' => '',
            '2' => 'Total Weight',
            '3' => ':',
            '4' => $packingLabel->total_weight,
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => '',
            '9' => '',
            '10' => '',
        ];
        $results[] = [
            '1' => '',
            '2' => 'Total Box',
            '3' => ':',
            '4' => $packingLabel->total_box,
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => '',
            '9' => '',
            '10' => '',
        ];

        $results[] = $this->createEmptyLine();

        $results[] = [
            '1' => 'UPC',
            '2' => 'Box',
            '3' => 'Category',
            '4' => 'Brand',
            '5' => 'Description',
            '6' => 'Size',
            '7' => 'Color',
            '8' => 'Quantity',
            '9' => 'US Price Tag',
            '10' => 'Subtotal'
        ];

        $totalQty = 0;
        $grandTotal = 0;
        foreach ($items as $item) {
            $subtotal = $item->quantity * $item->product->purchase_price;
            $results[] = [
                '1' => $item->product_upc,
                '2' => $item->box,
                '3' => strtoupper($item->product->category->name),
                '4' => strtoupper($item->product->brand->name),
                '5' => strtoupper($item->product->name),
                '6' => strtoupper($item->product->size),
                '7' => strtoupper($item->product->color),
                '8' => $item->quantity,
                '9' => $item->product->purchase_price,
                '10' => $subtotal
            ];
            $totalQty += $item->quantity;
            $grandTotal += $subtotal;
        }

        $results[] = [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => 'TOTAL',
            '7' => ':',
            '8' => $totalQty,
            '9' => '',
            '10' => $grandTotal,
        ];

        return new Collection($results);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Header row style
            11 => ['font' => ['bold' => true, 'size' => 12, 'color' => ['argb' => 'FF0000FF']]],
            // Packing label number style
            1 => ['font' => ['bold' => true, 'size' => 20, 'color' => ['argb' => 'FF0000FF']]],
            3 => ['font' => ['bold' => true, 'size' => 14]],
            4 => ['font' => ['bold' => true, 'size' => 14]],
            6 => ['font' => ['bold' => true, 'size' => 14]],
            7 => ['font' => ['bold' => true, 'size' => 14]],
            8 => ['font' => ['bold' => true, 'size' => 14]],
            9 => ['font' => ['bold' => true, 'size' => 14]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getDelegate()->setCellValue('A1', 'Roll&Rock');
                $logoPath = public_path('assets/rollrock-logo.png');
                if (is_file($logoPath)) {
                    $logo = new Drawing();
                    $logo->setName('Roll&Rock');
                    $logo->setDescription('Roll&Rock wordmark');
                    $logo->setPath($logoPath);
                    $logo->setWidth(240);
                    $logo->setCoordinates('A1');
                    $logo->setWorksheet($event->sheet->getDelegate());
                    $event->sheet->getDelegate()->setCellValue('A1', '');
                }
                // Set row height for the first row to match the logo height
                $event->sheet->getDelegate()->getRowDimension(1)->setRowHeight(90);

                // $event->sheet->getStyle('A7:J1')->applyFromArray([
                //     'borders' => [
                //         'outline' => [
                //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                //             'color' => ['argb' => '00000000'],
                //         ],
                //     ],
                // ]);

                $event->sheet->getStyle('A11:J11')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'borders' => [
                        'outline' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THICK,
                            'color' => ['argb' => '00000000'],
                        ],
                    ],
                ]);

                // Set wrap text for the second column
                $event->sheet->getStyle('B4')->getAlignment()->setWrapText(true);

                // Set row height to auto for the row containing the multi-line text
                $event->sheet->getDelegate()->getRowDimension(2)->setRowHeight(-1);

                // Merge cells for specific fields
                $event->sheet->mergeCells('H1:J1');

                $event->sheet->mergeCells('D6:F6');
                $event->sheet->mergeCells('D7:F7');
                $event->sheet->mergeCells('D8:F8');
                $event->sheet->mergeCells('D9:F9');

                // Apply border to all cells
                $cellRange = 'A11:J' . $event->sheet->getHighestRow();
                $event->sheet->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '00000000'],
                        ],
                    ],
                ]);
            },
        ];
    }

    function createEmptyLine()
    {
        return [
            '1' => '',
            '2' => '',
            '3' => '',
            '4' => '',
            '5' => '',
            '6' => '',
            '7' => '',
            '8' => '',
            '9' => '',
            '10' => '',
        ];
    }
}
