document.addEventListener("DOMContentLoaded", function () {
  const productMenu = document.querySelector(".products-toggle");
  const categoryBar = document.querySelector(".categories");

  if (productMenu && categoryBar) {
    // Show on product hover
    productMenu.addEventListener("mouseenter", () => {
      categoryBar.style.display = "block";
    });

    // Hide when mouse leaves both
    productMenu.addEventListener("mouseleave", () => {
      setTimeout(() => {
        if (!categoryBar.matches(':hover')) {
          categoryBar.style.display = "none";
        }
      }, 200);
    });

    // Keep visible if hovering on category bar
    categoryBar.addEventListener("mouseenter", () => {
      categoryBar.style.display = "block";
    });

    categoryBar.addEventListener("mouseleave", () => {
      categoryBar.style.display = "none";
    });
  }
});




  document.addEventListener("DOMContentLoaded", function () {
    const btns = document.querySelectorAll(".animated-btn");

    btns.forEach(btn => {
      btn.addEventListener("mousemove", function (e) {
        const rect = btn.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;
        btn.style.setProperty('--x', `${x}px`);
        btn.style.setProperty('--y', `${y}px`);
      });
    });
  });









  const newCategorySwiper = new Swiper(".newCategorySlider", {
    slidesPerView: 6,
    spaceBetween: 20,
    breakpoints: {
      0: {
        slidesPerView: 2,
      },
      576: {
        slidesPerView: 3,
      },
      768: {
        slidesPerView: 4,
      },
      992: {
        slidesPerView: 5,
      },
      1200: {
        slidesPerView: 6,
      },
    },
  });






  const newCollectionSlider = new Swiper(".newCollectionSwiper", {
    slidesPerView: 2,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    breakpoints: {
      768: {
        slidesPerView: 3,
      },
      992: {
        slidesPerView: 4,
      }
    }
  });






  const hamMenu = document.querySelector('.ham-menu-wrapper');
  const navLinks = document.querySelector('.navbar-link-wrapper');

  hamMenu.addEventListener('click', () => {
    navLinks.style.display = navLinks.style.display === 'flex' ? 'none' : 'flex';
  });





   document.querySelectorAll(".accordion-toggle-btn").forEach((toggle) => {
  toggle.addEventListener("click", function () {
    const item = this.closest(".faq-accordion-item");
    const content = item.querySelector(".faq-accordion-item-content");
    const allItems = document.querySelectorAll(".faq-accordion-item");

    // Close all others
    allItems.forEach((el) => {
      if (el !== item) {
        el.classList.remove("active");
        el.querySelector(".faq-accordion-item-content").style.maxHeight = null;
      }
    });

    // Toggle current
    item.classList.toggle("active");

    if (item.classList.contains("active")) {
      content.style.maxHeight = content.scrollHeight + "px";
    } else {
      content.style.maxHeight = null;
    }
  });
});







const cartBtn = document.getElementById('cartBtn');
const cartSidebar = document.getElementById('cartSidebar');
const cartOverlay = document.getElementById('cartOverlay');
const closeCartBtn = document.getElementById('closeCartBtn');

// Show cart
cartBtn.addEventListener('click', () => {
  cartSidebar.style.display = 'flex';
  setTimeout(() => cartSidebar.classList.add('active'), 10); // allow transition
  cartOverlay.classList.add('active');
});

// Hide cart
const closeCart = () => {
  cartSidebar.classList.remove('active');
  cartOverlay.classList.remove('active');
  setTimeout(() => {
    cartSidebar.style.display = 'none';
  }, 300); // match transition duration
};

closeCartBtn.addEventListener('click', closeCart);
cartOverlay.addEventListener('click', closeCart);


