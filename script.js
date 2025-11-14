const hamburger = document.getElementById("hamburger");
const navWrapper = document.getElementById("nav-wrapper");


hamburger.addEventListener('click', () => {
  navWrapper.classList.toggle('active');
  hamburger.classList.toggle('active');
});

