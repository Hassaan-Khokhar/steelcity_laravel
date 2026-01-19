@extends('layouts.admin')

@section('title', 'Manage Inquiries - SteelCity Admin')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div><h4 class="fw-bold mb-1">Manage Inquiries</h4><p class="text-secondary mb-0">View and respond to client messages.</p></div>
    </div>
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    
    <div class="alert alert-info d-flex align-items-center" role="alert">
        <i class="fas fa-info-circle me-2"></i>
        <div><strong>Note:</strong> Inquiries with <span class="badge bg-success">Resolved</span> status are automatically deleted after 3 days.</div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light"><tr><th class="ps-4 py-3">Sender</th><th class="py-3">Subject</th><th class="py-3">Date</th><th class="py-3">Status</th><th class="py-3 text-end pe-4">Actions</th></tr></thead>
                    <tbody>
                        @forelse($inquiries as $inquiry)
                        <tr>
                            <td class="ps-4 py-3"><strong>{{ $inquiry->sender_name }}</strong><br><small class="text-muted">{{ $inquiry->sender_email }}</small></td>
                            <td>{{ $inquiry->subject }}</td>
                            <td>{{ $inquiry->created_at ? $inquiry->created_at->format('M d, Y') : '' }}</td>
                            <td>
                                <form action="{{ route('admin.inquiries.status', $inquiry->inquiry_id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto;">
                                        <option value="Pending" {{ $inquiry->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Contacted" {{ $inquiry->status == 'Contacted' ? 'selected' : '' }}>Contacted</option>
                                        <option value="Resolved" {{ $inquiry->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#viewModal{{ $inquiry->inquiry_id }}"><i class="fas fa-eye"></i></button>
                                <form action="{{ route('admin.inquiries.destroy', $inquiry->inquiry_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this inquiry?');">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button></form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center py-5 text-secondary">No inquiries found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($inquiries->hasPages())<div class="card-footer bg-white py-3">{{ $inquiries->links() }}</div>@endif
    </div>
</div>

@foreach($inquiries as $inquiry)
<div class="modal fade" id="viewModal{{ $inquiry->inquiry_id }}" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
    <div class="modal-header bg-light"><h5 class="modal-title fw-bold">{{ $inquiry->subject }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body"><p><strong>From:</strong> {{ $inquiry->sender_name }} ({{ $inquiry->sender_email }})</p><p><strong>Message:</strong></p><div class="bg-light p-3 rounded" style="white-space: pre-wrap;">{{ $inquiry->message }}</div></div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
</div></div></div>
@endforeach
@endsection
