// Card Animation

document.querySelectorAll('.product-card')
.forEach(card=>{

card.addEventListener(
'mouseenter',
()=>{
card.style.transform='translateY(-8px)';
}
);

card.addEventListener(
'mouseleave',
()=>{
card.style.transform='translateY(0)';
}
);

});

// Navbar Shadow

window.addEventListener('scroll',()=>{

const navbar =
document.querySelector('.navbar');

if(window.scrollY > 20)
{
navbar.style.boxShadow =
'0 5px 20px rgba(0,0,0,.15)';
}
else
{
navbar.style.boxShadow =
'0 4px 15px rgba(0,0,0,.1)';
}

});