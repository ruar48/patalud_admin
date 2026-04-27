@extends('layout.app')

@section('title', 'Questions Management')

@section('content')

<style>
    /* Card Styles */
    .dash-card {
        border: 1px solid rgba(0,0,0,0.05);
        border-radius: 1rem;
        background: #ffffff;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
    }
    
    /* Table Styles */
    .table-modern {
        --bs-table-bg: transparent;
        margin-bottom: 0;
    }
    .table-modern thead th {
        background-color: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        color: #495057;
        font-weight: 600;
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        padding: 1rem;
        text-align: center;
    }
    .table-modern tbody td {
        padding: 1rem;
        border-bottom: 1px solid #f1f3f5;
        color: #495057;
        vertical-align: middle;
        text-align: center;
    }
    .table-modern tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-modern tbody tr:hover {
        background-color: #f8f9fa;
    }
    .table-modern tbody tr:last-child td {
        border-bottom: none;
    }

    /* Modal Styling */
    .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .modal-header {
        border-bottom: 1px solid rgba(0,0,0,0.05);
        background-color: #fcfcfc;
        border-radius: 1rem 1rem 0 0;
    }
    .modal-footer {
        border-top: 1px solid rgba(0,0,0,0.05);
        background-color: #fcfcfc;
        border-radius: 0 0 1rem 1rem;
    }

    /* Form Controls */
    .form-control-modern {
        border-radius: 0.5rem;
        border: 1px solid #dee2e6;
        box-shadow: none !important;
        transition: border-color 0.2s ease;
    }
    .form-control-modern:focus {
        border-color: #0d6efd;
    }

    /* Badges */
    .difficulty-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.35em 0.75em;
        border-radius: 50rem;
    }
</style>

