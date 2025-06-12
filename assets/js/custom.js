

           
$(document).ready(function(){
    $(".ranking-carousel").owlCarousel({
        loop: true,
        margin: 20,
        autoplay: true,
        autoplayTimeout: 3000,
        autoplayHoverPause: true,
        responsive:{
            0:{
                items: 1
            },
            768:{
                items: 2
            },
            992:{
                items: 3
            },
            1200:{
                items: 4
            }
        }
    });
});




// counter code js
const counters = document.querySelectorAll('.counter');

  const runCounter = (counter) => {
    const target = +counter.getAttribute('data-target');
    const speed = 200;
    const increment = target / speed;

    const update = () => {
      const current = +counter.innerText;
      if (current < target) {
        counter.innerText = Math.ceil(current + increment);
        setTimeout(update, 10);
      } else {
        counter.innerText = target.toLocaleString();
      }
    };
    update();
  };

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        runCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 1.0 });

  counters.forEach(counter => {
    observer.observe(counter);
  });


  const canvas = document.getElementById('counter-bg');
const ctx = canvas.getContext('2d');
let width, height;
let particles = [];

function resizeCanvas() {
  width = canvas.width = window.innerWidth;
  height = canvas.height = document.querySelector('.counter-section').offsetHeight;
}

window.addEventListener('resize', resizeCanvas);
resizeCanvas();

class Particle {
  constructor() {
    this.reset();
  }

  reset() {
    this.x = Math.random() * width;
    this.y = Math.random() * height;
    this.radius = Math.random() * 2 + 1;
    this.alpha = Math.random();
    this.dx = Math.random() * 0.5 - 0.25;
    this.dy = Math.random() * 0.5 - 0.25;
  }

  update() {
    this.x += this.dx;
    this.y += this.dy;

    if (this.x < 0 || this.x > width || this.y < 0 || this.y > height) {
      this.reset();
    }
  }

  draw() {
    ctx.beginPath();
    ctx.globalAlpha = this.alpha;
    ctx.fillStyle = '#ffffff';
    ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
    ctx.fill();
  }
}

function initParticles(count = 100) {
  particles = [];
  for (let i = 0; i < count; i++) {
    particles.push(new Particle());
  }
}

function animate() {
  ctx.clearRect(0, 0, width, height);
  particles.forEach(p => {
    p.update();
    p.draw();
  });
  requestAnimationFrame(animate);
}

initParticles();
animate();


 // Simple AOS (Animate On Scroll) implementation
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('[data-aos]');
            
            function checkIfInView() {
                animatedElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;
                    
                    if (elementTop < window.innerHeight - elementVisible) {
                        element.classList.add('aos-animate');
                    } else {
                        element.classList.remove('aos-animate');
                    }
                });
            }
            
            // Initialize animations
            setTimeout(checkIfInView, 100);
            
            // Add event listener for scroll
            window.addEventListener('scroll', checkIfInView);
        });


//////// Institution Selection search ///////
        function goToInstitution() {
        const select = document.getElementById('institutionSelect');
        const url = select.value;
        if (url) {
            window.open(url, '_blank'); 
        } else {
            alert("Please select an institution.");
        }
    }


    //////// Institution Selection search ///////

//// acadmic page sticky sidebar  start ////


 window.addEventListener('scroll', function () {
    const sidebar = document.querySelector('.sticky-sidebar');
    const parent = sidebar.parentElement; // .col-lg-4
    const parentRect = parent.getBoundingClientRect();
    const sidebarRect = sidebar.getBoundingClientRect();

    const stopPoint = parentRect.bottom - sidebarRect.height;

    if (stopPoint <= 100) {
      sidebar.style.position = 'absolute';
      sidebar.style.top = (parent.offsetHeight - sidebar.offsetHeight) + 'px';
    } else {
      sidebar.style.position = 'sticky';
      sidebar.style.top = '100px'; // same as in CSS
    }
  });


  //// acadmic page sticky sidebar  end ////





  