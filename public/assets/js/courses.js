
document.addEventListener("DOMContentLoaded", function () {
  const courseCheckboxes = document.querySelectorAll(".course-checkbox");
  const totalSksDisplay = document.getElementById("total-sks-display");
  const courseForm = document.getElementById("course-form");
  const validationMessage = document.getElementById("validation-message");
  const enrollButton = document.getElementById("enroll-button");

  // Fungsi untuk menghitung total SKS
  function calculateTotalSks() {
    let totalSKS = 0;
    courseCheckboxes.forEach((checkbox) => {
      if (checkbox.checked) {
        totalSKS += parseInt(checkbox.dataset.sks);
      }
    });
    totalSksDisplay.textContent = totalSKS;
  }

  // Menambahkan event listener pada setiap checkbox
  courseCheckboxes.forEach((checkbox) => {
    checkbox.addEventListener("change", calculateTotalSks);
  });

  // Validasi form saat disubmit
  if (courseForm) {
    courseForm.addEventListener("submit", function (event) {
      // Mencegah form disubmit secara langsung
      event.preventDefault();

      const selectedCourses = document.querySelectorAll(
        ".course-checkbox:checked"
      );
      if (selectedCourses.length === 0) {
        validationMessage.classList.remove("d-none");
      } else {
        validationMessage.classList.add("d-none");

        // Menunjukkan bahwa proses sedang berjalan
        enrollButton.textContent = "Memproses...";
        enrollButton.disabled = true;

        // Contoh asynchronous dengan setTimeout
        setTimeout(() => {
          courseForm.submit();
        }, 2000);
      }
    });
  }

  // Panggilan awal untuk memastikan tampilan benar saat halaman dimuat
  calculateTotalSks();
});
