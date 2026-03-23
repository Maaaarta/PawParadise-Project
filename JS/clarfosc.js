document.addEventListener('DOMContentLoaded', function() {
    const toggleButton = document.getElementById('darkmode');
    const body = document.body;
  
    // Verificar si hay una preferencia guardada
    if (localStorage.getItem('theme') === 'dark') {
      body.classList.add('dark-mode');
      toggleButton.textContent = 'Light Mode';
    }
  
    toggleButton.addEventListener('click', function() {
      body.classList.toggle('dark-mode');
  
      // Guardar la preferencia en localStorage
      if (body.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
        toggleButton.textContent = 'Light Mode';
      } else {
        localStorage.setItem('theme', 'light');
        toggleButton.textContent = 'Dark Mode';
      }
    });
  });
  