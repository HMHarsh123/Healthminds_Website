
// countdown start
document.addEventListener("DOMContentLoaded", function () {
    const counters = document.querySelectorAll(".counter-number");

    counters.forEach(counter => {
        counter.innerText = "0+";
        const updateCounter = () => {
            const target = +counter.getAttribute("data-target");
            const current = +counter.innerText.replace("+", "");
            const increment = target / 50;

            if (current < target) {
                counter.innerText = `${Math.ceil(current + increment)}+`;
                setTimeout(updateCounter, 90);
            } else {
                counter.innerText = `${target}+`;
            }
        };
        updateCounter();
    });
});
//countdown stop
document.addEventListener("DOMContentLoaded", function () {
  const carousel = document.getElementById("carousel");
  const dots = document.querySelectorAll(".dot");

  setInterval(() => {
    const cards = Array.from(carousel.children);
    
    // Move the first card to the end to create a carousel effect
    const firstCard = cards[0];
    carousel.appendChild(firstCard);

    // Remove 'center' class from all cards
    cards.forEach(card => card.classList.remove("center"));

    // Assign 'center' to the new middle card
    carousel.children[1].classList.add("center");

    // Update active dot based on the middle card
    dots.forEach(dot => dot.classList.remove("active"));
    const activeIndex = Array.from(carousel.children).indexOf(carousel.children[1]); // Get the index of the middle card
    dots[activeIndex].classList.add("active"); // Update based on index of center card
  }, 6000);
});



