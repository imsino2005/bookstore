function validation() {
  let email = document.getElementById("floatingInput").value.trim();
  let password = document.getElementById("floatingPassword").value.trim();

  // Kiểm tra trường trống
  if (!email || !password) {
    alert("Vui lòng điền đầy đủ thông tin!");
    return false;
  }

  // Kiểm tra định dạng email hợp lệ (regex)
  let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
  if (!emailPattern.test(email)) {
    alert("Vui lòng nhập địa chỉ email hợp lệ!");
    return false;
  }

  // Kiểm tra mật khẩu mạnh hơn
  if (password.length < 8) {
    alert("Mật khẩu phải có ít nhất 8 ký tự!");
    return false;
  }

  if (!/[A-Z]/.test(password)) {
    alert("Mật khẩu phải chứa ít nhất một chữ cái in hoa!");
    return false;
  }

  if (!/[a-z]/.test(password)) {
    alert("Mật khẩu phải chứa ít nhất một chữ cái thường!");
    return false;
  }

  if (!/[0-9]/.test(password)) {
    alert("Mật khẩu phải chứa ít nhất một chữ số!");
    return false;
  }

  if (!/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
    alert("Mật khẩu phải chứa ít nhất một ký tự đặc biệt!");
    return false;
  }

  return true; // Tất cả kiểm tra đều đạt → cho phép submit form
}