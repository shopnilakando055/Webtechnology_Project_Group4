// =========================================================
// COMBO - Simple & Easy-to-Read JavaScript
// =========================================================

// 1. Default Bundle State (Prices loaded from MySQL via index.php)
let config = window.BUNDLE_CONFIG || {};
let shirtPrice = Number(config.shirtPrice) || 1250;
let tshirtPrice = Number(config.tshirtPrice) || 750;
let pantPrice = Number(config.pantPrice) || 1250;

let isShirtSelected = true;
let isTshirtSelected = true;
let isPantSelected = true;

let shirtColor = config.shirtColor || "Maroon";
let tshirtColor = config.tshirtColor || "White";
let pantColor = config.pantColor || "Maroon";

let selectedSize = config.defaultSize || "M";
let quantity = 1;
let selectedTier = "fullCombo";
let cartState = { items: [], count: 0, subtotal: 0, discountTotal: 0, grandTotal: 0 };

// 2. Run when page finishes loading
document.addEventListener("DOMContentLoaded", function () {
    setupClickEvents();
    loadCart();
    calculatePrice();
});

// 3. Connect buttons, checkboxes, swatches, sizes, and gallery
function setupClickEvents() {
    // Tier buttons (Full Combo / Any 2 Items / Single Item)
    let tierPills = document.querySelectorAll(".tier-pill");
    for (let i = 0; i < tierPills.length; i++) {
        tierPills[i].onclick = function () {
            let radio = this.querySelector("input[type='radio']");
            if (radio) selectTier(radio.value);
        };
    }

    // Product checkboxes
    document.getElementById("checkShirt").onchange = function () { toggleProduct("shirt"); };
    document.getElementById("checkTshirt").onchange = function () { toggleProduct("tshirt"); };
    document.getElementById("checkPant").onchange = function () { toggleProduct("pant"); };

    // Color swatch buttons
    let swatches = document.querySelectorAll(".swatch-btn");
    for (let i = 0; i < swatches.length; i++) {
        swatches[i].onclick = function () {
            selectColor(this);
        };
    }

    // Size buttons (S, M, L, XL, XXL)
    let sizeButtons = document.querySelectorAll(".size-chip");
    for (let i = 0; i < sizeButtons.length; i++) {
        sizeButtons[i].onclick = function () {
            selectedSize = this.getAttribute("data-size");
            for (let j = 0; j < sizeButtons.length; j++) {
                sizeButtons[j].classList.remove("active");
            }
            this.classList.add("active");
        };
    }

    // Gallery thumbnail buttons
    let thumbs = document.querySelectorAll(".thumb-btn");
    let mainImg = document.getElementById("mainFeaturedImg");
    for (let i = 0; i < thumbs.length; i++) {
        thumbs[i].onclick = function () {
            mainImg.src = this.getAttribute("data-img");
            for (let j = 0; j < thumbs.length; j++) {
                thumbs[j].classList.remove("active");
            }
            this.classList.add("active");
        };
    }

    // Quantity & Cart buttons
    document.getElementById("qtyMinus").onclick = function () { changeQuantity(-1); };
    document.getElementById("qtyPlus").onclick = function () { changeQuantity(1); };
    document.getElementById("addToCartBtn").onclick = addToCart;
    document.getElementById("openCartBtn").onclick = openCart;
    document.getElementById("closeCartBtn").onclick = closeCart;
    document.getElementById("cartOverlay").onclick = closeCart;
    document.getElementById("checkoutBtn").onclick = checkout;
}

// 4. Calculate Live Bundle Price & Discount (3 items = 8%, 2 items = 5%, 1 item = 0%)
function calculatePrice() {
    let subtotal = 0;
    let count = 0;

    if (isShirtSelected) { subtotal += shirtPrice; count++; }
    if (isTshirtSelected) { subtotal += tshirtPrice; count++; }
    if (isPantSelected) { subtotal += pantPrice; count++; }

    let discountPercent = 0;
    if (count === 3) discountPercent = 8;
    else if (count === 2) discountPercent = 5;

    let originalTotal = subtotal * quantity;
    let discountAmount = Math.round((originalTotal * discountPercent) / 100);
    let finalPrice = originalTotal - discountAmount;

    document.getElementById("discountedPrice").innerText = finalPrice.toLocaleString();
    document.getElementById("originalPrice").innerText = "৳ " + originalTotal.toLocaleString();
    document.getElementById("discountBadge").innerText = discountPercent + "% OFF";
}

// 5. Select Bundle Tier (Full Combo / Any 2 / Single)
function selectTier(tier) {
    selectedTier = tier;

    if (tier === "fullCombo") {
        isShirtSelected = true;
        isTshirtSelected = true;
        isPantSelected = true;
    } else if (tier === "any2") {
        isShirtSelected = true;
        isTshirtSelected = true;
        isPantSelected = false;
    } else {
        isShirtSelected = true;
        isTshirtSelected = false;
        isPantSelected = false;
    }

    updateUI();
    calculatePrice();
}

// 6. Toggle Individual Product Checkbox
function toggleProduct(product) {
    if (product === "shirt") isShirtSelected = !isShirtSelected;
    if (product === "tshirt") isTshirtSelected = !isTshirtSelected;
    if (product === "pant") isPantSelected = !isPantSelected;

    let count = (isShirtSelected ? 1 : 0) + (isTshirtSelected ? 1 : 0) + (isPantSelected ? 1 : 0);
    if (count === 3) selectedTier = "fullCombo";
    else if (count === 2) selectedTier = "any2";
    else selectedTier = "single";

    updateUI();
    calculatePrice();
}

