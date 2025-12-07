@extends('layouts.app')

@section('content')
<h1>Tasks</h1>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="mb-3">
  <form method="GET" action="{{ route('tasks.index') }}" class="d-flex gap-2 align-items-center">
    <label class="me-2">Project:</label>
    <select name="project_id" onchange="this.form.submit()" class="form-select w-auto">
      <option value="">All</option>
      @foreach($projects as $project)
        <option value="{{ $project->id }}" {{ (string)$project->id === (string)$projectId ? 'selected' : '' }}>
          {{ $project->name }}
        </option>
      @endforeach
    </select>
  </form>
</div>

<div class="row">
  <div class="col-md-6">
    <h4>Create Task</h4>
    <form method="POST" action="{{ route('tasks.store') }}">
      @csrf
      <div class="mb-2">
        <input type="text" name="name" class="form-control" placeholder="Task name" required>
      </div>
      <div class="mb-2">
        <select class="form-select" name="project_id">
          <option value="">-- Select Project (optional) --</option>
          @foreach($projects as $project)
            <option value="{{ $project->id }}">{{ $project->name }}</option>
          @endforeach
        </select>
      </div>
      <button class="btn btn-primary">Create</button>
    </form>
  </div>

  <div class="col-md-6">
    <h4>Tasks</h4>
    <ul id="tasks-list" class="list-group">
      @foreach($tasks as $task)
        <li class="list-group-item d-flex justify-content-between align-items-center task-item" data-id="{{ $task->id }}">
          <div>
            <strong>#{{ $task->priority }}</strong> — {{ $task->name }}
            @if($task->project_id)
              <small class="text-muted">({{ $task->project->name ?? 'Project' }})</small>
            @endif
          </div>
          <div class="btn-group">
            <button class="btn btn-sm btn-outline-secondary edit-btn" data-id="{{ $task->id }}">Edit</button>
            <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" onsubmit="return confirm('Delete?')">
              @csrf @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </div>
        </li>
      @endforeach
    </ul>
  </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form id="editForm" method="POST">
      @csrf
      @method('PUT')
      <div class="modal-content">
        <div class="modal-header"><h5 class="modal-title">Edit Task</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
          <div class="mb-2">
            <input type="text" name="name" id="edit-name" class="form-control" required>
          </div>
          <div class="mb-2">
            <select name="project_id" id="edit-project" class="form-select">
              <option value="">-- None --</option>
              @foreach($projects as $project)
                <option value="{{ $project->id }}">{{ $project->name }}</option>
              @endforeach
            </select>
          </div>
        </div>
        <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
  (function(){
    const el = document.getElementById('tasks-list');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    // init Sortable
    const sortable = new Sortable(el, {
      animation: 150,
      onEnd: function (evt) {
        const items = [...el.querySelectorAll('li')].map(i => i.dataset.id);
        axios.post('{{ route("tasks.reorder") }}', { ordered: items }, {
          headers: { 'X-CSRF-TOKEN': csrf }
        }).then(res => {
          location.reload(); // reload to show updated priorities
        });
      }
    });

    // edit
    const editModal = new bootstrap.Modal(document.getElementById('editModal'));
    document.querySelectorAll('.edit-btn').forEach(btn => {
      btn.addEventListener('click', function(){
        const id = this.dataset.id;
        axios.get(`/tasks/${id}/edit`).then(({data}) => {
          document.getElementById('edit-name').value = data.name;
          document.getElementById('edit-project').value = data.project_id || '';
          const form = document.getElementById('editForm');
          form.action = `/tasks/${id}`;
          editModal.show();
        });
      });
    });
  })();
</script>
@endpush
