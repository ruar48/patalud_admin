@extends('layout.app')

@section('title', 'Questions')

@section('content')
<div class="main-content">
    <div class="row mb-4">
        <div class="col-md-6">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                Add New Question
            </button>
        </div>
    </div>

    @error('question')
        <div class="text-danger">{{ $message }}</div>
    @enderror
    @error('category_id')
        <div class="text-danger">{{ $message }}</div>
    @enderror

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm p-4">
        <h5 class="mb-3">Questions List</h5>
        <div style="margin-bottom: 15px;">
    <label for="categoryFilter" style="margin-right: 10px; font-weight: bold;">Filter by Category:</label>
    <select id="categoryFilter" style="padding: 5px 10px; border-radius: 4px; border: 1px solid #ccc;">
        <option value="">Show All</option>
        @foreach ($categories as $category)
            <option value="{{ $category->name }}">{{ $category->name }}</option>
        @endforeach
    </select>
</div>

<div style="overflow-x: auto;">
    <table id="questionsTable" class="display nowrap " style="width: 100%; border-collapse: collapse; font-size: 14px;">
        <thead style="background-color: #343a40; color: #fff; text-align: center;">
            <tr>
                <th>#</th>
                <th>Question</th>
                <th>Category</th>
                <th>Correct Answer</th>
                <th>Difficulty</th>
                <th>Points</th>
                <th>Hint</th>
                <th>Explanation</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($questions as $question)
                <tr style="text-align: center; background-color: {{ $loop->index % 2 == 0 ? '#f2f2f2' : '#ffffff' }};">
                    <td>{{ $question->id }}</td>
                    <td>{{ $question->question_text }}</td>
                    <td>{{ $question->category->name ?? 'N/A' }}</td>
                    <td>{{ $question->correct_answer }}</td>
                    <td>{{ $question->difficulty }}</td>
                    <td>{{ $question->points }}</td>
                    <td>{{ $question->hint ?? 'N/A' }}</td>
                    <td>{{ $question->explanation ?? 'N/A' }}</td>
                    <td>
                        <div style="display: flex; gap: 5px; justify-content: center; flex-wrap: wrap;">
                            <button style="background-color: #ffc107; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;"
                                data-bs-toggle="modal"
                                data-bs-target="#editQuestionModal"
                                data-id="{{ $question->id }}"
                                data-question="{{ $question->question_text }}"
                                data-category="{{ $question->category_id }}"
                                data-option_a="{{ $question->option_a }}"
                                data-option_b="{{ $question->option_b }}"
                                data-option_c="{{ $question->option_c }}"
                                data-option_d="{{ $question->option_d }}"
                                data-answer="{{ $question->correct_answer }}"
                                data-difficulty="{{ $question->difficulty }}"
                                data-points="{{ $question->points }}"
                                data-hint="{{ $question->hint }}"
                                data-explanation="{{ $question->explanation }}">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button style="background-color: #dc3545; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;"
                                data-bs-toggle="modal"
                                data-bs-target="#deleteQuestionModal"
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

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('questions.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Add New Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <!-- Category Selection -->
                <div class="mb-3">
                    <label>Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Question Text -->
                <div class="mb-3">
                    <label>Question</label>
                    <input type="text" name="question_text" class="form-control" required>
                </div>

                <!-- Options -->
                <div class="mb-3">
                    <label>Option A</label>
                    <input type="text" name="option_a" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Option B</label>
                    <input type="text" name="option_b" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Option C</label>
                    <input type="text" name="option_c" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Option D</label>
                    <input type="text" name="option_d" class="form-control">
                </div>

                <!-- Correct Answer -->
                <div class="mb-3">
                    <label>Correct Answer</label>
                    <select name="correct_answer" class="form-control" required>
                        <option value="A">Option A</option>
                        <option value="B">Option B</option>
                        <option value="C">Option C</option>
                        <option value="D">Option D</option>
                    </select>
                </div>

                <!-- Difficulty -->
                <div class="mb-3">
                    <label>Difficulty</label>
                    <select name="difficulty" class="form-control" required>
                        <option value="Easy">Easy</option>
                        <option value="Medium">Medium</option>
                        <option value="Hard">Hard</option>
                    </select>
                </div>

                <!-- Points -->
                <div class="mb-3">
                    <label>Points</label>
                    <input type="number" name="points" class="form-control" required>
                </div>

                <!-- Hint -->
                <div class="mb-3">
                    <label>Hint (Optional)</label>
                    <textarea name="hint" class="form-control" rows="3"></textarea>
                </div>

                <!-- Explanation -->
                <div class="mb-3">
                    <label>Explanation (Optional)</label>
                    <textarea name="explanation" class="form-control" rows="3"></textarea>
                </div>

            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Add Question</button>
            </div>
        </form>

    </div>
</div>


<!-- Edit Question Modal -->
<div class="modal fade" id="editQuestionModal" tabindex="-1" aria-labelledby="editQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editQuestionModalLabel">Edit Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('questions.update', ['question' => 'edit']) }}" method="POST" id="editQuestionForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_question_id" name="id">

                    <div class="mb-3">
                        <label for="edit_question_text" class="form-label">Question</label>
                        <input type="text" class="form-control" id="edit_question_text" name="question_text" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_category_id" class="form-label">Category</label>
                        <select class="form-control" name="category_id" id="edit_category_id" required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_option_a" class="form-label">Option A</label>
                        <input type="text" class="form-control" id="edit_option_a" name="option_a" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_option_b" class="form-label">Option B</label>
                        <input type="text" class="form-control" id="edit_option_b" name="option_b" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_option_c" class="form-label">Option C</label>
                        <input type="text" class="form-control" id="edit_option_c" name="option_c">
                    </div>

                    <div class="mb-3">
                        <label for="edit_option_d" class="form-label">Option D</label>
                        <input type="text" class="form-control" id="edit_option_d" name="option_d">
                    </div>

                    <div class="mb-3">
                        <label for="edit_correct_answer" class="form-label">Correct Answer</label>
                        <select name="correct_answer" class="form-control" required>
                            <option value="A">Option A</option>
                            <option value="B">Option B</option>
                            <option value="C">Option C</option>
                            <option value="D">Option D</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_difficulty" class="form-label">Difficulty</label>
                        <select class="form-control" name="difficulty" id="edit_difficulty" required>
                            <option value="Easy">Easy</option>
                            <option value="Medium">Medium</option>
                            <option value="Hard">Hard</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="edit_points" class="form-label">Points</label>
                        <input type="number" class="form-control" id="edit_points" name="points" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_hint" class="form-label">Hint</label>
                        <textarea class="form-control" id="edit_hint" name="hint"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="edit_explanation" class="form-label">Explanation</label>
                        <textarea class="form-control" id="edit_explanation" name="explanation"></textarea>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-warning">Update Question</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Question Modal -->
<div class="modal fade" id="deleteQuestionModal" tabindex="-1" aria-labelledby="deleteQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteQuestionModalLabel">Delete Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this question?</p>
            </div>
            <div class="modal-footer">
                <!-- Delete Form -->
                <form action="" method="POST" id="deleteQuestionForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>


<script>
    // Set modal data when edit button is clicked
    $('#editQuestionModal').on('show.bs.modal', function (event) {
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

    $('#deleteQuestionModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    var questionId = button.data('id');

    var modal = $(this);
    modal.find('#deleteQuestionForm').attr('action', '/questions/' + questionId);
});
</script>

<!-- Edit & Delete Modals (like before, can help you build JS logic if needed) -->

@endsection
