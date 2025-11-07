import { showAlert } from "../../utils/alert.js";
import { createDepartmentAction } from "./actions/createDepartmentAction.js";
import { updateDepartmentAction } from "./actions/updateDepartmentAction.js";
import { deleteDepartment, getDepartmentDetails } from "./api.js";
import { departmentGrid } from "./datatable.js";
import {
  addDepartmentForm,
  departmentNameField,
  eDepartmentCodeField,
  eDepartmentDescriptionField,
  editDepartmentForm,
} from "./variables.js";

export const bindDepartmentEvents = () => {
  let departmentId = 0;
  window.onClickAddDepartment = () => {
    openDrawer("addDepartment", "Add Department");
    departmentNameField.focus();
  };

  window.onClickEditDepartment = async (id) => {
    departmentId = id;
    const { data } = await getDepartmentDetails(id);
    if (data.code && data.description) {
      const { code, description } = data;
      openDrawer("editDepartment", "Edit Department");
      eDepartmentCodeField.value = code;
      eDepartmentDescriptionField.value = description;
      eDepartmentCodeField.focus();
    }
  };

  window.onClickDeleteDepartment = async (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Deleting the selected department is permanent. Are you sure you want to proceed?",
      callback: async () => {
        const { data } = await deleteDepartment(id);
        showAlert({
          text: data.message,
        });
        departmentGrid.forceRender();
      },
    });
  };

  addDepartmentForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    createDepartmentAction({ target });
  });

  editDepartmentForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    updateDepartmentAction({ target, id: departmentId });
  });
};
