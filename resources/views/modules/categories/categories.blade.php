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
            <h1>Panel de Categorías</h1>
            <p>Aquí puedes visualizar y manejar toda la información de tus categorías</p>
        </div>
        <div class="row">
            <div class="col-lg-12">

                <!-- Formulario de búsqueda y filtros -->
                <form method="GET" action="{{ route('categories') }}" class="mb-3">
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <input type="text" style="width: 300px" name="search" class="form-control"
                                   placeholder="Buscar por nombre o descripción"
                                   value="{{ request('search') }}">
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
                        <h3 class="mb-0">Categorías registradas</h3>
                        <div>

                            <button type="button" class="update-btn" onclick="showCreateCategoryModal()">
                                Agregar nueva categoría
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

                                                <button class="action-btn btn btn-sm btn-outline-success edit-button" data-action="edit"
                                                    data-id="{{ $category->id }}">
                                                    <i class="fas fa-edit"></i>
                                                </button>

                                                <button class="action-btn btn btn-sm btn-outline-danger delete-button" data-action="delete"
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

                        {{ $categories->links() }}

                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const clearSearchBtn = document.getElementById('clear-search');

        clearSearchBtn.addEventListener('click', function () {
            window.location.href = "{{ route('categories') }}";
        });
    </script>

    @include('layouts._partials.error-div')

    @include('layouts.modals.form-category-modal')


    @section('script')
        @vite('resources/js/modules/categories.js')
    @endsection


@endsection
