<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gestor de Tareas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h1 class="mb-3">Gestor de Tareas (AJAX)</h1>

    <div class="mb-3">
      <button class="btn btn-primary" id="btnNew">Nueva tarea</button>
    </div>

    <table class="table table-bordered" id="tasksTable">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Título</th>
          <th>Asignado a</th>
          <th>Categoría</th>
          <th>Prioridad</th>
          <th>Vencimiento</th>
          <th>Hecho</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

  <!-- Modal -->
  <div class="modal fade" id="taskModal" tabindex="-1">
    <div class="modal-dialog">
      <form id="taskForm" class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTitle">Nueva tarea</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="taskId">
          <div class="mb-3">
            <label>Título</label>
            <input type="text" id="title" class="form-control" required>
          </div>
          <div class="mb-3">
            <label>Descripción</label>
            <textarea id="description" class="form-control"></textarea>
          </div>
          <div class="mb-3">
            <label>Asignado a</label>
            <select id="user_id" class="form-control" required>
              <option value="">-- seleccionar --</option>
              @foreach($users as $u)
                <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->email }})</option>
              @endforeach
            </select>
          </div>
          <div class="mb-3 row">
            <div class="col">
              <label>Categoría</label>
              <select id="category_id" class="form-control">
                <option value="">-- ninguna --</option>
                @foreach($categories as $c)
                  <option value="{{ $c->id }}">{{ $c->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col">
              <label>Prioridad</label>
              <select id="priority_id" class="form-control">
                <option value="">-- ninguna --</option>
                @foreach($priorities as $p)
                  <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label>Vencimiento</label>
            <input type="date" id="due_date" class="form-control">
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" id="is_done">
            <label class="form-check-label">Completada</label>
          </div>
          <div id="formErrors" class="text-danger"></div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Guardar</button>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
const modalEl = document.getElementById('taskModal');
const bsModal = new bootstrap.Modal(modalEl);
const form = document.getElementById('taskForm');
const tableBody = document.querySelector('#tasksTable tbody');
const apiBase = '/tasks';

document.getElementById('btnNew').addEventListener('click', () => {
  document.getElementById('modalTitle').textContent = 'Nueva tarea';
  clearForm();
  bsModal.show();
});

function clearForm() {
  document.getElementById('taskId').value = '';
  document.getElementById('title').value = '';
  document.getElementById('description').value = '';
  document.getElementById('user_id').value = '';
  document.getElementById('category_id').value = '';
  document.getElementById('priority_id').value = '';
  document.getElementById('due_date').value = '';
  document.getElementById('is_done').checked = false;
  document.getElementById('formErrors').innerHTML = '';
}

async function loadTasks() {
  const res = await fetch(apiBase + '/list');
  const tasks = await res.json();
  tableBody.innerHTML = '';
  tasks.forEach(t => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${t.id}</td>
      <td>${escapeHtml(t.title)}</td>
      <td>${t.user ? escapeHtml(t.user.name) : ''}</td>
      <td>${t.category ? escapeHtml(t.category.name) : ''}</td>
      <td>${t.priority ? escapeHtml(t.priority.name) : ''}</td>
      <td>${t.due_date ? t.due_date : ''}</td>
      <td>${t.is_done ? 'Sí' : 'No'}</td>
      <td>
        <button class="btn btn-sm btn-info" data-id="${t.id}" onclick="editTask(${t.id})">Editar</button>
        <button class="btn btn-sm btn-danger" data-id="${t.id}" onclick="deleteTask(${t.id})">Borrar</button>
      </td>
    `;
    tableBody.appendChild(tr);
  });
}

function escapeHtml(text) {
  if (!text) return '';
  return text.replace(/[&<>"'`=\/]/g, function (s) {
    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'})[s];
  });
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const id = document.getElementById('taskId').value;
  const payload = {
    title: document.getElementById('title').value,
    description: document.getElementById('description').value,
    user_id: document.getElementById('user_id').value,
    category_id: document.getElementById('category_id').value || null,
    priority_id: document.getElementById('priority_id').value || null,
    due_date: document.getElementById('due_date').value || null,
    is_done: document.getElementById('is_done').checked ? 1 : 0
  };

  const url = id ? `${apiBase}/${id}` : apiBase;
  const method = id ? 'PUT' : 'POST';

  try {
    const res = await fetch(url, {
      method,
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json'
      },
      body: JSON.stringify(payload)
    });

    if (res.status === 422) {
      const data = await res.json();
      document.getElementById('formErrors').innerHTML = Object.values(data.errors).flat().join('<br>');
      return;
    }

    if (!res.ok) throw new Error('Error en servidor');

    bsModal.hide();
    await loadTasks();
  } catch (err) {
    alert('Error: ' + err.message);
  }
});

async function editTask(id) {
  const res = await fetch(apiBase + '/' + id);
  const t = await res.json();
  document.getElementById('modalTitle').textContent = 'Editar tarea #' + t.id;
  document.getElementById('taskId').value = t.id;
  document.getElementById('title').value = t.title || '';
  document.getElementById('description').value = t.description || '';
  document.getElementById('user_id').value = t.user_id || '';
  document.getElementById('category_id').value = t.category_id || '';
  document.getElementById('priority_id').value = t.priority_id || '';
  document.getElementById('due_date').value = t.due_date ? t.due_date : '';
  document.getElementById('is_done').checked = t.is_done ? true : false;
  document.getElementById('formErrors').innerHTML = '';
  bsModal.show();
}

async function deleteTask(id) {
  if (!confirm('¿Eliminar tarea #' + id + '?')) return;
  const res = await fetch(apiBase + '/' + id, {
    method: 'DELETE',
    headers: {'X-CSRF-TOKEN': csrf}
  });
  if (res.ok) {
    await loadTasks();
  } else {
    alert('Error al eliminar');
  }
}

// carga inicial
loadTasks();
</script>
</body>
</html>
