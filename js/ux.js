(function() {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  function injectGlobalStyles() {
    var css = '' +
      'html{scroll-behavior:smooth}' +
      'a:focus, button:focus, input:focus, select:focus, textarea:focus{outline:2px solid #2c6ed5; outline-offset:2px}' +
      '#ux-back-to-top{position:fixed;right:16px;bottom:16px;z-index:9999;display:none;padding:10px 12px;border-radius:24px;background:#2c6ed5;color:#fff;border:none;box-shadow:0 2px 8px rgba(0,0,0,0.2);cursor:pointer}' +
      '#ux-back-to-top:focus{outline:2px solid #fff; outline-offset:2px}' +
      '.ux-table-tools{margin:8px 0;display:flex;justify-content:flex-end}' +
      '.ux-table-tools input[type="search"]{max-width:260px;width:100%;padding:8px 10px;border:1px solid #ccc;border-radius:6px}' +
      '.ux-table-wrapper{overflow:auto;max-width:100%}' +
      'table.ux-sticky-headers tr:first-child th{position:sticky;top:0;background:#4CAF50;color:#fff;z-index:2}';
    var style = document.createElement('style');
    style.type = 'text/css';
    style.appendChild(document.createTextNode(css));
    document.head.appendChild(style);
  }

  function initBackToTop() {
    var btn = document.createElement('button');
    btn.id = 'ux-back-to-top';
    btn.setAttribute('aria-label', 'Back to top');
    btn.title = 'Back to top';
    btn.textContent = '↑';
    document.body.appendChild(btn);

    function onScroll() {
      if (window.scrollY > 400) btn.style.display = 'block';
      else btn.style.display = 'none';
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    btn.addEventListener('click', function() {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    onScroll();
  }

  function wrapTablesAndEnableSticky() {
    var tables = Array.prototype.slice.call(document.querySelectorAll('table'));
    tables.forEach(function(table) {
      if (!table.parentElement || !table.parentElement.classList || table.parentElement.classList.contains('ux-table-wrapper')) {
        // already wrapped
      } else {
        var wrapper = document.createElement('div');
        wrapper.className = 'ux-table-wrapper';
        table.parentNode.insertBefore(wrapper, table);
        wrapper.appendChild(table);
      }
      table.classList.add('ux-sticky-headers');
    });
  }

  function addTableFilters() {
    var tables = Array.prototype.slice.call(document.querySelectorAll('table'));
    tables.forEach(function(table) {
      var hasHeader = table.querySelector('th') !== null;
      var rows = table.querySelectorAll('tr');
      if (!hasHeader || rows.length < 3) return;
      if (table.previousElementSibling && table.previousElementSibling.classList && table.previousElementSibling.classList.contains('ux-table-tools')) return;

      var tools = document.createElement('div');
      tools.className = 'ux-table-tools';
      var input = document.createElement('input');
      input.type = 'search';
      input.placeholder = 'Filter table...';
      input.setAttribute('aria-label', 'Filter table');
      tools.appendChild(input);
      table.parentNode.insertBefore(tools, table);

      input.addEventListener('input', function() {
        var query = input.value.trim().toLowerCase();
        var trs = Array.prototype.slice.call(table.querySelectorAll('tr'));
        trs.forEach(function(tr, idx) {
          if (idx === 0) { tr.style.display = ''; return; }
          var text = tr.innerText.toLowerCase();
          tr.style.display = text.indexOf(query) !== -1 ? '' : 'none';
        });
      });
    });
  }

  ready(function() {
    injectGlobalStyles();
    wrapTablesAndEnableSticky();
    addTableFilters();
    initBackToTop();
  });
})(); 