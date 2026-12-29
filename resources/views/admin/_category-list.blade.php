
@extends('layouts.admin')

@section('title', 'Categories')

{{-- Tabulator CSS --}}
@push('styles')

<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/tabulator-tables@6.7.1/dist/css/tabulator_bootstrap5.min.css"
>

@endpush


@section('content')

{{-- Page Header --}}
<div class="app-content-header">

    <div class="container-fluid">

        <div class="row">

            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Categories</h1>
            </div>

            <div class="col-sm-6">

                <ol class="breadcrumb float-sm-end">

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                    </li>

                    <li class="breadcrumb-item active">
                        Categories
                    </li>

                </ol>

            </div>

        </div>

    </div>

</div>


{{-- Main Content --}}
<div class="app-content">

    <div class="container-fluid">

        <div class="card">

            {{-- Card Header --}}
            <div class="card-header">

                <h3 class="card-title">Category List</h3>

                <div class="card-tools">

                    <div class="input-group input-group-sm"
                         style="width: 250px">

                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="search"
                            id="table-filter"
                            class="form-control"
                            placeholder="Search category..."
                        >

                    </div>

                </div>

            </div>


            {{-- Card Body --}}
            <div class="card-body">

                {{-- API Error --}}
                @if($error)

                    <div class="alert alert-danger">
                        {{ $error }}
                    </div>

                @endif


                {{-- Export Buttons --}}
                <div class="d-flex gap-2 mb-3 flex-wrap">

                    <button
                        type="button"
                        id="export-csv"
                        class="btn btn-sm btn-outline-secondary">

                        <i class="bi bi-filetype-csv me-1"></i>
                        Export CSV

                    </button>


                    <button
                        type="button"
                        id="export-json"
                        class="btn btn-sm btn-outline-secondary">

                        <i class="bi bi-filetype-json me-1"></i>
                        Export JSON

                    </button>


                    <button
                        type="button"
                        id="print-table"
                        class="btn btn-sm btn-outline-secondary">

                        <i class="bi bi-printer me-1"></i>
                        Print

                    </button>

                </div>


                {{-- DataTable --}}
                <div id="categories-table"></div>


                {{-- Pagination --}}
                <div
                    id="table-pagination"
                    class="d-flex flex-wrap gap-2 justify-content-end mt-3">
                </div>

            </div>


            {{-- Card Footer --}}
            <div class="card-footer text-body-secondary small">

                Total Categories: {{ count($categories) }}

                <span class="float-end">
                    Powered by Tabulator
                </span>

            </div>

        </div>

    </div>

</div>

@endsection


{{-- JavaScript --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.7.1/dist/js/tabulator.min.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

    // Laravel থেকে API Data গ্রহণ
    const categories = {{ Illuminate\Support\Js::from($categories) }};


    // Status Badge
    function statusBadge(cell) {

        const value = Number(cell.getValue());

        const badge = document.createElement('span');

        if (value === 1) {

            badge.className = 'badge text-bg-success';
            badge.textContent = 'Active';

        } else {

            badge.className = 'badge text-bg-danger';
            badge.textContent = 'Inactive';

        }

        return badge;
    }


    // Date Formatter
    function dateFormatter(cell) {

        const value = cell.getValue();

        if (!value) return '-';

        const date = new Date(value);

        if (isNaN(date.getTime())) return '-';

        return date.toLocaleDateString('en-GB', {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });

    }


    // Initialize DataTable
    const table = new Tabulator('#categories-table', {

        data: categories,

        layout: 'fitColumns',

        placeholder: 'No Categories Found',

        pagination: true,

        paginationMode: 'local',

        paginationElement: document.getElementById('table-pagination'),

        paginationSize: 10,

        paginationSizeSelector: [10, 25, 50, 100],

        movableColumns: true,

        responsiveLayout: 'hide',

        columns: [

            {
                title: '#',
                field: 'id',
                width: 70,
                sorter: 'number'
            },

            {
                title: 'Category Name',
                field: 'name',
                headerFilter: 'input'
            },

            {
                title: 'Slug',
                field: 'slug',
                headerFilter: 'input'
            },

            {
                title: 'Sort Order',
                field: 'sort_order',
                hozAlign: 'center',
                sorter: 'number',
                width: 120
            },

            {
                title: 'Status',
                field: 'is_active',
                formatter: statusBadge,
                hozAlign: 'center',
                width: 120
            },

            {
                title: 'Created At',
                field: 'created_at',
                formatter: dateFormatter,
                width: 140
            }

        ]

    });


    // Global Search
    document.getElementById('table-filter')
        .addEventListener('input', function (e) {

            const value = e.target.value.trim();

            if (value) {

                table.setFilter([

                    [

                        {
                            field: 'name',
                            type: 'like',
                            value: value
                        },

                        {
                            field: 'slug',
                            type: 'like',
                            value: value
                        }

                    ]

                ]);

            } else {

                table.clearFilter();

            }

        });


    // Export CSV
    document.getElementById('export-csv')
        .addEventListener('click', function () {

            table.download('csv', 'categories.csv');

        });


    // Export JSON
    document.getElementById('export-json')
        .addEventListener('click', function () {

            table.download('json', 'categories.json');

        });


    // Print
    document.getElementById('print-table')
        .addEventListener('click', function () {

            table.print(false, true);

        });


    // Pagination Button Design
    table.on('renderComplete', function () {

        document.querySelectorAll('#table-pagination button')
            .forEach(function (button) {

                button.classList.add(
                    'btn',
                    'btn-sm',
                    'btn-outline-secondary'
                );

            });

    });

});

</script>

@endpush
