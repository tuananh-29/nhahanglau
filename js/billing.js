// Hiển thị giỏ hàng và tính tổng tiền
document.addEventListener("DOMContentLoaded", () => {
  const cart = JSON.parse(localStorage.getItem("cart") || "[]");
  const list = document.getElementById("billList");
  const total = document.getElementById("billTotal");
  if (!list || !total) return;

  let html = "";
  let sum = 0;
  for (let item of cart) {
    html += `<tr><td>${item.name}</td><td>${item.price.toLocaleString()}đ</td></tr>`;
    sum += item.price;
  }

  list.innerHTML = html;
  total.textContent = sum.toLocaleString() + "đ";
});
