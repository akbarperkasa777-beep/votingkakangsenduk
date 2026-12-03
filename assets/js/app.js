document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm)){e.preventDefault();}}));
document.querySelectorAll('form[data-confirm-submit]').forEach(form=>form.addEventListener('submit',e=>{if(!confirm(form.dataset.confirmSubmit))e.preventDefault();}));
