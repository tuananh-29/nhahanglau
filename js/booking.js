// Xử lý đặt bàn
document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("bookingForm");
  if (!form) return;
  form.onsubmit = (e) => {
    e.preventDefault();
    alert("Đặt bàn thành công! Cảm ơn bạn đã tin tưởng.");
    form.reset();
  };
});
