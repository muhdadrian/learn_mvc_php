/*
$(function () {
  $(".addDataButton").on("click", function () {
    $("#titleModal").html("Add Student Data");
      $('.modal-footer button[type=submit]').html('Add Data');
  });

  $(".displayEditModal").on("click", function () {
    $("#titleModal").html("Edit Student Data");
    $('.modal-footer button[type=submit]').html('Edit Data');

    const id = $(this).data('id'); //this means the button we clicked at displayEditModal
    console.log(id);

        //we execute the ajax
      $.ajax({
        //we make a new method of getedit to return the student data according to his or her id
        url: "http://localhost/mvc/49/public/students/getedit",
        data: { id: id }, //the left id is the data name being passed and at the right is the content of the id data in const id at above
        method: "post", //the data will be sent by using what method (we use post). The id is being captured by $_POST
        dataType: "json", //what type of data? normal text or json (we use json). Just think json as an object in JS. The ajax will expect data in json
        success: function (data) {
        $('#name').val(data.name);//we fill the data according to the data returned by ajax
        }, 
      });
  });
});
*/

document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".addDataButton").forEach(function (button) {
    button.addEventListener("click", function () {
      document.getElementById("titleModal").innerHTML = "Add Student Data";
      document.querySelector(".modal-footer button[type=submit]").innerHTML =
        "Add Data";
      //A, we change from add to edit data by using code at below
      document
        .querySelector(".modal-body form")
        .attributes("action", "http://localhost/mvc/51/public/students/edit"); //C
    });
  });

  document.querySelectorAll(".displayEditModal").forEach(function (button) {
    button.addEventListener("click", function () {
      document.getElementById("titleModal").innerHTML = "Edit Student Data";
      document.querySelector(".modal-footer button[type=submit]").innerHTML =
        "Edit Data";

      const id = button.getAttribute("data-id");

      fetch("http://localhost/mvc/51/public/students/getedit", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded",
        },
        body: new URLSearchParams({ id: id }),
      })
        .then((response) => response.json())
        .then((data) => {
          //console.log(data);//to check the data
          document.getElementById("name").value = data.name; //copy and paste this code at below
          document.getElementById("matric").value = data.matric;
          document.getElementById("email").value = data.email;
          document.getElementById("faculty").value = data.faculty;
          document.getElementById("id").value = data.id; //B, copy and paste the data above to this line. The data will be sent to edit at C above
        })
        .catch((error) => console.error("Error:", error));
    });
  });
});
