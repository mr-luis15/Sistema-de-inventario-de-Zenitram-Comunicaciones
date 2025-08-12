@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Productos')


@section('content')


    @include('layouts.menu')


    @include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Productos</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus productos</p>
        </div>
        <div class="row">
            <div class="col-lg-12">



                <form method="GET" action="{{ route('products') }}" class="mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <input type="text" style="width: 300px" name="search" class="form-control"
                                   placeholder="Buscar por nombre o precio o stock"
                                   value="{{ request('search') }}">
                        </div>

                        <div class="col-auto">
                            <select name="category" class="form-select">
                                <option value="">Filtrar por categoria</option>

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>

                                @endforeach

                            </select>
                        </div>

                        <div class="col-auto">
                            <select name="supplier" class="form-select">
                                <option value="">Filtrar por proveedor</option>

                                @foreach($suppliers as $supplier)

                                    <option value="{{ $supplier->id }}" {{ request('supplier') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>

                                @endforeach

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
                        <h3 class="mb-0">Productos registrados</h3>
                        <div>

                            <button type="button" class="update-btn" onclick="showCreateProductModal()">
                                Agregar nuevo producto
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="productTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Precio unitario</th>
                                    <th>Stock</th>
                                    <th>Categoria</th>
                                    <th>Proveedor</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($products as $product)

                                    <tr id="row-productTable-{{ $product->id }}">
                                        <td>{{ $product->name }}</td>
                                        <td>${{ $product->price }}</td>
                                        <td>{{ $product->stock }}</td>
                                        <td>{{ $product->category->name ?? 'No Asignado' }}</td>
                                        <td>{{ $product->supplier->name ?? 'No Asignado' }}</td>
                                        <td>
                                            <div class="button-group">
                                                <button class="action-btn btn btn-sm btn-outline-success" data-action="edit"
                                                    data-id="{{ $product->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button class="action-btn btn btn-sm btn-outline-danger" data-action="delete"
                                                    data-id="{{ $product->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td id="tag-element-none" class="text-center text-muted fst-italic">
                                            <i class="fas fa-info-circle me-2"></i> No hay productos registrados aún.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                        {{ $products->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const clearSearchBtn = document.getElementById('clear-search');

        clearSearchBtn.addEventListener('click', function () {
            window.location.href = "{{ route('products') }}";
        });
    </script>


    @include('layouts._partials.error-div')


    @include('layouts.modals.form-product-modal')


    @section('script')
        @vite('resources/js/modules/products.js')
    @endsection


@endsection
