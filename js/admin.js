/* CMS: sidebar toggle, row selection, table filter + sort, delete
   confirmation, demo login fill, image preview. No dependencies. */
(function () {
  'use strict';

  // Sidebar on small screens
  var toggle = document.querySelector('[data-nav-toggle]');
  var side = toggle && document.getElementById(toggle.getAttribute('aria-controls'));
  if (toggle && side) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') !== 'true';
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      side.classList.toggle('is-open', open);
    });
  }

  // Demo login fill
  var demo = document.getElementById('demo-fill');
  if (demo) {
    demo.addEventListener('click', function () {
      document.getElementById('username').value = 'demo';
      document.getElementById('password').value = 'demo1234';
      document.getElementById('password').focus();
    });
  }

  // Row selection: select-all, selected count, bulk buttons
  document.querySelectorAll('[data-select-table]').forEach(function (form) {
    var all = form.querySelector('[data-select-all]');
    var count = form.querySelector('[data-selected-count]');
    var bulk = form.querySelectorAll('[data-needs-selection]');
    function boxes() { return Array.prototype.slice.call(form.querySelectorAll('input[name="chk[]"]')); }
    function visible(b) { return b.closest('tr').style.display !== 'none'; }
    function sync() {
      var list = boxes();
      var picked = list.filter(function (b) { return b.checked; });
      list.forEach(function (b) { b.closest('tr').classList.toggle('is-selected', b.checked); });
      if (all) {
        var vis = list.filter(visible);
        all.checked = vis.length > 0 && vis.every(function (b) { return b.checked; });
        all.indeterminate = picked.length > 0 && !all.checked;
      }
      if (count) count.textContent = picked.length ? picked.length + ' selected' : '';
      bulk.forEach(function (b) { b.disabled = picked.length === 0; });
    }
    if (all) {
      all.addEventListener('change', function () {
        boxes().filter(visible).forEach(function (b) { b.checked = all.checked; });
        sync();
      });
    }
    form.addEventListener('change', function (e) {
      if (e.target.name === 'chk[]') sync();
    });
    form.addEventListener('table:filtered', sync);
    sync();
  });

  // Client-side filter for the rows on the current page
  document.querySelectorAll('[data-filter]').forEach(function (input) {
    var table = document.getElementById(input.getAttribute('data-filter'));
    if (!table) return;
    var tbody = table.tBodies[0];
    var empty = table.querySelector('.table__nomatch');
    function run() {
      var q = input.value.trim().toLowerCase().replace(/\s+/g, ' ');
      var shown = 0;
      Array.prototype.forEach.call(tbody.rows, function (row) {
        if (row.classList.contains('table__nomatch')) return;
        var hit = !q || row.textContent.toLowerCase().replace(/\s+/g, ' ').indexOf(q) !== -1;
        row.style.display = hit ? '' : 'none';
        if (hit) shown++;
      });
      if (empty) empty.hidden = shown !== 0;
      table.dispatchEvent(new CustomEvent('table:filtered', { bubbles: true }));
    }
    input.addEventListener('input', run);
    input.addEventListener('keyup', run);
    if (input.value) run();
  });

  // Sortable columns
  document.querySelectorAll('[data-sort]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var th = btn.closest('th');
      var table = th.closest('table');
      var index = Array.prototype.indexOf.call(th.parentNode.children, th);
      var dir = th.getAttribute('aria-sort') === 'ascending' ? 'descending' : 'ascending';
      table.querySelectorAll('th[aria-sort]').forEach(function (h) { h.removeAttribute('aria-sort'); });
      th.setAttribute('aria-sort', dir);
      var numeric = btn.getAttribute('data-sort') === 'number';
      var tbody = table.tBodies[0];
      var rows = Array.prototype.filter.call(tbody.rows, function (r) { return !r.classList.contains('table__nomatch'); });
      rows.sort(function (a, b) {
        var x = (a.cells[index].getAttribute('data-value') || a.cells[index].textContent).trim();
        var y = (b.cells[index].getAttribute('data-value') || b.cells[index].textContent).trim();
        var r = numeric ? (parseFloat(x) || 0) - (parseFloat(y) || 0) : x.localeCompare(y, undefined, { sensitivity: 'base' });
        return dir === 'ascending' ? r : -r;
      });
      rows.forEach(function (r) { tbody.insertBefore(r, tbody.querySelector('.table__nomatch')); });
    });
  });

  // Delete confirmation: intercept the submit button, confirm in a dialog
  var confirmDialog = document.getElementById('confirm-dialog');
  if (confirmDialog && typeof confirmDialog.showModal === 'function') {
    var pending = null;
    var text = confirmDialog.querySelector('[data-confirm-text]');
    document.addEventListener('click', function (e) {
      var btn = e.target.closest('[data-confirm-delete]');
      if (!btn) return;
      e.preventDefault();
      var form = btn.form;
      var n = form.querySelectorAll('input[name="chk[]"]:checked').length;
      var noun = btn.getAttribute('data-noun') || 'item';
      text.textContent = 'This will permanently delete ' + n + ' ' + noun + (n === 1 ? '' : 's') + '. This cannot be undone.';
      pending = btn;
      confirmDialog.showModal();
    });
    confirmDialog.addEventListener('close', function () {
      var btn = pending;
      pending = null;
      if (confirmDialog.returnValue === 'confirm' && btn) {
        if (btn.form.requestSubmit) btn.form.requestSubmit(btn);
        else { btn.form.action = btn.formAction; btn.form.submit(); }
      } else if (btn) {
        btn.focus();
      }
    });
    confirmDialog.addEventListener('click', function (e) {
      if (e.target === confirmDialog) confirmDialog.close('cancel');
    });
  }

  // Image preview for file inputs
  document.querySelectorAll('[data-preview]').forEach(function (input) {
    var target = document.getElementById(input.getAttribute('data-preview'));
    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file || !target || !/^image\//.test(file.type)) return;
      var url = URL.createObjectURL(file);
      if (target.tagName === 'IMG') {
        target.src = url;
      } else {
        var img = document.createElement('img');
        img.className = 'file-drop__preview';
        img.alt = 'Selected image preview';
        img.id = target.id;
        img.src = url;
        target.replaceWith(img);
        target = img;
      }
    });
  });
})();
