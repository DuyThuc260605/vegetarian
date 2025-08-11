function submitLoginForm() {
  var username = $("#loginUsername").val();
  var password = $("#loginPassword").val();

  if (username === "" || password === "") {
    Swal.fire({
      title: "Error", //Success
      text: "Please fill in your login information",
      icon: "error", //Success
    });

    return;
  }
  $.ajax({
  url: '../user/login.php', // Sửa lại đường dẫn cho đúng vị trí file PHP
  method: 'POST',
  dataType: 'json',
  data: {
    username: username,
    password: password
  },
  success: function(response) {
    Swal.fire({
      title: response.success ? "Success" : "Error",
      text: response.message,
      icon: response.success ? "success" : "error",
    });
    if (response.success) {
      setTimeout(() => window.location.href = "../index.php", 1500); // Sửa lại nếu cần
    }
  },
  error: function(xhr, status, error) {
    Swal.fire({
      title: "AJAX Error",
      text: error,
      icon: "error",
    });
  }
});
}