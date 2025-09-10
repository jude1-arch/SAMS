import { showAlert } from "./alert.js";
import { setFieldError } from "./form.js";

export const apiErrorHandler = (err, isAlert = false) => {
  const { error } = err;
  if (
    err.code === 419 ||
    err.code === 500 ||
    err.code == 409 ||
    err.code == 403 ||
    err.code == 404 ||
    err.code == 401 ||
    err.code == 429
  ) {
    if (isAlert) {
      showAlert({
        text: err.error,
        icon: "error",
        confirmButtonText: err.code === 419 ? "Reload page" : "OK",
        callback: err.code === 419 ? () => window.location.reload() : () => {},
      });
    }
  } else if (err.code === 422) {
    const { field_errors } = err;
    if (isAlert) {
      showAlert({
        text: error,
        icon: "error",
        allowOutsideClick: false,
        allowEscapeKey: false,
        confirmButtonText: err.code === 419 ? "Reload page" : "OK",
        callback: () => {
          setFieldError({
            field_errors,
          });
        },
      });
    } else {
      setFieldError({
        field_errors,
      });
    }
  }
};
