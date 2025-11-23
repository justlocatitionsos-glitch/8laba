function chatSend(e){
  e.preventDefault();
  const form = e.target;
  const name = form.name.value.trim();
  const text = form.text.value.trim();
  if(!name || !text) return;

  const box = document.getElementById('chatBox');
  const p = document.createElement('p');
  p.className = 'm-2';
  p.textContent = name + ': ' + text;
  box.appendChild(p);
  box.scrollTop = box.scrollHeight;

  form.reset();
}
