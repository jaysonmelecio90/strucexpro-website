(function ($) {
  "use strict"; // Start of use strict



  // Toggle the side navigation
  $("#sidebarToggle, #sidebarToggleTop").on("click", function (e) {
    $("body").toggleClass("sidebar-toggled");
    $(".sidebar").toggleClass("toggled");
    if ($(".sidebar").hasClass("toggled")) {
      $(".sidebar .collapse").collapse("hide");
    }
  });

  // Close any open menu accordions when window is resized below 768px
  $(window).resize(function () {
    if ($(window).width() < 768) {
      $(".sidebar .collapse").collapse("hide");
    }

    // Toggle the side navigation when window is resized below 480px
    if ($(window).width() < 480 && !$(".sidebar").hasClass("toggled")) {
      $("body").addClass("sidebar-toggled");
      $(".sidebar").addClass("toggled");
      $(".sidebar .collapse").collapse("hide");
    }
  });

  // Prevent the content wrapper from scrolling when the fixed side navigation hovered over
  $("body.fixed-nav .sidebar").on(
    "mousewheel DOMMouseScroll wheel",
    function (e) {
      if ($(window).width() > 768) {
        var e0 = e.originalEvent,
          delta = e0.wheelDelta || -e0.detail;
        this.scrollTop += (delta < 0 ? 1 : -1) * 30;
        e.preventDefault();
      }
    }
  );

  // Scroll to top button appear
  $(document).on("scroll", function () {
    var scrollDistance = $(this).scrollTop();
    if (scrollDistance > 100) {
      $(".scroll-to-top").fadeIn();
    } else {
      $(".scroll-to-top").fadeOut();
    }
  });

  //  // Smooth scrolling using jQuery easing
  //  $(document).on("click", "a.scroll-to-top", function (e) {
  //    var $anchor = $(this);
  //    $("html, body")
  //      .stop()
  //      .animate(
  //        {
  //          scrollTop: $($anchor.attr("href")).offset().top,
  //        },
  //        1000,
  //        "easeInOutExpo"
  //      );
  //    e.preventDefault();
  //  });
  //})(jQuery); // End of use strict

  // #region Footing Save functions

  // Toggle between dashboard and footing data
  function showDashboard() {
    document.getElementById("dashboardContent").style.display = "block";
    document.getElementById("footingContent").style.display = "none";
  }

  function showFooting() {
    document.getElementById("dashboardContent").style.display = "none";
    document.getElementById("footingContent").style.display = "block";
  }

  function showBeam() {
    // Implement Beam display logic here
    alert("Beam section clicked");
  }

  function showColumn() {
    // Implement Column display logic here
    alert("Column section clicked");
  }

  function showFinancials() {
    // Implement Financials display logic here
    alert("Financials section clicked");
  }

  // Example of how you can use Chart.js to create a modern graph

  const ctx = document.getElementById("projectGraph").getContext("2d");
  const myChart = new Chart(ctx, {
    type: "bar",
    data: {
      labels: ["January", "February", "March", "April"],
      datasets: [
        {
          label: "Concrete Volume (m³)",
          data: [30, 50, 70, 90],
          backgroundColor: "rgba(54, 162, 235, 0.2)",
          borderColor: "rgba(54, 162, 235, 1)",
          borderWidth: 1,
        },
      ],
    },
    options: {
      scales: {
        y: {
          beginAtZero: true,
        },
      },
    },
  });

  // Function to save the edited data
  function saveEditedFooting() {
    const index = document.getElementById("editIndex").value;
    const markName = document.getElementById("editMarkName").value;
    const width = document.getElementById("editWidth").value;
    const length = document.getElementById("editLength").value;
    const thickness = document.getElementById("editThickness").value;
    const depth = document.getElementById("editDepth").value;

    // Send the updated data to the server via an API
    fetch("/update-footing", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        index,
        markName,
        width,
        length,
        thickness,
        depth,
      }),
    })
      .then((response) => response.json())
      .then((data) => {
        if (data.success) {
          updateTableRow(index, markName, width, length, thickness, depth);
          $("#editFootingModal").modal("hide");
        } else {
          alert("Error saving changes");
        }
      })
      .catch((error) => console.error("Error:", error));
  }

  // Function to update the table row with the new data
  function updateTableRow(index, markName, width, length, thickness, depth) {
    const row = document.getElementById("footingRow" + index);
    row.cells[1].textContent = markName;
    row.cells[2].textContent = width;
    row.cells[3].textContent = length;
    row.cells[4].textContent = thickness;
    row.cells[5].textContent = depth;
  }

  // #endregion

  // #region Footing Handle the Edit button click

  function openEditFootingModal1(
    id,
    markName,
    width,
    length,
    thickness,
    depth
  ) {
    document.getElementById("editId").value = id;
    document.getElementById("editMarkName").value = markName;
    document.getElementById("editWidth").value = width;
    document.getElementById("editLength").value = length;
    document.getElementById("editThickness").value = thickness;
    document.getElementById("editDepth").value = depth;

    const modal = new bootstrap.Modal(document.getElementById("editModal"));
    modal.show();
  }

  app.post("/update-footing", async (req, res) => {
    const { id, markName, width, length, thickness, depth } = req.body;

    try {
      await pool.query(
        "UPDATE footing_data SET mark_name=$1, width=$2, length=$3, thickness=$4, depth=$5 WHERE id=$6",
        [markName, width, length, thickness, depth, id]
      );
      res.redirect("/dashboard"); // Adjust path as needed
    } catch (err) {
      console.error("Edit error:", err);
      res.status(500).send("Failed to update footing");
    }
  });

  // #endregion

  // #region Footing Delete Handle the Delete button click

  let deleteId = null;

  function openDeleteModal(id) {
    document.getElementById("deleteFootingId").value = id;
    const modal = new bootstrap.Modal(document.getElementById("deleteModal"));
    alert(`Editing Footing ${id}`);
    modal.show();
  }

  app.delete("/delete-footing/:id", (req, res) => {
    const id = parseInt(req.params.id, 10);
    footingData = footingData.filter((footing) => footing.id !== id);
    res.json({ success: true });
  });

  document
    .getElementById("confirmDeleteBtn")
    .addEventListener("click", function () {
      if (deleteId !== null) {
        // Call the backend to delete the data
        fetch(`/delete-footing/${deleteId}`, {
          method: "DELETE",
        })
          .then((response) => response.json())
          .then((data) => {
            if (data.success) {
              // Close the modal
              var myModal = new bootstrap.Modal(
                document.getElementById("deleteModal")
              );
              myModal.hide();

              // Remove the deleted row from the table
              const row = document.querySelector(
                `#footingTableBody tr[data-id="${deleteId}"]`
              );
              row.remove();
            } else {
              alert("Error deleting data");
            }
          })
          .catch((err) => console.error("Error:", err));
      }
    });
  // Handle Edit functionality (not yet implemented)
  function openEditFootingModal(id, markName, width, length, thickness, depth) {
    alert(
      `Editing Footing ${id}: ${markName}: ${width}: ${length}: ${thickness}: ${depth}`
    );
  }

  // #endregion
}); // End of use strict
