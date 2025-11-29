/*
// Wait for the DOM to be fully loaded
document.addEventListener("DOMContentLoaded", function () {
  // Get all elements with the class 'displayEditModal'
  let elements = document.querySelectorAll(".displayEditModal");

  // Attach a click event listener to each element
  elements.forEach(function (element) {
    element.addEventListener("click", function () {
      // Log "ok" to the console when the element is clicked
      console.log("ok");
    });
  });
});
*/

//the code above is for testing purpose

document.addEventListener("DOMContentLoaded", function () {
  //we add for Add Student Data when you click the Add Student Data button
  let elements = document.querySelectorAll(".displayEditModal");
  elements.forEach(function (element) {
    element.addEventListener("click", function () {
      let titleModal = document.getElementById("titleModal");
      titleModal.innerHTML = "Edit Student Data";
    });
  });
});
