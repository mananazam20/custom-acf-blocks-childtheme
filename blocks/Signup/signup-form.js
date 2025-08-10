document.addEventListener('DOMContentLoaded', function(){
  const form = document.querySelector('.signup__form');
  if(form){
    form.addEventListener('submit', function(e){
      e.preventDefault();
      alert('Thanks! This is a demo form — no data was sent.');
    });
  }
});
