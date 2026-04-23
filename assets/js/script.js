'use strict';

/* ================= NAVBAR ================= */

const overlay = document.querySelector("[data-overlay]");
const navOpenBtn = document.querySelector("[data-nav-open-btn]");
const navbar = document.querySelector("[data-navbar]");
const navCloseBtn = document.querySelector("[data-nav-close-btn]");

[overlay, navOpenBtn, navCloseBtn].forEach(el => {
  if (el) {
    el.addEventListener("click", () => {
      navbar.classList.toggle("active");
      overlay.classList.toggle("active");
    });
  }
});

/* ================= HEADER SCROLL ================= */

const header = document.querySelector("[data-header]");
const goTopBtn = document.querySelector("[data-go-top]");

window.addEventListener("scroll", () => {
  if (window.scrollY >= 80) {
    header?.classList.add("active");
    goTopBtn?.classList.add("active");
  } else {
    header?.classList.remove("active");
    goTopBtn?.classList.remove("active");
  }
});

/* ================= WISHLIST ================= */

function updateWishlistCount(count) {
  const el = document.getElementById("wishlist-count");
  if (el) el.innerText = count;
}

function addToWishlist(productId) {
  fetch("wishlist_action.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "action=add&product_id=" + productId
  })
  .then(res => res.json())
  .then(data => {
    updateWishlistCount(data.count);
  })
  .catch(err => console.error("Wishlist error:", err));
}

function removeFromWishlist(productId, btn) {
  fetch("wishlist_action.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "action=remove&product_id=" + productId
  })
  .then(res => res.json())
  .then(data => {
    updateWishlistCount(data.count);

    if (btn) {
      btn.closest(".card")?.remove();
      btn.closest(".product-item")?.remove();
    }
  })
  .catch(err => console.error("Remove error:", err));
}

/* ================= CART ================= */

function addToCart(productId) {
  fetch("add_to_cart.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "product_id=" + productId
  })
  .then(res => res.text())
  .then(() => {
    // Optional: update cart count later
    console.log("Added to cart:", productId);
  })
  .catch(err => console.error("Cart error:", err));
}
