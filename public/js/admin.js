document.addEventListener('DOMContentLoaded', function () {
  initDeleteDialog();
  initPasswordToggle();
  initAlerts();
});

function initDeleteDialog() {
  var dialog = document.getElementById('delete-dialog');
  if (!dialog) {
    return;
  }

  var form = document.getElementById('delete-form');
  var name = document.getElementById('delete-name');
  var cancel = document.getElementById('delete-cancel');
  var triggers = document.querySelectorAll('[data-delete-url]');

  triggers.forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      form.setAttribute('action', trigger.getAttribute('data-delete-url'));
      name.textContent = trigger.getAttribute('data-delete-name');
      dialog.showModal();
    });
  });

  cancel.addEventListener('click', function () {
    dialog.close();
  });

  dialog.addEventListener('click', function (event) {
    if (event.target === dialog) {
      dialog.close();
    }
  });
}

function initPasswordToggle() {
  var toggles = document.querySelectorAll('[data-password-toggle]');

  toggles.forEach(function (toggle) {
    var input = document.getElementById(toggle.getAttribute('aria-controls'));
    if (!input) {
      return;
    }

    toggle.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      toggle.textContent = show ? 'Sembunyikan' : 'Tampilkan';
      toggle.setAttribute('aria-pressed', String(show));
    });
  });
}

function initAlerts() {
  var alerts = document.querySelectorAll('[data-alert="success"]');

  alerts.forEach(function (alertBox) {
    setTimeout(function () {
      alertBox.hidden = true;
    }, 5000);
  });
}
