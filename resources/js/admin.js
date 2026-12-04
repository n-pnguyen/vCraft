// Khu Admin (/quan-tri): Bootstrap 5 + jQuery (GT 5.2.1, 5.3.1)
import $ from 'jquery';
import * as bootstrap from 'bootstrap';

// Gán global để view/JS trang dùng $(...) và new bootstrap.Toast(...) (GT 5.3.5)
window.$ = window.jQuery = $;
window.bootstrap = bootstrap;

// Gửi CSRF token cho mọi AJAX của jQuery
$.ajaxSetup({
  headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
});
