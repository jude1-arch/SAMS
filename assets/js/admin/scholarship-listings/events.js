import { showAlert } from "../../utils/alert.js";
import { createScholarshipAction } from "./actions/createScholarshipAction.js";
import {
  addNewERequirement,
  addNewRequirement,
  populateRequirement,
  removeRequirement,
} from "./actions/requirementAction.js";
import { updateScholarshipAction } from "./actions/updateScholarshipAction.js";
import {
  activateScholarship,
  deactivateScholarship,
  getScholarshipDetails,
} from "./api.js";
import { scholarshipGrid } from "./datatable.js";
import {
  addRequirementButton,
  addScholarshipForm,
  eAddRequirementButton,
  eAmountField,
  eDeadlineField,
  eDescriptionField,
  eDetailsField,
  editScholarshipForm,
  eIsExclusiveField,
  eIsRenewableField,
  eNameField,
  eOfferTypeField,
  eSponsorField,
  eTypeField,
  nameField,
  viewAmount,
  viewCampus,
  viewDeadline,
  viewDescription,
  viewDetails,
  viewExclusive,
  viewName,
  viewOffer,
  viewRenewable,
  viewReqContainer,
  viewSponsor,
  viewType,
} from "./variables.js";
export const bindScholarshipEvents = () => {
  bindScholarshipAnyEvents();
  let scholarshipId = 0;
  window.onClickAddScholarship = () => {
    openDrawer("addScholarship", "Add Scholarship");
    nameField.focus();
  };
  window.onClickRemoveRequirement = (parent) => {
    removeRequirement(parent);
  };
  addRequirementButton.addEventListener("click", () => {
    addNewRequirement();
  });

  eAddRequirementButton.addEventListener("click", () => {
    addNewERequirement();
  });

  window.onClickEditScholarship = async (id) => {
    scholarshipId = id;
    showAlert({
      icon: "loading",
      text: "Fetching details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    const { data } = await getScholarshipDetails(id);
    if (data.name) {
      const {
        name,
        type,
        offer_type,
        description,
        details,
        is_renewable,
        is_exclusive,
        uDeadline,
        uAmount,
        sponsor,
      } = data;
      Swal.close();
      openDrawer("editScholarship", "Edit Scholarship");
      const reqStr = data.requirements;
      if (reqStr) {
        const requirementsArr = reqStr.split("|");
        requirementsArr.forEach((e) => {
          populateRequirement(e);
        });
      }
      eNameField.value = name;
      eTypeField.value = type;
      eOfferTypeField.value = offer_type;
      eDescriptionField.value = description;
      eDetailsField.value = details;
      eIsRenewableField.checked = is_renewable == 1;
      eIsExclusiveField.checked = is_exclusive == 1;
      eDeadlineField.value = uDeadline;
      eAmountField.value = uAmount;
      eSponsorField.value = sponsor;
      eNameField.focus();
    }
  };

  window.onClickActivateScholarship = (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Are you sure you want to activate this scholarship?",
      callback: async () => {
        const { data } = await activateScholarship(id);
        showAlert({
          text: data.message,
        });
        scholarshipGrid.forceRender();
      },
    });
  };

  window.onClickDeactivateScholarship = (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Are you sure you want to deactivate this scholarship?",
      callback: async () => {
        const { data } = await deactivateScholarship(id);
        showAlert({
          text: data.message,
        });
        scholarshipGrid.forceRender();
      },
    });
  };

  addScholarshipForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    createScholarshipAction({ target });
  });

  editScholarshipForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    updateScholarshipAction({ target, id: scholarshipId });
  });
};

export const bindScholarshipAnyEvents = () => {
  window.onClickViewScholarship = async (id) => {
    showAlert({
      icon: "loading",
      text: "Fetching details",
      showConfirmButton: false,
      allowEscapeKey: false,
      allowOutsideClick: false,
    });
    const { data } = await getScholarshipDetails(id);
    if (data.name) {
      const requirementsArr = data.requirements.split("|");
      let requirements = "";
      requirementsArr.forEach((e) => {
        requirements += `
          <div class="mb-2 w-full">
              <div class="bg-gray-200 min-h-[34px] h-max w-full rounded py-1 px-2 flex items-center">${e}</div>
          </div>
        `;
      });
      viewName.innerText = data.name;
      viewType.innerText = data.type;
      viewOffer.innerText = data.offer_type;
      viewDescription.innerText = data.description;
      viewDetails.innerText = data.details;
      viewReqContainer.innerHTML = requirements;
      viewRenewable.checked = data.is_renewable == 1;
      viewExclusive.checked = data.is_exclusive == 1;
      viewDeadline.innerText = data.deadline;
      viewAmount.innerText = data.amount;
      viewSponsor.innerText = data.sponsor;
      if (viewCampus) {
        viewCampus.innerText = data.campus;
      }
      Swal.close();
      openDrawer("viewScholarship", "Scholarship Info");
    }
  };
};
