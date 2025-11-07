import { apiErrorHandler } from "../../utils/api.js";
export const createProgram = async ({ form, formData }) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(form.action, {
    method: form.method,
    body: formData,
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};

export const getProgramDetails = async (id) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/programs/${id}`);
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
  };
};

export const updateProgram = async ({ form, formData }) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${form.action}/${formData.id}`, {
    method: "PUT",
    body: JSON.stringify({
      "e-department": formData["e-department"],
      "e-code": formData["e-code"],
      "e-description": formData["e-description"],
      _csrf_token: formData["_csrf_token"],
    }),
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
    csrfToken = headers["x-csrf-token"];
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: data?.field_errors ?? null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
    csrfToken,
  };
};

export const deleteProgram = async (id) => {
  let data = null;
  const res = await fetch(`${baseUrl}/api/admin/programs/${id}`, {
    method: "DELETE",
  });
  const headers = Object.fromEntries(res.headers.entries());
  try {
    data = await res.json();
  } catch (e) {
    data = {
      error: headers[`x-msg`],
    };
  }
  if (!res.ok) {
    let isAlert = res.status !== 422;
    const err = {
      code: res.status,
      error:
        data?.error ??
        "An internal server error has occured. Please try again later",
      field_errors: null,
    };
    apiErrorHandler(err, isAlert);
  }
  return {
    data,
  };
};
