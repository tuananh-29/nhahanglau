// Hiển thị toàn bộ món ăn trong trang menu
document.addEventListener("DOMContentLoaded", () => {
  const list = document.getElementById("menuList");
  if (!list || !window.menuItems) return;

  list.innerHTML = menuItems
    .map(
      (m) => `
        <div class="menu-card">
          <img src="${m.image}" alt="${m.name}">
          <h3>${m.name}</h3>
          <p>${m.price.toLocaleString()}đ</p>
          <button onclick="addToCart(${m.id})">Thêm vào giỏ</button>
        </div>
      `
    )
    .join("");
});

function addToCart(id) {
  let cart = JSON.parse(localStorage.getItem("cart") || "[]");
  const item = menuItems.find((m) => m.id === id);
  if (item) cart.push(item);
  localStorage.setItem("cart", JSON.stringify(cart));
  alert("Đã thêm vào giỏ!");
}