// Sync checkboxes, active borders, and tier pills
function updateUI() {
    document.getElementById("checkShirt").checked = isShirtSelected;
    document.getElementById("checkTshirt").checked = isTshirtSelected;
    document.getElementById("checkPant").checked = isPantSelected;

    document.getElementById("itemCardShirt").classList.toggle("selected", isShirtSelected);
    document.getElementById("itemCardTshirt").classList.toggle("selected", isTshirtSelected);
    document.getElementById("itemCardPant").classList.toggle("selected", isPantSelected);

    let pills = document.querySelectorAll(".tier-pill");
    for (let i = 0; i < pills.length; i++) {
        let radio = pills[i].querySelector("input[type='radio']");
        let isActive = (radio.value === selectedTier);
        pills[i].classList.toggle("active", isActive);
        radio.checked = isActive;
    }
}

// 7. Change Product Color, Photo, and Price when Swatch Clicked
function selectColor(btn) {
    let product = btn.getAttribute("data-product");
    let color = btn.getAttribute("data-color");
    let img = btn.getAttribute("data-img");
    let price = Number(btn.getAttribute("data-price"));

    if (product === "shirt") {
        shirtColor = color;
        shirtPrice = price;
        document.getElementById("previewImgShirt").src = img;
        document.getElementById("priceValShirt").innerText = price.toLocaleString();
    } else if (product === "tshirt") {
        tshirtColor = color;
        tshirtPrice = price;
        document.getElementById("previewImgTshirt").src = img;
        document.getElementById("priceValTshirt").innerText = price.toLocaleString();
    } else if (product === "pant") {
        pantColor = color;
        pantPrice = price;
        document.getElementById("previewImgPant").src = img;
        document.getElementById("priceValPant").innerText = price.toLocaleString();
    }

    // Highlight selected swatch
    let siblings = btn.parentElement.querySelectorAll(".swatch-btn");
    for (let i = 0; i < siblings.length; i++) {
        siblings[i].classList.remove("active");
    }
    btn.classList.add("active");

    calculatePrice();
}

// 8. Increase / Decrease Bundle Quantity
function changeQuantity(step) {
    quantity = quantity + step;
    if (quantity < 1) quantity = 1;
    document.getElementById("qtyVal").innerText = quantity;
    calculatePrice();
}

// 9. Cart & Checkout (Talks to Raw PHP APIs)
async function loadCart() {
    let res = await fetch("api/cart.php");
    let data = await res.json();
    if (data.success) {
        cartState = data;
        showCart();
    }
}

async function addToCart() {
    if (!isShirtSelected && !isTshirtSelected && !isPantSelected) {
        alert("Please select at least one item!");
        return;
    }

    let res = await fetch("api/cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
            action: "add",
            shirt: isShirtSelected,
            tshirt: isTshirtSelected,
            pant: isPantSelected,
            shirtColor: shirtColor,
            tshirtColor: tshirtColor,
            pantColor: pantColor,
            size: selectedSize,
            quantity: quantity
        })
    });

    let data = await res.json();
    if (data.success) {
        cartState = data;
        showCart();
        openCart();
    } else {
        alert(data.message);
    }
}

async function removeCartItem(index) {
    let res = await fetch("api/cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ action: "remove", index: index })
    });
    let data = await res.json();
    if (data.success) {
        cartState = data;
        showCart();
    }
}

function showCart() {
    document.getElementById("cartCount").innerText = cartState.count;
    let box = document.getElementById("cartItemsContainer");

    if (cartState.items.length === 0) {
        box.innerHTML =
            '<div class="cart-empty-message">' +
                '<p>Your bundle cart is currently empty.</p>' +
                '<p class="empty-sub">Configure your custom combo and click "Add to Cart".</p>' +
            '</div>';
    } else {
        let html = "";
        for (let i = 0; i < cartState.items.length; i++) {
            let item = cartState.items[i];
            html +=
                '<div class="cart-item-row">' +
                    '<div class="cart-item-info">' +
                        '<h4>' + item.tierName + '</h4>' +
                        '<p>' + item.itemsSummary + '</p>' +
                        '<p>Size: ' + item.size + ' | Qty: ' + item.quantity + '</p>' +
                        '<div class="cart-item-price">৳ ' + item.finalPrice.toLocaleString() + '</div>' +
                    '</div>' +
                    '<button type="button" class="cart-item-del-btn" onclick="removeCartItem(' + i + ')">Remove</button>' +
                '</div>';
        }
        box.innerHTML = html;
    }

    document.getElementById("cartSubtotal").innerText = "৳ " + cartState.subtotal.toLocaleString();
    document.getElementById("cartDiscount").innerText = "- ৳ " + cartState.discountTotal.toLocaleString();
    document.getElementById("cartGrandTotal").innerText = "৳ " + cartState.grandTotal.toLocaleString();
}

function openCart() {
    document.getElementById("cartDrawer").style.display = "flex";
    document.getElementById("cartOverlay").style.display = "block";
}

function closeCart() {
    document.getElementById("cartDrawer").style.display = "none";
    document.getElementById("cartOverlay").style.display = "none";
}

async function checkout() {
    if (cartState.items.length === 0) {
        alert("Your cart is empty! Build a combo first.");
        return;
    }

    let res = await fetch("api/checkout.php", { method: "POST" });
    let data = await res.json();

    if (data.requireLogin) {
        alert(data.message);
        window.location.href = "login.php?redirect=shop";
        return;
    }

    alert(data.message);
    if (data.success) {
        await loadCart();
        closeCart();
        window.location.href = "dashboard.php";
    }
}
