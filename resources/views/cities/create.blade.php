@extends('layouts.app')

@section('title', 'Add City')
@section('page-title', 'Add New City')
@section('breadcrumb', 'CityAdmin / Cities / Add')

@section('topbar-actions')
    <a href="{{ route('cities.index') }}" class="btn btn-secondary">← Back to Cities</a>
@endsection

@section('content')

<div style="max-width:640px">
    <div class="card">
        <div class="card-header">
            <div class="card-title">🏙 City Details</div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('cities.store') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="city_name">City Name <span style="color:#f87171">*</span></label>
                        <input
                            type="text"
                            id="city_name"
                            name="city_name"
                            class="form-control"
                            placeholder="e.g. Mumbai"
                            value="{{ old('city_name') }}"
                            required
                            autofocus
                        >
                        @error('city_name')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="state">State <span style="color:#f87171">*</span></label>
                        <select id="state" name="state" class="form-control" required>
                            <option value="">— Select State —</option>
                            @foreach(indianStates() as $state)
                                <option value="{{ $state }}" {{ old('state') === $state ? 'selected' : '' }}>{{ $state }}</option>
                            @endforeach
                        </select>
                        @error('state')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="population">Population <span style="color:var(--text-muted)">(optional)</span></label>
                    <input
                        type="text"
                        id="population"
                        name="population"
                        class="form-control"
                        placeholder="e.g. 12,442,373"
                        value="{{ old('population') }}"
                    >
                    @error('population')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="toggle-wrap">
                        <label class="toggle">
                            <input type="checkbox" name="is_active" value="1"
                                {{ old('is_active', '1') ? 'checked' : '' }}>
                            <span class="toggle-slider"></span>
                        </label>
                        <span style="font-size:14px;color:var(--text-muted)">Active</span>
                    </div>
                </div>

                <div style="display:flex;gap:10px;margin-top:24px">
                    <button type="submit" class="btn btn-primary">＋ Add City</button>
                    <a href="{{ route('cities.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
