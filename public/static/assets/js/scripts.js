"use strict";

$(window).on("load", function () {
  $(".loader").fadeOut("slow");
});

feather.replace();
// Global
$(function () {
  let sidebar_nicescroll_opts = {
    cursoropacitymin: 0,
    cursoropacitymax: 0.8,
    zindex: 892
  },
    now_layout_class = null;

  var sidebar_sticky = function () {
    if ($("body").hasClass("layout-2")) {
      $("body.layout-2 #sidebar-wrapper").stick_in_parent({
        parent: $("body")
      });
      $("body.layout-2 #sidebar-wrapper").stick_in_parent({ recalc_every: 1 });
    }
  };
  sidebar_sticky();

  var sidebar_nicescroll;
  var update_sidebar_nicescroll = function () {
    let a = setInterval(function () {
      if (sidebar_nicescroll != null) sidebar_nicescroll.resize();
    }, 10);

    setTimeout(function () {
      clearInterval(a);
    }, 600);
  };

  var sidebar_dropdown = function () {
    if ($(".main-sidebar").length) {
      $(".main-sidebar").niceScroll(sidebar_nicescroll_opts);
      sidebar_nicescroll = $(".main-sidebar").getNiceScroll();

      $(".main-sidebar .sidebar-menu li a.has-dropdown")
        .off("click")
        .on("click", function () {
          var me = $(this);

          me.parent()
            .find("> .dropdown-menu")
            .slideToggle(500, function () {
              update_sidebar_nicescroll();
              return false;
            });
          return false;
        });
    }
  };
  sidebar_dropdown();

  if ($("#top-5-scroll").length) {
    $("#top-5-scroll")
      .css({
        height: 315
      })
      .niceScroll();
  }
  if ($("#scroll-new").length) {
    $("#scroll-new")
      .css({
        height: 200
      })
      .niceScroll();
  }

  $(".main-content").css({
    minHeight: $(window).outerHeight() - 95
  });

  $(".nav-collapse-toggle").click(function () {
    $(this)
      .parent()
      .find(".navbar-nav")
      .toggleClass("show");
    return false;
  });

  $(document).on("click", function (e) {
    $(".nav-collapse .navbar-nav").removeClass("show");
  });

  var toggle_sidebar_mini = function (mini) {
    let body = $("body");

    if (!mini) {
      body.removeClass("sidebar-mini");
      $(".main-sidebar").css({
        overflow: "hidden"
      });
      setTimeout(function () {
        $(".main-sidebar").niceScroll(sidebar_nicescroll_opts);
        sidebar_nicescroll = $(".main-sidebar").getNiceScroll();
      }, 500);
      $(".main-sidebar .sidebar-menu > li > ul .dropdown-title").remove();
      $(".main-sidebar .sidebar-menu > li > a").removeAttr("data-toggle");
      $(".main-sidebar .sidebar-menu > li > a").removeAttr(
        "data-original-title"
      );
      $(".main-sidebar .sidebar-menu > li > a").removeAttr("title");
    } else {
      body.addClass("sidebar-mini");
      body.removeClass("sidebar-show");
      sidebar_nicescroll.remove();
      sidebar_nicescroll = null;
      $(".main-sidebar .sidebar-menu > li").each(function () {
        let me = $(this);

        if (me.find("> .dropdown-menu").length) {
          me.find("> .dropdown-menu").hide();
          me.find("> .dropdown-menu").prepend(
            '<li class="dropdown-title pt-3">' + me.find("> a").text() + "</li>"
          );
        } else {
          me.find("> a").attr("data-toggle", "tooltip");
          me.find("> a").attr("data-original-title", me.find("> a").text());
          $("[data-toggle='tooltip']").tooltip({
            placement: "right"
          });
        }
      });
    }
  };

  // sticky header toggle function
  var toggle_sticky_header = function (sticky) {
    if (!sticky) {
      $(".main-navbar")[0].classList.remove("sticky");
    } else {
      $(".main-navbar")[0].classList += " sticky";
    }
  };

  $('.menu-toggle').on('click', function (e) {
    var $this = $(this);
    $this.toggleClass('toggled');

  });

  $.each($('.main-sidebar .sidebar-menu li.active'), function (i, val) {
    var $activeAnchors = $(val).find('a:eq(0)');

    $activeAnchors.addClass('toggled');
    $activeAnchors.next().show();
  });

  $("[data-toggle='sidebar']").click(function () {
    var body = $("body"),
      w = $(window);

    if (w.outerWidth() <= 1024) {
      body.removeClass("search-show search-gone");
      if (body.hasClass("sidebar-gone")) {
        body.removeClass("sidebar-gone");
        body.addClass("sidebar-show");
      } else {
        body.addClass("sidebar-gone");
        body.removeClass("sidebar-show");
      }

      update_sidebar_nicescroll();
    } else {
      body.removeClass("search-show search-gone");
      if (body.hasClass("sidebar-mini")) {
        toggle_sidebar_mini(false);
      } else {
        toggle_sidebar_mini(true);
      }
    }

    return false;
  });

  var toggleLayout = function () {
    var w = $(window),
      layout_class = $("body").attr("class") || "",
      layout_classes =
        layout_class.trim().length > 0 ? layout_class.split(" ") : "";

    if (layout_classes.length > 0) {
      layout_classes.forEach(function (item) {
        if (item.indexOf("layout-") != -1) {
          now_layout_class = item;
        }
      });
    }

    if (w.outerWidth() <= 1024) {
      if ($("body").hasClass("sidebar-mini")) {
        toggle_sidebar_mini(false);
        $(".main-sidebar").niceScroll(sidebar_nicescroll_opts);
        sidebar_nicescroll = $(".main-sidebar").getNiceScroll();
      }

      $("body").addClass("sidebar-gone");
      $("body").removeClass("layout-2 layout-3 sidebar-mini sidebar-show");
      $("body")
        .off("click")
        .on("click", function (e) {
          if (
            $(e.target).hasClass("sidebar-show") ||
            $(e.target).hasClass("search-show")
          ) {
            $("body").removeClass("sidebar-show");
            $("body").addClass("sidebar-gone");
            $("body").removeClass("search-show");

            update_sidebar_nicescroll();
          }
        });

      update_sidebar_nicescroll();

      if (now_layout_class == "layout-3") {
        let nav_second_classes = $(".navbar-secondary").attr("class"),
          nav_second = $(".navbar-secondary");

        nav_second.attr("data-nav-classes", nav_second_classes);
        nav_second.removeAttr("class");
        nav_second.addClass("main-sidebar");

        let main_sidebar = $(".main-sidebar");
        main_sidebar
          .find(".container")
          .addClass("sidebar-wrapper")
          .removeClass("container");
        main_sidebar
          .find(".navbar-nav")
          .addClass("sidebar-menu")
          .removeClass("navbar-nav");
        main_sidebar.find(".sidebar-menu .nav-item.dropdown.show a").click();
        main_sidebar.find(".sidebar-brand").remove();
        main_sidebar.find(".sidebar-menu").before(
          $("<div>", {
            class: "sidebar-brand"
          }).append(
            $("<a>", {
              href: $(".navbar-brand").attr("href")
            }).html($(".navbar-brand").html())
          )
        );
        setTimeout(function () {
          sidebar_nicescroll = main_sidebar.niceScroll(sidebar_nicescroll_opts);
          sidebar_nicescroll = main_sidebar.getNiceScroll();
        }, 700);

        sidebar_dropdown();
        $(".main-wrapper").removeClass("container");
      }
    } else {
      $("body").removeClass("sidebar-gone sidebar-show");
      if (now_layout_class) $("body").addClass(now_layout_class);

      let nav_second_classes = $(".main-sidebar").attr("data-nav-classes"),
        nav_second = $(".main-sidebar");

      if (
        now_layout_class == "layout-3" &&
        nav_second.hasClass("main-sidebar")
      ) {
        nav_second.find(".sidebar-menu li a.has-dropdown").off("click");
        nav_second.find(".sidebar-brand").remove();
        nav_second.removeAttr("class");
        nav_second.addClass(nav_second_classes);

        let main_sidebar = $(".navbar-secondary");
        main_sidebar
          .find(".sidebar-wrapper")
          .addClass("container")
          .removeClass("sidebar-wrapper");
        main_sidebar
          .find(".sidebar-menu")
          .addClass("navbar-nav")
          .removeClass("sidebar-menu");
        main_sidebar.find(".dropdown-menu").hide();
        main_sidebar.removeAttr("style");
        main_sidebar.removeAttr("tabindex");
        main_sidebar.removeAttr("data-nav-classes");
        $(".main-wrapper").addClass("container");
        // if(sidebar_nicescroll != null)
        //   sidebar_nicescroll.remove();
      } else if (now_layout_class == "layout-2") {
        $("body").addClass("layout-2");
      } else {
        update_sidebar_nicescroll();
      }
    }
  };
  toggleLayout();
  $(window).resize(toggleLayout);

  $("[data-toggle='search']").click(function () {
    var body = $("body");

    if (body.hasClass("search-gone")) {
      body.addClass("search-gone");
      body.removeClass("search-show");
    } else {
      body.removeClass("search-gone");
      body.addClass("search-show");
    }
  });

  // tooltip
  $("[data-toggle='tooltip']").tooltip();

  // popover
  $('[data-toggle="popover"]').popover({
    container: "body"
  });

  // Select2
  if (jQuery().select2) {
    $(".select2").select2();
  }

  // Selectric
  if (jQuery().selectric) {
    $(".selectric").selectric({
      disableOnMobile: false,
      nativeOnMobile: false
    });
  }

  $(".notification-toggle").dropdown();
  $(".notification-toggle")
    .parent()
    .on("shown.bs.dropdown", function () {
      $(".dropdown-list-icons").niceScroll({
        cursoropacitymin: 0.3,
        cursoropacitymax: 0.8,
        cursorwidth: 7
      });
    });

  $(".message-toggle").dropdown();
  $(".message-toggle")
    .parent()
    .on("shown.bs.dropdown", function () {
      $(".dropdown-list-message").niceScroll({
        cursoropacitymin: 0.3,
        cursoropacitymax: 0.8,
        cursorwidth: 7
      });
    });

  if (jQuery().summernote) {
    $(".summernote").summernote({
      dialogsInBody: true,
      minHeight: 250
    });
    $(".summernote-simple").summernote({
      dialogsInBody: true,
      minHeight: 150,
      toolbar: [
        ["style", ["bold", "italic", "underline", "clear"]],
        ["font", ["strikethrough"]],
        ["para", ["paragraph"]]
      ]
    });
  }

  // Dismiss function
  $("[data-dismiss]").each(function () {
    var me = $(this),
      target = me.data("dismiss");

    me.click(function () {
      $(target).fadeOut(function () {
        $(target).remove();
      });
      return false;
    });
  });

  // Collapsable
  $("[data-collapse]").each(function () {
    var me = $(this),
      target = me.data("collapse");

    me.click(function () {
      $(target).collapse("toggle");
      $(target).on("shown.bs.collapse", function () {
        me.html('<i class="fas fa-minus"></i>');
      });
      $(target).on("hidden.bs.collapse", function () {
        me.html('<i class="fas fa-plus"></i>');
      });
      return false;
    });
  });

  // Background
  $("[data-background]").each(function () {
    var me = $(this);
    me.css({
      backgroundImage: "url(" + me.data("background") + ")"
    });
  });

  // Custom Tab
  $("[data-tab]").each(function () {
    var me = $(this);

    me.click(function () {
      if (!me.hasClass("active")) {
        var tab_group = $('[data-tab-group="' + me.data("tab") + '"]'),
          tab_group_active = $(
            '[data-tab-group="' + me.data("tab") + '"].active'
          ),
          target = $(me.attr("href")),
          links = $('[data-tab="' + me.data("tab") + '"]');

        links.removeClass("active");
        me.addClass("active");
        target.addClass("active");
        tab_group_active.removeClass("active");
      }
      return false;
    });
  });

  // Bootstrap 4 Validation
  $(".needs-validation").submit(function () {
    var form = $(this);
    if (form[0].checkValidity() === false) {
      event.preventDefault();
      event.stopPropagation();
    }
    form.addClass("was-validated");
  });

  // alert dismissible
  $(".alert-dismissible").each(function () {
    var me = $(this);

    me.find(".close").click(function () {
      me.alert("close");
    });
  });

  if ($(".main-navbar").length) {
  }

  // Image cropper
  $("[data-crop-image]").each(function (e) {
    $(this).css({
      overflow: "hidden",
      position: "relative",
      height: $(this).data("crop-image")
    });
  });

  // Slide Toggle
  $("[data-toggle-slide]").click(function () {
    let target = $(this).data("toggle-slide");

    $(target).slideToggle();
    return false;
  });

  // Dismiss modal
  $("[data-dismiss=modal]").click(function () {
    $(this)
      .closest(".modal")
      .modal("hide");

    return false;
  });

  // Width attribute
  $("[data-width]").each(function () {
    $(this).css({
      width: $(this).data("width")
    });
  });

  // Height attribute
  $("[data-height]").each(function () {
    $(this).css({
      height: $(this).data("height")
    });
  });

  // Chocolat
  if ($(".chocolat-parent").length && jQuery().Chocolat) {
    $(".chocolat-parent").Chocolat();
  }

  // Sortable card
  if ($(".sortable-card").length && jQuery().sortable) {
    $(".sortable-card").sortable({
      handle: ".card-header",
      opacity: 0.8,
      tolerance: "pointer"
    });
  }

  // Daterangepicker
  if (jQuery().daterangepicker) {
    if ($(".datepicker").length) {
      $(".datepicker").daterangepicker({
        locale: { format: "YYYY-MM-DD" },
        singleDatePicker: true
      });
    }
    if ($(".datetimepicker").length) {
      $(".datetimepicker").daterangepicker({
        locale: { format: "YYYY-MM-DD hh:mm" },
        singleDatePicker: true,
        timePicker: true,
        timePicker24Hour: true
      });
    }
    if ($(".daterange").length) {
      $(".daterange").daterangepicker({
        locale: { format: "YYYY-MM-DD" },
        drops: "down",
        opens: "right"
      });
    }
  }

  // Timepicker
  if (jQuery().timepicker && $(".timepicker").length) {
    $(".timepicker").timepicker({
      icons: {
        up: "fas fa-chevron-up",
        down: "fas fa-chevron-down"
      }
    });
  }

  $("#mini_sidebar_setting").on("change", function () {
    var _val = $(this).is(":checked") ? "checked" : "unchecked";
    if (_val === "checked") {
      toggle_sidebar_mini(true);
    } else {
      toggle_sidebar_mini(false);
    }
  });
  $("#sticky_header_setting").on("change", function () {
    if ($(".main-navbar")[0].classList.contains("sticky")) {
      toggle_sticky_header(false);
    } else {
      toggle_sticky_header(true);
    }
  });

  $(".theme-setting-toggle").on("click", function () {
    if ($(".theme-setting")[0].classList.contains("active")) {
      $(".theme-setting")[0].classList.remove("active");
    } else {
      $(".theme-setting")[0].classList += " active";
    }
  });

  // full screen call

  $(document).on("click", ".fullscreen-btn", function (e) {
    if (
      !document.fullscreenElement && // alternative standard method
      !document.mozFullScreenElement &&
      !document.webkitFullscreenElement &&
      !document.msFullscreenElement
    ) {
      // current working methods
      if (document.documentElement.requestFullscreen) {
        document.documentElement.requestFullscreen();
      } else if (document.documentElement.msRequestFullscreen) {
        document.documentElement.msRequestFullscreen();
      } else if (document.documentElement.mozRequestFullScreen) {
        document.documentElement.mozRequestFullScreen();
      } else if (document.documentElement.webkitRequestFullscreen) {
        document.documentElement.webkitRequestFullscreen(
          Element.ALLOW_KEYBOARD_INPUT
        );
      }
    } else {
      if (document.exitFullscreen) {
        document.exitFullscreen();
      } else if (document.msExitFullscreen) {
        document.msExitFullscreen();
      } else if (document.mozCancelFullScreen) {
        document.mozCancelFullScreen();
      } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen();
      }
    }
  });

  // setting sidebar

  $(".settingPanelToggle").on("click", function () {
    $(".settingSidebar").toggleClass("showSettingPanel");
  }),
    $(".page-wrapper").on("click", function () {
      $(".settingSidebar").removeClass("showSettingPanel");
    });

  // close right sidebar when click outside
  var mouse_is_inside = false;
  $(".settingSidebar").hover(
    function () {
      mouse_is_inside = true;
    },
    function () {
      mouse_is_inside = false;
    }
  );

  $("body").mouseup(function () {
    if (!mouse_is_inside) $(".settingSidebar").removeClass("showSettingPanel");
  });

  $(".settingSidebar-body").niceScroll();

  // theme change event
  $(".choose-theme li").on("click", function () {
    var bodytag = $("body"),
      selectedTheme = $(this),
      prevTheme = $(".choose-theme li.active").attr("title");

    $(".choose-theme li").removeClass("active"),
      selectedTheme.addClass("active");
    $(".choose-theme li.active").data("theme");

    bodytag.removeClass("theme-" + prevTheme);
    bodytag.addClass("theme-" + $(this).attr("title"));
  });

  // dark light sidebar button setting
  $(".sidebar-color input:radio").change(function () {
    if ($(this).val() == "1") {
      $("body").removeClass("dark-sidebar");
      $("body").addClass("light-sidebar");
    } else {
      $("body").removeClass("light-sidebar");
      $("body").addClass("dark-sidebar");
    }
  });

  // dark light layout button setting
  $(".layout-color input:radio").change(function () {
    if ($(this).val() == "1") {
      $("body").removeClass();
      $("body").addClass("light");
      $("body").addClass("light-sidebar");
      $("body").addClass("theme-white");

      $(".choose-theme li").removeClass("active");
      $(".choose-theme li[title|='white']").addClass("active");
      $(".selectgroup-input[value|='1']").prop("checked", true);
    } else {
      $("body").removeClass();
      $("body").addClass("dark");
      $("body").addClass("dark-sidebar");
      $("body").addClass("theme-black");

      $(".choose-theme li").removeClass("active");
      $(".choose-theme li[title|='black']").addClass("active");
      $(".selectgroup-input[value|='2']").prop("checked", true);
    }
  });

  // restore default to dark theme
  $(".btn-restore-theme").on("click", function () {
    //remove all class from body
    $("body").removeClass();
    jQuery("body").addClass("light");
    jQuery("body").addClass("light-sidebar");
    jQuery("body").addClass("theme-white");

    // set default theme
    $(".choose-theme li").removeClass("active");
    $(".choose-theme li[title|='white']").addClass("active");

    $(".select-layout[value|='1']").prop("checked", true);
    $(".select-sidebar[value|='2']").prop("checked", true);
    toggle_sidebar_mini(false);
    $("#mini_sidebar_setting").prop("checked", false);
    $("#sticky_header_setting").prop("checked", true);
    toggle_sticky_header(true);
  });

  //start up class add

  //add default class on body tag
  jQuery("body").addClass("light");
  jQuery("body").addClass("light-sidebar");
  jQuery("body").addClass("theme-white");
  // set theme default color
  $(".choose-theme li").removeClass("active");
  $(".choose-theme li[title|='white']").addClass("active");
  //set default dark or light layout(1=light, 2=dark)
  $(".select-layout[value|='1']").prop("checked", true);
  //set default dark or light sidebar(1=light, 2=dark)
  $(".select-sidebar[value|='1']").prop("checked", true);
  // sticky header default set to true
  $("#sticky_header_setting").prop("checked", true);
});



 /**
   * Easy selector helper function
   */
  const select = (el, all = false) => {
    el = el.trim()
    if (all) {
      return [...document.querySelectorAll(el)]
    } else {
      return document.querySelector(el)
    }
  }

 /**
   * Initiate Datatables
   */
  const datatables = select('.datatable', true)
  datatables.forEach(datatable => {
    new simpleDatatables.DataTable(datatable);
  })

