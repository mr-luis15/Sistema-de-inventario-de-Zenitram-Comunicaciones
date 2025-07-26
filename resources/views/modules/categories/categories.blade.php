@extends('layouts.main')


@section('css')
    @vite(['resources/css/custom/app.css', 'resources/js/style/app.js'])
@endsection


@section('title', 'Panel de Categorias')


@section('content')


@include('layouts.menu')


@include('layouts.topbar')

    <div id="main-content">
        <div class="page-title">
            <h1>Panel de Categorias</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus categorias</p>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="data-table">
                    <div class="data-table-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Categorias registradas</h3>
                        <div>

                            <button type="button" class="btn btn-sm btn-primary" onclick="showCreateCategoryModal()">
                                <i class="fas fa-user-plus"></i> Agregar nueva categoria
                            </button>

                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-hover" id="categoryTable">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>Descripcion</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse ($categories as $category)

                                    <tr id="row-categoryTable-{{ $category->id }}">

                                        <td>{{ $category->name }}</td>
                                        <td>{{ $category->description }}</td>

                                        <td>
                                            
                                            <div class="button-group">
                                                {{-- <button class="action-btn btn btn-sm btn-outline-primary view-button"
                                                    data-id="{{ $category->id }}">
                                                    <i class="fas fa-eye"></i>
                                                </button> --}}

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button"
                                                    data-id="{{ $category->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button"
                                                    data-id="{{ $category->id }}">
                                                    <i class="fas fa-trash"></i>
                                                </button>

                                            </div>
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center text-muted fst-italic">
                                            <i class="fas fa-info-circle me-2"></i> No hay categorías registradas aún.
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


    @include('layouts.modals.form-category-modal')


    @section('script')
        @vite('resources/js/modules/categories.js')
    @endsection


@endsection
