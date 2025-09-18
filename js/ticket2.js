const container = document.querySelector('.container');
const seats = document.querySelector('.row.seat:not(.sold)');
const count = document.getElementById('count');
const total= document.getElementById('total');
const movieSelect = document.getElementById('movie');

let ticketPrice = +movieSelect.value;

container.addEventListener('click', (e) =>{
    if(
        e.target.classList.contains('seat') &&
        !e.target.classList.contains('sold'))
        console.log(e.target);
    
    });
