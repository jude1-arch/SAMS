import { apiErrorHandler } from "../../utils/api.js";
export const createCampus = async ({ form, formData }) => {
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

export const getCampusDetails = async (id) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/campuses/${id}`);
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

export const updateCampus = async ({ form, formData }) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${form.action}/${formData.id}`, {
    method: "PUT",
    body: JSON.stringify({
      "e-name": formData["e-name"],
      "e-address": formData["e-address"],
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

export const deleteCampus = async (id) => {
  let data = null;
  const res = await fetch(`${baseUrl}/api/admin/campuses/${id}`, {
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
