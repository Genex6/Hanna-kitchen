// Slideshow functionality
document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll(".slide");
  const dots = document.querySelectorAll(".dot");
  let currentSlide = 0;
  const slideInterval = 3000; // Change slide every 3 seconds

  // Cart notification variables
  let cartNotificationTimeout = null;

  // Function to show a specific slide
  function showSlide(index) {
    // Remove active class from all slides and dots
    slides.forEach((slide) => slide.classList.remove("active"));
    dots.forEach((dot) => dot.classList.remove("active"));

    // Add active class to current slide and dot
    slides[index].classList.add("active");
    dots[index].classList.add("active");

    currentSlide = index;
  }

  // Function to go to next slide
  function nextSlide() {
    let nextIndex = (currentSlide + 1) % slides.length;
    showSlide(nextIndex);
  }

  // Set up automatic slideshow
  let slideTimer = setInterval(nextSlide, slideInterval);

  // Add click events to dots
  dots.forEach((dot) => {
    dot.addEventListener("click", function () {
      const slideIndex = parseInt(this.getAttribute("data-index"));
      showSlide(slideIndex);

      // Reset the timer when manually changing slides
      clearInterval(slideTimer);
      slideTimer = setInterval(nextSlide, slideInterval);
    });
  });

  // Menu functionality
  const ctaButton = document.querySelector(".cta-button");
  const menuPage = document.querySelector(".menu-page");
  const menuBackdrop = document.querySelector(".menu-backdrop");
  const closeMenu = document.querySelector(".close-menu");

  // Open menu when CTA button is clicked
  ctaButton.addEventListener("click", function () {
    menuPage.classList.add("active");
    menuBackdrop.classList.add("active");
    document.body.style.overflow = "hidden"; // Prevent scrolling
  });

  // Close menu when close button is clicked
  closeMenu.addEventListener("click", function () {
    menuPage.classList.remove("active");
    menuBackdrop.classList.remove("active");
    document.body.style.overflow = "auto"; // Restore scrolling
  });

  // Close menu when backdrop is clicked
  menuBackdrop.addEventListener("click", function () {
    menuPage.classList.remove("active");
    menuBackdrop.classList.remove("active");
    document.body.style.overflow = "auto"; // Restore scrolling
  });

  // Category filtering
  const categoryBtns = document.querySelectorAll(".category-btn");
  const menuItems = document.querySelectorAll(".menu-item");

  categoryBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      // Remove active class from all buttons
      categoryBtns.forEach((b) => b.classList.remove("active"));
      // Add active class to clicked button
      this.classList.add("active");

      const category = this.getAttribute("data-category");

      // Show/hide menu items based on category
      menuItems.forEach((item) => {
        if (
          category === "all" ||
          item.getAttribute("data-category") === category
        ) {
          item.style.display = "block";
        } else {
          item.style.display = "none";
        }
      });
    });
  });

  // Cart functionality
  const cartBtns = document.querySelectorAll(".cart-btn");
  const cartModal = document.querySelector(".cart-modal");
  const closeCart = document.querySelector(".close-cart");
  const addToCartBtns = document.querySelectorAll(".add-to-cart");
  const cartItems = document.querySelector(".cart-items");
  const cartTotal = document.querySelector(".cart-total span:last-child");
  const cartNotification = document.querySelector(".cart-notification");
  let cartCount = 0;
  let cart = [];

  // Open cart modal
  cartBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      cartModal.classList.add("active");
      menuBackdrop.classList.add("active");
      document.body.style.overflow = "hidden";
    });
  });

  // Close cart modal
  closeCart.addEventListener("click", function () {
    cartModal.classList.remove("active");
    menuBackdrop.classList.remove("active");
    document.body.style.overflow = "auto";
  });

  // Add to cart functionality
  addToCartBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      const menuItem = this.closest(".menu-item");
      const itemName = menuItem.querySelector("h3").textContent;
      const itemPrice = parseFloat(
        menuItem.querySelector(".price").textContent.replace("$", "")
      );

      // Check if item already exists in cart
      const existingItem = cart.find((item) => item.name === itemName);

      if (existingItem) {
        existingItem.quantity += 1;
      } else {
        cart.push({
          name: itemName,
          price: itemPrice,
          quantity: 1,
        });
      }

      updateCart();
      showNotification(itemName);
    });
  });

  // Show notification when item is added to cart
  function showNotification(itemName) {
    // Clear any existing timeout
    if (cartNotificationTimeout) {
      clearTimeout(cartNotificationTimeout);
      cartNotificationTimeout = null;
    }

    // Update notification content
    cartNotification.querySelector(
      ".notification-title"
    ).textContent = `${itemName} Added to Cart!`;

    // Show notification
    cartNotification.classList.add("active");

    // Hide notification after 3 seconds
    cartNotificationTimeout = setTimeout(() => {
      cartNotification.classList.remove("active");
      cartNotificationTimeout = null;
    }, 3000);
  }

  // Close notification on click/tap for all devices
  cartNotification.addEventListener("click", function () {
    this.classList.remove("active");
    if (cartNotificationTimeout) {
      clearTimeout(cartNotificationTimeout);
      cartNotificationTimeout = null;
    }
  });

  // Handle page visibility changes - clear notification when user switches tabs
  document.addEventListener("visibilitychange", function () {
    if (document.hidden && cartNotificationTimeout) {
      clearTimeout(cartNotificationTimeout);
      cartNotification.classList.remove("active");
      cartNotificationTimeout = null;
    }
  });

  // Update cart display
  function updateCart() {
    // Update cart count
    cartCount = cart.reduce((total, item) => total + item.quantity, 0);
    document.querySelectorAll(".cart-btn").forEach((btn) => {
      btn.textContent = `Cart (${cartCount})`;
    });

    // Update cart items
    cartItems.innerHTML = "";
    let total = 0;

    cart.forEach((item, index) => {
      total += item.price * item.quantity;

      const cartItem = document.createElement("div");
      cartItem.className = "cart-item";
      cartItem.innerHTML = `
          <div class="item-info">
            <h4>${item.name}</h4>
            <p>$${item.price.toFixed(2)}</p>
          </div>
          <div class="item-quantity">
            <button class="quantity-btn minus" data-index="${index}">-</button>
            <span>${item.quantity}</span>
            <button class="quantity-btn plus" data-index="${index}">+</button>
          </div>
        `;

      cartItems.appendChild(cartItem);
    });

    // Update total
    cartTotal.textContent = `$${total.toFixed(2)}`;

    // Add event listeners to quantity buttons
    document.querySelectorAll(".quantity-btn.minus").forEach((btn) => {
      btn.addEventListener("click", function () {
        const index = parseInt(this.getAttribute("data-index"));
        if (cart[index].quantity > 1) {
          cart[index].quantity -= 1;
        } else {
          cart.splice(index, 1);
        }
        updateCart();
      });
    });

    document.querySelectorAll(".quantity-btn.plus").forEach((btn) => {
      btn.addEventListener("click", function () {
        const index = parseInt(this.getAttribute("data-index"));
        cart[index].quantity += 1;
        updateCart();
      });
    });
  }
});
