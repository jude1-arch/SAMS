export const scholarshipTable = document.getElementById(
  "tbl-scholarship-listings"
);

export const addScholarshipForm = document.getElementById(
  "add-scholarship-form"
);
export const nameField = document.getElementById("name");
export const descriptionField = document.getElementById("description");
export const detailsField = document.getElementById("details");
export const deadlineField = document.getElementById("deadline");
export const amountField = document.getElementById("amount");
export const sponsorField = document.getElementById("sponsor");
export const typeField = document.getElementById("type");
export const isRenewableField = document.getElementById("is-renewable");
export const requirementsContainer = document.getElementById(
  "requirementsContainer"
);
export const isExclusiveField = document.getElementById("is-exclusive");
export const offerTypeField = document.getElementById("offer-type");

export const saveScholarshipButton = document.getElementById(
  "save-scholarship-button"
);
export const cancelScholarshipButton = document.getElementById(
  "cancel-scholarship-button"
);

export const editScholarshipButton = document.getElementsByName(
  "edit-scholarship-button"
);
export const editScholarshipForm = document.getElementById(
  "edit-scholarship-form"
);
export const eNameField = document.getElementById("e-name");
export const eDescriptionField = document.getElementById("e-description");
export const eDetailsField = document.getElementById("e-details");
export const eDeadlineField = document.getElementById("e-deadline");
export const eAmountField = document.getElementById("e-amount");
export const eSponsorField = document.getElementById("e-sponsor");
export const eTypeField = document.getElementById("e-type");
export const eIsRenewableField = document.getElementById("e-is-renewable");
export const eRequirementsContainer = document.getElementById(
  "eRequirementsContainer"
);
export const eIsExclusiveField = document.getElementById("e-is-exclusive");
export const eOfferTypeField = document.getElementById("e-offer-type");

export const udpateScholarshipButton = document.getElementById(
  "update-scholarship-button"
);
export const cancelUpdateScholarshipButton = document.getElementById(
  "cancel-update-scholarship-button"
);

export const deactivateScholarshipButton = document.getElementsByName(
  "deactivate-scholarship-button"
);

export const csrfField = document.getElementsByName("_csrf_token");

export let formEnabled = true;
export const setFormEnabledValue = (value) => {
  formEnabled = value;
};

export const viewName = document.getElementById("v-sname");
export const viewType = document.getElementById("v-stype");
export const viewOffer = document.getElementById("v-soffer");
export const viewDescription = document.getElementById("v-description");
export const viewDetails = document.getElementById("v-details");
export const viewReqContainer = document.getElementById(
  "viewRequirementsContainer"
);
export const viewRenewable = document.getElementById("v-renewable");
export const viewExclusive = document.getElementById("v-exclusive");
export const viewDeadline = document.getElementById("v-deadline");
export const viewAmount = document.getElementById("v-amount");
export const viewSponsor = document.getElementById("v-sponsor");
export const viewCampus = document.getElementById("v-campus");

export const addRequirementButton = document.getElementById(
  "add-requirement-button"
);

export const eAddRequirementButton = document.getElementById(
  "add-e-requirement-button"
);
