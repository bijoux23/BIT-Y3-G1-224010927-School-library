document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.getElementById('menuToggle');
  const sidebar = document.getElementById('sidebar');
  if (toggle && sidebar) toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
      if (!window.confirm(form.dataset.confirm || 'Are you sure?')) event.preventDefault();
    });
  });
  document.querySelectorAll('input[type="date"]').forEach(input => {
    input.addEventListener('change', () => {
      const form = input.closest('form');
      const borrow = form?.querySelector('[name="borrow_date"]');
      const due = form?.querySelector('[name="due_date"]');
      if (borrow && due && due.value && due.value < borrow.value) due.setCustomValidity('Due date must not be before borrow date.');
      else if (due) due.setCustomValidity('');
    });
  });
});
