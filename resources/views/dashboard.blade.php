@extends('layouts.app')

@section('content')
    <!-- Banner -->
    <div class="section-banner">
        <i class="ph ph-shield-check" style="font-size: 1.2rem;"></i>
        <div>
            <strong>Your Private Dashboard</strong><br>
            <span style="font-size: 0.85rem; opacity: 0.9;">Your assignments are stored securely and privately. Only you can
                access and manage your academic workload.</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-label">Total</div>
            <div class="stat-value" id="stat-total">1</div>
        </div>
        <div class="stat-card">
            <div class="stat-label todo">To Do</div>
            <div class="stat-value" id="stat-todo">1</div>
        </div>
        <div class="stat-card">
            <div class="stat-label progress">In Progress</div>
            <div class="stat-value" id="stat-progress">0</div>
        </div>
        <div class="stat-card">
            <div class="stat-label completed">Completed</div>
            <div class="stat-value" id="stat-completed">0</div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="dashboard-grid">
        <!-- Left Column: Add Form -->
        <div class="card" style="height: fit-content;">
            <h3 style="font-size: 1.1rem; margin-bottom: 8px;">Add New Assignment</h3>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
                Enter task details to track your workload
            </p>

            <form id="addAssignmentForm" onsubmit="addAssignment(event)">
                <div class="form-group">
                    <label class="form-label">Task Name *</label>
                    <input type="text" id="newTaskName" class="form-control" placeholder="Essay on Climate Change" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Course Code *</label>
                    <input type="text" id="newCourseCode" class="form-control" placeholder="ENV-101" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Due Date *</label>
                    <input type="date" id="newDueDate" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Priority *</label>
                    <select id="newPriority" class="form-control">
                        <option>Medium</option>
                        <option>High</option>
                        <option>Low</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Task Description</label>
                    <textarea id="newDescription" class="form-control" rows="3"
                        placeholder="Detailed description of the task..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="ph ph-plus" style="margin-right: 6px;"></i> Add Assignment
                </button>
            </form>
        </div>

        <!-- Right Column: List -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Filters Bar -->
            <div class="filters-bar"
                style="background: white; padding: 16px; border-radius: var(--radius); border: 1px solid var(--border-color); display: flex; gap: 24px; align-items: center;">
                <div style="flex: 1;">
                    <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 6px;">
                        <i class="ph ph-funnel"></i> Filter by Status
                    </label>
                    <select id="statusFilter" class="form-control" onchange="applyFilters()">
                        <option value="all">All Assignments</option>
                        <option value="To Do">To Do</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div style="flex: 1;">
                    <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 6px;">
                        <i class="ph ph-arrows-down-up"></i> Sort By
                    </label>
                    <select id="sortBy" class="form-control" onchange="applyFilters()">
                        <option value="date">Due Date</option>
                        <option value="priority">Priority</option>
                        <option value="course">Course Code</option>
                    </select>
                </div>
            </div>

            <!-- Table Card -->
            <div
                style="background: white; border-radius: var(--radius); padding: 24px; border: 1px solid var(--border-color);">
                <div style="margin-bottom: 20px;">
                    <h3 style="font-size: 1.1rem; margin-bottom: 4px;">Assignment Dashboard</h3>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Organized view of your academic workload for
                        better
                        time management</p>
                </div>

                <!-- Tabs -->
                <div class="tabs-nav">
                    <div class="tab-link active" onclick="filterAssignments('upcoming', this)">Upcoming Assignments</div>
                    <div class="tab-link" onclick="filterAssignments('past', this)">Past Assignments</div>
                    <div class="tab-link" onclick="filterAssignments('all', this)">All Assignments</div>
                </div>

                <!-- Table -->
                <div class="table-container">
                    <table class="custom-table" id="assignmentsTable">
                        <thead>
                            <tr>
                                <th>Course Code</th>
                                <th>Task Name</th>
                                <th>Description</th>
                                <th>Due Date</th>
                                <th>Time Left</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tbody>
                            @foreach ($assignments as $assignment)
                                <tr id="row-{{ $assignment->id }}" data-date="{{ $assignment->due_date }}"
                                    class="assignment-row">
                                    <td>{{ $assignment->course_code }}</td>
                                    <td>{{ $assignment->title }}</td>
                                    <td>{{ $assignment->description }}</td>
                                    <td>
                                        <div>{{ \Carbon\Carbon::parse($assignment->due_date)->format('M') }}</div>
                                        <div>{{ \Carbon\Carbon::parse($assignment->due_date)->format('d, Y') }}</div>
                                    </td>
                                    @php
                                        $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                        $isOverdue = $dueDate->isPast() && $assignment->status !== 'Completed';
                                    @endphp
                                    <td>
                                        @if ($isOverdue)
                                            <span class="badge badge-overdue">
                                                <i class="ph ph-warning-circle"></i> Overdue
                                            </span>
                                        @else
                                            <span class="badge" style="color: #2ED573;">{{ $dueDate->diffForHumans() }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span
                                            class="badge {{ $assignment->priority === 'High' ? 'badge-priority-high' : '' }}">{{ $assignment->priority }}</span>
                                    </td>
                                    <td>
                                        <select class="status-select"
                                            onchange="updateAssignmentStatus({{ $assignment->id }}, this.value)">
                                            <option {{ $assignment->status === 'To Do' ? 'selected' : '' }}>To Do</option>
                                            <option {{ $assignment->status === 'In Progress' ? 'selected' : '' }}>In Progress
                                            </option>
                                            <option {{ $assignment->status === 'Completed' ? 'selected' : '' }}>Completed
                                            </option>
                                        </select>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <button class="action-btn" onclick="openEditModal('row-{{ $assignment->id }}')"><i
                                                    class="ph ph-pencil-simple"></i></button>
                                            <button class="action-btn" onclick="deleteAssignment({{ $assignment->id }})"><i
                                                    class="ph ph-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            <!-- Empty State Row -->
                            <tr id="no-assignments-row" style="{{ $assignments->count() > 0 ? 'display: none;' : '' }}">
                                <td colspan="8" style="text-align: center; padding: 40px; color: var(--text-muted);">
                                    No upcoming assignments found
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination/Footer Mockup -->
                <div
                    style="margin-top: 20px; background: #444; height: 12px; border-radius: 6px; position: relative; opacity: 0.8;">
                    <i class="ph ph-caret-left"
                        style="position: absolute; left: -20px; top: -2px; color: #444; cursor: pointer;"></i>
                    <i class="ph ph-caret-right"
                        style="position: absolute; right: -20px; top: -2px; color: #444; cursor: pointer;"></i>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <div id="editModal" class="modal-overlay">
            <div class="modal-card">
                <div class="modal-header">
                    <h3 class="modal-title">Edit Assignment</h3>
                    <button class="modal-close" onclick="closeEditModal()">&times;</button>
                </div>

                <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 20px;">
                    Update assignment details or fix any mistakes
                </p>

                <form onsubmit="event.preventDefault(); saveEdit();">
                    <div class="form-group">
                        <label class="form-label">Task Name</label>
                        <input type="text" id="editTaskName" class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Course Code</label>
                        <input type="text" id="editCourseCode" class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Due Date</label>
                        <!-- Formatting might vary based on browser locale, using standard format -->
                        <input type="date" id="editDueDate" class="form-control" value="">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Priority</label>
                        <select id="editPriority" class="form-control">
                            <option>High</option>
                            <option>Medium</option>
                            <option>Low</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <textarea id="editDescription" class="form-control" rows="3"></textarea>
                    </div>

                    <div style="display: flex; gap: 12px; justify-content: flex-end; margin-top: 32px;">
                        <button type="button" class="btn" style="background: #F1F2F6; color: var(--text-muted);"
                            onclick="closeEditModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            // --- Modal Logic ---
            let currentRowId = null;

            function openEditModal(rowId) {
                currentRowId = rowId;
                const row = document.getElementById(rowId);
                if (!row) return;

                // Extract data from row cells
                // 0: Code, 1: Name, 2: Desc, 3: Date, 4: Unused(Status badge), 5: Priority, 6: Status Select
                const code = row.cells[0].innerText;
                const name = row.cells[1].innerText;
                const desc = row.cells[2].innerText; // Hidden column? Wait, let's check table structure
                // Table structure: 
                // 0: Code, 1: Name, 2: Desc, 3: Date, 4: Upcoming Badge, 5: Priority, ...

                const dateStr = row.getAttribute('data-date');
                const priority = row.cells[5].innerText.trim();

                // Populate form
                document.getElementById('editTaskName').value = name;
                document.getElementById('editCourseCode').value = code;
                document.getElementById('editDueDate').value = dateStr;
                document.getElementById('editPriority').value = priority;
                document.getElementById('editDescription').value = desc;

                document.getElementById('editModal').classList.add('open');
            }

            function closeEditModal() {
                document.getElementById('editModal').classList.remove('open');
                currentRowId = null;
            }

            function saveEdit() {
                if (!currentRowId) return;

                // Extract ID from row-ID (e.g., "row-15" -> "15")
                const id = currentRowId.replace('row-', '');

                const name = document.getElementById('editTaskName').value;
                const code = document.getElementById('editCourseCode').value;
                const date = document.getElementById('editDueDate').value;
                const priority = document.getElementById('editPriority').value;
                const desc = document.getElementById('editDescription').value;

                fetch(`/assignments/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        title: name,
                        course_code: code,
                        due_date: date,
                        priority: priority,
                        description: desc
                    })
                })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            alert('Failed to update assignment');
                        }
                    });
            }

            function getPriorityBadgeClass(p) {
                if (p === 'High') return 'badge-priority-high';
                // Add other classes if you defined them, otherwise default to generic
                return '';
            }

            document.getElementById('editModal').addEventListener('click', function (e) {
                if (e.target === this) {
                    closeEditModal();
                }
            });

            // --- Mock Data & Frontend Logic ---
            // Global counters removed, calculated dynamically

            function updateStats() {
                let total = 0;
                let todo = 0;
                let progress = 0;
                let completed = 0;

                const selects = document.querySelectorAll('.status-select');
                selects.forEach(select => {
                    total++;
                    const val = select.value;
                    if (val === 'To Do') todo++;
                    else if (val === 'In Progress') progress++;
                    else if (val === 'Completed') completed++;
                });

                document.getElementById('stat-total').innerText = total;
                document.getElementById('stat-todo').innerText = todo;
                document.getElementById('stat-progress').innerText = progress;
                document.getElementById('stat-completed').innerText = completed;

                // Refresh filters
                applyFilters();
            }

            // Add Assignment
            function addAssignment(e) {
                e.preventDefault();

                const name = document.getElementById('newTaskName').value;
                const code = document.getElementById('newCourseCode').value;
                const date = document.getElementById('newDueDate').value;
                const priority = document.getElementById('newPriority').value;
                const desc = document.getElementById('newDescription').value;

                fetch('/assignments', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        title: name,
                        course_code: code,
                        due_date: date,
                        priority: priority,
                        description: desc
                    })
                })
                    .then(response => {
                        if (response.ok) {
                            window.location.reload();
                        } else {
                            alert('Failed to add assignment');
                        }
                    });
            }

            // Delete Assignment
            function deleteAssignment(id) {
                if (confirm('Are you sure you want to delete this assignment?')) {
                    fetch(`/assignments/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                        .then(response => {
                            if (response.ok) {
                                window.location.reload();
                            } else {
                                alert('Failed to delete assignment');
                            }
                        });
                }
            }

            function updateAssignmentStatus(id, newStatus) {
                fetch(`/assignments/${id}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        status: newStatus
                    })
                }).then(response => {
                    if (!response.ok) {
                        alert('Failed to update status');
                    } else {
                        updateStats();
                    }
                });
            }

            // Filter & Sort Logic
            let currentTab = 'upcoming';

            function filterAssignments(tabName, tabElement) {
                currentTab = tabName;

                // Update Tab UI
                if (tabElement) {
                    document.querySelectorAll('.tab-link').forEach(t => t.classList.remove('active'));
                    tabElement.classList.add('active');
                }

                applyFilters();
            }

            function applyFilters() {
                const statusFilter = document.getElementById('statusFilter').value;
                const sortValue = document.getElementById('sortBy').value;

                const table = document.getElementById('assignmentsTable');
                const tbody = table.querySelector('tbody');
                // Get all rows EXCEPT the empty state row
                const rows = Array.from(tbody.querySelectorAll('tr:not(#no-assignments-row)'));

                const today = new Date();
                today.setHours(0, 0, 0, 0);

                // 1. Filter Rows
                rows.forEach(row => {
                    const dateStr = row.getAttribute('data-date');
                    if (!dateStr) return;
                    const rowDate = new Date(dateStr);

                    // Get Status (cell index 6 contains select)
                    const statusSelect = row.cells[6].querySelector('select');
                    const rowStatus = statusSelect ? statusSelect.value : '';

                    // Tab Filter
                    let tabMatch = false;
                    if (currentTab === 'all') tabMatch = true;
                    else if (currentTab === 'upcoming') tabMatch = rowDate >= today;
                    else if (currentTab === 'past') tabMatch = rowDate < today;

                    // Status Filter
                    let statusMatch = (statusFilter === 'all') || (rowStatus === statusFilter);

                    if (tabMatch && statusMatch) {
                        row.style.display = '';
                        row.setAttribute('data-visible', 'true');
                    } else {
                        row.style.display = 'none';
                        row.setAttribute('data-visible', 'false');
                    }
                });

                // 2. Sort Rows
                const visibleRows = rows.filter(r => r.getAttribute('data-visible') === 'true');

                visibleRows.sort((a, b) => {
                    let valA, valB;

                    if (sortValue === 'date') {
                        valA = new Date(a.getAttribute('data-date'));
                        valB = new Date(b.getAttribute('data-date'));
                        return valA - valB; // Ascending
                    } else if (sortValue === 'priority') {
                        const pMap = { 'High': 3, 'Medium': 2, 'Low': 1 };
                        // Priority text is in 5th column (index 5) inside a span
                        const pTextA = a.cells[5].innerText.trim();
                        const pTextB = b.cells[5].innerText.trim();
                        valA = pMap[pTextA] || 0;
                        valB = pMap[pTextB] || 0;
                        return valB - valA; // Descending (High first)
                    } else if (sortValue === 'course') {
                        valA = a.cells[0].innerText.toLowerCase();
                        valB = b.cells[0].innerText.toLowerCase();
                        return valA.localeCompare(valB);
                    }
                });

                // Re-append sorted rows (this moves them in the DOM)
                // We need to keep the emptyRow at the bottom or hidden
                const emptyRow = document.getElementById('no-assignments-row');

                visibleRows.forEach(row => {
                    tbody.insertBefore(row, emptyRow);
                });

                checkEmptyState();
            }

            function checkEmptyState() {
                const rows = document.querySelectorAll('#assignmentsTable tbody tr:not(#no-assignments-row)');
                let visibleCount = 0;
                rows.forEach(row => {
                    if (row.style.display !== 'none') visibleCount++;
                });

                const emptyRow = document.getElementById('no-assignments-row');
                if (visibleCount === 0) {
                    emptyRow.style.display = 'table-row';
                } else {
                    emptyRow.style.display = 'none';
                }
            }

            // Initial Filter
            // document.addEventListener('DOMContentLoaded', () => filterAssignments('upcoming', document.querySelector('.tab-link.active')));
        </script>
@endsection