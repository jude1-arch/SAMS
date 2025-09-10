import { showAlert } from "../../utils/alert.js";
import { createCampusAction } from "./actions/createCampusAction.js";
import { updateCampusAction } from "./actions/updateCampusAction.js";
import { deleteCampus, getCampusDetails } from "./api.js";
import { campusGrid } from "./datatable.js";
import {
  addCampusForm,
  campusNameField,
  eCampusAddressField,
  eCampusNameField,
  editCampusForm,
} from "./variables.js";

export const bindCampusEvents = () => {
  let campusId = 0;
  window.onClickAddCampus = () => {
    openDrawer("addCampus", "Add Campus");
    campusNameField.focus();
  };

  window.onClickEditCampus = async (id) => {
    campusId = id;
    const { data } = await getCampusDetails(id);
    if (data) {
      const { name, address } = data;
      openDrawer("editCampus", "Edit Campus");
      eCampusNameField.value = name;
      eCampusAddressField.value = address;
      eCampusNameField.focus();
    }
  };

  window.onClickDeleteCampus = async (id) => {
    showAlert({
      icon: "question",
      cancelButtonText: "No",
      confirmButtonText: "Yes",
      text: "Deleting the selected campus is permanent. Are you sure you want to proceed?",
      callback: async () => {
        const { data } = await deleteCampus(id);
        showAlert({
          text: data.message,
        });
        campusGrid.forceRender();
      },
    });
  };

  addCampusForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    createCampusAction({ target });
  });

  editCampusForm.addEventListener("submit", (e) => {
    e.preventDefault();
    const { target } = e;
    updateCampusAction({ target, id: campusId });
  });
};
