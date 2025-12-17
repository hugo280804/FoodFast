const cartSidebar = document.getElementById("cartSidebar");
const cartItems = document.getElementById("cartItems");
const cartTotal = document.getElementById("cartTotal");
const cartBtn = document.getElementById("cartBtn");
const closeCartBtn = document.getElementById("closeCart");
const cartCount = document.getElementById("cartCount");

function getCart() {
    return JSON.parse(localStorage.getItem("hg_cart") || "[]");
}

function saveCart(cart) {
    localStorage.setItem("hg_cart", JSON.stringify(cart));
    updateBadge();
    renderCart();
}

function updateBadge() {
    const cart = getCart();
    if(cartCount) cartCount.textContent = cart.reduce((sum,i)=>sum+i.qty,0);
}

function renderCart() {
    if(!cartItems || !cartTotal) return;
    const cart = getCart();
    cartItems.innerHTML = "";
    let total = 0;

    if(cart.length === 0) {
        cartItems.innerHTML = `<div style="text-align:center;padding:20px;">Giỏ hàng trống</div>`;
    } else {
        cart.forEach((item, idx) => {
            const itemPrice = item.price || 0;
            const itemTotal = itemPrice * item.qty;
            total += itemTotal;

            const row = document.createElement("div");
            row.className = "cart-item";
            row.innerHTML = `
                <div style="display:flex;gap:10px;align-items:center;">
                    <img src="${item.image || 'img/default.png'}" style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                    <div>
                        <strong>${item.name} ${item.isOffer ? "(Ưu đãi)" : ""}</strong><br>
                        <span>${itemPrice.toLocaleString()}₫ x ${item.qty} = ${itemTotal.toLocaleString()}₫</span>
                    </div>
                </div>
                <div class="qty-control">
                    <button class="qty-btn" onclick="changeQty(${idx},-1)">-</button>
                    <span>${item.qty}</span>
                    <button class="qty-btn" onclick="changeQty(${idx},1)">+</button>
                    <button class="qty-btn" style="color:red;border:none;background:none" onclick="removeItem(${idx})">✖</button>
                </div>
            `;
            cartItems.appendChild(row);
        });
    }
    cartTotal.textContent = total.toLocaleString() + "₫";
}
function addToCart(product) {
    let cart = getCart();

    if(product.isOffer) {
        // Nếu là ưu đãi, kiểm tra đã có chưa
        let exists = cart.some(i => i.name === product.name && i.isOffer === true);
        if(exists) {
            alert(`Ưu đãi "${product.name}" chỉ được nhận 1 lần!`);
            return; // không thêm lại
        }
    } 

    // Thêm món vào giỏ
    cart.push({...product, qty:1});
    saveCart(cart);

    // Mở sidebar nếu đang đóng
    if(cartSidebar && cartSidebar.style.right !== "0px") cartSidebar.style.right = "0";
}

function changeQty(idx, delta) {
    let cart = getCart();

    // Nếu là ưu đãi, không cho tăng số lượng
    if(cart[idx].isOffer && delta > 0) {
        alert(`Ưu đãi "${cart[idx].name}" chỉ được nhận 1 lần!`);
        return;
    }

    cart[idx].qty += delta;
    if(cart[idx].qty <= 0) cart.splice(idx,1);
    saveCart(cart);
}

function removeItem(idx) {
    let cart = getCart();
    cart.splice(idx,1);
    saveCart(cart);
}

if(cartBtn) cartBtn.addEventListener("click", () => { 
    if(cartSidebar) cartSidebar.style.right = "0"; 
    renderCart();
});
if(closeCartBtn) closeCartBtn.addEventListener("click", () => { 
    if(cartSidebar) cartSidebar.style.right = "-380px"; 
});

document.addEventListener("DOMContentLoaded", () => {
    updateBadge();
    renderCart();
});

