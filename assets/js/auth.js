// Ẩn/hiện mật khẩu
document.querySelectorAll('.toggle-password').forEach(function (btn) {
  btn.addEventListener('click', function () {
    var input = document.getElementById(btn.dataset.target);
    var icon = btn.querySelector('i');
    var show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.classList.toggle('fa-eye-slash', !show);
    icon.classList.toggle('fa-eye', show);
  });
});

// Kiểm tra xác nhận mật khẩu
var registerForm = document.getElementById('registerForm');
if (registerForm) {
  registerForm.addEventListener('submit', function (e) {
    var pw = document.getElementById('password');
    var cf = document.getElementById('confirm_password');
    if (pw.value !== cf.value) {
      e.preventDefault();
      cf.setCustomValidity('Mật khẩu xác nhận không khớp.');
      cf.reportValidity();
    }
  });
  document.getElementById('confirm_password').addEventListener('input', function () {
    this.setCustomValidity('');
  });
}