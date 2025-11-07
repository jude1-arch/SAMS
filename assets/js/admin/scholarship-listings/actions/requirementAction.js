import { eRequirementsContainer, requirementsContainer } from "../variables.js";

export const addNewRequirement = () => {
  let currentCount = document.getElementsByName("requirements").length;
  const newReqWrapper = document.createElement("div");
  const parentId = `requirement-${currentCount + 1}`;
  newReqWrapper.id = parentId;
  newReqWrapper.className =
    "mb-2 w-full flex flex-col gap-1 requirement-wrapper";
  newReqWrapper.innerHTML = `
    <div class="flex items-center gap-x-2">
        <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" name="requirements" autocomplete="off">
        <button onclick="onClickRemoveRequirement('${parentId}')" class="h-[34px] w-[34px] rounded-md hover:bg-red-100 flex items-center justify-center" type="button"><i class="fi fi-rr-trash pt-1 text-red-600"></i></button>
    </div>
    <span id="requirements-${currentCount + 1}-err" class="text-red-600"></span>
`;
  requirementsContainer.appendChild(newReqWrapper);
};

export const addNewERequirement = () => {
  let currentCount = document.getElementsByName("e-requirements").length;
  const newReqWrapper = document.createElement("div");
  const parentId = `e-requirement-${currentCount + 1}`;
  newReqWrapper.id = parentId;
  newReqWrapper.className =
    "mb-2 w-full flex flex-col gap-1 e-requirement-wrapper";
  newReqWrapper.innerHTML = `
    <div class="flex items-center gap-x-2">
        <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" name="e-requirements" autocomplete="off">
        <button onclick="onClickRemoveRequirement('${parentId}')" class="h-[34px] w-[34px] rounded-md hover:bg-red-100 flex items-center justify-center" type="button"><i class="fi fi-rr-trash pt-1 text-red-600"></i></button>
    </div>
    <span id="e-requirements-${
      currentCount + 1
    }-err" class="text-red-600"></span>
`;
  eRequirementsContainer.appendChild(newReqWrapper);
};

export const populateRequirement = (value) => {
  let currentCount = document.getElementsByName("e-requirements").length;
  const newReqWrapper = document.createElement("div");
  const parentId = `e-requirement-${currentCount + 1}`;
  newReqWrapper.id = parentId;
  newReqWrapper.className =
    "mb-2 w-full flex flex-col gap-1 e-requirement-wrapper";
  newReqWrapper.innerHTML = `
    <div class="flex items-center gap-x-2">
        <input class="border px-2 py-1 rounded-md focus-visible:ring-4 w-full" type="text" name="e-requirements" autocomplete="off" value="${value}">
        ${
          currentCount > 0
            ? `<button onclick="onClickRemoveRequirement('${parentId}')" class="h-[34px] w-[34px] rounded-md hover:bg-red-100 flex items-center justify-center" type="button"><i class="fi fi-rr-trash pt-1 text-red-600"></i></button>`
            : ""
        }
    </div>
    <span id="e-requirements-${
      currentCount + 1
    }-err" class="text-red-600"></span>
`;
  eRequirementsContainer.appendChild(newReqWrapper);
};

export const removeRequirement = (parent) => {
  document.getElementById(`${parent}`).remove();
  let requirementWrapper = document.querySelectorAll(".requirement-wrapper");
  let eRequirementWrapper = document.querySelectorAll(".requirement-wrapper");
  requirementWrapper.forEach((_, idx) => {
    requirementWrapper[idx].querySelector("span").id = `requirements-${
      idx + 2
    }-err`;
  });
  eRequirementWrapper.forEach((_, idx) => {
    eRequirementWrapper[idx].querySelector("span").id = `e-requirements-${
      idx + 2
    }-err`;
  });
};
