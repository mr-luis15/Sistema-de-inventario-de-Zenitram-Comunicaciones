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
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Productos registrados</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateProductModal()">
                                <i class="fas fa-user-plus"></i> Agregar nuevo producto
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="productTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Descripcion</th>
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
                                        <td>{{ $product->description }}</td>
                                        <td>${{ $product->price }}</td>
                                        <td>{{ $product->stock }}</td>

                                        @php
                                            $categoria = $product->category?->name ?? '<span class="status-badge">Sin categoría</span>';
                                            $proveedor = $product->supplier?->name ?? '<span class="status-badge">Sin proveedor</span>';
                                        @endphp


                                        <td>{!! $categoria !!}</td>
                                        <td>{!! $proveedor !!}</td>


                                        <td>

                                            <div class="button-group">

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button"
                                                    data-id="{{ $product->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button"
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
                    </div>
                </div>
            </div>
        </div>
    </div>


    @include('layouts._partials.error-div')


    @include('layouts.modals.show-user-modal')


    @include('layouts.modals.form-product-modal')


    @section('script')
        @vite('resources/js/modules/products.js')
    @endsection


@endsection