$(document).ready(function(){

     $(".updateProfile").click(function(e){
        e.preventDefault();
        var userId = $("#user_id").val();
        var name = $("#name").val();
        var email = $("#email").val();
        var phone = $("#phone").val();

        let token = $('meta[name="csrf-token"]').attr('content');
        let $button = $(this);

        if(name == "" || email == "" || phone == ""){
            toastr['error']("Both field are required");
            $(".updateProfile").prop("disabled",true)
            setTimeout(() => {
            $(".updateProfile").prop("disabled",false)
            }, 5000);
            return false;
        }else{
            $.ajax({
                url:"/update-profile/"+userId,
                method:"post",
                data:{
                    // updatePassword:accID,
                    name:name,
                    email:email,
                    phone:phone,
                    _token:token,
                },
                success:function(response){
                if (response.status === 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Congrats 💪'+ ' '+ name,
                            text: response.message,
                            timer: 2500,
                            showConfirmButton: true
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        toastr.error(response.message || "Unknown error occurred");
                        $button.prop('disabled', false);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (field, messages) {
                            $.each(messages, function (_, message) {
                                toastr.error(message);
                            });
                        });
                          $button.prop("disabled",true)
                          setTimeout(() => {
                          $button.prop("disabled",false)
                          }, 5000);
                          return false;
                    } else {
                        toastr.error("Something went wrong. Please try again.");
                    }

                    $button.prop('disabled', false);
                }
            })
            return true;
        }
       
    });
    $(".changePassword").click(function(e){
        e.preventDefault();
        var userId = $("#userId").val();
        var current = $("#currentPassword").val();
        var newPass = $("#password").val();
        var confirmPass = $("#password1").val();

           let strongPassword = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/;
             if (!current) {
                Swal.fire('Error', 'Current password is required', 'error');
                return;
              }
              if (!strongPassword.test(newPass)) {
                Swal.fire('Error', 'New password must be at least 8 characters and include uppercase, lowercase, digit, and special character.', 'error');
                return;
              }
              if (newPass !== confirmPass) {
                Swal.fire('Error', 'New password and confirmation do not match.', 'error');
                return;
              }  

              let formData = {
                current_password: current,
                new_password: newPass,
                new_password_confirmation: confirmPass,
                _token: $('input[name="_token"]').val()
              }; 
            $.ajax({
              url: "/change-password/#", // Define route in Laravel routes file
              type: 'POST',
              data: formData,
              success: function(response) {
                Swal.fire('Success', response.message, 'success');
                $('#changePasswordForm')[0].reset();
              },
              error: function(xhr) {
                let errors = xhr.responseJSON?.errors;
                if(errors) {
                  let errorMsg = Object.values(errors).flat().join('<br>');
                  Swal.fire('Error', errorMsg, 'error');
                } else {
                  Swal.fire('Error', xhr.responseJSON?.message || 'Something went wrong', 'error');
                }
              }
            });


       
    });




    $(document).ready(function () {
      
        $('.submit-sale').on('click', function (e) {
            e.preventDefault();

            let $button = $(this);
            $button.prop('disabled', true);

            // Collect CSRF token
            let token = $('meta[name="csrf-token"]').attr('content');

            // Gather all form data
            let items = [];
            $('.sales-item').each(function () {
                let category_id = $(this).find('.category-select').val();
                let product_id = $(this).find('.product-select').val();
                let quantity = $(this).find('.quantity').val();
                let price = $(this).find('.price').val();

                if (category_id && product_id && quantity) {
                    items.push({
                        category_id: category_id,
                        product_id: product_id,
                        quantity: quantity,
                        price: price
                    });
                }
            });

            let total = $('#total').val();

            $.ajax({
                url: "/sales/store", // Replace with your actual route
                type: "POST",
                data: {
                    _token: token,
                    items: items,
                    total: total
                },
                dataType: "json",
                success: function (response) {
                    if (response.status === 200) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: true
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        toastr.error(response.message || "Unknown error occurred");
                        $button.prop('disabled', false);
                    }
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        $.each(errors, function (field, messages) {
                            $.each(messages, function (_, message) {
                                toastr.error(message);
                            });
                        });
                    } else {
                        toastr.error("Something went wrong. Please try again.");
                    }

                    $button.prop('disabled', false);
                }
            });
        });
    });



  // product CRUD START
    $('.create-product').click(function(e) {    
    e.preventDefault();

    let $button = $(this);
    $button.prop('disabled', true); // disable button

      // Collect form inputs
      var product = $("#product").val();
      var category_id = $("#category_id").val();
      var price = $("#price").val();
      var brand = $("#brand").val();
      var quantity = $("#quantity").val();
      var expiry_date = $("#expiry_date").val();
      var description = $("#description").val();

      var formData = {
          product: product,
          category_id: category_id,
          price: price,
          brand: brand,
          quantity: quantity,
          description: description,
          expiry_date: expiry_date,
          _token: $('meta[name="csrf-token"]').attr("content") // CSRF protection
      };

      $.ajax({
          url: "/products/store",
          type: "POST",
          data: formData,
          dataType: "json",
          success: function(response) {
              if (response.status === 200) {
                  // ✅ Show success alert
                  Swal.fire({
                      icon: 'success',
                      title: 'Success!',
                      text: response.message,
                      timer: 2000,
                      showConfirmButton: true
                  }).then(() => {
                      window.location.reload();
                  });
              } else if (response.error) {
                  toastr.error(response.error);
                  // ❌ Delay button re-enable by 3 seconds
                  setTimeout(() => {
                      $button.prop('disabled', false);
                  }, 3000);
              } else {
                  // Unrecognized error format
                  toastr.error("Something went wrong.");
                  setTimeout(() => {
                      $button.prop('disabled', false);
                  }, 3000);
              }
          },
          error: function(xhr) {
              if (xhr.status === 422) {
                  let errors = xhr.responseJSON.errors;
                  $.each(errors, function(field, messages) {
                      $.each(messages, function(_, message) {
                          toastr.error(message);
                      });
                  });
              } else {
                  toastr.error("Server error. Please try again.");
              }

              // ❌ Delay button re-enable by 3 seconds
              setTimeout(() => {
                  $button.prop('disabled', false);
              }, 3000);
          }
      });
    });

    $('.edit-product').on('click', function () {
        var product_id = $(this).data('id');

        if (!product_id) {
            Swal.fire('Oops!', 'product ID not found.', 'warning');
            return;
        }

        // Optional: show loading spinner or disable the button
        let $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: '/products/'+product_id+'/get',
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                // ✅ Populate modal form fields
                $('#product_id').val(response.id);
                $('#_category_id').val(response.category_id);
                $('#_product').val(response.product);
                $('#_description').val(response.description);
                $('#_price').val(response.price);
                $('#_quantity').val(response.quantity);
                $('#_brand').val(response.brand);
                $('#_expiry_date').val(response.expiry_date);
                $('#_description').val(response.description);
                // Add more fields as needed
                // ✅ Now show the modal after fields are populated
                $('#editProductModal').modal('show');
            },
            error: function () {
                toastr.error('Failed to load category data.');
            },
            complete: function () {
                $btn.prop('disabled', false); // re-enable button
            }
        });
    });

    // update-product
    $('.update-product').on('click', function (e) {
        e.preventDefault();

        let productId = $('#product_id').val(); // Hidden input holding user ID
        let category_id = $('#_category_id').val();
        let description = $('#_description').val();
        let product = $('#_product').val();
        let price = $('#_price').val();
        let quantity = $('#_quantity').val();
        let brand = $('#_brand').val();
        let expiry_date = $('#_expiry_date').val();

        // Disable button to prevent double submit
        $(this).prop('disabled', true).html("<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span><b>Updating...</b>");

        $.ajax({
            url: '/products/update/' + productId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _category_id: category_id,
                _product: product,
                _description: description,
                _price: price,
                _quantity: quantity,
                _brand: brand,
                _expiry_date: expiry_date,
            },
            success: function (response) {
                if (response.status === 200) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    toastr.error(response.message || "Something went wrong");
                    $('.update-product').prop('disabled', false).text('Update');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        toastr.error(value);
                    });
                } else {
                    toastr.error("Unexpected error occurred.");
                }
                $('.update-product').prop('disabled', false).text('Update');
            }
        });
    });

     $('.delete-product').on('click',  function (e) { 
        e.preventDefault();

        let productId = $(this).data('id');
        let token = $('meta[name="csrf-token"]').attr('content');

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/products/delete/' + productId,
                    type: 'DELETE',
                    data: {
                        _token: token
                    },
                    success: function (response) {
                        if (response.status === 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: true
                            });

                            // Option 1: Reload the whole page
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                            } else {
                            toastr.error(response.message || 'Deletion failed.');
                        }
                    },
                    error: function () {
                        toastr.error('An error occurred while deleting.');
                    }
                });
            }
        });
     });
  // product CRUD END

    //category crud
    $('.edit-category').on('click', function () {
        var category_id = $(this).data('id');

        if (!category_id) {
            Swal.fire('Oops!', 'category ID not found.', 'warning');
            return;
        }

        // Optional: show loading spinner or disable the button
        let $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: '/categories/get/' + category_id,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                // ✅ Populate modal form fields
                $('#category_id').val(response.id);
                $('#_category').val(response.category);
                $('#_description').val(response.description);
                // Add more fields as needed

                // ✅ Now show the modal after fields are populated
                $('#editCategoryModal').modal('show');
            },
            error: function () {
                toastr.error('Failed to load category data.');
            },
            complete: function () {
                $btn.prop('disabled', false); // re-enable button
            }
        });
    });

     $('.delete-category').on('click',  function (e) { 
        e.preventDefault();

        let categoryId = $(this).data('id');
        let token = $('meta[name="csrf-token"]').attr('content');

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/categories/delete/' + categoryId,
                    type: 'DELETE',
                    data: {
                        _token: token
                    },
                    success: function (response) {
                        if (response.status === 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: true
                            });

                            // Option 1: Reload the whole page
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                            } else {
                            toastr.error(response.message || 'Deletion failed.');
                        }
                    },
                    error: function () {
                        toastr.error('An error occurred while deleting.');
                    }
                });
            }
        });
     });

    // update-category
    $('.update-category').on('click', function (e) {
        e.preventDefault();

        let categoryId = $('#category_id').val(); // Hidden input holding user ID
        let category = $('#_category').val();
        let description = $('#_description').val();

        // Disable button to prevent double submit
        $(this).prop('disabled', true).html("<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span><b>Updating...</b>");

        $.ajax({
            url: '/categories/update/' + categoryId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _category: category,
                _description: description,
            },
            success: function (response) {
                if (response.status === 200) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    toastr.error(response.message || "Something went wrong");
                    $('.update-category').prop('disabled', false).text('Update');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        toastr.error(value);
                    });
                } else {
                    toastr.error("Unexpected error occurred.");
                }
                $('.update-category').prop('disabled', false).text('Update');
            }
        });
    });

  //end category crud


    // user crud
    $('.delete-user').on('click',  function (e) { 
        e.preventDefault();

        let userId = $(this).data('id');
        let token = $('meta[name="csrf-token"]').attr('content');

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/users/delete/' + userId,
                    type: 'DELETE',
                    data: {
                        _token: token
                    },
                    success: function (response) {
                        if (response.status === 200) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Deleted!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: true
                            });

                            // Option 1: Reload the whole page
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                            } else {
                            toastr.error(response.message || 'Deletion failed.');
                        }
                    },
                    error: function () {
                        toastr.error('An error occurred while deleting.');
                    }
                });
            }
        });
    });

    $('.create-user').click(function(e) {
    e.preventDefault();

    let $button = $(this);
    $button.prop('disabled', true); // disable button

    // Collect form inputs
    var name = $("#name").val();
    var role = $("#role").val();
    var email = $("#email").val();
    var phone = $("#phone").val();
    var password = $("#password").val();

    var formData = {
        name: name,
        email: email,
        phone: phone,
        role: role,
        password: password,
        _token: $('meta[name="csrf-token"]').attr("content") // CSRF protection
    };

    $.ajax({
        url: "/users/store",
        type: "POST",
        data: formData,
        dataType: "json",
        success: function(response) {
            if (response.status === 200) {
                // ✅ Show success alert
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: response.message,
                    timer: 2000,
                    showConfirmButton: true
                }).then(() => {
                    window.location.reload();
                });
            } else if (response.error) {
                toastr.error(response.error);
                // ❌ Delay button re-enable by 3 seconds
                setTimeout(() => {
                    $button.prop('disabled', false);
                }, 3000);
            } else {
                // Unrecognized error format
                toastr.error("Something went wrong.");
                setTimeout(() => {
                    $button.prop('disabled', false);
                }, 3000);
            }
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                let errors = xhr.responseJSON.errors;
                $.each(errors, function(field, messages) {
                    $.each(messages, function(_, message) {
                        toastr.error(message);
                    });
                });
            } else {
                toastr.error("Server error. Please try again.");
            }

            // ❌ Delay button re-enable by 3 seconds
            setTimeout(() => {
                $button.prop('disabled', false);
            }, 3000);
        }
    });
    });

    $('.edit-user').on('click', function () {
        var user_id = $(this).data('id');

        if (!user_id) {
            Swal.fire('Oops!', 'User ID not found.', 'warning');
            return;
        }

        // Optional: show loading spinner or disable the button
        let $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: '/users/get/' + user_id,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                // ✅ Populate modal form fields
                $('#user_id').val(response.id);
                $('#_name').val(response.name);
                $('#_email').val(response.email);
                $('#_phone').val(response.phone);
                $('#_role').val(response.role);
                $('#_status').val(response.status);
              
                // Add more fields as needed

                // ✅ Now show the modal after fields are populated
                $('#editUsereModal').modal('show');
            },
            error: function () {
                toastr.error('Failed to load user data.');
            },
            complete: function () {
                $btn.prop('disabled', false); // re-enable button
            }
        });
    });

    $('.update-user').on('click', function (e) {
        e.preventDefault();

        let userId = $('#user_id').val(); // Hidden input holding user ID
        let name = $('#_name').val();
        let email = $('#_email').val();
        let phone = $('#_phone').val();
        let role = $('#_role').val();
        let status = $('#_status').val();

        // Disable button to prevent double submit
        $(this).prop('disabled', true).html("<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span><b>Updating...</b>");

        $.ajax({
            url: '/users/update/' + userId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                _name: name,
                _email: email,
                _phone: phone,
                _role: role,
                _status: status
            },
            success: function (response) {
                if (response.status === 200) {
                    Swal.fire('Success!', response.message, 'success').then(() => {
                        window.location.reload();
                    });
                } else {
                    toastr.error(response.message || "Something went wrong");
                    $('.update-user').prop('disabled', false).text('Update');
                }
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        toastr.error(value);
                    });
                } else {
                    toastr.error("Unexpected error occurred.");
                }
                $('.update-user').prop('disabled', false).text('Update');
            }
        });
    });

    // endofusercrud


    
    $('.authFormBtn').click(function(e){
        // e.preventDefault();
        var email = $("#email").val();
        var password = $("#password").val();

        var data = {
            'email':$("#email").val(),
            'password':$("#password").val(),
        }

        if(email == "" || password == ""){
            toastr['error']('both field are required')
            $(".authFormBtn").prop("disabled",true)
            setTimeout(() => {
            $(".authFormBtn").prop("disabled",false)
            $(this).html("SIGN IN");
            }, 5000);             
            return false;
        }else{     
            // playAuthSound()
            // $(this).html('Authenticating.......'); 
            $(this).html("<span class='spinner-grow spinner-grow-sm' role='status' aria-hidden='true'></span><b>Authenticating.......</b>");


        }

    })

  

  let index = 1;

