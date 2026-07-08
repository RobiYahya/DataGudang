<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    /** Max rows returned per report to prevent memory exhaustion. */
    private const REPORT_MAX_ROWS = 10000;
    /**
     * AJAX preview: return JSON data for table preview in modal.
     */
    public function preview(Request $request)
    {
        $listTypes = ['list_barang', 'list_supplier'];
        $type      = $request->input('report_type');
        $rules     = ['report_type' => 'required|in:barang_masuk,barang_keluar,data_edit,data_delete,list_barang,list_supplier'];
        if (!in_array($type, $listTypes)) {
            $rules['start_date'] = 'required|date';
            $rules['end_date']   = 'required|date|after_or_equal:start_date';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $data = $this->getReportData($type, $request->start_date, $request->end_date);

        $rows = $data->map(function ($item) use ($type) {
            if (in_array($type, ['barang_masuk', 'barang_keluar'])) {
                return [
                    'transaction_id' => $item->formatted_id,
                    'item_id'        => $item->barang->formatted_id ?? '-',
                    'item_name'      => $item->barang->nama_barang ?? '-',
                    'quantity'       => $item->jumlah,
                    'date'           => $item->tanggal ? Carbon::parse($item->tanggal)->format('d/m/Y') : '-',
                    'description'    => $item->deskripsi ?? '-',
                    'user'           => $item->user?->nama ?? '-',
                ];
            } elseif ($type === 'list_barang') {
                return [
                    'item_id'   => $item->formatted_id ?? '-',
                    'item_name' => $item->nama_barang ?? '-',
                    'category'  => $item->kategori?->nama_kategori ?? '-',
                    'supplier'  => $item->supplier?->nama_supplier ?? '-',
                    'stock'     => (string) ($item->stok ?? 0),
                    'min_stock' => (string) ($item->min_stok ?? 0),
                    'price'     => 'Rp ' . number_format($item->harga ?? 0, 0, ',', '.'),
                ];
            } elseif ($type === 'list_supplier') {
                return [
                    'supplier_name' => $item->nama_supplier ?? '-',
                    'division'      => $item->divisi ?? '-',
                    'contact'       => $item->kontak ?? '-',
                    'email'         => $item->email ?? '-',
                    'phone'         => $item->no_telp ?? '-',
                    'address'       => $item->alamat ?? '-',
                ];
            } else {
                $aksi       = $this->translateAksi($item->aksi);
                $kategoriId = $item->kategori ? $item->kategori->formatted_id : ($item->id_kategori ?? '-');
                return [
                    'date'        => $item->tanggal ? Carbon::parse($item->tanggal)->format('d/m/Y H:i') : '-',
                    'user'        => $item->user?->nama ?? 'Unknown',
                    'action'      => $aksi,
                    'item_name'   => $item->resolved_item_name ?? '-',
                    'category_id' => $item->kategori?->nama_kategori ?? '-',
                    'description' => $item->deskripsi ?? '-',
                ];
            }
        });

        return response()->json([
            'rows'      => $rows->values(),
            'truncated' => $data->count() >= self::REPORT_MAX_ROWS,
            'max_rows'  => self::REPORT_MAX_ROWS,
        ]);
    }

    /**
     * Download report based on date range and type.
     */
    public function download(Request $request)
    {
        $listTypes = ['list_barang', 'list_supplier'];
        $type      = $request->input('report_type');
        $rules     = [
            'report_type' => 'required|in:barang_masuk,barang_keluar,data_edit,data_delete,list_barang,list_supplier',
            'format'      => 'required|in:pdf,excel',
        ];
        if (!in_array($type, $listTypes)) {
            $rules['start_date'] = 'required|date';
            $rules['end_date']   = 'required|date|after_or_equal:start_date';
        }
        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $startDate  = $request->input('start_date');
        $endDate    = $request->input('end_date');
        $reportType = $request->input('report_type');
        $format     = $request->input('format');

        $data = $this->getReportData($reportType, $startDate, $endDate);

        if ($data->isEmpty()) {
            return redirect()->route('dashboard')
                ->with('error', 'No data found for the selected date range.');
        }

        $isListType = in_array($reportType, ['list_barang', 'list_supplier']);
        $filename   = $isListType
            ? 'report_' . $reportType . '_' . date('d-m-Y')
            : 'report_' . $reportType . '_' . $startDate . '_' . $endDate;

        if ($format === 'pdf') {
            return $this->generatePDF($data, $reportType, $filename);
        } else {
            return $this->generateExcel($data, $reportType, $filename);
        }
    }

    /**
     * Get report data based on type.
     *
     * barang_masuk / barang_keluar → dari tabel transaksi langsung.
     * data_edit / data_delete      → dari ActivityLog (tidak berubah).
     */
    private function getReportData($reportType, $startDate, $endDate)
    {
        $limit = self::REPORT_MAX_ROWS;
        switch ($reportType) {
            case 'barang_masuk':
                return BarangMasuk::with(['barang', 'user'])
                    ->whereBetween('tanggal', [$startDate, $endDate])
                    ->orderBy('tanggal', 'desc')->limit($limit)->get();

            case 'barang_keluar':
                return BarangKeluar::with(['barang', 'user'])
                    ->whereBetween('tanggal', [$startDate, $endDate])
                    ->orderBy('tanggal', 'desc')->limit($limit)->get();

            case 'data_edit':
                $logs = ActivityLog::where('aksi', 'update')
                    ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->with(['user', 'kategori'])->orderBy('tanggal', 'desc')->limit($limit)->get();
                return $this->attachItemNames($logs);

            case 'data_delete':
                $logs = ActivityLog::where('aksi', 'delete')
                    ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                    ->with(['user', 'kategori'])->orderBy('tanggal', 'desc')->limit($limit)->get();
                return $this->attachItemNames($logs);

            case 'list_barang':
                return Barang::with(['kategori', 'supplier'])->orderBy('nama_barang')->limit($limit)->get();

            case 'list_supplier':
                return Supplier::orderBy('nama_supplier')->limit($limit)->get();

            default:
                return collect();
        }
    }

    /**
     * Translate raw action string to human-readable label.
     */
    private function translateAksi(string $aksi): string
    {
        return match ($aksi) {
            'create'        => 'Add',
            'update'        => 'Edit',
            'delete'        => 'Delete',
            'barang_masuk'  => 'Incoming',
            'barang_keluar' => 'Outgoing',
            default         => ucfirst($aksi),
        };
    }

    /**
     * Batch-resolve "itm{id}" item_ids to actual item names.
     * Attaches resolved_item_name to each ActivityLog model.
     */
    private function attachItemNames($logs)
    {
        $numericIds = $logs
            ->filter(fn($log) => !empty($log->item_id) && preg_match('/^itm(\d+)$/i', $log->item_id))
            ->map(function ($log) {
                preg_match('/^itm(\d+)$/i', $log->item_id, $m);
                return (int) $m[1];
            })->filter()->unique()->values();

        $barangMap = $numericIds->isNotEmpty()
            ? Barang::withTrashed()->whereIn('id_barang', $numericIds)->pluck('nama_barang', 'id_barang')
            : collect();

        return $logs->each(function ($log) use ($barangMap) {
            if (!empty($log->item_id) && preg_match('/^itm(\d+)$/i', $log->item_id, $m)) {
                $log->resolved_item_name = $barangMap[(int) $m[1]] ?? $log->item_id;
            } else {
                $log->resolved_item_name = '-';
            }
        });
    }

    /**
     * Generate PDF report.
     */
    private function generatePDF($data, $reportType, $filename)
    {
        $html = $this->generateHTMLReport($data, $reportType);

        $pdf = Pdf::loadHTML($html);
        $filename .= '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Generate Excel (CSV) report.
     * BUG-016 Fix: Stream directly to browser — no disk write, no orphan files.
     */
    private function generateExcel($data, $reportType, $filename)
    {
        $csv      = $this->generateCSVReport($data, $reportType);
        $filename .= '.csv';

        return response($csv, 200, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ]);
    }

    /**
     * Generate HTML report.
     * BUG-002 Fix: All user-controlled data escaped with htmlspecialchars().
     */
    private function generateHTMLReport($data, $reportType)
    {
        $title = $this->getReportTitle($reportType);

        $html = '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #6b21a8; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #6b21a8; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>' . htmlspecialchars($title, ENT_QUOTES, 'UTF-8') . '</h1>
    <p>Generated on: ' . date('d/m/Y H:i:s') . '</p>
    <table>';

        $html .= $this->getTableHeaders($reportType);

        foreach ($data as $item) {
            $html .= $this->getTableRow($item, $reportType);
        }

        $html .= '</table>
</body>
</html>';

        return $html;
    }

    /**
     * Generate CSV report.
     */
    private function generateCSVReport($data, $reportType)
    {
        // Bug 6: UTF-8 BOM for Excel compatibility
        $bom = "\xEF\xBB\xBF";
        $title = $this->getReportTitle($reportType);
        $csv  = $bom . '"' . str_replace('"', '""', $title) . '"' . "\n";
        $csv .= '"Generated on: ' . date('d/m/Y H:i:s') . '"' . "\n";
        $csv .= "\n";

        $headers = $this->getCSVHeaders($reportType);
        $escapedHeaders = array_map(function ($header) {
            return '"' . str_replace('"', '""', $header) . '"';
        }, $headers);
        $csv .= implode(',', $escapedHeaders) . "\n";

        foreach ($data as $item) {
            $row = $this->getCSVRow($item, $reportType);
            $escapedRow = array_map(function ($cell) {
                // Bug 6: CSV injection sanitization
                $cell = (string) ($cell ?? '');
                if ($cell !== '' && in_array($cell[0], ['=', '+', '-', '@', "\t", "\r"])) {
                    $cell = "'" . $cell;
                }
                return '"' . str_replace('"', '""', $cell) . '"';
            }, $row);
            $csv .= implode(',', $escapedRow) . "\n";
        }

        return $csv;
    }

    /**
     * Get report title.
     */
    private function getReportTitle($reportType)
    {
        $titles = [
            'barang_masuk'  => 'Incoming Items Report',
            'barang_keluar' => 'Outgoing Items Report',
            'data_edit'     => 'Data Edit History Report',
            'data_delete'   => 'Data Delete History Report',
            'list_barang'   => 'Item List Report',
            'list_supplier' => 'Supplier List Report',
        ];

        return $titles[$reportType] ?? 'Report';
    }

    /**
     * Get table headers HTML.
     */
    private function getTableHeaders($reportType)
    {
        $headers = [
            'barang_masuk'  => '<tr><th>Transaction ID</th><th>Item ID</th><th>Item Name</th><th>Quantity</th><th>Date</th><th>Description</th><th>User</th></tr>',
            'barang_keluar' => '<tr><th>Transaction ID</th><th>Item ID</th><th>Item Name</th><th>Quantity</th><th>Date</th><th>Description</th><th>User</th></tr>',
            'data_edit'     => '<tr><th>Date</th><th>User</th><th>Action</th><th>Item Name</th><th>Category</th><th>Description</th></tr>',
            'data_delete'   => '<tr><th>Date</th><th>User</th><th>Action</th><th>Item Name</th><th>Category</th><th>Description</th></tr>',
            'list_barang'   => '<tr><th>Item ID</th><th>Item Name</th><th>Category</th><th>Supplier</th><th>Stock</th><th>Min Stock</th><th>Price</th></tr>',
            'list_supplier' => '<tr><th>Supplier Name</th><th>Division</th><th>Contact</th><th>Email</th><th>Phone</th><th>Address</th></tr>',
        ];

        return $headers[$reportType] ?? '';
    }

    /**
     * Get table row HTML.
     * BUG-002 Fix: All dynamic values escaped to prevent XSS in PDF/HTML output.
     */
    private function getTableRow($item, $reportType)
    {
        // Helper closure: escape for HTML output
        $h = fn($s) => htmlspecialchars((string) ($s ?? '-'), ENT_QUOTES, 'UTF-8');

        switch ($reportType) {
            case 'barang_masuk':
            case 'barang_keluar':
                $formattedDate = $item->tanggal
                    ? Carbon::parse($item->tanggal)->format('d/m/Y')
                    : '-';

                return '<tr>
                    <td>' . $h($item->formatted_id) . '</td>
                    <td>' . $h($item->barang->formatted_id ?? '-') . '</td>
                    <td>' . $h($item->barang->nama_barang ?? '-') . '</td>
                    <td>' . $h($item->jumlah) . '</td>
                    <td>' . $h($formattedDate) . '</td>
                    <td>' . $h($item->deskripsi ?? '-') . '</td>
                    <td>' . $h($item->user?->nama ?? '-') . '</td>
                </tr>';

            case 'data_edit':
            case 'data_delete':
                $formattedDate = $item->tanggal
                    ? Carbon::parse($item->tanggal)->format('d/m/Y H:i')
                    : '-';

                $aksi = $this->translateAksi($item->aksi);

                $kategoriId = $item->kategori
                    ? $item->kategori->formatted_id
                    : ($item->id_kategori ?? '-');

                return '<tr>
                    <td>' . $h($formattedDate) . '</td>
                    <td>' . $h($item->user?->nama ?? 'Unknown') . '</td>
                    <td>' . $h($aksi) . '</td>
                    <td>' . $h($item->resolved_item_name ?? '-') . '</td>
                    <td>' . $h($item->kategori?->nama_kategori ?? '-') . '</td>
                    <td>' . $h($item->deskripsi ?? '-') . '</td>
                </tr>';

            case 'list_barang':
                return '<tr>
                    <td>' . $h($item->formatted_id ?? '-') . '</td>
                    <td>' . $h($item->nama_barang ?? '-') . '</td>
                    <td>' . $h($item->kategori?->nama_kategori ?? '-') . '</td>
                    <td>' . $h($item->supplier?->nama_supplier ?? '-') . '</td>
                    <td>' . $h($item->stok ?? 0) . '</td>
                    <td>' . $h($item->min_stok ?? 0) . '</td>
                    <td>Rp ' . $h(number_format($item->harga ?? 0, 0, ',', '.')) . '</td>
                </tr>';

            case 'list_supplier':
                return '<tr>
                    <td>' . $h($item->nama_supplier ?? '-') . '</td>
                    <td>' . $h($item->divisi ?? '-') . '</td>
                    <td>' . $h($item->kontak ?? '-') . '</td>
                    <td>' . $h($item->email ?? '-') . '</td>
                    <td>' . $h($item->no_telp ?? '-') . '</td>
                    <td>' . $h($item->alamat ?? '-') . '</td>
                </tr>';

            default:
                return '';
        }
    }

    /**
     * Get CSV headers array.
     */
    private function getCSVHeaders($reportType)
    {
        $headers = [
            'barang_masuk'  => ['Transaction ID', 'Item ID', 'Item Name', 'Quantity', 'Date', 'Description', 'User'],
            'barang_keluar' => ['Transaction ID', 'Item ID', 'Item Name', 'Quantity', 'Date', 'Description', 'User'],
            'data_edit'     => ['Date', 'User', 'Action', 'Item Name', 'Category', 'Description'],
            'data_delete'   => ['Date', 'User', 'Action', 'Item Name', 'Category', 'Description'],
            'list_barang'   => ['Item ID', 'Item Name', 'Category', 'Supplier', 'Stock', 'Min Stock', 'Price'],
            'list_supplier' => ['Supplier Name', 'Division', 'Contact', 'Email', 'Phone', 'Address'],
        ];

        return $headers[$reportType] ?? [];
    }

    /**
     * Get CSV row array.
     */
    private function getCSVRow($item, $reportType)
    {
        switch ($reportType) {
            case 'barang_masuk':
            case 'barang_keluar':
                $formattedDate = $item->tanggal
                    ? Carbon::parse($item->tanggal)->format('d/m/Y')
                    : '-';

                return [
                    $item->formatted_id,
                    $item->barang->formatted_id ?? '-',
                    $item->barang->nama_barang ?? '-',
                    (string) $item->jumlah,
                    $formattedDate,
                    $item->deskripsi ?? '-',
                    $item->user?->nama ?? '-',
                ];

            case 'data_edit':
            case 'data_delete':
                $formattedDate = $item->tanggal
                    ? Carbon::parse($item->tanggal)->format('d/m/Y H:i')
                    : '-';

                $aksi = $this->translateAksi($item->aksi);

                $kategoriId = $item->kategori
                    ? $item->kategori->formatted_id
                    : ($item->id_kategori ?? '-');

                return [
                    $formattedDate,
                    $item->user?->nama ?? 'Unknown',
                    $aksi,
                    $item->resolved_item_name ?? '-',
                    $item->kategori?->nama_kategori ?? '-',
                    $item->deskripsi ?? '-',
                ];

            case 'list_barang':
                return [
                    $item->formatted_id ?? '-',
                    $item->nama_barang ?? '-',
                    $item->kategori?->nama_kategori ?? '-',
                    $item->supplier?->nama_supplier ?? '-',
                    (string) ($item->stok ?? 0),
                    (string) ($item->min_stok ?? 0),
                    'Rp ' . number_format($item->harga ?? 0, 0, ',', '.'),
                ];

            case 'list_supplier':
                return [
                    $item->nama_supplier ?? '-',
                    $item->divisi ?? '-',
                    $item->kontak ?? '-',
                    $item->email ?? '-',
                    $item->no_telp ?? '-',
                    $item->alamat ?? '-',
                ];

            default:
                return [];
        }
    }
}
