const button_dark = document.querySelector(".button");
const body = document.body;
button_dark.addEventListener("click",()=>{
    body.classList.toggle("dark_mode");
});
const menu_burg = document.querySelector(".menu_button");
const menu_head = document.querySelector(".menu_header");
menu_burg.addEventListener("click",()=>{
    menu_head.classList.toggle("active")
});
//Slider des cartes
const swiperCartes = new Swiper('.swiper-cartes', {
  loop: true,
  slidesPerView: 3, 
  slidesPerGroup: 3,
  spaceBetween: 20,
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
});

// Slider des citations
const swiperCitations = new Swiper('.swiper-citations', {
  loop: true,
  slidesPerView: 3,
  slidesPerGroup: 3,
  navigation: {
    nextEl: '.swiper-button-next',
    prevEl: '.swiper-button-prev',
  },
});

const lightbox = GLightbox({
    selector: '.glightbox',
    loop: true,         
});