@extends('layouts.admin')

@section('title', 'Categories')

@section('content')

<!-- Page Header -->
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
                    <li class="breadcrumb-item active">Categories</li>
                </ol>
            </div>
        </div>
    </div>
</div>


<!-- Main Content -->
<div class="app-content">
    <div class="container-fluid">

        <!-- Message -->
        <div id="message"></div>

        <div class="card">

            <!-- Card Header -->
            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title">Category List</h3>

                <button class="btn btn-primary btn-sm"
                    onclick="addCategory()">

                    <i class="bi bi-plus-circle"></i>
                    Add Category

                </button>

            </div>


            <!-- Card Body -->
            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead>
                            <tr>
                                <th width="60">ID</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Sort Order</th>
                                <th>Status</th>
                                <th width="160">Action</th>
                            </tr>
                        </thead>

                        <tbody id="categoryTable">

                            @forelse($categories as $category)

                                <tr id="category-{{ $category['id'] }}">

                                    <td>{{ $category['id'] }}</td>

                                    <td class="category-name">
                                        {{ $category['name'] }}
                                    </td>

                                    <td class="category-slug">
                                        {{ $category['slug'] }}
                                    </td>

                                    <td class="category-order">
                                        {{ $category['sort_order'] ?? '-' }}
                                    </td>

                                    <td class="category-status">

                                        @if($category['is_active'])
                                            <span class="badge text-bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge text-bg-danger">
                                                Inactive
                                            </span>
                                        @endif

                                    </td>

                                    <td>

                                        <button
                                            class="btn btn-sm btn-primary"
                                            onclick="editCategory(
                                                {{ $category['id'] }},
                                                @js($category['name']),
                                                {{ $category['sort_order'] ?? 0 }},
                                                {{ $category['is_active'] }}
                                            )">

                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <button
                                            class="btn btn-sm btn-danger"
                                            onclick="deleteCategory({{ $category['id'] }})">

                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center">
                                        No categories found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

            <div class="card-footer text-body-secondary small">
                Total Categories: <span id="totalCategories">{{ count($categories) }}</span>
            </div>

        </div>

    </div>
</div>


<!-- ================================= -->
<!-- ADD CATEGORY MODAL -->
<!-- ================================= -->

<div class="modal fade" id="addModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Add Category</h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <form id="addForm">

                    <div class="mb-3">

                        <label class="form-label">Category Name</label>

                        <input type="text"
                            id="add_name"
                            class="form-control"
                            placeholder="Enter category name"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Sort Order</label>

                        <input type="number"
                            id="add_order"
                            class="form-control"
                            placeholder="Enter sort order">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Status</label>

                        <select id="add_status" class="form-select">

                            <option value="1">Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Close

                </button>

                <button type="button"
                    class="btn btn-primary"
                    id="saveCategoryBtn"
                    onclick="storeCategory()">

                    Save Category

                </button>

            </div>

        </div>

    </div>

</div>


<!-- ================================= -->
<!-- EDIT CATEGORY MODAL -->
<!-- ================================= -->

<div class="modal fade" id="editModal" tabindex="-1">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title">Edit Category</h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"></button>

            </div>

            <div class="modal-body">

                <form id="editForm">

                    <input type="hidden" id="edit_id">

                    <div class="mb-3">

                        <label class="form-label">Category Name</label>

                        <input type="text"
                            id="edit_name"
                            class="form-control"
                            required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Sort Order</label>

                        <input type="number"
                            id="edit_order"
                            class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Status</label>

                        <select id="edit_status" class="form-select">

                            <option value="1">Active</option>
                            <option value="0">Inactive</option>

                        </select>

                    </div>

                </form>

            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">

                    Close

                </button>

                <button type="button"
                    class="btn btn-primary"
                    id="updateCategoryBtn"
                    onclick="updateCategory()">

                    Update Category

                </button>

            </div>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>

// API Proxy Routes
const storeUrl = @json(route('category.store'));
const updateUrl = @json(route('category.update'));
const deleteUrl = @json(url('/category/delete'));
const listUrl = @json(route('category.list'));

const csrfToken = @json(csrf_token());


// =================================
// COMMON FUNCTIONS
// =================================

