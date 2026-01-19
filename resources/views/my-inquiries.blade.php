@extends('layouts.app')

@section('title', 'My Inquiries - SteelCity')
@section('body-class', 'bg-light')

@push('styles')
<style>
    .page-header-small {
        background-image: url('https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=1600&q=80');
        background-size: cover;
        background-position: center;
        padding: 80px 0;
        position: relative;
    }
    .status-badge {
        font-size: 0.85rem;
        padding: 5px 12px;
        border-radius: 20px;
        font-weight: 500;
    }
    .bg-pending { background-color: #fff3cd; color: #856404; border: 1px solid #ffeeba; }
    .bg-contacted { background-color: #cff4fc; color: #055160; border: 1px solid #b6effb; }
    .bg-resolved { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
</style>
@endpush

@section('content')
<!-- Page Header -->
<div class="page-header-small">
    <div class="hero-overlay"></div>
    <div class="container position-relative z-2 text-white text-center">
        <h1 class="fw-bold">My Inquiries</h1>
        <p class="mb-0">Track the status of your project requests.</p>
    </div>
</div>

<!-- Main Content -->
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            
            <!-- Back Button -->
            <div class="mb-4">
                <a href="{{ route('contact') }}" class="text-decoration-none text-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Contact Page
                </a>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4 py-3 text-secondary text-uppercase small fw-bold">Subject</th>
                                    <th class="py-3 text-secondary text-uppercase small fw-bold">Date Submitted</th>
                                    <th class="py-3 text-secondary text-uppercase small fw-bold">Status</th>
                                    <th class="py-3 text-end pe-4 text-secondary text-uppercase small fw-bold">Details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($inquiries as $inquiry)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <span class="fw-bold text-dark d-block">{{ $inquiry->subject }}</span>
                                        <small class="text-muted d-block text-truncate" style="max-width: 300px;">{{ $inquiry->short_message }}</small>
                                    </td>
                                    <td>
                                        <span class="text-secondary">{{ $inquiry->created_at ? $inquiry->created_at->format('M d, Y') : '' }}</span>
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $inquiry->status_class }}">{{ $inquiry->status }}</span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <button class="btn btn-outline-primary btn-sm rounded-pill px-3" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#viewModal{{ $inquiry->inquiry_id }}">
                                            View <i class="fas fa-eye ms-1"></i>
                                        </button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <div class="mb-3"><i class="fas fa-inbox fa-3x opacity-25"></i></div>
                                        <p class="mb-0">You haven't submitted any inquiries yet.</p>
                                        <a href="{{ route('contact') }}" class="btn btn-sm btn-orange mt-3">Submit Inquiry</a>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!-- Pagination -->
                @if($inquiries->hasPages())
                <div class="card-footer bg-white py-3 border-top">
                    <nav aria-label="Inquiries Pagination">
                        <ul class="pagination justify-content-center mb-0">
                            <li class="page-item {{ $inquiries->onFirstPage() ? 'disabled' : '' }}">
                                <a class="page-link text-dark shadow-none" href="{{ $inquiries->previousPageUrl() ?? '#' }}">Previous</a>
                            </li>
                            @for($i = 1; $i <= $inquiries->lastPage(); $i++)
                                <li class="page-item {{ $inquiries->currentPage() == $i ? 'active' : '' }}">
                                    <a class="page-link shadow-none {{ $inquiries->currentPage() == $i ? 'bg-warning border-warning text-dark' : 'text-dark' }}" href="{{ $inquiries->url($i) }}">{{ $i }}</a>
                                </li>
                            @endfor
                            <li class="page-item {{ $inquiries->currentPage() >= $inquiries->lastPage() ? 'disabled' : '' }}">
                                <a class="page-link text-dark shadow-none" href="{{ $inquiries->nextPageUrl() ?? '#' }}">Next</a>
                            </li>
                        </ul>
                    </nav>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- View Details Modals -->
@foreach($inquiries as $inquiry)
<div class="modal fade" id="viewModal{{ $inquiry->inquiry_id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-bottom-0">
                <h5 class="modal-title fw-bold">Inquiry Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-4">
                    <label class="text-uppercase text-secondary small fw-bold mb-1">Subject</label>
                    <h5 class="fw-bold text-dark mb-0">{{ $inquiry->subject }}</h5>
                </div>
                
                <div class="row mb-4">
                    <div class="col-6">
                        <label class="text-uppercase text-secondary small fw-bold mb-1">Status</label>
                        <div><span class="status-badge {{ $inquiry->status_class }}">{{ $inquiry->status }}</span></div>
                    </div>
                    <div class="col-6">
                        <label class="text-uppercase text-secondary small fw-bold mb-1">Date Sent</label>
                        <div class="text-dark fw-medium">{{ $inquiry->created_at ? $inquiry->created_at->format('M d, Y') : '' }}</div>
                    </div>
                </div>

                <div>
                    <label class="text-uppercase text-secondary small fw-bold mb-2">Your Message</label>
                    <div class="bg-light p-3 rounded border text-secondary" style="white-space: pre-wrap;">{{ $inquiry->message }}</div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
                <button type="button" class="btn btn-dark px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection
