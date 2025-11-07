import { showAlert } from "../../utils/alert.js";
import {
  approveApplication,
  getApplicationDetails,
  rejectScholarship,
} from "./api.js";
import { applicationGrid } from "./datatable.js";

export const bindApplicationEvents = () => {
  window.onClickActivate = async (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Are you sure you want to approve this application?",
      callback: async () => {
        showAlert({
          icon: "loading",
          text: "Approving Application",
          showConfirmButton: false,
          allowEscapeKey: false,
          allowOutsideClick: false,
        });
        const { data } = await approveApplication(id);
        Swal.close();
        showAlert({
          text: data.message,
        });
        applicationGrid.forceRender();
      },
    });
  };
  window.onClickReject = async (id) => {
    await Swal.fire({
      input: "textarea",
      text: "Are you sure you want to reject this application?",
      inputLabel: "Remarks",
      inputPlaceholder:
        "Type your remarks/reason here why this application is rejected",
      showCancelButton: true,
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      imageUrl: `${baseUrl}/assets/images/gif-question-icon.gif`,
      imageWidth: 100,
      imageHeight: 100,
      confirmButtonColor: "#04bd3f",
      showLoaderOnConfirm: true,
      preConfirm: async (remarks) => {
        const res = await rejectScholarship(id, remarks);
        if (!res.success) {
          Swal.showValidationMessage(res.err.error);
        } else {
          Swal.close();
          showAlert({
            text: res.data.message,
          });
          applicationGrid.forceRender();
        }
      },
      allowOutsideClick: () => !Swal.isLoading(),
    });
  };
  window.onClickViewApplication = async (id) => {
    showAlert({
      icon: "loading",
      text: "Fetching details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    const { data } = await getApplicationDetails(id);
    if (data.success) {
      Swal.close();
      Object.entries(data.detail).forEach((e) => {
        const [key, value] = e;
        const displayEl = document.getElementById(`v-${key}`);
        if (displayEl) displayEl.innerText = value;
      });
      const requirementsContainer = document.getElementById(
        "viewRequirementsContainer"
      );
      const requirementsArr = data.detail.requirements.split("|");
      const uploadedFilename = data.detail.uploadedRequirements.split("|");
      const file = data.detail.file.split("|");
      const fileType = data.detail.fileType.split("|");
      let requirements = "";
      requirementsArr.forEach((e, i) => {
        requirements += `
          <div class="mb-2 w-full border-t-2 my-4 py-4 flex flex-col gap-4">
              <label class="text-neutral-600 text-left w-full">${
                i + 1
              }. ${e}</label>
              <a class="text-white rounded-md py-1 px-3 w-max text-center font-semibold bg-blue-600" href="${baseUrl}/uploads/${
          file[i]
        }" download="${uploadedFilename[i]}">Download</a>
              ${
                fileType[i]?.includes("image")
                  ? `<img src="${baseUrl}/uploads/${file[i]}"/>`
                  : `<object data="${baseUrl}/uploads/${file[i]}" type="${fileType[i]}" width="100%" height="600px"></object>`
              }
          </div>
        `;
      });
      requirementsContainer.innerHTML = requirements;
      openDrawer("viewApplication", "Scholarship Application Info");
    }
  };
};
