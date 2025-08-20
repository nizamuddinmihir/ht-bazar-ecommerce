 document.addEventListener('DOMContentLoaded', function () {
    const dropdownToggles = document.querySelectorAll('.navbar-nav .dropdown-toggle');

    dropdownToggles.forEach(function (toggle) {
      toggle.addEventListener('click', function (e) {
        if (window.innerWidth < 992) {
          e.preventDefault();

          const parent = this.parentElement;
          const dropdownMenu = this.nextElementSibling;

          if (parent.classList.contains('show')) {
            parent.classList.remove('show');
            dropdownMenu.classList.remove('show');
          } else {
            // Close other open dropdowns
            document.querySelectorAll('.navbar-nav .dropdown.show').forEach(function (openDropdown) {
              openDropdown.classList.remove('show');
              openDropdown.querySelector('.dropdown-menu').classList.remove('show');
            });

            parent.classList.add('show');
            dropdownMenu.classList.add('show');
          }
        }
      });
    });
  });



  

   (function() {
  const categoriesBtn = document.getElementById('categories');
  const mobileNav = document.getElementById('mobileNavCategories');
  const overlay = mobileNav.querySelector('.menu-overlay');
  const closeBtn = mobileNav.querySelector('.close-btn');
  const accordions = mobileNav.querySelectorAll('.accordion-toggle');

  // Open menu
  categoriesBtn.addEventListener('click', () => {
    mobileNav.classList.add('active');
    mobileNav.setAttribute('aria-hidden', 'false');
  });

  // Close menu function
  function closeMenu() {
    mobileNav.classList.remove('active');
    mobileNav.setAttribute('aria-hidden', 'true');
    // Close all accordions when menu closes
    accordions.forEach(acc => {
      acc.setAttribute('aria-expanded', 'false');
      const sublist = acc.nextElementSibling;
      if (sublist) sublist.hidden = true;
      toggleIcons(acc, false);
    });
  }

  // Close menu on overlay click or close button click
  overlay.addEventListener('click', closeMenu);
  closeBtn.addEventListener('click', closeMenu);

  // Accordion toggle logic
  accordions.forEach(acc => {
    acc.addEventListener('click', () => {
      const expanded = acc.getAttribute('aria-expanded') === 'true';
      acc.setAttribute('aria-expanded', String(!expanded));
      const sublist = acc.nextElementSibling;
      if (sublist) sublist.hidden = expanded;

      toggleIcons(acc, !expanded);
    });

    // Allow keyboard toggle (Enter/Space)
    acc.addEventListener('keydown', e => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        acc.click();
      }
    });
  });

  function toggleIcons(acc, expanded) {
    const plus = acc.querySelector('.icon.plus');
    const minus = acc.querySelector('.icon.minus');
    if (expanded) {
      plus.style.display = 'none';
      minus.style.display = 'inline-block';
    } else {
      plus.style.display = 'inline-block';
      minus.style.display = 'none';
    }
  }
})();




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








document.querySelectorAll(".accordion-toggle-btn").forEach((toggle) => {
  toggle.addEventListener("click", function () {
    const item = this.closest(".faq-accordion-item");
    const content = item.querySelector(".faq-accordion-item-content");
    const allItems = document.querySelectorAll(".faq-accordion-item");

    allItems.forEach((el) => {
      const elContent = el.querySelector(".faq-accordion-item-content");
      const plusIcon = el.querySelector(".plus-icon");
      const minusIcon = el.querySelector(".minus-icon");

      if (el !== item) {
        el.classList.remove("active");
        elContent.style.maxHeight = null;
        plusIcon.classList.remove("d-none");
        minusIcon.classList.add("d-none");
      }
    });

    item.classList.toggle("active");

    if (item.classList.contains("active")) {
      content.style.maxHeight = content.scrollHeight + "px";
      item.querySelector(".plus-icon").classList.add("d-none");
      item.querySelector(".minus-icon").classList.remove("d-none");
    } else {
      content.style.maxHeight = null;
      item.querySelector(".plus-icon").classList.remove("d-none");
      item.querySelector(".minus-icon").classList.add("d-none");
    }
  });
});

// Initial first accordion open
window.addEventListener("load", function () {
  const firstItem = document.querySelector(".faq-accordion-item.active");
  if (firstItem) {
    const content = firstItem.querySelector(".faq-accordion-item-content");
    content.style.maxHeight = content.scrollHeight + "px";
  }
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


