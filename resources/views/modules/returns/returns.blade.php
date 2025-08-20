@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Devoluciones')


@section('content')

    @include('layouts.menu')

    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Devoluciones</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus devoluciones</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                {{-- Formulario para filtrar tados --}}

                <form method="GET" action="{{ route('returns') }}" class="mb-3">
                    <div class="row g-2 align-items-center">

                        <div class="col-auto">
                            <input style="width: 300px" type="text" name="search" class="form-control"
                                placeholder="Buscar por número de devolución" value="{{ request('search') }}">
                        </div>


                        <div class="col-auto">
                            <select name="client" class="form-select">
                                <option value="">Todos los clientes</option>

                                @foreach ($clients as $client)

                                    <option value="{{ $client->id }}"
                                        {{ request('client') == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="status" class="form-select">
                                <option value="">Todos los estatus</option>

                                <option value="aprobado" {{ request('status') == 'aprobado' ? 'selected' : '' }}>
                                    aprobado
                                </option>

                                <option value="pendiente" {{ request('status') == 'pendiente' ? 'selected' : '' }}>
                                    pendiente
                                </option>

                                <option value="rechazado" {{ request('status') == 'rechazado' ? 'selected' : '' }}>
                                    rechazado
                                </option>

                            </select>
                        </div>

                        <div class="col-auto">
                            <button type="submit" class="update-btn">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                            <button type="button" id="clear-search" class="update-btn-gray">
                                <i class="fas fa-undo"></i> Limpiar
                            </button>
                        </div>

                    </div>
                </form>

                

                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Devoluciones registradas</h3>
                        <div>

                            <a type="button" class="update-btn" href="{{ route('create.return') }}">
                                Registrar nueva devolución
                            </a>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="returnsTable">
                            <thead>
                                <tr>
                                    <th>Número de retorno</th>
                                    <th>Cliente</th>
                                    <th>Fecha y hora de creación</th>
                                    <th>Fecha y hora de aprobación</th>
                                    <th>Total</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                
                                @forelse ($returns as $return)
                                    
                                    <tr>
                                        <td>{{ $return->return_number }}</td>
                                        <td>{{ $return->sale->client->name }}</td>
                                        <td>{{ $return->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ optional($return->approved_at)->format('d/m/Y H:i') ?? 'No aprobado aún' }}</td>
                                        <td>${{ $return->total }}</td>
                                        <x-status>{{ $return->status }}</x-status>
                                        <td>
                                            <div class="button-group">

                                                <a class="update-btn"
                                                    href="{{ route('return.info', ['return' => $return->id]) }}">
                                                    Ver registro
                                                </a>

                                                {{--
                                                <button class="action-btn btn btn-sm btn-outline-success edit-button"
                                                    data-status="{{ $return->status }}" data-id="{{ $return->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                --}}

                                                {{--
                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button"
                                                    data-status="{{ $order->status }}" data-id="{{ $order->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                                --}}

                                            </div>
                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic" colspan="7">
                                            <i class="fas fa-info-circle me-2"></i> No se han encontrado devoluciones.
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>
                        </table>

                        {{ $returns->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>


    @section('script')
        @vite('resources/js/modules/returns/returns.js')
    @endsection


@endsection
