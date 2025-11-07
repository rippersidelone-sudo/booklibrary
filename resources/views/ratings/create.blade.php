@extends('layouts.app')

@section('title', 'Add Rating')

@section('content')
<style>
    .navbar {
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .navbar-brand {
        font-weight: 700;
        color: #fff !important;
        letter-spacing: 0.5px;
    }
    .navbar-nav .nav-link {
        color: #e3e9ff !important;
        font-weight: 500;
        padding: 8px 14px;
        border-radius: 6px;
        transition: all 0.2s ease-in-out;
    }
    .navbar-nav .nav-link:hover {
        background-color: rgba(255,255,255,0.15);
        color: #fff !important;
    }
    .navbar-nav .nav-link.active {
        background-color: #0d6efd;
        color: #fff !important;
        font-weight: 600;
    }
</style>
<h2 class="mb-4">⭐ Add New Rating</h2>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Oops!</strong> Please fix the following issues:
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>⚠️ {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('ratings.store') }}" class="p-4 bg-white shadow-sm rounded-3 border">
    @csrf

    <!-- AUTHOR -->
    <div class="mb-3">
        <label for="author_id" class="form-label fw-semibold">👤 Author</label>
        <select id="author_id" name="author_id" class="form-select" required>
            <option value="">-- Select Author --</option>
            @foreach ($authors as $author)
                <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>
                    {{ $author->name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- BOOK (auto-loaded by author) -->
    <div class="mb-3">
        <label for="book_id" class="form-label fw-semibold">📚 Book</label>
        <select id="book_id" name="book_id" class="form-select" required disabled>
            <option value="">Select author first...</option>
        </select>
    </div>

    <!-- USER -->
    <div class="mb-3">
        <label for="user_id" class="form-label fw-semibold">🙋‍♂️ User</label>
        <select id="user_id" name="user_id" class="form-select" required>
            @for ($i = 1; $i <= 5000; $i++)
                <option value="{{ $i }}" {{ old('user_id') == $i ? 'selected' : '' }}>
                    User {{ $i }}
                </option>
            @endfor
        </select>
        <div class="form-text">* Simulasi user dari 1–5000</div>
    </div>

    <!-- RATING -->
    <div class="mb-4">
        <label for="score" class="form-label fw-semibold">⭐ Rating (1–10)</label>
        <select id="score" name="score" class="form-select" required>
            @for ($i = 1; $i <= 10; $i++)
                <option value="{{ $i }}" {{ old('score') == $i ? 'selected' : '' }}>
                    {{ $i }}
                </option>
            @endfor
        </select>
    </div>

    <!-- SUBMIT -->
    <div class="d-flex justify-content-between">
        <a href="/books" class="btn btn-outline-secondary">
            ⬅ Back to Books
        </a>
        <button type="submit" class="btn btn-primary fw-semibold px-4">
            💾 Submit Rating
        </button>
    </div>
</form>

<!-- JS for dependent dropdown -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const authorSelect = document.getElementById('author_id');
    const bookSelect = document.getElementById('book_id');

    authorSelect.addEventListener('change', function () {
        const authorId = this.value;
        bookSelect.innerHTML = '<option>Loading books...</option>';
        bookSelect.disabled = true;

        if (authorId) {
            fetch(`/api/author/${authorId}/books`)
                .then(response => response.json())
                .then(data => {
                    bookSelect.innerHTML = '<option value="">-- Select Book --</option>';
                    data.forEach(book => {
                        const option = document.createElement('option');
                        option.value = book.id;
                        option.textContent = book.title;
                        bookSelect.appendChild(option);
                    });
                    bookSelect.disabled = false;
                })
                .catch(() => {
                    bookSelect.innerHTML = '<option>Error loading books</option>';
                });
        } else {
            bookSelect.innerHTML = '<option>Select author first...</option>';
        }
    });
});
</script>
@endsection
