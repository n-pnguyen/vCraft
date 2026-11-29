// Khu Admin (/quan-tri): Bootstrap 5 + jQuery
import $ from 'jquery';
import 'bootstrap';

window.$ = window.jQuery = $;

// Gửi CSRF token cho mọi AJAX của jQuery
$.ajaxSetup({
  headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
});
