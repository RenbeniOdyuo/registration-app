$(document).ready(function () {

  // Simple client-side validation
  function validate() {
    let valid = true;
    $(".error").text("");
    $("input, select, textarea").removeClass("invalid");

    function fail(id, msg) {
      $("#err-" + id).text(msg);
      $("#" + id).addClass("invalid");
      valid = false;
    }

    if ($("#name").val().trim().length < 3) fail("name", "Enter a valid name (min 3 characters).");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test($("#email").val().trim())) fail("email", "Enter a valid email.");
    if (!/^[0-9]{10}$/.test($("#phone").val().trim())) fail("phone", "Phone must be 10 digits.");
    if (!$("#dob").val()) fail("dob", "Select your date of birth.");
    if (!$("input[name='gender']:checked").val()) {
      $("#err-gender").text("Select a gender.");
      valid = false;
    }
    if (!$("#course").val()) fail("course", "Select a course.");
    if ($("#address").val().trim().length < 5) fail("address", "Enter your address.");

    return valid;
  }

  // Form submit (button click)
  $("#regForm").on("submit", function (e) {
    e.preventDefault();
    if (!validate()) return;

    $("#submitBtn").prop("disabled", true).text("Submitting...");

    $.ajax({
      url: "submit.php",
      type: "POST",
      data: $(this).serialize(),
      dataType: "json",
      success: function (res) {
        if (res.status === "success") {
          showResult(res.data);
        } else {
          alert(res.message || "Something went wrong.");
        }
      },
      error: function () {
        alert("Server error. Please try again.");
      },
      complete: function () {
        $("#submitBtn").prop("disabled", false).text("Submit");
      }
    });
  });

  // Build and display the formatted result
  function showResult(d) {
    const html = `
      <div class="card">
        <p class="success">✔ Registration Successful</p>
        <h2>Registration Details</h2>
        <table>
          <tr><td>Registration ID</td><td>${d.id}</td></tr>
          <tr><td>Full Name</td><td>${d.name}</td></tr>
          <tr><td>Email</td><td>${d.email}</td></tr>
          <tr><td>Phone</td><td>${d.phone}</td></tr>
          <tr><td>Date of Birth</td><td>${d.dob}</td></tr>
          <tr><td>Gender</td><td>${d.gender}</td></tr>
          <tr><td>Course</td><td>${d.course}</td></tr>
          <tr><td>Address</td><td>${d.address}</td></tr>
          <tr><td>Submitted On</td><td>${d.time}</td></tr>
        </table>
        <div class="actions">
          <button id="printBtn">🖨 Print</button>
        </div>
      </div>`;

    $("#result").html(html).hide().removeClass("hidden").fadeIn(400);
    $("html, body").animate({ scrollTop: $("#result").offset().top - 20 }, 500);
  }

  // Print button (added dynamically, so use delegated event)
  $("#result").on("click", "#printBtn", function () {
    window.print();
  });

  // Clear result on reset
  $("#resetBtn").on("click", function () {
    $("#result").fadeOut(200, function () { $(this).empty(); });
    $(".error").text("");
    $("input, select, textarea").removeClass("invalid");
  });
});