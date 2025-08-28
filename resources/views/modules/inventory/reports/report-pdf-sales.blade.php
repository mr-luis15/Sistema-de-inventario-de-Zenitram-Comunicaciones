<!-- resources/views/reports/pdf/sales-filtered.blade.php -->
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas</title>
    <style>
        {!! file_get_contents(public_path('css/pdf.css')) !!}
    </style>
</head>

<body>
    <div class="header">
        <h1>ZenitraM Comunicaciones</h1>
        <h2>Reporte de Ventas</h2>
        <p>Generado el {{ now()->format('d/m/Y \a \l\a\s H:i') }}</p>
    </div>

    {{-- Información de filtros aplicados --}}
    <div class="filters-info">
        <h3>Filtros Aplicados:</h3>
        <div class="filter-item">
            <span class="filter-label">Período:</span> {{ $filters['period'] }}
        </div>

        @if ($filters['client'])

            <div class="filter-item">
                <span class="filter-label">Cliente:</span> {{ $filters['client'] }}
            </div>
    
        @endif

        @if ($filters['status'])
        
            <div class="filter-item">
                <span class="filter-label">Estatus:</span> {{ ucfirst($filters['status']) }}
            </div>
        
        @endif

        @if ($filters['search'])
            
        <div class="filter-item">
                <span class="filter-label">Búsqueda:</span> {{ $filters['search'] }}
            </div>

        @endif

    </div>

    {{-- Resumen simple --}}
    <div class="summary-info">
        <div class="summary-line"><strong>Total de Ventas:</strong> {{ $salesCount }}</div>
        <div class="summary-line"><strong>Monto Total:</strong> ${{ number_format($totalSales, 2) }}</div>
        <div class="summary-line"><strong>Ticket Promedio:</strong> ${{ number_format($averageTicket, 2) }}</div>
    </div>

    {{-- Tabla de ventas --}}
    @if ($sales->count() > 0)

        <table>
            <thead>
                <tr>
                    <th style="width: 12%">Número</th>
                    <th style="width: 18%">Cliente</th>
                    <th style="width: 15%">Fecha</th>
                    <th style="width: 25%">Productos</th>
                    <th style="width: 12%">Método Pago</th>
                    <th style="width: 8%">Estatus</th>
                    <th style="width: 10%">Total</th>
                </tr>
            </thead>
            <tbody>

                @foreach ($sales as $sale)

                    <tr>
                        <td><strong>{{ $sale->sale_number }}</strong></td>
                        <td>{{ $sale->client->name }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="products-list">

                                @foreach ($sale->details as $detail)

                                    <div class="product-item">
                                        • {{ $detail->product->name ?? 'Producto eliminado' }}
                                        <strong>({{ $detail->quantity }})</strong>
                                        - ${{ number_format($detail->unit_price, 2) }}
                                    </div>

                                @endforeach

                            </div>
                        </td>
                        <td>{{ $sale->payment_method ?? 'Efectivo' }}</td>
                        <td>{{ ucfirst($sale->status) }}</td>
                        <td class="text-right">
                            <strong>${{ number_format($sale->total, 2) }}</strong>
                        </td>
                    </tr>

                @endforeach

            </tbody>
        </table>


        @if ($returns->count() > 0)

            {{-- Resumen simple --}}
            <div class="summary-info">
                <div class="summary-line"><strong>Total de Devoluciones:</strong> {{ $returnsCount }}</div>
                <div class="summary-line"><strong>Monto Total:</strong> ${{ number_format($totalReturns, 2) }}</div>
                <div class="summary-line"><strong>Ticket Promedio:</strong> ${{ number_format($averageReturn, 2) }}
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width: 12%">Número</th>
                        <th style="width: 18%">Venta relacionada</th>
                        <th style="width: 15%">Fecha</th>
                        <th style="width: 25%">Productos</th>
                        <th style="width: 8%">Estatus</th>
                        <th style="width: 10%">Total</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($returns as $return)
                        <tr>
                            <td><strong>{{ $return->return_number }}</strong></td>
                            <td>{{ $return->sale->sale_number }}</td>
                            <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="products-list">

                                    @foreach ($return->details as $detail)
                                        <div class="product-item">
                                            • {{ $detail->saleDetail->product->name ?? 'Producto eliminado' }}
                                            <strong>({{ $detail->saleDetail->quantity }})</strong>
                                            - ${{ number_format($detail->saleDetail->unit_price, 2) }}
                                        </div>
                                    @endforeach

                                </div>
                            </td>
                            <td>{{ ucfirst($return->status) }}</td>
                            <td class="text-right">
                                <strong>${{ number_format($return->total, 2) }}</strong>
                            </td>
                        </tr>
                    @endforeach

                </tbody>
            </table>
        @else
            <div class="no-data">
                <h3>No se encontraron devoluciones</h3>
                <p>No hay devoluciones que coincidan con los filtros aplicados.</p>
            </div>

        @endif

        {{-- Resumen final --}}
        <div style="margin-top: 20px; padding: 10px; border: 1px solid #000;">
            <h3 style="margin-bottom: 10px; font-size: 12px;">Resumen del Reporte</h3>
            <div style="font-size: 10px;">
                <div style="margin-bottom: 5px;">
                    <strong>Cantidad total de ventas:</strong> {{ $salesCount }} ventas
                </div>
                <div style="margin-bottom: 5px;">
                    <strong>Cantidad total de devoluciones:</strong> {{ $returnsCount }} devoluciones
                </div>

                <hr>

                <div style="margin-bottom: 5px;">
                    <strong>Monto total vendido:</strong> ${{ number_format($totalSales, 2) }}
                </div>
                <div style="margin-bottom: 5px;">
                    <strong>Monto total devuelto:</strong> ${{ number_format($totalReturns, 2) }}
                </div>
                <div style="margin-bottom: 5px;">
                    <strong>Total absoluto:</strong> ${{ number_format(($totalSales - $totalReturns), 2) }}
                </div>

                <hr>

                {{-- 
                <div style="margin-bottom: 5px;">
                    <strong>Ticket promedio:</strong> ${{ number_format($averageTicket, 2) }}
                </div>
                 --}}

                <div>
                    <strong>Período del reporte:</strong> {{ $filters['period'] }}
                </div>
            </div>
        </div>
    @else
        <div class="no-data">
            <h3>No se encontraron ventas</h3>
            <p>No hay ventas que coincidan con los filtros aplicados.</p>
        </div>

    @endif

    <div class="footer">
        <p>ZenitraM Comunicaciones - Reporte generado el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>

</body>

</html>
