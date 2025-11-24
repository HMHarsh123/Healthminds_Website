const dot = document.getElementById('dot');
  const items = document.querySelectorAll('.timeline-item');
  const timeline = document.getElementById('timeline');

  let currentIndex = 0;
  const stepTime = 2000;

  function updateTimelineFocus(index) {
    items.forEach((item, i) => {
      if (i < index) {
        item.classList.add('past');
        item.classList.remove('focus');
      } else if (i === index) {
        item.classList.remove('past');
        item.classList.add('focus');
      } else {
        item.classList.remove('past');
        item.classList.remove('focus');
      }
    });
  }

  function animateDot() {
    const interval = setInterval(() => {
      if (currentIndex < items.length) {
        const item = items[currentIndex];
        const dotTop = item.offsetTop + item.clientHeight / 4;
        dot.style.top = `${dotTop}px`;
        updateTimelineFocus(currentIndex);
        currentIndex++;
      } else {
        clearInterval(interval);
      }
    }, stepTime);
  }

  window.onload = animateDot;