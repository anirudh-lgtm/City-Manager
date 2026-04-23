@extends('layouts.app')

@section('title', 'Cities')
@section('page-title', 'City Management')
@section('breadcrumb', 'CityAdmin / Cities')

@section('topbar-actions')
    <a href="{{ route('cities.create') }}" class="btn btn-primary">＋ Add City</a>
@endsection

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">All Indian Cities
            <span style="font-size:12px;font-weight:400;color:var(--text-muted);margin-left:8px;">
                {{ $cities->total() }} cities
            </span>
        </div>
        <form method="GET" action="{{ route('cities.index') }}" style="display:flex;gap:8px;">
            <div class="search-wrap">
                <span class="search-icon">⌕</span>
                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Search cities or states…"
                    value="{{ $search }}"
                    style="width:260px;"
                >
            </div>
            <button type="submit" class="btn btn-secondary">Search</button>
            @if($search)
                <a href="{{ route('cities.index') }}" class="btn btn-secondary">✕ Clear</a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>City Name</th>
                    <th>State</th>
                    <th>Population</th>
                    <th>Status</th>
                    <th>Added On</th>
                    <th style="text-align:right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cities as $city)
                <tr>
                    <td style="color:var(--text-muted);font-size:13px">
                        {{ ($cities->currentPage() - 1) * $cities->perPage() + $loop->iteration }}
                    </td>
                    <td>
                        <strong>{{ $city->city_name }}</strong>
                    </td>
                    <td>{{ $city->state ?? '—' }}</td>
                    <td>{{ $city->population ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $city->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $city->is_active ? '● Active' : '○ Inactive' }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted);font-size:13px">{{ $city->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;justify-content:flex-end">
                            <a href="{{ route('cities.edit', $city) }}" class="btn btn-success btn-sm">✎ Edit</a>
                            <form method="POST" action="{{ route('cities.destroy', $city) }}"
                                  onsubmit="return confirm('Delete {{ addslashes($city->city_name) }}? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">✕ Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <div class="empty-icon">🔍</div>
                            <p>
                                @if($search)
                                    No cities match "<strong>{{ $search }}</strong>".
                                    <a href="{{ route('cities.index') }}" style="color:var(--saffron)">Clear search</a>
                                @else
                                    No cities found.
                                    <a href="{{ route('cities.create') }}" style="color:var(--saffron)">Add the first city →</a>
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($cities->hasPages())
    <div style="padding:0 20px 20px">
        {{ $cities->links() }}
    </div>
    @endif
</div>

@endsection