// Show Message
function showMessage(message, type = 'success') {

    const box = document.getElementById('message');

    const alert = document.createElement('div');

    alert.className =
        `alert alert-${type} alert-dismissible fade show`;

    alert.textContent = message;

    const close = document.createElement('button');

    close.type = 'button';
    close.className = 'btn-close';
    close.setAttribute('data-bs-dismiss', 'alert');

    alert.appendChild(close);

    box.replaceChildren(alert);

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

}


// API response check
async function getResult(response) {

    const result = await response.json();

    if (!response.ok || result.status === false) {

        throw new Error(
            result.message || 'Something went wrong!'
        );

    }

    return result;

}


// Refresh Table without page reload
async function refreshCategories() {

    const response = await fetch(listUrl, {
        headers: {
            'Accept': 'text/html'
        }
    });

    if (!response.ok) {
        throw new Error('Could not refresh category list!');
    }

    const html = await response.text();

    const doc = new DOMParser().parseFromString(
        html,
        'text/html'
    );

    const newTable = doc.getElementById('categoryTable');

    if (!newTable) {
        throw new Error('Category table not found!');
    }

    document.getElementById('categoryTable').innerHTML =
        newTable.innerHTML;

    document.getElementById('totalCategories').textContent =
        newTable.querySelectorAll('tr[id^="category-"]').length;

}


// =================================
// INSERT CATEGORY
// =================================

function addCategory() {

    document.getElementById('addForm').reset();

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('addModal')
    ).show();

}


async function storeCategory() {

    const button = document.getElementById('saveCategoryBtn');

    const name = document.getElementById('add_name').value.trim();

    const order = document.getElementById('add_order').value;

    const status = document.getElementById('add_status').value;

    if (!name) {

        showMessage('Category name is required!', 'danger');

        return;

    }

    button.disabled = true;
    button.textContent = 'Saving...';

    try {

        const response = await fetch(storeUrl, {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({

                name: name,

                sort_order: order === '' ? null : Number(order),

                is_active: status

            })

        });

        await getResult(response);

        await refreshCategories();

        bootstrap.Modal.getInstance(
            document.getElementById('addModal')
        ).hide();

        document.getElementById('addForm').reset();

        showMessage('Category created successfully!');

    } catch (error) {

        showMessage(error.message, 'danger');

    } finally {

        button.disabled = false;
        button.textContent = 'Save Category';

    }

}


// =================================
// EDIT CATEGORY
// =================================

function editCategory(id, name, order, status) {

    document.getElementById('edit_id').value = id;

    document.getElementById('edit_name').value = name;

    document.getElementById('edit_order').value = order ?? '';

    document.getElementById('edit_status').value = status;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('editModal')
    ).show();

}


// =================================
// UPDATE CATEGORY
// =================================

async function updateCategory() {

    const button = document.getElementById('updateCategoryBtn');

    const id = document.getElementById('edit_id').value;

    const name = document.getElementById('edit_name').value.trim();

    const order = document.getElementById('edit_order').value;

    const status = document.getElementById('edit_status').value;

    if (!name) {

        showMessage('Category name is required!', 'danger');

        return;

    }

    button.disabled = true;
    button.textContent = 'Updating...';

    try {

        const response = await fetch(updateUrl, {

            method: 'POST',

            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },

            body: JSON.stringify({

                id: id,

                name: name,

                sort_order: order === '' ? null : Number(order),

                is_active: status

            })

        });

        await getResult(response);

        await refreshCategories();

        bootstrap.Modal.getInstance(
            document.getElementById('editModal')
        ).hide();

        showMessage('Category updated successfully!');

    } catch (error) {

        showMessage(error.message, 'danger');

    } finally {

        button.disabled = false;
        button.textContent = 'Update Category';

    }

}


// =================================
// DELETE CATEGORY
// =================================

async function deleteCategory(id) {

    if (!confirm('Are you sure you want to delete this category?')) {

        return;

    }

    try {

        const response = await fetch(
            `${deleteUrl}/${encodeURIComponent(id)}`,
            {

                method: 'DELETE',

                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }

            }
        );

        await getResult(response);

        await refreshCategories();

        showMessage('Category deleted successfully!');

    } catch (error) {

        showMessage(error.message, 'danger');

    }

}

</script>

@endpush
