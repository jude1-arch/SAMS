document.addEventListener("DOMContentLoaded", function () {
  const rememberMeCheckbox = document.getElementById("chk-remember-me");
  const rememberMeLabel = document.querySelector(
    'label[for="chk-remember-me"]'
  );

  if (rememberMeCheckbox && rememberMeLabel) {
    const savedRememberMe = localStorage.getItem("rememberMePreference");
    if (savedRememberMe === "true") {
      rememberMeCheckbox.checked = true;
    }

    rememberMeCheckbox.addEventListener("change", function () {
      localStorage.setItem("rememberMePreference", this.checked);

      if (this.checked) {
        rememberMeLabel.style.color = "#2563eb";
      } else {
        rememberMeLabel.style.color = "";
      }
    });

    if (rememberMeCheckbox.checked) {
      rememberMeLabel.style.color = "#2563eb";
    }

    rememberMeCheckbox.title = "Keep me logged in for 30 days";
    rememberMeLabel.title = "Keep me logged in for 30 days";
  }

  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get("remembered") === "1") {
    const notification = document.createElement("div");
    notification.className =
      "fixed top-4 right-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded shadow-lg z-50";
    notification.innerHTML = `
            <div class="flex items-center">
                <span class="mr-2">✓</span>
                <span>Welcome back! You were automatically logged in.</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-green-700 hover:text-green-900">&times;</button>
            </div>
        `;
    document.body.appendChild(notification);

    setTimeout(() => {
      if (notification.parentElement) {
        notification.remove();
      }
    }, 4000);
  }
});
