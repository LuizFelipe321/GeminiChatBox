const form = document.getElementById('form');
const input = document.getElementById('input');
const messages = document.getElementById('messages');

function appendMessage(text, who='ai'){
  const div = document.createElement('div');
  div.className = 'msg ' + (who === 'user' ? 'user' : 'ai');
  div.textContent = text;
  messages.appendChild(div);
  messages.scrollTop = messages.scrollHeight;
}

function appendTyping(){
  const div = document.createElement('div');
  div.className = 'msg ai typing';
  div.id = 'typing';
  div.textContent = 'Digitando...';
  messages.appendChild(div);
  messages.scrollTop = messages.scrollHeight;
}

function removeTyping(){
  const t = document.getElementById('typing');
  if(t) t.remove();
}

form.addEventListener('submit', async (e) => {
  e.preventDefault();
  const text = input.value.trim();
  if(!text) return;
  appendMessage(text, 'user');
  input.value = '';
  appendTyping();

  try {
    const resp = await fetch('chat.php', {
      method:'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({message: text})
    });

    if(!resp.ok){
      throw new Error(`Erro na requisição: ${resp.status}`);
    }

    const data = await resp.json();
    removeTyping();

    if(data.error){
      appendMessage('Erro: ' + data.error, 'ai');
    } else {
      // espera que o PHP retorne { reply: "..." }
      appendMessage(data.reply ?? 'Resposta vazia', 'ai');
    }
  } catch(err){
    removeTyping();
    appendMessage('Falha: ' + err.message, 'ai');
  }
});
