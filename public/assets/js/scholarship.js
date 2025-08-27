document.addEventListener("DOMContentLoaded", () => {
  const renewModal = document.getElementById("renewScholarshipModal");
  const renewalForm = document.getElementById("renewScholarshipForm");
  let scholarshipId = 0;
  renewModal.addEventListener("shown.bs.modal", (e) => {
    const button = e.relatedTarget;
    const sid = button.getAttribute("data-sid");
    scholarshipId = sid;
    const category = button.getAttribute("data-stype");
    const type = button.getAttribute("data-soffer");
    const name = button.getAttribute("data-sname");
    const docs = button.getAttribute("data-rdocs");
    document.getElementById("r-category").textContent = category;
    document.getElementById("r-type").textContent = type;
    document.getElementById("r-sname").textContent = name;
    const requiredDocumentsDiv = document.getElementById("required_documents");
    let html = "";
    docs.split("|").forEach((doc) => {
      html += `<div class="mb-3">
                    <label class="form-label">${doc} <span class="text-danger">*</span></label>
                    <input type="file" name="documents[${doc}]" class="form-control">
                    <small id="r-${doc}-err" class="text-danger"></small>
                 </div>`;
    });

    requiredDocumentsDiv.innerHTML = html;
  });

  renewalForm.addEventListener("submit", (e) => {
    e.preventDefault();
    resetErrDisplayOnSubmit();
    const data = new FormData(e.target);
    data.append("sid", scholarshipId);
    fetch(baseUrl + "/api/student/scholarship-renewal", {
      method: "POST",
      body: data,
    })
      .then(async (data) => {
        if (data.status === 422 || data.status === 500 || data.status == 409) {
          const error = await data.json();
          throw { code: data.status, ...error };
        }
        return data.json();
      })
      .then((parsed) => {
        Swal.fire({
          icon: "success",
          text: parsed.message,
          timer: 3000,
          showConfirmButton: true,
        }).then((e) => {
          if (e.isDismissed || e.isConfirmed) {
            location.reload();
          }
        });
      })
      .catch((err) => {
        apiErrorHandler(err);
      });
  });
});
