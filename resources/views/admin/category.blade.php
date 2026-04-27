@extends('layout.app')

@section('title', 'Categories')

@section('content')

<!-- Category Management Content -->
<div class="main-content">
    <!-- Button to Open Modal -->
    <div class="row mb-4">
        <div class="col-md-6">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                Add New Category
            </button>
        </div>
    </div>

    @error('parent_category')
    <div class="text-danger">{{ $message }}</div>
    @enderror

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm p-4">
        <h5 class="mb-3">Category List</h5>

        <div style="overflow-x: auto;">
            <table id="questionsTable" class="display nowrap table "
                style="width: 100%; border-collapse: collapse; font-size: 14px;">

                <thead style="background-color: #343a40; color: #fff;" class="table-dark">
                    <tr>
                        <th scope="col" style="padding: 10px; border-bottom: 1px solid #dee2e6;">#</th>
                        <th scope="col" style="padding: 10px; border-bottom: 1px solid #dee2e6;">Category Name</th>
                        <th scope="col" style="padding: 10px; border-bottom: 1px solid #dee2e6;">Parent Category</th>
                        <th scope="col" style="padding: 10px; border-bottom: 1px solid #dee2e6;">Assigned Admin(s)</th>
                                                <th scope="col" style="padding: 10px; border-bottom: 1px solid #dee2e6;">Year Level</th>

                        <th scope="col" style="padding: 10px; border-bottom: 1px solid #dee2e6;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($categories as $category)
                    <tr
                        style="background-color: {{ $loop->index % 2 == 0 ? '#f8f9fa' : '#ffffff' }}; text-align: center;">
                        <th scope="row" style="padding: 10px;">{{ $category->id }}</th>
                        <td style="padding: 10px;">{{ $category->name }}</td>
                        <td style="padding: 10px;">{{ $category->parent ? $category->parent->name : '—' }}</td>
                        <td style="padding: 10px;">
                            @if($category->admins->count() > 0)
                            {{ $category->admins->pluck('name')->join(', ') }}
                            @else
                            —
                            @endif
                        </td>
                        <td style="padding: 10px;">{{ $category->year_level ?? '—' }}</td>

                        <td style="padding: 10px;">
                            <div style="display: flex; gap: 5px; justify-content: center; flex-wrap: wrap;">
                                <button
                                    style="background-color: #ffc107; color: #000; border: none; padding: 5px 10px; border-radius: 4px; font-size: 13px; cursor: pointer;"
                                    data-bs-toggle="modal" data-bs-target="#editCategoryModal"
                                    data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                    data-slug="{{ $category->slug }}" data-parent-id="{{ $category->parent_id }}"
                                    data-has-children="{{ $category->children->count() > 0 ? 'true' : 'false' }}"
                                    data-admin-ids="{{ $category->admins->pluck('id')->join(',') }}"
                                    data-year-level="{{ $category->year_level }}"
                                    >
                                    <i class="fas fa-edit"></i> Edit
                                </button>



                                <button
                                    style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; font-size: 13px; cursor: pointer;"
                                    data-bs-toggle="modal" data-bs-target="#deleteCategoryModal"
                                    data-id="{{ $category->id }}" data-name="{{ $category->name }}">
                                    <i class="fas fa-trash-alt"></i> Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-labelledby="addCategoryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCategoryModalLabel">Add New Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('categories.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="category_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="category_name" name="name" required>
                        @error('name')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="parent_id" class="form-label">Parent Category (optional)</label>
                        <select class="form-control" id="parent_id" name="parent_id">
                            <option value="">-- None --</option>
                            @foreach($categories as $parent)
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                        @error('parent_id')
                        <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    @if(auth()->user()->role === 'superadmin')
                    <div class="mb-3">
                        <label for="admin_ids" class="form-label">Assign Admin(s) (optional)</label>
                        <select class="form-control" id="admin_ids" name="admin_ids[]">
                            @foreach(\App\Models\User::where('role', 'admin')->get() as $admin)
                            <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                  <div class="mb-3">
    <label for="year_level" class="form-label">Year Level (optional)</label>
    <select class="form-control" id="year_level" name="year_level">
        <option value="">-- Select Year Level --</option>
        <option value="3">Grade 3</option>
        <option value="4">Grade 4</option>
        <option value="5">Grade 5</option>
        <option value="6">Grade 6</option>
    </select>
    @error('year_level')
    <div class="text-danger">{{ $message }}</div>
    @enderror
</div>



                    <button type="submit" class="btn btn-primary">Add Category</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Category Modal -->
<div class="modal fade" id="deleteCategoryModal" tabindex="-1" aria-labelledby="deleteCategoryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteCategoryModalLabel">Delete Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete the category "<span id="categoryName"></span>"?</p>
                <form method="POST" id="deleteCategoryForm" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" id="categoryId" name="categoryId">
                    <button type="submit" class="btn btn-danger">Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Category Modal -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-labelledby="editCategoryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editCategoryModalLabel">Edit Category</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" id="editCategoryForm">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="edit_category_name" class="form-label">Category Name</label>
                        <input type="text" class="form-control" id="edit_category_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit_parent_id" class="form-label">Parent Category (optional)</label>
                        <select class="form-control" id="edit_parent_id" name="parent_id">
                            <option value="">— None —</option>
                            @foreach($categories as $parent)
                            @if(is_null($parent->parent_id)) {{-- ✅ Only show top-level categories --}}
                            <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                            @endif
                            @endforeach
                        </select>


                    </div>

                    @if(auth()->user()->role === 'superadmin')
                    <div class="mb-3">
                        <label for="edit_admin_id" class="form-label">Assign Admin (optional)</label>
                        <select class="form-control" id="edit_admin_id" name="admin_ids[]">
                            @foreach(\App\Models\User::where('role', 'admin')->get() as $admin)
                            <option value="{{ $admin->id }}">{{ $admin->name }}</option>
                            @endforeach
                        </select>

                    </div>
                    @endif


        <div class="mb-3">
    <label for="edit_year_level" class="form-label">Year Level (optional)</label>
    <select class="form-control" id="edit_year_level" name="year_level">
        <option value="">-- Select Year Level --</option>

        <option value="3">Grade 3</option>
        <option value="4">Grade 4</option>
        <option value="5">Grade 5</option>
        <option value="6">Grade 6</option>
    </select>
</div>


                    <button type="submit" class="btn btn-warning">Update Category</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
$(document).ready(function() {

    // -------------------------
    // Delete Category Modal
    // -------------------------
    $('#deleteCategoryModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);
        var categoryId = button.data('id');
        var categoryName = button.data('name');

        var modal = $(this);
        modal.find('#categoryName').text(categoryName);
        modal.find('#deleteCategoryForm').attr('action', '/categories/' + categoryId);
    });

    // -------------------------
    // Edit Category Modal
    // -------------------------
    $('#editCategoryModal').on('show.bs.modal', function(event) {
        var button = $(event.relatedTarget);

        // Fetch data from button
        var categoryId = button.data('id');
        var categoryName = button.data('name');
        var categorySlug = button.data('slug');
        var parentId = button.data('parent-id');
        var hasChildren = button.data('has-children');
        var adminIds = button.data('admin-ids'); // can be undefined if no admins
        var yearLevel = button.data('year-level') || '';
        var modal = $(this);

        // --- Set category name ---
        modal.find('#edit_category_name').val(categoryName);
modal.find('#edit_year_level').val(yearLevel);

        // --- Set parent category ---
        modal.find('#edit_parent_id').val(parentId ?? '');
        modal.find(`#edit_parent_id option`).show(); // reset all
        modal.find(`#edit_parent_id option[value="${categoryId}"]`).hide(); // hide self
        modal.find('#edit_parent_id').prop('disabled', hasChildren === true || hasChildren === 'true');

        // --- Pre-select assigned admins ---
        modal.find('#edit_admin_id option').prop('selected', false); // reset all
        if (adminIds) { // only if adminIds exists
            adminIds = String(adminIds); // ensure it's a string
            adminIds.split(',').forEach(function(id) {
                modal.find(`#edit_admin_id option[value="${id}"]`).prop('selected', true);
            });
        }

        // --- Set form action ---
        modal.find('#editCategoryForm').attr('action', '/categories/' + categoryId);

        // Optional: Debug logs
        console.log('Opening edit modal...');
        console.log('Category ID:', categoryId);
        console.log('Category Name:', categoryName);
        console.log('Assigned Admin IDs:', adminIds);
    });

});
</script>


@endsection
