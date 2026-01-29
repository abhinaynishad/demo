jQuery(document).ready(function () {
  jQuery("#contactForm").on("submit", function (e) {
    e.preventDefault();

    jQuery.ajax({
      url: ajaxObj.ajax_url,
      type: "POST",
      data: {
        action: "submit_contact_form",
        name: jQuery("#cf_name").val(),
        email: jQuery("#cf_email").val(),
        message: jQuery("#cf_message").val(),
      },
      success: function (res) {
        if (res.success) {
          Swal.fire("Success", res.data, "success");
          jQuery("#contactForm")[0].reset();
        } else {
          Swal.fire("Error", res.data, "error");
        }
      },
    });
  });
});
