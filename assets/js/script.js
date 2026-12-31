// Cart quantity + and - buttons
document.querySelectorAll('[data-step]').forEach(function (button) {
  button.addEventListener('click', function () {
    var input = button.parentElement.querySelector('input');
    if (button.dataset.step === '1') { input.stepUp(); } else { input.stepDown(); }
  });
});
// Ask before deleting
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!confirm(form.dataset.confirm)) { event.preventDefault(); }
  });
});
