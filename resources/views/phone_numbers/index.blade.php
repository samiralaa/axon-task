@extends('layouts.app')

@section('title', 'Phone Numbers')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Phone Numbers</h2>

        {{-- Filter Form --}}
        <form method="GET" action="{{ route('phone-numbers.index') }}" class="row g-3 mb-4">
            <div class="col-md-4">
                <label class="form-label">Filter by Country</label>
                <select name="country" class="form-select">
                    <option value="">All Countries</option>
                    <option value="Cameroon" {{ request('country') == 'Cameroon' ? 'selected' : '' }}>Cameroon</option>
                    <option value="Ethiopia" {{ request('country') == 'Ethiopia' ? 'selected' : '' }}>Ethiopia</option>
                    <option value="Morocco" {{ request('country') == 'Morocco' ? 'selected' : '' }}>Morocco</option>
                    <option value="Mozambique" {{ request('country') == 'Mozambique' ? 'selected' : '' }}>Mozambique</option>
                    <option value="Uganda" {{ request('country') == 'Uganda' ? 'selected' : '' }}>Uganda</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label">Filter by State</label>
                <select name="state" class="form-select">
                    <option value="">All States</option>
                    <option value="valid" {{ request('state') == 'valid' ? 'selected' : '' }}>Valid</option>
                    <option value="invalid" {{ request('state') == 'invalid' ? 'selected' : '' }}>Invalid</option>
                </select>

            </div>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filter</button>
                <a href="{{ route('phone-numbers.index') }}" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        {{-- Phone Numbers Table --}}
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Country</th>
                    <th>Country Code</th>
                    <th>Phone</th>
                    <th>State</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($phones as $phone)
                    <tr class="{{ $phone->state === 'valid' ? 'table-success' : 'table-danger' }}">
                        <td>{{ $phone->id }}</td>
                        <td>{{ $phone->country }}</td>
                        <td>{{ $phone->country_code }}</td>
                        <td>{{ $phone->number }}</td>
                        <td>{{ ucfirst($phone->state) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No phone numbers found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Pagination --}}
        @if ($phones->hasPages())
            <nav>
                <ul class="pagination justify-content-center">
                    {{-- Previous Page Link --}}
                    @if ($phones->onFirstPage())
                        <li class="page-item disabled"><span class="page-link">&laquo;</span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $phones->previousPageUrl() }}"
                                rel="prev">&laquo;</a></li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($phones->getUrlRange(1, $phones->lastPage()) as $page => $url)
                        @if ($page == $phones->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($phones->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $phones->nextPageUrl() }}"
                                rel="next">&raquo;</a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link">&raquo;</span></li>
                    @endif
                </ul>
            </nav>
        @endif

    </div>
@endsection
