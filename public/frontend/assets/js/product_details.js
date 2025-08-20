const thumbs = document.querySelectorAll('.thumb-img');
const mainImage = document.getElementById('mainImage');
const wrapper = document.querySelector('.main-image-wrapper');

function adjustWrapperHeight() {
  // Get naturalHeight of image (intrinsic height)
  const naturalHeight = mainImage.naturalHeight;
  const displayHeight = naturalHeight > 400 ? 400 : naturalHeight;

  wrapper.style.height = displayHeight + 'px';
}

mainImage.addEventListener('load', () => {
  adjustWrapperHeight();
  mainImage.style.opacity = 1;
});

// Initial setup after page load if image already loaded
if (mainImage.complete) {
  adjustWrapperHeight();
}

thumbs.forEach(img => {
  img.addEventListener('click', () => {
    if (mainImage.src !== img.src) {
      mainImage.style.opacity = 0;
      setTimeout(() => {
        mainImage.src = img.src;
      }, 200);
    }
  });
});





document.addEventListener('DOMContentLoaded', function () {
  const decreaseBtn = document.querySelector('.quantity-decrease');
  const increaseBtn = document.querySelector('.quantity-increase');
  const quantityInput = document.querySelector('.quantity-total');

  decreaseBtn.addEventListener('click', () => {
    let currentVal = parseInt(quantityInput.value);
    if (currentVal > 1) {
      quantityInput.value = currentVal - 1;
    }
  });

  increaseBtn.addEventListener('click', () => {
    let currentVal = parseInt(quantityInput.value);
    quantityInput.value = currentVal + 1;
  });

  quantityInput.addEventListener('input', () => {
    let val = parseInt(quantityInput.value);
    if (isNaN(val) || val < 1) {
      quantityInput.value = 1;
    }
  });
});


