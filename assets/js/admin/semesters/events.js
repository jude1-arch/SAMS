import { showAlert } from "../../utils/alert.js";
import { createSemesterAction } from "./actions/createSemesterAction.js";
import { updateSemesterAction } from "./actions/updateSemesterAction.js";
import { activateSemester, getSemesterDetails } from "./api.js";
import { semesterGrid } from "./datatable.js";
import {
  addSemesterForm,
  eEndYearField,
  eSemesterField,
  eStartYearField,
  editSemesterForm,
  semesterField,
} from "./variables.js";

export const bindSemesterEvents = () => {
  let semesterId = 0;
  window.onClickAddSemester = () => {
    openDrawer("addSemester", "Add Semester");
    semesterField.focus();
  };

  window.onClickEditSemester = async (id) => {
    semesterId = id;
    const { data } = await getSemesterDetails(id);
    if (data.semester && data.startYear && data.endYear) {
      const { semester, startYear, endYear } = data;
      openDrawer("editSemester", "Edit Semester");
      eStartYearField.value = startYear;
      eEndYearField.value = endYear;
      eSemesterField.value = semester;
      eSemesterField.focus();
    }
  };

  window.onClickActivateSemester = async (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Are you sure you want to activate this semester?",
      callback: async () => {
        showAlert({
          text: "Activating semester...",
          allowOutsideClick: false,
          showLoaderOnConfirm: true,
        });
        const { data } = await activateSemester(id);
        showAlert({
          text: data.message,
        });
        semesterGrid.forceRender();
      },
    });
  };

  addSemesterForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    createSemesterAction({ target });
  });

  editSemesterForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    updateSemesterAction({ target, id: semesterId });
  });
};
