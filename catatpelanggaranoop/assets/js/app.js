document.addEventListener('DOMContentLoaded',function(){
 document.querySelectorAll('[data-confirm]').forEach(function(el){el.addEventListener('click',function(ev){if(!confirm(el.getAttribute('data-confirm')||'Yakin ingin melanjutkan?'))ev.preventDefault();});});
});