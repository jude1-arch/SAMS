import { apiErrorHandler } from "../../utils/api.js";
export const getBeneficiaryDetails = async (id) => {
  let data;
  const res = await fetch(`${baseUrl}/api/admin/beneficiaries/${id}`);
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
