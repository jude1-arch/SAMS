import { showAlert } from "../../utils/alert.js";
import { createProgramAction } from "./actions/createProgramAction.js";
import { updateProgramAction } from "./actions/updateProgramAction.js";
import { deleteProgram, getProgramDetails } from "./api.js";
import { programGrid } from "./datatable.js";
import {
  addProgramForm,
  departmentField,
  eDepartmentField,
  eProgramCodeField,
  eProgramDescriptionField,
  editProgramForm,
} from "./variables.js";

export const bindProgramEvents = () => {
  let programId = 0;
  window.onClickAddProgram = () => {
    openDrawer("addProgram", "Add Program");
    departmentField.focus();
  };

  window.onClickEditProgram = async (id) => {
    programId = id;
    const { data } = await getProgramDetails(id);
    if (data.code && data.description) {
      const { code, description, department } = data;
      openDrawer("editProgram", "Edit Program");
      eProgramCodeField.value = code;
      eProgramDescriptionField.value = description;
      eDepartmentField.value = department;
      eDepartmentField.focus();
    }
  };

  window.onClickDeleteProgram = async (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Deleting the selected program is permanent. Are you sure you want to proceed?",
      callback: async () => {
        const { data } = await deleteProgram(id);
        showAlert({
          text: data.message,
        });
        programGrid.forceRender();
      },
    });
  };

  addProgramForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    createProgramAction({ target });
  });

  editProgramForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    updateProgramAction({ target, id: programId });
  });
};
