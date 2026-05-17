// 1. HÀM CHUYỂN TRANG BLOG
function showPage(pageNumber) {
    const pages = document.querySelectorAll('.blog-page');
    pages.forEach(page => { page.style.display = 'none'; });
    const selectedPage = document.getElementById('page-' + pageNumber);
    if (selectedPage) { selectedPage.style.display = 'block'; }
    const blogSection = document.getElementById('blog');
    if(blogSection) { window.scrollTo({ top: blogSection.offsetTop - 100, behavior: 'smooth' }); }
}

// 2. DỮ LIỆU SẢN PHẨM CHÍNH
const products = [
    { id: 0, name: "Áo Đấu Đội Tuyển Đức 2026 - Home", price: "3.000.000₫", image: "img/products/duc.jpg" },
    { id: 1, name: "Áo Đấu Đội Tuyển Argentina 2026 - Away", price: "3.000.000₫", image: "img/products/Argentina" }, 
    { id: 2, name: "Áo Đấu Đội Tuyển Nhật Bản 2026 - Away", price: "3.000.000₫", image: "img/products/japan" },
    { id: 3, name: "Áo Đấu Đội Tuyển Ý 2026 - Blue Home", price: "2.200.000₫", image: "img/products/y" },
    { id: 4, name: "Áo Đấu Đội Tuyển Tây Ban Nha 2026 - Home", price: "3.000.000₫", image: "img/products/tbn" },
    { id: 5, name: "Giày Superstar II - Cloud White", price: "2.400.000₫", image: "img/products/giay1" },
    { id: 6, name: "Giày Superstar II - Core Black", price: "2.400.000₫", image: "img/products/giay2" },
    { id: 7, name: "Áo Đấu Đội Tuyển Mexico 26 - Home", price: "2.500.000₫", image: "img/products/mexico" }
];

// --- HÀM CẬP NHẬT CON SỐ TRÊN ICON GIỎ HÀNG ---
function updateCartBadge() {
    const countElement = document.getElementById('cart-count');
    if (countElement) {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        // Tính tổng số lượng (quantity) của tất cả mặt hàng
        let total = cart.reduce((sum, item) => sum + item.quantity, 0);
        countElement.innerText = total;
        
        // Hiệu ứng rung nhẹ khi số thay đổi
        countElement.classList.add('shake');
        setTimeout(() => countElement.classList.remove('shake'), 500);
    }
}

