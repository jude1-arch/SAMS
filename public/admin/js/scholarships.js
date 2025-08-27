const disableForm = (form, button) => {
  [...form.elements].forEach((element) => (element.disabled = true));
  button[0].innerHTML = `
      <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
      <span role="status">Submitting...</span>
    `;
};
const resetForm = (form) => {
  [...form.elements].forEach((element) => {
    const tagName = element.tagName.toLowerCase();
    const type = element.getAttribute("type");
    if (type === "checkbox") {
      element.removeAttribute("checked");
    } else if (tagName === "input" || tagName === "textarea") {
      element.value = "";
    } else if (tagName === "select") {
      element.value = element.children[0].value;
      element.dispatchEvent(new Event("change", { bubbles: true }));
    }
  });
};

const enableForm = (
  form,
  button,
  icon = `<i class="fas fa-plus-circle me-1"></i>`,
  btnText = "Add Scholarship"
) => {
  [...form.elements].forEach((element) => (element.disabled = false));
  button[0].innerHTML = `
      ${icon} ${btnText}
    `;
};

const formToStrictObject = (form) => {
  const obj = {};
  const names = [
    ...new Set(
      Array.from(form.elements)
        .map((el) => el.name)
        .filter(Boolean)
    ),
  ];

  names.forEach((name) => {
    const inputs = form.querySelectorAll(`[name="${name}"]`);
    if (inputs.length > 1) {
      obj[name] = Array.from(inputs).map((el) => el.value);
    } else {
      obj[name] = inputs[0].value;
    }
  });

  return obj;
};

