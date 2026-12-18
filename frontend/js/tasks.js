// tasks.js — used by tasks.html (list) and add-task.html (add / edit)
const API = '../backend/tasks/';
const CATEGORIES_API = '../backend/categories/read.php'; // Member 3

// ---------- helpers ----------
function showMessage(text, isError = false) {
  const box = document.getElementById('message');
  if (!box) return;
  box.textContent = text;
  box.className = 'message' + (isError ? ' error' : '');
  box.hidden = false;
}

async function request(url, options) {
  const res = await fetch(url, options);
  if (res.status === 401) {                // not logged in
    window.location.href = 'index.html';
    return null;
  }
  return res.json();
}

function post(url, data) {
  return request(url, { method: 'POST', body: new URLSearchParams(data) });
}

function isOverdue(task) {
  if (!task.due_date || task.status === 'Completed') return false;
  const today = new Date(); today.setHours(0, 0, 0, 0);
  return new Date(task.due_date) < today;
}

// Build text with textContent (not innerHTML) so user input can't inject HTML
function el(tag, className, text) {
  const node = document.createElement(tag);
  if (className) node.className = className;
  if (text !== undefined) node.textContent = text;
  return node;
}

// ---------- tasks.html (list) ----------
let allTasks = [];

async function loadTasks() {
  const data = await request(API + 'read.php');
  if (!data) return;
  if (!data.success) { showMessage(data.message || 'Could not load tasks', true); return; }
  allTasks = data.tasks;
  renderTasks();
}

function renderTasks() {
  const list = document.getElementById('taskList');
  const fs = document.getElementById('filterStatus').value;
  const fp = document.getElementById('filterPriority').value;
  list.replaceChildren();

  const tasks = allTasks.filter(t => (!fs || t.status === fs) && (!fp || t.priority === fp));
  if (tasks.length === 0) {
    list.appendChild(el('div', 'empty', 'No tasks yet. Add your first task.'));
    return;
  }

  tasks.forEach(task => {
    const card = el('article', 'task ' + task.priority + (task.status === 'Completed' ? ' done' : ''));
    card.appendChild(el('h3', '', task.title));
    if (task.description) card.appendChild(el('p', '', task.description));

    const meta = el('div', 'meta');
    meta.appendChild(el('span', 'tag', task.priority + ' priority'));
    if (task.category_name) meta.appendChild(el('span', 'tag', task.category_name));
    if (task.due_date) meta.appendChild(el('span', 'tag' + (isOverdue(task) ? ' overdue' : ''), 'Due ' + task.due_date));
    card.appendChild(meta);

    const actions = el('div', 'actions');

    const statusSelect = el('select');
    ['Pending', 'In Progress', 'Completed'].forEach(s => {
      const opt = el('option', '', s);
      if (s === task.status) opt.selected = true;
      statusSelect.appendChild(opt);
    });
    statusSelect.addEventListener('change', () => changeStatus(task.id, statusSelect.value));
    actions.appendChild(statusSelect);

    const edit = el('a', 'btn small', 'Edit');
    edit.href = 'add-task.html?id=' + task.id;
    actions.appendChild(edit);

    const del = el('button', 'btn small danger', 'Delete');
    del.type = 'button';
    del.addEventListener('click', () => deleteTask(task.id));
    actions.appendChild(del);

    card.appendChild(actions);
    list.appendChild(card);
  });
}

async function changeStatus(id, status) {
  const data = await post(API + 'update.php', { id, status, status_only: 1 });
  if (!data) return;
  if (data.success) { showMessage('Status updated'); loadTasks(); }
  else showMessage(data.message || 'Could not update status', true);
}

async function deleteTask(id) {
  if (!confirm('Delete this task?')) return;
  const data = await post(API + 'delete.php', { id });
  if (!data) return;
  if (data.success) { showMessage('Task deleted'); loadTasks(); }
  else showMessage(data.message || 'Could not delete task', true);
}

// ---------- add-task.html (add / edit) ----------
async function loadCategories() {
  const select = document.getElementById('category_id');
  try {
    const data = await request(CATEGORIES_API);
    const cats = Array.isArray(data) ? data : (data && (data.categories || data.data)) || [];
    cats.forEach(c => {
      const opt = el('option', '', c.name);
      opt.value = c.id;
      select.appendChild(opt);
    });
  } catch (e) { /* categories are optional */ }
}

async function loadTaskForEdit(id) {
  const data = await request(API + 'read.php?id=' + encodeURIComponent(id));
  if (!data || !data.success) { showMessage('Task not found', true); return; }
  const t = data.task;
  document.getElementById('formTitle').textContent = 'Edit task';
  document.getElementById('taskId').value = t.id;
  document.getElementById('title').value = t.title;
  document.getElementById('description').value = t.description || '';
  document.getElementById('status').value = t.status;
  document.getElementById('priority').value = t.priority;
  document.getElementById('due_date').value = t.due_date || '';
  document.getElementById('category_id').value = t.category_id || '';
}

async function saveTask(event) {
  event.preventDefault();
  const title = document.getElementById('title').value.trim();
  if (title === '') { showMessage('Title is required', true); return; }

  const id = document.getElementById('taskId').value;
  const payload = {
    title,
    description: document.getElementById('description').value.trim(),
    status: document.getElementById('status').value,
    priority: document.getElementById('priority').value,
    due_date: document.getElementById('due_date').value,
    category_id: document.getElementById('category_id').value,
  };
  if (id) payload.id = id;

  const data = await post(API + (id ? 'update.php' : 'create.php'), payload);
  if (!data) return;
  if (data.success) window.location.href = 'tasks.html';
  else showMessage(data.message || 'Could not save task', true);
}

// ---------- start ----------
document.addEventListener('DOMContentLoaded', async () => {
  if (document.getElementById('taskList')) {
    document.getElementById('filterStatus').addEventListener('change', renderTasks);
    document.getElementById('filterPriority').addEventListener('change', renderTasks);
    loadTasks();
  }
  if (document.getElementById('taskForm')) {
    document.getElementById('taskForm').addEventListener('submit', saveTask);
    await loadCategories();
    const id = new URLSearchParams(window.location.search).get('id');
    if (id) loadTaskForEdit(id);
  }
});
