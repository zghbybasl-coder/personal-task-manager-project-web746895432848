(function () {
  'use strict';
  const API = '../backend/categories/';
  const LOGIN_PAGE = 'login.html';
  const SUGGESTED = ['Work', 'Study', 'Personal', 'Shopping', 'Health'];
  const COLORS = ['#4f46e5', '#0891b2', '#059669', '#d97706', '#dc2626', '#9333ea', '#db2777', '#475569'];

  let categories = [];

  async function request(file, options = {}) {
    let response;
    try {
      response = await fetch(API + file, {
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        ...options,
      });
    } catch (err) {
      throw new Error('Cannot reach the server. Is Apache/MySQL running?');
    }

    if (response.status === 401) {
      window.location.href = LOGIN_PAGE;           
      throw new Error('Please log in.');
    }

    let data;
    try {
      data = await response.json();
    } catch (err) {
      throw new Error('Unexpected server response.');
    }
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Something went wrong.');
    }
    return data;
  }

  const api = {
    list:   ()           => request('read.php'),
    create: (name)       => request('create.php', { method: 'POST', body: JSON.stringify({ name }) }),
    update: (id, name)   => request('update.php', { method: 'POST', body: JSON.stringify({ id, name }) }),
    remove: (id)         => request('delete.php', { method: 'POST', body: JSON.stringify({ id }) }),
  };

  window.CategoriesAPI = {
    list: async () => (await api.list()).data,
    async fillSelect(select, selectedId = null) {
      const list = await this.list();
      select.innerHTML = '<option value="">No category</option>';
      list.forEach((c) => {
        const opt = document.createElement('option');
        opt.value = c.id;
        opt.textContent = c.name;
        if (selectedId !== null && Number(selectedId) === c.id) opt.selected = true;
        select.appendChild(opt);
      });
    },
  };

  const $ = (id) => document.getElementById(id);
  const grid = $('categoryGrid');
  if (!grid) return;                             

  const els = {
    addForm: $('addForm'), name: $('categoryName'), addBtn: $('addBtn'), addError: $('addError'),
    suggestions: $('suggestions'), chips: $('suggestionChips'),
    search: $('searchInput'),
    loading: $('loading'), empty: $('emptyState'), noResults: $('noResults'),
    stats: $('stats'), statCategories: $('statCategories'), statTasks: $('statTasks'),
    editDialog: $('editDialog'), editForm: $('editForm'), editId: $('editId'),
    editName: $('editName'), editError: $('editError'), editCancel: $('editCancel'),
    deleteDialog: $('deleteDialog'), deleteForm: $('deleteForm'), deleteId: $('deleteId'),
    deleteMessage: $('deleteMessage'), deleteCancel: $('deleteCancel'),
    toast: $('toast'),
  };

  let toastTimer;
  function toast(message, type = 'success') {
    els.toast.textContent = message;
    els.toast.className = 'toast show ' + type;
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => (els.toast.className = 'toast'), 2800);
  }

  function colorFor(name) {
    let hash = 0;
    for (const ch of name) hash = (hash * 31 + ch.codePointAt(0)) >>> 0;
    return COLORS[hash % COLORS.length];
  }

  function validateName(value) {
    const name = value.trim().replace(/\s+/g, ' ');
    if (!name) return { name, error: 'Category name is required.' };
    if (name.length < 2) return { name, error: 'Category name must be at least 2 characters.' };
    if (name.length > 50) return { name, error: 'Category name must not exceed 50 characters.' };
    return { name, error: null };
  }

  function isDuplicate(name, exceptId = null) {
    return categories.some((c) => c.id !== exceptId && c.name.toLowerCase() === name.toLowerCase());
  }

  function showFieldError(input, box, message) {
    box.textContent = message || '';
    input.classList.toggle('invalid', Boolean(message));
  }

  function render() {
    const term = els.search.value.trim().toLowerCase();
    const visible = categories.filter((c) => c.name.toLowerCase().includes(term));

    grid.replaceChildren();
    els.loading.hidden = true;
    els.empty.hidden = categories.length > 0;
    els.noResults.hidden = !(categories.length > 0 && visible.length === 0);

    visible.forEach((c) => grid.appendChild(buildCard(c)));

    els.stats.hidden = categories.length === 0;
    els.statCategories.textContent = categories.length;
    els.statTasks.textContent = categories.reduce((sum, c) => sum + c.task_count, 0);

    renderSuggestions();
  }

  function buildCard(c) {
    const card = document.createElement('article');
    card.className = 'category-card';
    card.style.setProperty('--accent', colorFor(c.name));

    const top = document.createElement('div');
    top.className = 'category-top';

    const icon = document.createElement('div');
    icon.className = 'category-icon';
    icon.textContent = c.name.charAt(0).toUpperCase();

    const info = document.createElement('div');
    const title = document.createElement('div');
    title.className = 'category-name';
    title.textContent = c.name;                     
    const count = document.createElement('div');
    count.className = 'task-count';
    const b = document.createElement('b');
    b.textContent = c.task_count;
    count.append(b, c.task_count === 1 ? ' task' : ' tasks');
    info.append(title, count);
    top.append(icon, info);

    const actions = document.createElement('div');
    actions.className = 'category-actions';

    const editBtn = document.createElement('button');
    editBtn.type = 'button';
    editBtn.className = 'btn btn-edit';
    editBtn.textContent = 'Edit';
    editBtn.addEventListener('click', () => openEdit(c));

    const delBtn = document.createElement('button');
    delBtn.type = 'button';
    delBtn.className = 'btn btn-delete';
    delBtn.textContent = 'Delete';
    delBtn.addEventListener('click', () => openDelete(c));

    actions.append(editBtn, delBtn);
    card.append(top, actions);
    return card;
  }

  function renderSuggestions() {
    const missing = SUGGESTED.filter((s) => !isDuplicate(s));
    els.chips.replaceChildren();
    missing.forEach((s) => {
      const chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'chip';
      chip.textContent = '+ ' + s;
      chip.addEventListener('click', () => addCategory(s));
      els.chips.appendChild(chip);
    });
    els.suggestions.hidden = missing.length === 0;
  }

  async function load() {
    try {
      const res = await api.list();
      categories = res.data;
      render();
    } catch (err) {
      els.loading.textContent = err.message;
      toast(err.message, 'error');
    }
  }

  async function addCategory(rawName) {
    const { name, error } = validateName(rawName);
    if (error) return showFieldError(els.name, els.addError, error);
    if (isDuplicate(name)) return showFieldError(els.name, els.addError, 'You already have a category with this name.');

    showFieldError(els.name, els.addError, '');
    els.addBtn.disabled = true;
    try {
      const res = await api.create(name);
      categories.push(res.data);
      categories.sort((a, b) => a.name.localeCompare(b.name));
      els.name.value = '';
      render();
      toast(res.message);
    } catch (err) {
      showFieldError(els.name, els.addError, err.message);
    } finally {
      els.addBtn.disabled = false;
    }
  }

  function openEdit(c) {
    els.editId.value = c.id;
    els.editName.value = c.name;
    showFieldError(els.editName, els.editError, '');
    els.editDialog.showModal();
    els.editName.select();
  }

  async function saveEdit() {
    const id = Number(els.editId.value);
    const { name, error } = validateName(els.editName.value);
    if (error) return showFieldError(els.editName, els.editError, error);
    if (isDuplicate(name, id)) return showFieldError(els.editName, els.editError, 'You already have a category with this name.');

    try {
      const res = await api.update(id, name);
      const target = categories.find((c) => c.id === id);
      if (target) target.name = res.data.name;
      categories.sort((a, b) => a.name.localeCompare(b.name));
      els.editDialog.close();
      render();
      toast(res.message);
    } catch (err) {
      showFieldError(els.editName, els.editError, err.message);
    }
  }

  function openDelete(c) {
    els.deleteId.value = c.id;
    els.deleteMessage.textContent = c.task_count > 0
      ? `"${c.name}" contains ${c.task_count} task(s). The tasks will NOT be deleted, they will just become uncategorized.`
      : `Are you sure you want to delete "${c.name}"?`;
    els.deleteDialog.showModal();
  }

  async function confirmDelete() {
    const id = Number(els.deleteId.value);
    try {
      const res = await api.remove(id);
      categories = categories.filter((c) => c.id !== id);
      els.deleteDialog.close();
      render();
      toast(res.message);
    } catch (err) {
      els.deleteDialog.close();
      toast(err.message, 'error');
    }
  }

  els.addForm.addEventListener('submit', (e) => { e.preventDefault(); addCategory(els.name.value); });
  els.name.addEventListener('input', () => showFieldError(els.name, els.addError, ''));

  els.editForm.addEventListener('submit', (e) => { e.preventDefault(); saveEdit(); });
  els.editName.addEventListener('input', () => showFieldError(els.editName, els.editError, ''));
  els.editCancel.addEventListener('click', () => els.editDialog.close());

  els.deleteForm.addEventListener('submit', (e) => { e.preventDefault(); confirmDelete(); });
  els.deleteCancel.addEventListener('click', () => els.deleteDialog.close());

  els.search.addEventListener('input', render);

  load();
})();