// Fetch Products by Category
$(document).on('change', '.category-select', function () {
    const categoryId = $(this).val();
    const row = $(this).closest('.sales-item');
    const productSelect = row.find('.product-select');

    if (categoryId) {
        $.get(`/get-products/${categoryId}`, function (products) {
            productSelect.empty().append('<option value="">Select Product</option>');
            products.forEach(product => {
                productSelect.append(`<option value="${product.id}" data-price="${product.price}" data-stock="${product.quantity}" data-name="${product.product}">${product.product}</option>`);
            });
            productSelect.prop('disabled', false);
        });
    } else {
        productSelect.empty().append('<option value="">Select Product</option>').prop('disabled', true);
    }
});

// On Product Change - Show price & available quantity
$(document).on('change', '.product-select', function () {
    const selected = $(this).find(':selected');
    const price = selected.data('price') || 0;
    const stock = selected.data('stock') || 0;
    const row = $(this).closest('.sales-item');
    const productName = selected.data('name') || 'Product';

    row.find('.price').val(price);
    row.find('.available_quantity').val(stock);

    // Handle stock = 0
    if (stock <= 0) {
        toastr.error(`${productName} is out of stock.`);
        $('.quantity').val('').prop('disabled', true);
        $('.submit-sale').prop('disabled', true);
        setTimeout(() => {
            $(".submit-sale").prop("disabled",false)
            }, 3000);             
    } else {
        $('.submit-sale').prop('disabled', false);
    }

    calculateSubtotal(row);
});

