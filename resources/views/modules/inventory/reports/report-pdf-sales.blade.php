<!-- resources/views/reports/pdf/sales-filtered.blade.php -->

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reporte de Ventas</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #000;
            padding: 50px;
        }
        
        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .header h2 {
            font-size: 14px;
            margin-bottom: 5px;
        }
        
        .filters-info {
            border: 1px solid #000;
            padding: 10px;
            margin-bottom: 20px;
        }
        
        .filters-info h3 {
            font-size: 12px;
            margin-bottom: 8px;
            font-weight: bold;
        }
        
        .filter-item {
            display: inline-block;
            margin-right: 15px;
            margin-bottom: 3px;
            font-size: 10px;
        }
        
        .filter-label {
            font-weight: bold;
        }
        
        .summary-info {
            margin-bottom: 20px;
            font-size: 10px;
        }
        
        .summary-line {
            margin-bottom: 3px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 9px;
        }
        
        table th {
            border: 1px solid #000;
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
            background-color: #f0f0f0;
        }
        
        table td {
            border: 1px solid #000;
            padding: 6px 4px;
            vertical-align: top;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .products-list {
            font-size: 8px;
            line-height: 1.2;
        }
        
        .product-item {
            margin-bottom: 1px;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 8px;
            border-top: 1px solid #000;
            padding-top: 5px;
            background-color: white;
        }
        
        .no-data {
            text-align: center;
            padding: 30px;
            font-style: italic;
        }
        
        @media print {
            .no-print {
                display: none;
            }
        }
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
        
        @if($filters['client'])
            <div class="filter-item">
                <span class="filter-label">Cliente:</span> {{ $filters['client'] }}
            </div>
        @endif
        
        @if($filters['status'])
            <div class="filter-item">
                <span class="filter-label">Estatus:</span> {{ ucfirst($filters['status']) }}
            </div>
        @endif
        
        @if($filters['search'])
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
    @if($sales->count() > 0)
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
                @foreach($sales as $sale)
                    <tr>
                        <td><strong>{{ $sale->sale_number }}</strong></td>
                        <td>{{ $sale->client->name }}</td>
                        <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="products-list">
                                @foreach($sale->details as $detail)
                                    <div class="product-item">
                                        • {{ $detail->product->name ?? 'Producto eliminado' }} 
                                        <strong>({{ $detail->quantity }})</strong>
                                        - ${{ number_format($detail->price, 2) }}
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
        
        {{-- Resumen final --}}
        <div style="margin-top: 20px; padding: 10px; border: 1px solid #000;">
            <h3 style="margin-bottom: 10px; font-size: 12px;">Resumen del Reporte</h3>
            <div style="font-size: 10px;">
                <div style="margin-bottom: 5px;">
                    <strong>Cantidad total de ventas:</strong> {{ $salesCount }} ventas
                </div>
                <div style="margin-bottom: 5px;">
                    <strong>Monto total vendido:</strong> ${{ number_format($totalSales, 2) }}
                </div>
                <div style="margin-bottom: 5px;">
                    <strong>Ticket promedio:</strong> ${{ number_format($averageTicket, 2) }}
                </div>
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
        <p>{{ config('app.name', 'Mi Empresa') }} - Reporte generado el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>
</html>