<div class="main-content py-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-0 text-dark">Question Bank</h4>
            <p class="text-muted small mb-0">Manage, add, and import questions for your assessments.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success shadow-sm rounded-pill px-4 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#importQuestionModal">
                <i class="fas fa-file-excel me-2"></i> Import Excel
            </button>
            <button type="button" class="btn btn-primary shadow-sm rounded-pill px-4 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                <i class="fas fa-plus me-2"></i> Add Question
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
            <i class="fas fa-check-circle fs-5 me-2"></i>
            <div>{{ session('success') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center" role="alert">
            <i class="fas fa-exclamation-circle fs-5 me-2"></i>
            <div>{{ session('error') }}</div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @error('question')
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2"><i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}</div>
    @enderror
    @error('category_id')
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-2"><i class="fas fa-exclamation-triangle me-2"></i>{{ $message }}</div>
    @enderror

    <div class="card dash-card p-4">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-list-ul text-muted me-2"></i>Questions List</h5>
            
            <div class="d-flex align-items-center">
                <label for="categoryFilter" class="me-2 text-muted small fw-bold mb-0 text-nowrap">Filter by:</label>
                <select id="categoryFilter" class="form-select form-control-modern form-select-sm" style="min-width: 150px;">
                    <option value="">All Categories</option>
                    @if(auth()->user()->role === 'superadmin')
                        @foreach($categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    @elseif(auth()->user()->role === 'admin')
                        @foreach(auth()->user()->categories as $category)
                            <option value="{{ $category->name }}">{{ $category->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table id="questionsTable" class="table table-modern align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">#</th>
                        <th class="text-start">Question</th>
                        <th>Category</th>
                        <th>Answer</th>
                        <th>Difficulty</th>
                        <th>Points</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($questions as $question)
                    <tr>
                        <td class="text-muted fw-semibold">{{ $question->id }}</td>
                        <td class="text-start">
                            <span class="fw-medium text-dark d-block text-truncate" style="max-width: 250px;" title="{{ $question->question_text }}">
                                {{ $question->question_text }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-2 py-1">
                                {{ $question->category->name ?? 'N/A' }}
                            </span>
                        </td>
                        <td class="fw-bold text-success">{{ $question->correct_answer }}</td>
                        <td>
                            @if(strtolower($question->difficulty) == 'easy')
                                <span class="badge bg-success bg-opacity-10 text-success difficulty-badge border border-success border-opacity-25">Easy</span>
                            @elseif(strtolower($question->difficulty) == 'medium')
                                <span class="badge bg-warning bg-opacity-10 text-warning difficulty-badge border border-warning border-opacity-25">Medium</span>
                            @else
                                <span class="badge bg-danger bg-opacity-10 text-danger difficulty-badge border border-danger border-opacity-25">Hard</span>
                            @endif
                        </td>
                        <td><span class="badge bg-info bg-opacity-10 text-dark border difficulty-badge">{{ $question->points }} pts</span></td>
                        <td>
                            <div class="d-flex gap-2 justify-content-center">
                                <button class="btn btn-sm btn-light text-warning border shadow-sm rounded-3"
                                    title="Edit Question"
                                    data-bs-toggle="modal" data-bs-target="#editQuestionModal"
                                    data-id="{{ $question->id }}" data-question="{{ $question->question_text }}"
                                    data-category="{{ $question->category_id }}"
                                    data-option_a="{{ $question->option_a }}" data-option_b="{{ $question->option_b }}"
                                    data-option_c="{{ $question->option_c }}" data-option_d="{{ $question->option_d }}"
                                    data-answer="{{ $question->correct_answer }}"
                                    data-difficulty="{{ $question->difficulty }}" data-points="{{ $question->points }}"
                                    data-hint="{{ $question->hint }}" data-explanation="{{ $question->explanation }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-light text-danger border shadow-sm rounded-3"
                                    title="Delete Question"
                                    data-bs-toggle="modal" data-bs-target="#deleteQuestionModal"
                                    data-id="{{ $question->id }}">
                                    <i class="fas fa-trash-alt"></i>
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

<div class="modal fade" id="importQuestionModal" tabindex="-1" aria-labelledby="importQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('questions.import') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="importQuestionModalLabel"><i class="fas fa-file-excel text-success me-2"></i>Import Questions</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="alert alert-info bg-info bg-opacity-10 border-info border-opacity-25 d-flex align-items-start">
                    <i class="fas fa-info-circle text-info fs-5 me-3 mt-1"></i>
                    <div class="small">
                        Upload a compatible Excel (.xlsx, .xls) or CSV file. Ensure your columns match the required database structure (Question, Category ID, Options A-D, Answer, Difficulty, Points).
                    </div>
                </div>

                <div class="mb-3 mt-4">
                    <label for="excel_file" class="form-label fw-semibold">Select File</label>
                    <input class="form-control form-control-modern" type="file" id="excel_file" name="file" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success rounded-pill px-4"><i class="fas fa-upload me-2"></i>Upload Data</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form action="{{ route('questions.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Add New Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="row g-3">
                    <div class="col-md-12 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Category</label>
                        <select name="category_id" class="form-select form-control-modern" required>
                            <option value="">Select Category</option>
                            @if(auth()->user()->role === 'superadmin')
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            @elseif(auth()->user()->role === 'admin')
                                @foreach(auth()->user()->categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="col-md-12 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Question</label>
                        <textarea name="question_text" class="form-control form-control-modern" rows="2" required></textarea>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Option A</label>
                        <input type="text" name="option_a" class="form-control form-control-modern" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Option B</label>
                        <input type="text" name="option_b" class="form-control form-control-modern" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Option C</label>
                        <input type="text" name="option_c" class="form-control form-control-modern">
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Option D</label>
                        <input type="text" name="option_d" class="form-control form-control-modern">
                    </div>

                    <div class="col-md-4 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Correct Answer</label>
                        <select name="correct_answer" class="form-select form-control-modern" required>
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Difficulty</label>
                        <select name="difficulty" class="form-select form-control-modern" required>
                            <option value="Easy">Easy</option>
                            <option value="Medium">Medium</option>
                            <option value="Hard">Hard</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Points</label>
                        <input type="number" name="points" class="form-control form-control-modern" required>
                    </div>

                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Hint (Optional)</label>
                        <textarea name="hint" class="form-control form-control-modern" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label class="form-label fw-semibold text-muted small uppercase">Explanation (Optional)</label>
                        <textarea name="explanation" class="form-control form-control-modern" rows="2"></textarea>
                    </div>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary rounded-pill px-4">Save Question</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editQuestionModalLabel"><i class="fas fa-edit text-warning me-2"></i>Edit Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('questions.update', ['question' => 'edit']) }}" method="POST" id="editQuestionForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_question_id" name="id">

                    <div class="row g-3">
                        <div class="col-md-12 mb-2">
                            <label for="edit_category_id" class="form-label fw-semibold text-muted small uppercase">Category</label>
                            <select name="category_id" id="edit_category_id" class="form-select form-control-modern" required>
                                <option value="">Select Category</option>
                                @if(auth()->user()->role === 'superadmin')
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                @elseif(auth()->user()->role === 'admin')
                                    @foreach(auth()->user()->categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>

                        <div class="col-md-12 mb-2">
                            <label for="edit_question_text" class="form-label fw-semibold text-muted small uppercase">Question</label>
                            <textarea class="form-control form-control-modern" id="edit_question_text" name="question_text" rows="2" required></textarea>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="edit_option_a" class="form-label fw-semibold text-muted small uppercase">Option A</label>
                            <input type="text" class="form-control form-control-modern" id="edit_option_a" name="option_a" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="edit_option_b" class="form-label fw-semibold text-muted small uppercase">Option B</label>
                            <input type="text" class="form-control form-control-modern" id="edit_option_b" name="option_b" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="edit_option_c" class="form-label fw-semibold text-muted small uppercase">Option C</label>
                            <input type="text" class="form-control form-control-modern" id="edit_option_c" name="option_c">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="edit_option_d" class="form-label fw-semibold text-muted small uppercase">Option D</label>
                            <input type="text" class="form-control form-control-modern" id="edit_option_d" name="option_d">
                        </div>

                        <div class="col-md-4 mb-2">
                            <label for="edit_correct_answer" class="form-label fw-semibold text-muted small uppercase">Correct Answer</label>
                            <select name="correct_answer" id="edit_correct_answer" class="form-select form-control-modern" required>
                                <option value="A">Option A</option>
                                <option value="B">Option B</option>
                                <option value="C">Option C</option>
                                <option value="D">Option D</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label for="edit_difficulty" class="form-label fw-semibold text-muted small uppercase">Difficulty</label>
                            <select class="form-select form-control-modern" name="difficulty" id="edit_difficulty" required>
                                <option value="Easy">Easy</option>
                                <option value="Medium">Medium</option>
                                <option value="Hard">Hard</option>
                            </select>
                        </div>
                        <div class="col-md-4 mb-2">
                            <label for="edit_points" class="form-label fw-semibold text-muted small uppercase">Points</label>
                            <input type="number" class="form-control form-control-modern" id="edit_points" name="points" required>
                        </div>

                        <div class="col-md-6 mb-2">
                            <label for="edit_hint" class="form-label fw-semibold text-muted small uppercase">Hint</label>
                            <textarea class="form-control form-control-modern" id="edit_hint" name="hint" rows="2"></textarea>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label for="edit_explanation" class="form-label fw-semibold text-muted small uppercase">Explanation</label>
                            <textarea class="form-control form-control-modern" id="edit_explanation" name="explanation" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-4">Update Question</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="deleteQuestionModal" tabindex="-1" aria-labelledby="deleteQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content text-center">
            <div class="modal-body p-4 pt-5">
                <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle mb-3" style="width: 60px; height: 60px;">
                    <i class="fas fa-trash-alt fs-3"></i>
                </div>
                <h5 class="fw-bold text-dark mb-2">Delete Question?</h5>
                <p class="text-muted small mb-4">This action cannot be undone. Are you sure you want to proceed?</p>
                
                <form action="" method="POST" id="deleteQuestionForm">
                    @csrf
                    @method('DELETE')
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-light border rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Yes, Delete</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Set modal data when edit button is clicked
$('#editQuestionModal').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget);
    var questionId = button.data('id');
    var questionText = button.data('question');
    var categoryId = button.data('category');
    var optionA = button.data('option_a');
    var optionB = button.data('option_b');
    var optionC = button.data('option_c');
    var optionD = button.data('option_d');
    var correctAnswer = button.data('answer');
    var difficulty = button.data('difficulty');
    var points = button.data('points');
    var hint = button.data('hint');
    var explanation = button.data('explanation');

    var modal = $(this);
    modal.find('#edit_question_id').val(questionId);
    modal.find('#edit_question_text').val(questionText);
    modal.find('#edit_category_id').val(categoryId);
    modal.find('#edit_option_a').val(optionA);
    modal.find('#edit_option_b').val(optionB);
    modal.find('#edit_option_c').val(optionC);
    modal.find('#edit_option_d').val(optionD);
    modal.find('#edit_correct_answer').val(correctAnswer);
    modal.find('#edit_difficulty').val(difficulty);
    modal.find('#edit_points').val(points);
    modal.find('#edit_hint').val(hint);
    modal.find('#edit_explanation').val(explanation);
    modal.find('form').attr('action', '/questions/' + questionId);
});

// Set form action when delete button is clicked
$('#deleteQuestionModal').on('show.bs.modal', function(event) {
    var button = $(event.relatedTarget);
    var questionId = button.data('id');

    var modal = $(this);
    modal.find('#deleteQuestionForm').attr('action', '/questions/' + questionId);
});
</script>

@endsection