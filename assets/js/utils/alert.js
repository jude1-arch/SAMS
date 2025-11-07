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
      imageUrl = `${baseUrl}/assets/images/gif-error-icon.gif`;
      break;
    case "info":
      imageUrl = `${baseUrl}/assets/images/gif-info-icon.gif`;
      break;
    case "warning":
      imageUrl = `${baseUrl}/assets/images/gif-warning-icon.gif`;
      break;
    case "question":
      imageUrl = `${baseUrl}/assets/images/gif-question-icon.gif`;
      break;
    case "loading":
      imageUrl = `${baseUrl}/assets/images/gif-loading-icon.gif`;
      break;
    default:
      imageUrl = `${baseUrl}/assets/images/gif-success-icon.gif`;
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
