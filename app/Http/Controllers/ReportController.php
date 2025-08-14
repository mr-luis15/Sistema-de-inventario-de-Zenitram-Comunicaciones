<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Generar PDF de ventas con filtros específicos
     */
    public function generateSalesPDF(Request $request)
    {
        // Validar datos
        $request->validate([
            'search' => 'nullable|string|max:255',
            'client' => 'nullable|exists:users,id',
            'status' => 'nullable|string|in:pagada,pendiente,cancelada',
            'year' => 'nullable|integer|min:2020|max:' . (date('Y') + 1),
            'month' => 'nullable|integer|min:1|max:12',
            'format' => 'nullable|in:download,view'
        ]);

        $format = $request->format ?? 'download';

        // Construir query con los mismos filtros de la vista
        $query = Sale::with(['client', 'details.product']);

        // Aplicar filtros
        if ($request->filled('search')) {
            $query->where('sale_number', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('client')) {
            $query->where('client_id', $request->client);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('year')) {
            $query->whereYear('created_at', $request->year);
        }

        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('created_at', $request->month);
        }

        // Ordenar por fecha descendente
        $sales = $query->orderBy('created_at', 'desc')->get();

        // Calcular estadísticas
        $totalSales = $sales->sum('total');
        $salesCount = $sales->count();
        $averageTicket = $salesCount > 0 ? $totalSales / $salesCount : 0;

        // Obtener nombre del cliente para el reporte (si se filtró por uno específico)
        $clientName = null;
        if ($request->filled('client')) {
            $client = User::find($request->client);
            $clientName = $client ? $client->name : null;
        }

        // Preparar datos para la vista
        $data = [
            'sales' => $sales,
            'totalSales' => $totalSales,
            'salesCount' => $salesCount,
            'averageTicket' => $averageTicket,
            'filters' => [
                'search' => $request->search,
                'client' => $clientName,
                'status' => $request->status,
                'year' => $request->year,
                'month' => $request->month ? $this->getMonthName($request->month) : null,
                'period' => $this->getPeriodText($request->year, $request->month)
            ]
        ];

        // Generar PDF
        $pdf = PDF::loadView('modules.inventory.reports.report-pdf-sales', $data);

        // Configurar para impresión
        $pdf->setPaper('A4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => true,
                'defaultFont' => 'Arial',
                'margin_top' => 10,
                'margin_right' => 10,
                'margin_bottom' => 10,
                'margin_left' => 10,
            ]);

        // Generar nombre del archivo
        $filename = $this->generateSalesFilename($request);

        // Retornar según formato
        if ($format === 'view') {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Generar nombre del archivo basado en filtros
     */
    private function generateSalesFilename($request)
    {
        $filename = 'reporte_ventas';

        if ($request->filled('client')) {
            $client = User::find($request->client);
            if ($client) {
                $filename .= '_' . str_replace(' ', '_', strtolower($client->name));
            }
        }

        if ($request->filled('year')) {
            $filename .= '_' . $request->year;

            if ($request->filled('month')) {
                $filename .= '_' . str_pad($request->month, 2, '0', STR_PAD_LEFT);
            }
        }

        if ($request->filled('status')) {
            $filename .= '_' . $request->status;
        }

        $filename .= '_' . now()->format('Y-m-d_H-i-s') . '.pdf';

        return $filename;
    }

    /**
     * Obtener nombre del mes
     */
    private function getMonthName($monthNumber)
    {
        $months = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre'
        ];

        return $months[$monthNumber] ?? null;
    }

    /**
     * Generar texto del período
     */
    private function getPeriodText($year, $month)
    {
        if ($year && $month) {
            return $this->getMonthName($month) . ' ' . $year;
        } elseif ($year) {
            return 'Año ' . $year;
        }

        return 'Todos los períodos';
    }
}
