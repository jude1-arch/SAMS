export const showAlert = ({
  title = "",
  text = "",
  icon = "success",
  confirmButtonText = "OK",
  showConfirmButton = true,
  cancelButtonText = undefined,
  allowOutsideClick = true,
  allowEscapeKey = true,
  timer = null,
  callback = null,
} = {}) => {
  let imageUrl = "";
  switch (icon) {
    case "error":
      imageUrl = "/assets/images/gif-error-icon.gif";
      break;
    case "info":
      imageUrl = "/assets/images/gif-info-icon.gif";
      break;
    case "warning":
      imageUrl = "/assets/images/gif-warning-icon.gif";
      break;
    case "question":
      imageUrl = "/assets/images/gif-question-icon.gif";
      break;
    case "loading":
      imageUrl = "/assets/images/gif-loading-icon.gif";
      break;
    default:
      imageUrl = "/assets/images/gif-success-icon.gif";
  }
  return Swal.fire({
    title,
    text,
    icon: undefined,
    imageUrl,
    imageWidth: 100,
    imageHeight: 100,
    confirmButtonText,
    confirmButtonColor: "#04bd3f",
    showCancelButton: cancelButtonText !== undefined,
    cancelButtonText,
    showConfirmButton,
    allowOutsideClick,
    allowEscapeKey,
    timer,
  }).then((result) => {
    if (callback && result.isConfirmed) {
      callback(result);
    }
  });
};
