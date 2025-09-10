export const setFieldError = ({ field_errors }) => {
  let indexOfInputToFocus = -1;
  const arr = Object.entries(field_errors);
  arr.forEach((e, idx) => {
    const errElement = document.getElementById(e[0]);
    const parent = errElement.closest("div");
    errElement.innerText = e[1];
    if (e[1] !== null) {
      const input =
        parent.querySelector("input") ??
        parent.querySelector("select") ??
        parent.querySelector("textarea") ??
        parent.querySelector("div > input");
      input.classList.add(
        "border-red-600",
        "focus-visible:ring-red-600",
        "outline-none",
        "focus-visible:ring-2"
      );
      if (indexOfInputToFocus === -1) {
        indexOfInputToFocus = idx;
        input.focus();
      }
    }
  });
};

export const removeErrBorder = (input, element) => {
  input.classList.remove(
    "border-red-600",
    "focus-visible:ring-red-600",
    "outline-none",
    "focus-visible:ring-2"
  );
  element.textContent = "";
};

export const resetErrDisplay = () => {
  let errDisplays = document.querySelectorAll("span[id*='-err']");
  let indexOfInputToFocus = -1;
  errDisplays.forEach((element, idx) => {
    const parent = element.closest("div");
    const input =
      parent.querySelector("input") ??
      parent.querySelector("select") ??
      parent.querySelector("textarea") ??
      parent.querySelector("div > input");
    if (indexOfInputToFocus === -1) {
      indexOfInputToFocus = idx;
      input.focus();
    }
    removeErrBorder(input, element);
    input.addEventListener("input", (e) => {
      removeErrBorder(input, element);
    });
  });
};

export const clearForm = (form) => {
  if (form) {
    const requirementsWrapper = document.querySelectorAll(
      ".requirement-wrapper"
    );
    const eRequirementsWrapper = document.querySelectorAll(
      ".e-requirement-wrapper"
    );
    if (requirementsWrapper) {
      requirementsWrapper.forEach((e) => e.remove());
    }
    if (eRequirementsWrapper) {
      eRequirementsWrapper.forEach((e) => e.remove());
    }
    form.querySelectorAll("input, select, textarea").forEach((el) => {
      if (el.name !== "_csrf_token") {
        if (el.type === "checkbox" || el.type === "radio") {
          el.checked = false;
        } else {
          el.value = "";
        }
      }
    });
  } else if (
    document.querySelectorAll("[data-type='display-input']").length > 0
  ) {
    document.querySelectorAll("[data-type='display-input']").forEach((el) => {
      if (el.type === "checkbox" || el.type === "radio") {
        el.checked = false;
      } else {
        el.innerText = "";
        el.innerHTML = "";
      }
    });
  }
};
