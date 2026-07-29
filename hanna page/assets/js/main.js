// Slideshow functionality
document.addEventListener("DOMContentLoaded", function () {
  const slides = document.querySelectorAll(".slide");
  const dots = document.querySelectorAll(".dot");
  let currentSlide = 0;
  const slideInterval = 3000;

  // Cart notification variables
  let cartNotificationTimeout = null;

  // Function to show a specific slide
  function showSlide(index) {
    slides.forEach((slide) => slide.classList.remove("active"));
    dots.forEach((dot) => dot.classList.remove("active"));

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

      clearInterval(slideTimer);
      slideTimer = setInterval(nextSlide, slideInterval);
    });
  });

  // Category filtering
  const categoryBtns = document.querySelectorAll(".category-btn");
  const menuItems = document.querySelectorAll(".menu-item");

  categoryBtns.forEach((btn) => {
    btn.addEventListener("click", function () {
      categoryBtns.forEach((b) => b.classList.remove("active"));
      this.classList.add("active");

      const category = this.getAttribute("data-category");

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
  const cartNotification = document.querySelector(".cart-notification");
  const whatsappCheckoutBtn = document.querySelector(".whatsapp-checkout-btn");

  // Open cart modal
  cartBtns.forEach((btn) => {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      cartModal.classList.add("active");
      document.body.style.overflow = "hidden";
    });
  });

  // Close cart modal
  closeCart.addEventListener("click", function () {
    cartModal.classList.remove("active");
    document.body.style.overflow = "auto";
  });

  // Close notification on click
  cartNotification.addEventListener("click", function () {
    this.classList.remove("active");
    if (cartNotificationTimeout) {
      clearTimeout(cartNotificationTimeout);
      cartNotificationTimeout = null;
    }
  });

  // WhatsApp Checkout Functionality
  if (whatsappCheckoutBtn) {
    whatsappCheckoutBtn.addEventListener("click", function () {
      // Get cart items from the page
      const cartItems = document.querySelectorAll(".cart-item");
      if (cartItems.length === 0) {
        alert("Your cart is empty. Please add items before checking out.");
        return;
      }

      // Format the message for WhatsApp
      let message = "Hello! I would like to place an order:\n\n";

      cartItems.forEach((item) => {
        const itemName = item.querySelector("h4").textContent;
        const itemPrice = item.querySelector(".item-info p").textContent;
        const itemQuantity = item.querySelector(
          ".item-quantity span"
        ).textContent;
        message += `• ${itemName} x${itemQuantity} - ${itemPrice}\n`;
      });

      const total = document.querySelector(
        ".cart-total span:last-child"
      ).textContent;
      message += `\nTotal: ${total}`;
      message += "\n\nPlease let me know the next steps. Thank you!";

      // Encode the message for URL
      const encodedMessage = encodeURIComponent(message);

      // Replace with your actual WhatsApp number
      const whatsappNumber = "1234567890";

      // Create WhatsApp URL
      const whatsappURL = `https://wa.me/${whatsappNumber}?text=${encodedMessage}`;

      // Open WhatsApp in a new tab
      window.open(whatsappURL, "_blank");

      // Close the cart modal
      cartModal.classList.remove("active");
      document.body.style.overflow = "auto";

      // In a real application, you would clear the cart via AJAX
      // For now, we'll just redirect to clear the cart
      setTimeout(() => {
        window.location.href = "includes/clear_cart.php";
      }, 1000);
    });
  }

  // Auto-hide success notification after 5 seconds
  const successNotification = document.querySelector(
    ".cart-notification.active"
  );
  if (successNotification) {
    setTimeout(() => {
      successNotification.classList.remove("active");
    }, 5000);
  }
});
