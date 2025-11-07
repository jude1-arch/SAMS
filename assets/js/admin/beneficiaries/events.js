import { showAlert } from "../../utils/alert.js";
import { getBeneficiaryDetails } from "./api.js";

export const bindBeneficiaryEvents = () => {
  window.onClickViewBeneficiary = async (id) => {
    showAlert({
      icon: "loading",
      text: "Fetching details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    const { data } = await getBeneficiaryDetails(id);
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
      openDrawer("viewBeneficiary", "Scholarship Beneficiary Info");
    }
  };
};
