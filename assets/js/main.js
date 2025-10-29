// Plug & Play Accessories - Basic JS

// Toggle mobile navigation menu
const navToggle = document.createElement('button');
navToggle.innerText = '☰';
navToggle.classList.add('nav-toggle');
document.querySelector('header').prepend(navToggle);

const nav = document.querySelector('header nav');
navToggle.addEventListener('click', () => {
  nav.classList.toggle('open');
});

// Highlight buttons on click
document.querySelectorAll('.btn').forEach(btn => {
  btn.addEventListener('click', () => {
    btn.classList.add('clicked');
    setTimeout(() => btn.classList.remove('clicked'), 200);
  });
});
