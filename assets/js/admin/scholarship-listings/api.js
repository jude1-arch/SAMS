import { apiErrorHandler } from "../../utils/api.js";
export const createScholarship = async ({ form, formData }) => {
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

export const getScholarshipDetails = async (id) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/scholarships/${id}`);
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
  return new Promise((res) => {
    setTimeout(() => {
      res({
        data,
      });
    }, 500);
  });
};

export const updateScholarship = async ({ form, formData }) => {
  let data = null;
  let csrfToken = null;
  const res = await fetch(`${form.action}/${formData.id}`, {
    method: "PUT",
    body: JSON.stringify({
      "e-name": formData["e-name"],
      "e-type": formData["e-type"],
      "e-offer-type": formData["e-offer-type"],
      "e-description": formData["e-description"],
      "e-details": formData["e-details"],
      "e-is-renewable": formData["e-is-renewable"],
      "e-is-exclusive": formData["e-is-exclusive"],
      "e-deadline": formData["e-deadline"],
      "e-amount": formData["e-amount"],
      "e-sponsor": formData["e-sponsor"],
      "e-requirements": formData["e-requirements"],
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

export const activateScholarship = async (id) => {
  let data = null;
  const res = await fetch(`${baseUrl}/api/admin/scholarships/${id}`, {
    method: "PATCH",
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

export const deactivateScholarship = async (id) => {
  let data = null;
  const res = await fetch(`${baseUrl}/api/admin/scholarships/${id}`, {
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
