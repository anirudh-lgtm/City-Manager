@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'CityAdmin / Dashboard')

@section('topbar-actions')
    <a href="{{ route('cities.create') }}" class="btn btn-primary">＋ Add City</a>
@endsection

@section('content')

<div class="stats-grid">
    <div class="stat-card stat-saffron">
        <div class="stat-label">Total Cities</div>
        <div class="stat-value">{{ $totalCities }}</div>
        <div class="stat-icon">🏙</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-label">Active Cities</div>
        <div class="stat-value">{{ $activeCities }}</div>
        <div class="stat-icon">✅</div>
    </div>
    <div class="stat-card stat-blue">
        <div class="stat-label">Inactive Cities</div>
        <div class="stat-value">{{ $totalCities - $activeCities }}</div>
        <div class="stat-icon">⏸</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Recently Added Cities</div>
        <a href="{{ route('cities.index') }}" class="btn btn-secondary btn-sm">View All →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>City</th>
                    <th>State</th>
                    <th>Population</th>
                    <th>Status</th>
                    <th>Added</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentCities as $i => $city)
                <tr>
                    <td style="color:var(--text-muted)">{{ $i + 1 }}</td>
                    <td><strong>{{ $city->city_name }}</strong></td>
                    <td>{{ $city->state ?? '—' }}</td>
                    <td>{{ $city->population ?? '—' }}</td>
                    <td>
                        <span class="badge {{ $city->is_active ? 'badge-active' : 'badge-inactive' }}">
                            {{ $city->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td style="color:var(--text-muted)">{{ $city->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon">🏙</div>
                            <p>No cities added yet. <a href="{{ route('cities.create') }}" style="color:var(--saffron)">Add the first one →</a></p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