document.addEventListener("DOMContentLoaded", function () {
  new simpleDatatables.DataTable("#scholarshipTable");

  const typeFilter = document.getElementById("typeFilter");
  const offerFilter = document.getElementById("offerFilter");
  const campusFilter = document.getElementById("campusFilter");

  function applyFilters() {
    const type = typeFilter.value;
    const offer = offerFilter.value;
    const campus = campusFilter ? campusFilter.value : "";
    window.location.href = `?type_filter=${type}&offer_filter=${offer}&campus_filter=${campus}`;
  }

  typeFilter.addEventListener("change", applyFilters);
  offerFilter.addEventListener("change", applyFilters);
  if (campusFilter) campusFilter.addEventListener("change", applyFilters);

  document.querySelectorAll(".deleteBtn").forEach((button) => {
    button.addEventListener("click", function () {
      const id = this.dataset.id;
      Swal.fire({
        title: "Are you sure?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#6c757d",
        confirmButtonText: "Yes, delete it!",
      }).then((result) => {
        if (result.isConfirmed) {
          window.location.href = "scholarship_delete.php?id=" + id;
        }
      });
    });
  });

  const addBtn = document.getElementById("addRequirementBtn");
  const container = document.getElementById("requirementsContainer");
  let currentAddBtnKey = 0;
  const reAlignRequirementCounter = () => {
    const requirementsCounter = document.querySelectorAll(
      "small[id*='scholarship-requirement-err-']"
    );
    currentAddBtnKey = requirementsCounter.length;
    requirementsCounter.forEach((element, idx) => {
      element.setAttribute("id", `scholarship-requirement-err-${idx}`);
    });
  };
  addBtn.addEventListener("click", function () {
    // Create a new input row
    const row = document.createElement("div");
    row.classList.add("requirement-row", "mb-2");
    reAlignRequirementCounter();
    row.innerHTML = `
            <div class="input-group">
              <input type="text" name="required_document[]" class="form-control" placeholder="Enter requirement">
              <button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>
            </div>
            <small id="scholarship-requirement-err-${currentAddBtnKey}" class="text-danger"></small>
        `;
    container.appendChild(row);

    // Attach remove event
    row
      .querySelector(".removeRequirementBtn")
      .addEventListener("click", function () {
        row.remove();
        reAlignRequirementCounter();
      });
  });

  // Attach remove for initial row
  container.querySelectorAll(".removeRequirementBtn").forEach((btn) => {
    btn.addEventListener("click", function () {
      btn.closest(".requirement-row").remove();
    });
  });

  const addModal = document.getElementById("addScholarshipModal");
  const editModal = document.getElementById("editScholarshipModal");
  const viewModal = document.getElementById("viewScholarshipModal");
  let currentEditBtnKey = 0;
  const reAlignEditRequirementCounter = () => {
    const requirementsCounter = document.querySelectorAll(
      "small[id*='e-scholarship-requirement-err-']"
    );
    currentEditBtnKey = requirementsCounter.length;
    requirementsCounter.forEach((element, idx) => {
      element.setAttribute("id", `e-scholarship-requirement-err-${idx}`);
    });
  };
  let scholarsipId = -1;

  editModal.addEventListener("shown.bs.modal", function (event) {
    const button = event.relatedTarget;
    const id = button.getAttribute("data-id");

    scholarsipId = id;
    document.getElementById("editScholarshipName").value =
      button.getAttribute("data-name");
    document.getElementById("editScholarshipType").value =
      button.getAttribute("data-type");
    document.getElementById("editScholarshipDescription").value =
      button.getAttribute("data-description");
    document.getElementById("editScholarshipDetails").value =
      button.getAttribute("data-details");
    document.getElementById("editScholarshipDeadline").value =
      button.getAttribute("data-deadline");
    document.getElementById("editScholarshipAmount").value =
      button.getAttribute("data-amount");
    if (button.getAttribute("data-renewable") === "1") {
      document.getElementById("e-renewable").setAttribute("checked", true);
    }
    if (button.getAttribute("data-exclusive") === "1") {
      document.getElementById("e-exclusive").setAttribute("checked", true);
    }
    document.getElementById("editScholarshipSponsor").value =
      button.getAttribute("data-sponsor");
    document.getElementById("editScholarshipOffer").value =
      button.getAttribute("data-offer");

    // Requirements
    const reqContainer = document.getElementById("editRequirementsContainer");
    reqContainer.innerHTML = "";
    const requirements = button.getAttribute("data-requirements").split("|");
    requirements.forEach((req, idx) => {
      const row = document.createElement("div");
      row.classList.add("requirement-row", "mb-2");
      reAlignEditRequirementCounter();
      row.innerHTML = `
            <div class="input-group">
              <input type="text" name="e_required_document[]" class="form-control" value="${req}" placeholder="Enter requirement">
              ${
                idx > 0
                  ? `<button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>`
                  : ""
              }
            </div>
            <small id="e-scholarship-requirement-err-${currentEditBtnKey}" class="text-danger"></small>
        `;
      reqContainer.appendChild(row);
      if (idx > 0) {
        row
          .querySelector(".removeRequirementBtn")
          .addEventListener("click", () => {
            row.remove();
            reAlignEditRequirementCounter();
          });
      }
    });
  });

  // Add new requirement in edit modal
  document
    .getElementById("editAddRequirementBtn")
    .addEventListener("click", () => {
      const container = document.getElementById("editRequirementsContainer");
      const row = document.createElement("div");
      row.classList.add("input-group", "mb-2", "requirement-row");
      reAlignEditRequirementCounter();
      row.innerHTML = `
            <div class="input-group">
              <input type="text" name="e_required_document[]" class="form-control" placeholder="Enter requirement">
              <button type="button" class="btn btn-danger removeRequirementBtn"><i class="fas fa-trash-alt"></i></button>
            </div>
            <small id="e-scholarship-requirement-err-${currentEditBtnKey}" class="text-danger"></small>
        `;
      container.appendChild(row);
      row
        .querySelector(".removeRequirementBtn")
        .addEventListener("click", () => {
          row.remove();
          reAlignEditRequirementCounter();
        });
    });

  const table = document.getElementById("scholarshipTable");

  table.addEventListener("click", function (e) {
    const btn = e.target.closest(".toggleStatusBtn");
    if (!btn) return;

    const id = btn.dataset.id;
    const action = btn.dataset.status;

    Swal.fire({
      title: `Are you sure you want to ${action.toLowerCase()} this scholarship?`,
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: action === "Deactivate" ? "#ffc107" : "#28a745",
      cancelButtonColor: "#6c757d",
      confirmButtonText: action,
    }).then((result) => {
      if (result.isConfirmed) {
        fetch(baseUrl + "/api/scholarship", {
          method: "PATCH",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            sid: id,
          }),
        })
          .then(async (data) => {
            if (
              data.status === 422 ||
              data.status === 500 ||
              data.status == 409
            ) {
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
      }
    });
  });

  document.querySelectorAll(".delete-btn").forEach(function (button) {
    button.addEventListener("click", function (e) {
      e.preventDefault();
      const sid = this.getAttribute("data-id");

      Swal.fire({
        title: "Are you sure?",
        text: "This action cannot be undone.",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#d33",
        cancelButtonColor: "#3085d6",
        confirmButtonText: "Yes, delete it",
        cancelButtonText: "Cancel",
      }).then((result) => {
        if (result.isConfirmed) {
          fetch(baseUrl + "/api/scholarship", {
            method: "DELETE",
            headers: {
              "Content-Type": "application/json",
            },
            body: JSON.stringify({
              sid,
            }),
          })
            .then(async (data) => {
              if (
                data.status === 422 ||
                data.status === 500 ||
                data.status == 409
              ) {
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
        }
      });
    });
  });

  const addScholarshipForm = document.getElementById("add-scholarship-form");
  const editScholarshipForm = document.getElementById("edit-scholarship-form");
  const btnAddScholarship = document.getElementsByName("addScholarship");
  const btnEditScholarship = document.getElementsByName("editScholarship");
  addScholarshipForm.addEventListener("submit", (e) => {
    e.preventDefault();
    resetErrDisplayOnSubmit();
    const body = new FormData(e.target);
    disableForm(addScholarshipForm, btnAddScholarship);
    fetch(baseUrl + "/api/scholarship", {
      method: "POST",
      body,
    })
      .then(async (data) => {
        enableForm(addScholarshipForm, btnAddScholarship);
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

  editScholarshipForm.addEventListener("submit", (e) => {
    e.preventDefault();
    resetErrDisplayOnSubmit();
    disableForm(editScholarshipForm, btnEditScholarship);
    fetch(baseUrl + "/api/scholarship", {
      method: "PUT",
      headers: {
        "Content-Type": "application/json",
      },
      body: JSON.stringify({
        sid: scholarsipId,
        ...formToStrictObject(editScholarshipForm),
        "e-renewable": document.getElementById("e-renewable").checked,
        "e-exclusive": document.getElementById("e-exclusive").checked,
      }),
    })
      .then(async (data) => {
        enableForm(
          editScholarshipForm,
          btnEditScholarship,
          `<i class="fas fa-save me-1"></i>`,
          "Save Changes"
        );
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
  addModal.addEventListener("hidden.bs.modal", function (event) {
    resetForm(addScholarshipForm);
  });
  editModal.addEventListener("hidden.bs.modal", function (event) {
    resetForm(editScholarshipForm);
  });
  viewModal.addEventListener("hidden.bs.modal", function (event) {
    document.getElementById("v-sname").textContent = "";
    document.getElementById("v-stype").textContent = "";
    document.getElementById("v-description").textContent = "";
    document.getElementById("v-details").textContent = "";
    document.getElementById("v-deadline").textContent = "";
    document.getElementById("v-amount").textContent = "";
    document.getElementById("v-renewable").removeAttribute("checked");
    document.getElementById("v-exclusive").removeAttribute("checked");
    document.getElementById("v-sponsor").textContent = "";
    document.getElementById("v-soffer").textContent = "";
    document.getElementById("viewRequirementsContainer").innerHTML = "";
  });
  viewModal.addEventListener("shown.bs.modal", function (event) {
    const button = event.relatedTarget;

    document.getElementById("v-sname").textContent =
      button.getAttribute("data-name");
    document.getElementById("v-stype").textContent =
      button.getAttribute("data-type");
    document.getElementById("v-description").textContent =
      button.getAttribute("data-description");
    document.getElementById("v-details").textContent =
      button.getAttribute("data-details");
    document.getElementById("v-deadline").textContent =
      button.getAttribute("data-deadline");
    document.getElementById("v-amount").textContent =
      button.getAttribute("data-amount");
    if (button.getAttribute("data-renewable") === "1") {
      document.getElementById("v-renewable").setAttribute("checked", true);
    }
    if (button.getAttribute("data-exclusive") === "1") {
      document.getElementById("v-exclusive").setAttribute("checked", true);
    }
    document.getElementById("v-sponsor").textContent =
      button.getAttribute("data-sponsor");
    document.getElementById("v-soffer").textContent =
      button.getAttribute("data-offer");

    // Requirements
    const reqContainer = document.getElementById("viewRequirementsContainer");
    reqContainer.innerHTML = "";
    const requirements = button.getAttribute("data-requirements").split("|");
    requirements.forEach((req, idx) => {
      const row = document.createElement("div");
      row.classList.add("requirement-row", "mb-2");
      reAlignEditRequirementCounter();
      row.innerHTML = `
          <div class="form-control bg-disabled">${req}</div>
        `;
      reqContainer.appendChild(row);
    });
  });
});
