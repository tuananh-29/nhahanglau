// Hiển thị món ăn nổi bật ở trang chủ
document.addEventListener("DOMContentLoaded", () => {
  const menuGrid = document.getElementById("menuGrid");
  if (!menuGrid || !window.menuItems) return;

  menuGrid.innerHTML = menuItems
    .map(
      (item) => `
      <div class="menu-card">
        <img src="${item.image}" alt="${item.name}">
        <h3>${item.name}</h3>
        <p>${item.price.toLocaleString()}đ</p>
      </div>
    `
    )
    .join("");
});