document.addEventListener("DOMContentLoaded", () => {
    // Cập nhật số lượng giỏ hàng ngay khi vừa tải trang
    updateCartBadge();

    // --- A. MENU MOBILE ---
    const bar = document.getElementById('bar');
    const close = document.getElementById('close');
    const nav = document.getElementById('navbar');
    if (bar) { bar.addEventListener('click', () => { nav.classList.add('active'); }); }
    if (close) { close.addEventListener('click', () => { nav.classList.remove('active'); }); }

    // --- B. HIỂN THỊ CHI TIẾT SẢN PHẨM ---
    const urlParams = new URLSearchParams(window.location.search);
    const productId = urlParams.get('id');

    if (productId !== null) {
        const item = products.find(p => p.id == productId);
        if (item) {
            const mainImg = document.getElementById("MainImg");
            const pName = document.getElementById("productName");
            const pPrice = document.getElementById("productPrice");

            if (mainImg) mainImg.src = item.image;
            if (pName) pName.innerText = item.name;
            if (pPrice) pPrice.innerText = item.price;

            const smallImgs = document.getElementsByClassName("small-img");
            for (let i = 0; i < smallImgs.length; i++) {
                smallImgs[i].src = item.image;
                smallImgs[i].onclick = function() { mainImg.src = this.src; };
            }

            const detailAddBtn = document.querySelector('.single-pro-details button');
            if (detailAddBtn) {
                detailAddBtn.onclick = (e) => {
                    const qtyInput = document.querySelector('.single-pro-details input');
                    const qty = parseInt(qtyInput.value) || 1;
                    const numericPrice = parseInt(item.price.replace(/[^0-9]/g, ''));
                    addToCart({ ...item, price: numericPrice, quantity: qty }, e);
                };
            }
        }
    }

    // --- C. XỬ LÝ SLIDER ---
    const slider = document.querySelector('.slider-wrapper');
    if (slider) {
        let isDown = false, startX, scrollLeft;
        slider.addEventListener('mousedown', (e) => { isDown = true; startX = e.pageX - slider.offsetLeft; scrollLeft = slider.scrollLeft; });
        slider.addEventListener('mouseup', () => { isDown = false; });
        slider.addEventListener('mousemove', (e) => { if (!isDown) return; slider.scrollLeft = scrollLeft - (e.pageX - slider.offsetLeft - startX) * 2; });
    }

    // --- D. QUẢN LÝ GIỎ HÀNG ---

    function addToCart(product, event) {
        // Hiệu ứng bay
        if (event) {
            const cartIcon = document.querySelector('#lg-bag i');
            const btn = event.currentTarget;
            if (cartIcon && btn) {
                const flyer = document.createElement('img');
                flyer.src = product.image;
                flyer.classList.add('fly-item');
                const btnRect = btn.getBoundingClientRect();
                flyer.style.left = `${btnRect.left}px`;
                flyer.style.top = `${btnRect.top}px`;
                document.body.appendChild(flyer);

                const cartRect = cartIcon.getBoundingClientRect();
                setTimeout(() => {
                    flyer.style.left = `${cartRect.left}px`;
                    flyer.style.top = `${cartRect.top}px`;
                    flyer.style.width = '10px';
                    flyer.style.height = '10px';
                    flyer.style.opacity = '0';
                }, 10);

                flyer.addEventListener('transitionend', () => {
                    flyer.remove();
                    cartIcon.classList.add('shake');
                    setTimeout(() => cartIcon.classList.remove('shake'), 500);
                });
            }
        }

        // Lưu vào LocalStorage
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        const index = cart.findIndex(item => item.id == product.id);
        if (index > -1) {
            cart[index].quantity += product.quantity;
        } else {
            cart.push(product);
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        
        // CẬP NHẬT SỐ LƯỢNG TRÊN ICON NGAY LẬP TỨC
        updateCartBadge();
    }

    const addBtns = document.querySelectorAll('.add-cart');
    addBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const product = {
                id: btn.getAttribute('data-id'),
                name: btn.getAttribute('data-name'),
                price: parseInt(btn.getAttribute('data-price')),
                image: btn.getAttribute('data-image'),
                quantity: 1
            };
            addToCart(product, e);
        });
    });

    // Trang Giỏ hàng
    const cartTableBody = document.querySelector('#cart tbody');
    if (cartTableBody) {
        renderCart();
    }

    function renderCart() {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cartTableBody.innerHTML = "";
        if (cart.length === 0) {
            cartTableBody.innerHTML = "<tr><td colspan='6'>Giỏ hàng trống!</td></tr>";
        }
        cart.forEach((item, index) => {
            const total = item.price * item.quantity;
            cartTableBody.innerHTML += `
                <tr>
                    <td><a href="#" onclick="deleteItem(${index})"><i class="far fa-times-circle"></i></a></td>
                    <td><img src="${item.image}" alt=""></td>
                    <td>${item.name}</td>
                    <td>${item.price.toLocaleString('vi-VN')}₫</td>
                    <td><input type="number" value="${item.quantity}" min="1" onchange="updateQuantity(${index}, this.value)"></td>
                    <td>${total.toLocaleString('vi-VN')}₫</td>
                </tr>`;
        });
        updateFinalTotal();
        updateCartBadge(); // Cập nhật lại số lượng trên icon khi đang ở trang giỏ hàng
    }

    function updateFinalTotal() {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        let subtotal = 0;
        cart.forEach(item => { subtotal += item.price * item.quantity; });
        const subtotalCells = document.querySelectorAll('#subtotal td:nth-child(2)');
        if (subtotalCells.length > 0) {
            subtotalCells[0].innerText = subtotal.toLocaleString('vi-VN') + '₫';
            subtotalCells[2].innerHTML = `<strong>${subtotal.toLocaleString('vi-VN')}₫</strong>`;
        }
    }

    window.deleteItem = (index) => {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        cart.splice(index, 1);
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
    };

    window.updateQuantity = (index, qty) => {
        let cart = JSON.parse(localStorage.getItem('cart')) || [];
        if (qty > 0) {
            cart[index].quantity = parseInt(qty);
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }
    };
});