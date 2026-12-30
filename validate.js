$(document).ready(function () {
  $('#regForm').on('submit', function (e) {
    let valid = true;
    $('.error').hide();

    if ($('#fullname').val().trim().length < 3) {
      $('#nameError').show();
      valid = false;
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test($('#email').val().trim())) {
      $('#emailError').show();
      valid = false;
    }

    const phoneRegex = /^[0-9]{10}$/;
    if (!phoneRegex.test($('#phone').val().trim())) {
      $('#phoneError').show();
      valid = false;
    }

    if (!valid) {
      e.preventDefault();
    }
  });
});