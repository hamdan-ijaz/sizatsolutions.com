document.addEventListener('DOMContentLoaded', function () {
  var toggle = document.querySelector('.nav-toggle');
  var nav = document.querySelector('.main-nav');
  if (toggle && nav) {
    toggle.addEventListener('click', function () {
      nav.classList.toggle('open');
    });
  }

  var filters = document.querySelectorAll('.specialty-filters button');
  filters.forEach(function (btn) {
    btn.addEventListener('click', function () {
      filters.forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
    });
  });

  var faqItems = document.querySelectorAll('.faq-item');
  faqItems.forEach(function (item) {
    var q = item.querySelector('.faq-q');
    if (q) {
      q.addEventListener('click', function () {
        item.classList.toggle('open');
      });
    }
  });

  var reportInput = document.getElementById('medical_report');
  var uploadText = document.getElementById('upload-box-text');
  if (reportInput && uploadText) {
    reportInput.addEventListener('change', function () {
      uploadText.textContent = reportInput.files.length ? reportInput.files[0].name : 'Click to upload or drag and drop';
    });
  }
});
