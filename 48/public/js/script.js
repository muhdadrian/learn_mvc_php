//below is jQuery code

/*
$(function () {
  $(".addDataButton").on("click", function () {
    $("#titleModal").html("Add Student Data");
      $('.modal-footer button[type=submit]').html('Add Data');
  });

  $(".displayEditModal").on("click", function () {
    $("#titleModal").html("Edit Student Data");
    $('.modal-footer button[type=submit]').html('Edit Data');
  });
});
*/

/*
document.addEventListener("DOMContentLoaded", function () {
  // Add event listener for the addDataButton
  document
    .querySelector(".addDataButton")
    .addEventListener("click", function () {
      document.getElementById("titleModal").innerHTML = "Add Student Data";
    });

  // Add event listener for the displayEditModal
  document
    .querySelector(".displayEditModal")
    .addEventListener("click", function () {
      document.getElementById("titleModal").innerHTML = "Edit Student Data";
    });
});
*/

//the js above is the button is not adjusted add for add and edit for edit. The below yes.

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".addDataButton").forEach(function (button) {
    button.addEventListener("click", function () {
      document.getElementById("titleModal").innerHTML = "Add Student Data";
      document.querySelector(".modal-footer button[type=submit]").innerHTML =
        "Add Data";
    });
  });

  document.querySelectorAll(".displayEditModal").forEach(function (button) {
    button.addEventListener("click", function () {
      document.getElementById("titleModal").innerHTML = "Edit Student Data";
      document.querySelector(".modal-footer button[type=submit]").innerHTML =
        "Edit Data";
    });
  });
});
