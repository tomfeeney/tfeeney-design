(function () {
  "use strict";

  // Set this to the GA4 web stream Measurement ID for tfeeney-design.com.
  // An empty value keeps analytics disabled until the correct property is known.
  const measurementId = "G-4YZP7P70MX";
  const isProductionHost = ["tfeeney-design.com", "www.tfeeney-design.com"].includes(
    window.location.hostname,
  );

  if (!isProductionHost || !/^G-[A-Z0-9]+$/.test(measurementId)) return;

  window.dataLayer = window.dataLayer || [];
  window.gtag = function () {
    window.dataLayer.push(arguments);
  };
  window.gtag("js", new Date());
  window.gtag("config", measurementId);

  const tag = document.createElement("script");
  tag.async = true;
  tag.src = `https://www.googletagmanager.com/gtag/js?id=${measurementId}`;
  document.head.appendChild(tag);

  document.addEventListener("click", function (event) {
    if (!(event.target instanceof Element)) return;
    const link = event.target.closest("a[href^='mailto:']");
    if (!link) return;

    // A contact click is a lead signal, not a confirmed client inquiry.
    // Do not send the email address or message content to Analytics.
    window.gtag("event", "contact_click", { contact_method: "email" });
  });
})();
