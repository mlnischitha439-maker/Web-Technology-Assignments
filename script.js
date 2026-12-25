$(function () {
  // Animated counters
  $('[data-count]').each(function () {
    var $el = $(this), target = +$el.data('count');
    $({ n: 0 }).animate({ n: target }, { duration: 1800, step: function (v) { $el.text(Math.floor(v)); } });
  });

  // Job search + category filter
  var cat = 'all';
  function filterJobs() {
    var q = $('#search').val().toLowerCase().trim(), shown = 0;
    $('#jobGrid .card').each(function () {
      var ok = (cat === 'all' || $(this).data('cat') === cat) && $(this).text().toLowerCase().indexOf(q) > -1;
      $(this).toggle(ok); if (ok) shown++;
    });
    $('#noResult').prop('hidden', shown > 0);
  }
  $('#search').on('input', filterJobs);
  $('.chip').on('click', function () {
    $('.chip').removeClass('active'); $(this).addClass('active');
    cat = $(this).data('cat'); filterJobs();
  });

  // Form validation
  var rules = {
    name: [/^[A-Za-z][A-Za-z .]{2,49}$/, 'Enter a valid name (letters only, min 3 characters)'],
    usn: [/^[1-4][A-Za-z]{2}\d{2}[A-Za-z]{2}\d{3}$/, 'Enter a valid USN, e.g. 1RV21CS001'],
    email: [/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/, 'Enter a valid email address'],
    phone: [/^[6-9]\d{9}$/, 'Enter a 10-digit mobile number starting with 6-9'],
    department: [/.+/, 'Please select a department'],
    semester: [/.+/, 'Please select a semester'],
    category: [/.+/, 'Please select a job category'],
    address: [/^[\s\S]{10,200}$/, 'Address must be 10–200 characters']
  };
  function check(id) {
    var $f = $('#' + id), $w = $f.closest('.field'), r = rules[id], ok = r[0].test($.trim($f.val()));
    $w.toggleClass('error', !ok).toggleClass('ok', ok);
    $w.find('small').text(ok ? '' : r[1]);
    return ok;
  }
  $('#regForm').on('input change blur', 'input,select,textarea', function () { check(this.id); });
  $('#regForm').on('submit', function (e) {
    var valid = true;
    $.each(rules, function (id) { if (!check(id)) valid = false; });
    if (!valid) { e.preventDefault(); $('.field.error').first().find(':input').focus(); }
  });
});
