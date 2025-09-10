import { showAlert } from "./utils/alert.js";
import { apiErrorHandler } from "./utils/api.js";
import { resetErrDisplay } from "./utils/form.js";
document.addEventListener("DOMContentLoaded", () => {
  const steps = document.querySelectorAll(".step");
  const nextBtns = document.querySelectorAll(".nextBtn");
  const finalApplyButton = document.getElementById("final-apply-button");
  const prevBtns = document.querySelectorAll(".prevBtn");
  const stepBars = document.querySelectorAll(".step-bar");
  const stepBarTitles = document.querySelectorAll(".step-bar-title");
  const requirementFields = document.querySelectorAll(".requirement-field");
  const applyScholarshipForm = document.getElementById(
    "apply-scholarship-form"
  );
  let currentStep = 0;

  const showStep = (step) => {
    steps.forEach((s, i) => s.classList.toggle("hidden", i !== step));
    stepBars.forEach((bar, i) =>
      bar.classList.toggle("bg-neutral-400", i < step)
    );
    stepBarTitles.forEach((title, i) =>
      title.classList.toggle("text-neutral-400", i < step)
    );
  };

  const submitForm = async () => {
    nextBtns.forEach((btn) => btn.setAttribute("disabled", true));
    resetErrDisplay();
    const form = applyScholarshipForm;
    const formData = new FormData(form);
    formData.append("current-step", currentStep);
    const res = await fetch(form.action, {
      method: form.method,
      body: formData,
    });
    const data = await res.json();
    if (!res.ok) {
      let isAlert = true;
      const err = {
        code: res.status,
        error:
          data?.error ??
          "An internal server error has occured. Please try again later",
        field_errors: data?.field_errors ?? null,
      };
      apiErrorHandler(err, isAlert);
    }
    nextBtns.forEach((btn) => btn.removeAttribute("disabled"));
    if (data.success) {
      return {
        step: data.step,
        data: data?.data,
        message: data?.message,
        success: data.success,
      };
    }
    return false;
  };

  nextBtns.forEach((btn) =>
    btn.addEventListener("click", async () => {
      console.log("clicked");
      const { step, data } = await submitForm();
      if (step == 2 && data) {
        document.querySelector("[data-parent='contact-number']").innerText =
          data.contactNumber;

        document.querySelector("[data-parent='marital-status']").innerText =
          document.querySelector(
            `#marital-status option[value="${data.maritalStatus}"]`
          ).textContent;

        document.querySelector("[data-parent='religion']").innerText =
          document.querySelector(
            `#religion option[value="${data.religion}"]`
          ).textContent;

        document.querySelector("[data-parent='sibling-order']").innerText =
          document.querySelector(
            `#sibling-order option[value="${data.siblingOrder}"]`
          ).textContent;

        document.querySelector(
          "[data-parent='indigenous-affiliation']"
        ).innerText = document.querySelector(
          `#indigenous-affiliation option[value="${data.indigenousAffiliation}"]`
        ).textContent;

        document.querySelector(
          "[data-parent='monthly-income-of-parents']"
        ).innerText = document.querySelector(
          `#monthly-income-of-parents option[value="${data.monthlyIncomeOfParents}"]`
        ).textContent;

        document.querySelector("[data-parent='citizenship']").innerText =
          data.citizenship;
        document.querySelector("[data-parent='address']").innerText =
          data.address;
        document.querySelector("[data-parent='year-level']").innerText =
          data.yearLevel;
        data.requirements.forEach((e, i) => {
          document.querySelector(
            `[data-parent='requirement-parent-${i}']`
          ).innerText = e;
        });
      }
      showStep(step ?? currentStep);
      currentStep = step ?? currentStep;
    })
  );

  finalApplyButton.addEventListener("click", async () => {
    const data = await submitForm();
    if (data.success) {
      showAlert({
        text: data.message,
        icon: "success",
        callback: () => {
          location.replace(`${baseUrl}/scholarships`);
        },
      });
    }
  });

  prevBtns.forEach((btn) =>
    btn.addEventListener("click", () => {
      if (currentStep > 0) currentStep--;
      showStep(currentStep);
    })
  );
  showStep(currentStep);

  applyScholarshipForm.addEventListener("submit", (e) => {
    e.preventDefault();
  });
});