// On Quantity Input
$(document).on('input', '.quantity', function () {
    const row = $(this).closest('.sales-item');
    const available = parseInt(row.find('.available_quantity').val()) || 0;
    const quantity = parseInt($(this).val()) || 0;
    const productName = row.find('.product-select option:selected').text();

    if (quantity > available) {
        toastr.error(`Quantity exceeds available stock for ${productName}. Only ${available} left.`);
        $(this).val('').prop('disabled', true);
        $('.submit-sale').prop('disabled', true);
        setTimeout(() => {
            $(this).val('').prop("disabled",false)
          }, 3000); 
    } else {
        $('.submit-sale').prop('disabled', false);
    }

    calculateSubtotal(row);
});

// Subtotal per row
function calculateSubtotal(row) {
    const qty = parseFloat(row.find('.quantity').val()) || 0;
    const price = parseFloat(row.find('.price').val()) || 0;
    const subtotal = qty * price;
    row.find('.subtotal').val(subtotal.toFixed(2));
    calculateTotal();
}

// Total
function calculateTotal() {
    let total = 0;
    $('.subtotal').each(function () {
        total += parseFloat($(this).val()) || 0;
    });
    $('#total').val(total.toFixed(2));
}

// Add Row
$('#add-more').on('click', function () {
    const lastRow = $('.sales-items .sales-item:last');
    const newRow = lastRow.clone();

    // Clear input/select values
    newRow.find('input, select').val('');
    newRow.find('.product-select').prop('disabled', true);

    newRow.find('select, input').each(function () {
        const name = $(this).attr('name');
        if (name) {
            const newName = name.replace(/\d+/, index);
            $(this).attr('name', newName);
        }
    });

    index++;
    $('.sales-items').append(newRow);
});

// Remove Row
$(document).on('click', '.remove-row', function () {
    if ($('.sales-item').length > 1) {
        $(this).closest('.sales-item').remove();
        calculateTotal();
    }
});

})