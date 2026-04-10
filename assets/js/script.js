document.addEventListener('DOMContentLoaded', function(events){
  const form = document.getElementById('registration-form');
  const responseMessage =document.getElementById('response-message');
  form.addEventListener('submit', function(e){
    e.preventDefault();
    responseMessage.innerHTML = '';
    const password = form.querySelector('[name="password"]').value;
    const confirm = form.querySelector('[name="password_confirm"]').value;
    if (password !== confirm) {
      responseMessage.innerHTML = '<div class="alert alert-warning">Пароли не совпадают!</div>';
      return;
    }
    const formData = new FormData(form);
    fetch('handler.php', {
      method: 'POST',
      body: formData
    })
    .then(response => {
      if (!response.ok) throw new Error ('Ошибка Сервера'); 
      return response.json();
    })
    .then(data => {
      if (data.status === 'success') {
        form.classList.add('d-none');
        responseMessage.innerHTML = `<div class= "alert alert-success">${data.message}</div>`;
      } else {
        responseMessage.innerHTML = `<div class= "alert alert-danger">${data.message}</div>`;
      }
    })
    .catch(error =>{
      responseMessage.innerHTML = `<div class= "alert alert-danger">Произошла ошибка: ${error.message}</div>`;
    })
  })
})