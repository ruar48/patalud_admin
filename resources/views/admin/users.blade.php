@extends('layout.app')

@section('title', 'Users')

@section('content')

    <!-- User Management Content -->
    <div class="main-content">
        <!-- Button to Open Modal -->
        <div class="row mb-4">
            <div class="col-md-6">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    Add New User
                </button>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <!-- User Table Section -->
        <div class="card shadow-sm p-4">
            <h5 class="mb-3">User List</h5>
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        {{-- <th>Role</th> --}}
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <th scope="row">{{ $user->id }}</th>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            {{-- <td>{{ ucfirst($user->role) }}</td> --}}
                            <td>
                                <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editUserModal"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}"
                                    data-role="{{ $user->role }}" data-grade_level="{{ $user->grade_level }}"
                                    data-section="{{ $user->section }}" data-teacher_id="{{ $user->teacher_id }}">
                                    Edit
                                </button>


                                <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteUserModal"
                                    data-id="{{ $user->id }}" data-name="{{ $user->name }}">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add User Modal -->
    <!-- Add User Modal -->
    <div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('users.store') }}" method="POST">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Add New User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="user_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" required>
                            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="user_email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" required>
                            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="user_password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" required>
                            @error('password') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="user_role" class="form-label">Role</label>
                            <select class="form-select" name="role" required>
                                <option value="user">User</option>
                                <option value="admin">Teacher</option>
                            </select>
                            @error('role') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="grade_level" class="form-label">Grade Level</label>
                            <select class="form-select" name="grade_level">
                                <option value="">-- Select Grade --</option>
                                @for($i = 3; $i <= 6; $i++)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                            @error('grade_level') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="section" class="form-label">Section</label>
                            <select class="form-select" name="section">
                                <option value="">-- Select Section --</option>
                                @foreach(['A', 'B', 'C', 'D', 'E', 'F'] as $sec)
                                    <option value="{{ $sec }}">{{ $sec }}</option>
                                @endforeach
                            </select>
                            @error('section') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>


                        <div class="mb-3">
                            <label for="teacher_id" class="form-label">Teacher</label>
                            <select class="form-select" name="teacher_id" id="teacherDropdown">
                                <option value="">-- Select Teacher --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                            @error('teacher_id') <div class="text-danger">{{ $message }}</div> @enderror
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-primary" type="submit">Add User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="editUserForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="edit_user_id">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" name="name" id="edit_user_name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="edit_user_email" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role" id="edit_user_role" required>
                                <option value="user">User</option>
                                <option value="admin">Teacher</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Grade Level</label>
                            <select class="form-select" name="grade_level" id="edit_grade_level">
                                <option value="">-- Select Grade --</option>
                                @for($i = 3; $i <= 6; $i++)
                                    <option value="{{ $i }}" {{ old('grade_level', $user->grade_level ?? '') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                @endfor
                            </select>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Section</label>
                            <select class="form-select" name="section" id="edit_section">
                                <option value="">-- Select Section --</option>
                                @foreach(['A', 'B', 'C', 'D', 'E', 'F'] as $sec)
                                    <option value="{{ $sec }}" {{ old('section', $user->section ?? '') == $sec ? 'selected' : '' }}>{{ $sec }}</option>
                                @endforeach
                            </select>

                        </div>

                        <div class="mb-3">
                            <label class="form-label">Teacher</label>
                            <select class="form-select" name="teacher_id" id="edit_teacherDropdown">
                                <option value="">-- Select Teacher --</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">{{ $teacher->name }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-warning" type="submit">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete User Modal -->
    <div class="modal fade" id="deleteUserModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="deleteUserForm">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Delete User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete user "<span id="delete_user_name"></span>"?</p>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-danger" type="submit">Delete</button>
                        <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
<script>
    $('#deleteUserModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const id = button.data('id');
        const name = button.data('name');

        const modal = $(this);
        modal.find('#delete_user_name').text(name);
        modal.find('#deleteUserForm').attr('action', '/users/' + id);
    });
</script>

    <script>
        // Pre-fill Edit Modal
        $('#editUserModal').on('show.bs.modal', function (event) {
            const button = $(event.relatedTarget);
            const id = button.data('id');
            const name = button.data('name');
            const email = button.data('email');
            const role = button.data('role');
            const gradeLevel = button.data('grade_level');
            const section = button.data('section');
            const teacherId = button.data('teacher_id');

            const modal = $(this);
            modal.find('#edit_user_id').val(id);
            modal.find('#edit_user_name').val(name);
            modal.find('#edit_user_email').val(email);
            modal.find('#edit_user_role').val(role);
            modal.find('#edit_grade_level').val(gradeLevel);
            modal.find('#edit_section').val(section);
            modal.find('#edit_teacherDropdown').val(teacherId);

            modal.find('#editUserForm').attr('action', '/users/' + id);

            toggleEditTeacherDropdown(); // apply disabled state initially
        });

        // Enable/Disable Teacher dropdown based on role
        const editRoleSelect = document.getElementById('edit_user_role');
        const editTeacherDropdown = document.getElementById('edit_teacherDropdown');

        function toggleEditTeacherDropdown() {
            if (editRoleSelect.value === 'admin') {
                editTeacherDropdown.disabled = true;
                editTeacherDropdown.value = '';
            } else {
                editTeacherDropdown.disabled = false;
            }
        }

        editRoleSelect.addEventListener('change', toggleEditTeacherDropdown);
    </script>
    <script>
        const roleSelect = document.querySelector('select[name="role"]');
        const teacherDropdown = document.getElementById('teacherDropdown');

        function toggleTeacherDropdown() {
            if (roleSelect.value === 'admin') {
                teacherDropdown.disabled = true;
                teacherDropdown.value = ''; // clear selection
            } else {
                teacherDropdown.disabled = false;
            }
        }

        // Initial check in case the form is pre-filled
        toggleTeacherDropdown();

        // Listen for changes in role
        roleSelect.addEventListener('change', toggleTeacherDropdown);
    </script>
@endsection
