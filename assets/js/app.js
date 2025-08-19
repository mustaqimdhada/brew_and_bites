(function(){
  const toast = document.createElement('div');
  toast.className = 'toast';
  document.body.appendChild(toast);
  function showToast(msg){ toast.textContent = msg; toast.classList.add('show'); setTimeout(()=>toast.classList.remove('show'), 1800); }
  window.showToast = showToast;

  // Example: bind to forms with data-toast on submit success
  document.addEventListener('submit', function(e){
    const form = e.target;
    if(form.matches('[data-toast]')){ setTimeout(()=> showToast(form.getAttribute('data-toast') || 'Saved'), 150); }
  });

  // Quantity buttons (if present)
  document.addEventListener('click', function(e){
    if(e.target.matches('[data-qty]')){
      const input = document.querySelector(e.target.getAttribute('data-qty'));
      if(!input) return;
      const step = e.target.dataset.step === 'inc' ? 1 : -1;
      const val = Math.max(1, (parseInt(input.value||'1',10) + step));
      input.value = val;
    }
  });

})();
