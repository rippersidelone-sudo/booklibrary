@extends('layouts.app')

@section('title', 'Top 20 Authors')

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

    /* === TREND ICON === */
    .trend-up {
        color: #28a745;
        font-weight: bold;
    }
    .trend-down {
        color: #dc3545;
        font-weight: bold;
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

<h2 class="mb-4 fw-bold text-primary text-center">🏆 Top 20 Most Famous Authors</h2>

<!-- TAB NAVIGATION -->
<ul class="nav nav-pills justify-content-center mb-4">
    <li class="nav-item">
        <a href="?tab=popularity" class="nav-link {{ $tab === 'popularity' ? 'active' : '' }}">
            🔥 By Popularity
        </a>
    </li>
    <li class="nav-item">
        <a href="?tab=average" class="nav-link {{ $tab === 'average' ? 'active' : '' }}">
            ⭐ By Average Rating
        </a>
    </li>
    <li class="nav-item">
        <a href="?tab=trending" class="nav-link {{ $tab === 'trending' ? 'active' : '' }}">
            📈 Trending
        </a>
    </li>
</ul>

<!-- TABLE -->
<div class="table-responsive shadow-sm rounded-3 border">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead class="table-primary text-center">
            <tr>
                <th>👤 Author</th>
                <th>⭐ Avg Rating</th>
                <th>🧮 Voters</th>
                <th>📈 Trending Score</th>
                <th>🏅 Best Book</th>
                <th>📉 Worst Book</th>
            </tr>
        </thead>
        <tbody>
            @forelse($authors as $a)
                <tr>
                    <td class="fw-semibold text-start">{{ $a->name }}</td>
                    <td>{{ number_format($a->avg_rating ?? $a->recent_avg ?? 0, 2) }}</td>
                    <td>{{ $a->voters_count ?? $a->total_votes ?? 0 }}</td>
                    <td>
                        @if(isset($a->trending_score))
                            @if($a->trending_score > 0)
                                <span class="trend-up">▲ +{{ number_format($a->trending_score, 2) }}</span>
                            @elseif($a->trending_score < 0)
                                <span class="trend-down">▼ {{ number_format($a->trending_score, 2) }}</span>
                            @else
                                <span class="text-secondary">0.00</span>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($a->best_book)
                            <span class="fw-semibold">{{ $a->best_book->title }}</span>
                            <span class="text-success small">
                                ({{ number_format($a->best_book->avg_rating, 2) }})
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($a->worst_book)
                            <span class="fw-semibold">{{ $a->worst_book->title }}</span>
                            <span class="text-danger small">
                                ({{ number_format($a->worst_book->avg_rating, 2) }})
                            </span>
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">No authors found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- BACK LINK -->
<div class="mt-4 text-center">
    <a href="/books" class="btn btn-outline-primary px-4 fw-semibold">
        ⬅ Back to Books
    </a>
</div>
@endsection
