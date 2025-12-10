<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Announcements Management - Karay University</title>
    
    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ asset('asset/css/adm/announcement.css') }}">
    
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="page-wrapper">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <h1 class="page-title">Announcements Management</h1>
    </div>

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="custom-alert success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="custom-alert error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        </div>
    @endif

    {{-- FORM SECTION --}}
    <section class="form-section">
        <h2 class="section-title">
            <i class="fas fa-{{ isset($announcement) ? 'edit' : 'plus-circle' }}"></i>
            @isset($announcement)
                Edit Announcement
            @else
                Create New Announcement
            @endisset
        </h2>

        <form
            method="POST"
            action="@isset($announcement)
                        {{ route('admin.announcements.update', $announcement->id) }}
                    @else
                        {{ route('admin.announcements.store') }}
                    @endisset"
            class="announcement-form"
        >
            @csrf
            @isset($announcement)
                @method('PUT')
            @endisset

            <div class="form-group">
                <label for="title">Title</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    required
                    value="{{ old('title', $announcement->title ?? '') }}"
                    placeholder="Enter announcement title"
                >
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea
                    id="content"
                    name="content"
                    rows="5"
                    required
                    placeholder="Enter announcement content"
                >{{ old('content', $announcement->content ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @php
                        $currentStatus = old('status', $announcement->status ?? 'published');
                    @endphp
                    <option value="draft" {{ $currentStatus === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ $currentStatus === 'published' ? 'selected' : '' }}>Published</option>
                </select>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">
                    <i class="fas fa-{{ isset($announcement) ? 'save' : 'plus' }}"></i>
                    @isset($announcement)
                        Update Announcement
                    @else
                        Create Announcement
                    @endisset
                </button>

                @isset($announcement)
                    <a href="{{ route('admin.announcements.index') }}" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                @endisset
            </div>
        </form>
    </section>

    {{-- LIST SECTION --}}
    <section class="list-section">
        <h2 class="section-title">
            <i class="fas fa-list"></i> Announcement List
        </h2>

        @if($announcements->count() > 0)
            <div class="table-container">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th style="width: 70px;">No</th>
                            <th style="min-width: 250px;">Title</th>
                            <th style="width: 120px;">Status</th>
                            <th style="width: 140px;">Published At</th>
                            <th style="width: 140px;">Created At</th>
                            <th style="width: 200px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($announcements as $index => $item)
                        <tr style="--row-index: {{ $index }}">
                            <td data-label="No">
                                <span class="badge bg-dark text-light rounded-circle p-2">{{ $loop->iteration }}</span>
                            </td>
                            <td data-label="Title">
                                <div class="fw-semibold">{{ $item->title }}</div>
                                
                            </td>
                            <td data-label="Status">
                                @if($item->status === 'draft')
                                    <span class="status-badge draft">
                                        <i class="fas fa-pencil-alt"></i> Draft
                                    </span>
                                @else
                                    <span class="status-badge published">
                                        <i class="fas fa-bullhorn"></i> Published
                                    </span>
                                @endif
                            </td>
                            <td data-label="Published At" class="date-cell">
                                @if($item->published_at)
                                    <i class="far fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->published_at)->format('d M Y H:i:s') }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Created At" class="date-cell">
                                <i class="far fa-calendar me-1"></i>
                                {{ $item->created_at->format('d M Y H:i:s') }}
                            </td>
                            <td data-label="Actions">
                                <div class="action-buttons">
                                    <a href="{{ route('admin.announcements.edit', $item->id) }}" class="action-btn edit">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.announcements.destroy', $item->id) }}" 
                                          onsubmit="return confirmDelete()" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            {{-- EMPTY STATE --}}
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <h3 class="empty-title">No Announcements Yet</h3>
                <p class="empty-description">
                    Start by creating your first announcement using the form above.
                    Announcements will appear here once created.
                </p>
            </div>
        @endif
    </section>

</div>
<script>
    // Confirmation for delete action
    function confirmDelete() {
        return confirm('Are you sure you want to delete this announcement? This action cannot be undone.');
    }
    
    // Add animation to table rows
    document.addEventListener('DOMContentLoaded', function() {
        const rows = document.querySelectorAll('.custom-table tbody tr');
        rows.forEach((row, index) => {
            row.style.animationDelay = `${index * 0.05}s`;
        });
        
        // Auto-resize textarea
        const textarea = document.getElementById('content');
        if (textarea) {
            textarea.addEventListener('input', function() {
                this.style.height = 'auto';
                this.style.height = (this.scrollHeight) + 'px';
            });
        }
    });
</script>

</body>
</html>