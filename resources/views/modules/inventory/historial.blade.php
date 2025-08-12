@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Historial de inventario')


@section('content')


    @include('layouts.menu')


    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Inventario</h1>
            <p>Aquí puedes visualizar y toda la información del inventario</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <div class="max-w-7xl mx-auto p-6">
                    <h1 class="text-2xl font-bold mb-4">Historial de Inventario</h1>



                    <!-- Filtro por fecha -->
                    <form method="GET" class="mb-4 flex gap-2">
                        <input type="date" name="start" value="{{ request('start') }}" class="border rounded p-2">
                        <input type="date" name="end" value="{{ request('end') }}" class="border rounded p-2">
                        <select name="type" class="border rounded p-2">
                            <option value="">Todos</option>
                            <option value="entrada" {{ request('type')=='entrada' ? 'selected' : '' }}>Entrada</option>
                            <option value="salida" {{ request('type')=='salida' ? 'selected' : '' }}>Salida</option>
                            <option value="devolucion" {{ request('type')=='devolucion' ? 'selected' : '' }}>Devolución</option>
                            <option value="ajuste" {{ request('type')=='ajuste' ? 'selected' : '' }}>Ajuste</option>
                        </select>
                        <button class="bg-blue-500 text-white px-4 py-2 rounded">Filtrar</button>
                    </form>

                    <table class="w-full border-collapse border border-gray-200">
                        <thead class="bg-gray-100">
                        <tr>
                            <th class="border p-2">Fecha</th>
                            <th class="border p-2">Producto</th>
                            <th class="border p-2">Tipo</th>
                            <th class="border p-2">Cantidad</th>
                            <th class="border p-2">Notas</th>
                            <th class="border p-2">Usuario</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($movements as $movement)
                            <tr>
                                <td class="border p-2">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                                <td class="border p-2">{{ $movement->product->name }}</td>
                                <td class="border p-2 capitalize {{ $movement->type == 'entrada' ? 'text-green-600' : 'text-red-600' }}">
                                    {{ $movement->type }}
                                </td>
                                <td class="border p-2">{{ $movement->quantity }}</td>
                                <td class="border p-2">{{ $movement->notes }}</td>
                                <td class="border p-2">{{ $movement->user->name ?? 'Sistema' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="border p-2 text-center text-gray-500">No hay movimientos registrados</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $movements->links() }}
                    </div>
                </div>





            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')


    @section('script')
        @vite('resources/js/modules/categories.js')
    @endsection


@endsection
