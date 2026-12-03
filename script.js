$(function () {
  var $form = $('#regForm');
  var $result = $('#result');

  function setError($field, msg) {
    $field.addClass('invalid').find('.err').text(msg);
  }

  function validate() {
    var ok = true;
    $('.field').removeClass('invalid').find('.err').text('');

    var name = $.trim($('#name').val());
    if (!/^[A-Za-z .]{3,50}$/.test(name)) {
      setError($('#name').closest('.field'), 'Enter your name (letters only, 3–50 characters).'); ok = false;
    }
    var usn = $.trim($('#usn').val()).toUpperCase();
    if (!/^[0-9][A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}$/.test(usn)) {
      setError($('#usn').closest('.field'), 'Enter a valid USN, like 4VP24CS094.'); ok = false;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($.trim($('#email').val()))) {
      setError($('#email').closest('.field'), 'Enter a valid email address.'); ok = false;
    }
    if (!/^[6-9][0-9]{9}$/.test($.trim($('#phone').val()))) {
      setError($('#phone').closest('.field'), 'Enter a 10-digit mobile number starting with 6–9.'); ok = false;
    }
    var dob = $('#dob').val();
    if (!dob || new Date(dob) >= new Date()) {
      setError($('#dob').closest('.field'), 'Choose a valid date of birth.'); ok = false;
    }
    if (!$('#course').val()) {
      setError($('#course').closest('.field'), 'Select a course.'); ok = false;
    }
    if (!$('input[name=gender]:checked').length) {
      setError($('input[name=gender]').first().closest('.field'), 'Select a gender.'); ok = false;
    }
    if (!$('input[name="interests[]"]:checked').length) {
      setError($('input[name="interests[]"]').first().closest('.field'), 'Pick at least one interest.'); ok = false;
    }
    if ($.trim($('#address').val()).length < 10) {
      setError($('#address').closest('.field'), 'Enter your full address (at least 10 characters).'); ok = false;
    }
    return ok;
  }

  $form.on('submit', function (e) {
    e.preventDefault();
    if (!validate()) {
      $('.field.invalid').first().find('input,select,textarea').first().focus();
      return;
    }
    var $btn = $('#submitBtn').prop('disabled', true).text('Registering…');

    $.ajax({
      url: 'submit.php',
      method: 'POST',
      data: $form.serialize(),
      dataType: 'html'
    }).done(function (html) {
      $result.removeClass('error').html(html).prop('hidden', false);
      $('html, body').animate({ scrollTop: $result.offset().top - 12 }, 400);
    }).fail(function (xhr) {
      var msg = xhr.responseText || '<h2>Registration failed</h2><p>Could not reach the server. Check your connection and try again.</p>';
      $result.addClass('error').html(msg).prop('hidden', false);
    }).always(function () {
      $btn.prop('disabled', false).text('Register');
    });
  });

  $form.on('reset', function () {
    $('.field').removeClass('invalid').find('.err').text('');
    $result.prop('hidden', true).empty();
  });

  $result.on('click', '#printBtn', function () { window.print(); });
});
