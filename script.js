// Client-side: fill form when user clicks Register on an event card
document.addEventListener('DOMContentLoaded', function(){
  const msgBox = document.getElementById('msg');
  const formTitle = document.getElementById('form-title');
  const eventInput = document.getElementById('event_id');
  const registerSection = document.getElementById('register-section');

  const setSelection = (btn) => {
    const id = btn.dataset.eventid;
    const title = btn.dataset.title;
    eventInput.value = id;
    formTitle.innerText = 'Register for: ' + title;
    document.querySelectorAll('.event-card').forEach(c => c.removeAttribute('data-selected'));
    btn.closest('.event-card')?.setAttribute('data-selected', 'true');
    if (msgBox) { msgBox.textContent = ''; msgBox.className = ''; }
  };

  document.querySelectorAll('.open-register').forEach(btn=>{
    btn.addEventListener('click', ()=> {
      setSelection(btn);
      window.scrollTo({ top: registerSection.offsetTop, behavior: 'smooth' });
    });
  });

  // Prefill first event if none selected
  if (!eventInput.value) {
    const firstBtn = document.querySelector('.open-register');
    if (firstBtn) setSelection(firstBtn);
  }

  // Basic client-side validation
  const form = document.getElementById('regForm');
  form.addEventListener('submit', function(e){
    const email = document.getElementById('email').value.trim();
    const name = document.getElementById('name').value.trim();
    if (!eventInput.value) {
      e.preventDefault();
      msgBox.textContent = 'Please pick an event before submitting.';
      msgBox.className = 'msg error';
      registerSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
      return;
    }
    if (!name || !email) {
      e.preventDefault();
      msgBox.textContent = 'Name and email are required.';
      msgBox.className = 'msg error';
    }
  });

  // Highlight newly registered event card when arriving with ?success
  const params = new URLSearchParams(window.location.search);
  if (params.get('success')) {
    const card = document.querySelector('.event-card[data-highlight="true"]');
    if (card) {
      card.scrollIntoView({ behavior: 'smooth', block: 'center' });
      card.classList.add('flash');
      setTimeout(()=> card.classList.remove('flash'), 1800);
    }
  }
});
