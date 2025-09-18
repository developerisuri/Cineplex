const container = document.querySelector('.container');
const seats = document.querySelector('.row.seat:not(.sold)');
const count = document.getElementById('count');
const total= document.getElementById('total');
const movieSelect = document.getElementById('movie');


populateUI();

let ticketPrice = +movieSelect.Value;

function setMovieDate(movieIndex, moviePrice){
    localStorage.setItem("selectedMovieIndex",movieIndex);
    localStorage.setItem("selectedPrice",movieIndex);
}

function updateSelectedCount(){
    const selectedSeats = document.querySelectorAll(".row .seat.selected");

    const seatsIndex = [...selectedSeats].map(seat=>[...seats].indexOf(seat));

    localStorage.setItem("selectedSeats", JSON.stringify(seatsIndex));

    const selectedSeatsCount = selectedSeats.length;

    count.innerText = selectedSeatsCount;
    total.innerText = selectedSeatsCount * ticketPrice;

    setMovieDate(movieSelect.selectedIndex,movieSelect.value);

}

function populateUI(){
    const selectedSeats = JSON.parse(localStorage.getItem("selectedSeats"));

    if(selectedSeats !== undefined && selectedSeats !== null) {
        seats.array.forEach(element => {
            
        });((seat, index) => {
            if(selectedSeats !== undefined && selectedSeats !== null) {
                seat.classList.add("selected");
            }
        });
    }
  const selectedMovieIndex = localStorage.getItem("selectedMovieIndex");

  if(selectedMovieIndex !== null){
    movieSelect.selectedIndex = selectedMovieIndex;

  }
}

movieSelect.addEventListener("change", e =>{
    ticketPrice = +e.target.value;
    setMovieDate(e.target.seatsIndex,e.target.value);
    updateSelectedCount();
})

container.addEventListener('click', e =>{
if(
    e.target.classList.contains('seat') &&
    !e.target.classList.contains('sold'))
    console.log(e.target);

});

