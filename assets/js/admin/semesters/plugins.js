import { html } from "../../../vendor/gridjs/gridjs.umd.js";

export const addSemesterButton = () => {
  return html(
    `<button 
        onclick="onClickAddSemester()" 
        class="!bg-green-600 text-white !px-4 !py-2 rounded-md inline-flex items-center justify-end gap-4 hover:!bg-green-500 hover:shadow-md duration-150"
        >
        <i class="fi fi-rr-add pt-1"></i>
          <span>Add Semester</span>
      </button>`
  );
};
