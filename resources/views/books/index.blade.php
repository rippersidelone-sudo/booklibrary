@extends('layouts.app')

@section('title', 'Books List')

@section('content')
<style>
    /* === TABLE STYLING === */
    table.table {
        border: 1px solid #dee2e6;
        border-collapse: separate;
        border-spacing: 0;
    }
    table.table th,
    table.table td {
        border: 1px solid #dee2e6 !important;
        vertical-align: middle;
    }
    table.table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease-in-out;
    }

    /* === NAVBAR STYLING === */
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

<h2 class="mb-4 fw-bold text-primary">📚 List of Books</h2>

<form method="GET" action="/books" class="mb-4">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label fw-semibold">🔍 Search</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Search title...">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">👤 Author</label>
            <select name="author_id" class="form-select">
                <option value="">All</option>
                @foreach($authors as $a)
                    <option value="{{ $a->id }}" {{ request('author_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">🏷️ Category</label>
            <select name="categories[]" class="form-select">
                <option value="">All</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ in_array($c->id, request('categories', [])) ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">📅 Year</label>
            <div class="input-group">
                <input type="number" name="year_start" class="form-control" placeholder="From" value="{{ request('year_start') }}">
                <input type="number" name="year_end" class="form-control" placeholder="To" value="{{ request('year_end') }}">
            </div>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">🏬 Store</label>
            <input type="text" name="store_location" class="form-control" value="{{ request('store_location') }}" placeholder="Location...">
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">⭐ Rating</label>
            <div class="input-group">
                <input type="number" name="rating_min" class="form-control" placeholder="Min" min="1" max="10" value="{{ request('rating_min') }}">
                <input type="number" name="rating_max" class="form-control" placeholder="Max" min="1" max="10" value="{{ request('rating_max') }}">
            </div>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">📖 Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="rented" {{ request('status') == 'rented' ? 'selected' : '' }}>Rented</option>
                <option value="reserved" {{ request('status') == 'reserved' ? 'selected' : '' }}>Reserved</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label fw-semibold">↕️ Sort by</label>
            <select name="sort" class="form-select" onchange="this.form.submit()">
                <option value="">None</option>
                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Weighted Rating</option>
                <option value="votes" {{ request('sort') == 'votes' ? 'selected' : '' }}>Total Votes</option>
                <option value="popularity" {{ request('sort') == 'popularity' ? 'selected' : '' }}>Popularity (30d)</option>
                <option value="alphabetical" {{ request('sort') == 'alphabetical' ? 'selected' : '' }}>Alphabetical</option>
            </select>
        </div>

        <div class="col-md-3 d-flex align-items-end">
            <button type="submit" class="btn btn-success w-100 fw-semibold">Filter</button>
        </div>
    </div>
</form>

<!-- Notif -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
         {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
         <strong>Oops!</strong> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- TABLE -->
<div class="table-responsive shadow-sm rounded-3 border">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-primary text-center">
            <tr>
                <th class="py-3">📘 Title</th>
                <th>👤 Author</th>
                <th>🏷️ Category</th>
                <th>📅 Year</th>
                <th>🏬 Store</th>
                <th>⭐ Rating</th>
                <th>🧮 Voters</th>
                <th>📖 Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr class="text-center">
                    <td class="text-start fw-semibold">{{ $book->title }}</td>
                    <td>{{ $book->author->name ?? '-' }}</td>
                    <td>{{ $book->category->name ?? '-' }}</td>
                    <td>{{ $book->publication_year }}</td>
                    <td>{{ $book->store_location }}</td>
                    <td>
                        <span class="fw-semibold">
                            {{ number_format($book->avg_rating, 2) }}
                        </span>
                        @if($book->trending_diff > 0)
                            <span class="text-success fw-bold ms-1" title="Trending up!">↑</span>
                        @elseif($book->trending_diff < 0)
                            <span class="text-danger fw-bold ms-1" title="Trending down!">↓</span>
                        @else
                            <span class="text-secondary ms-1">–</span>
                        @endif
                    </td>
                    <td>{{ $book->total_voters }}</td>
                    <td>
                        <span class="badge 
                            @if($book->status == 'available') bg-success
                            @elseif($book->status == 'rented') bg-danger
                            @else bg-warning text-dark @endif">
                            {{ ucfirst($book->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted py-4">No books found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- PAGINATION -->
<div class="mt-4 d-flex justify-content-center">
    {{ $books->links() }}
</div>

<!-- ACTION BUTTONS -->
<div class="d-flex gap-3 mt-4 justify-content-center">
    <a href="/authors/top-authors" class="btn btn-outline-primary d-flex align-items-center gap-2 px-4">
        <i class="bi bi-trophy-fill"></i> Top Authors
    </a>
    <a href="/ratings/create" class="btn btn-outline-warning d-flex align-items-center gap-2 px-4">
        <i class="bi bi-star-fill text-warning"></i> Add Rating
    </a>
</div>
@endsection
