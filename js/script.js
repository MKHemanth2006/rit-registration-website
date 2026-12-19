$(function () {
  // Mobile menu
  $("#menuBtn").on("click", function () { $("nav").slideToggle(200); });

  // Scroll reveal animation
  var $items = $(".card, h1, h2, .hero, .stat, form, .campus").addClass("reveal");
  function reveal() {
    var bottom = $(window).scrollTop() + $(window).height() - 40;
    $items.not(".show").each(function () {
      if ($(this).offset().top < bottom) $(this).addClass("show");
    });
  }
  $(window).on("scroll resize", reveal);
  reveal();

  // Number counters
  var counted = false;
  function count() {
    var $s = $(".stats");
    if (counted || !$s.length) return;
    if ($s.offset().top > $(window).scrollTop() + $(window).height() - 40) return;
    counted = true;
    $s.find("b").each(function () {
      var $b = $(this);
      $({ n: 0 }).animate({ n: $b.data("target") }, {
        duration: 1500,
        step: function () { $b.text(Math.floor(this.n)); },
        complete: function () { $b.text($b.data("target")); }
      });
    });
  }
  $(window).on("scroll resize", count);
  count();

  // Photo preview
  $("input[name=photo]").on("change", function () {
    var f = this.files[0];
    if (f && /^image\/(jpeg|png)$/.test(f.type)) {
      $("#preview").attr("src", URL.createObjectURL(f)).prop("hidden", false);
    } else {
      $("#preview").prop("hidden", true);
    }
  });

  // Form validation
  $("#regForm").on("submit", function (e) {
    var message = "";
    var empty = $(this).find("input, select, textarea").filter(function () {
      return $.trim($(this).val()) === "";
    });
    var email = $.trim($("[name=email]").val());
    var phone = $.trim($("[name=phone]").val());
    var photo = $("input[name=photo]")[0].files[0];

    if (empty.length) message = "Please fill in all fields.";
    else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) message = "Enter a valid email.";
    else if (!/^[6-9]\d{9}$/.test(phone)) message = "Enter a valid 10-digit mobile number.";
    else if (!/^image\/(jpeg|png)$/.test(photo.type)) message = "Photograph must be a JPG or PNG image.";
    else if (photo.size > 2 * 1024 * 1024) message = "Photograph must be under 2 MB.";

    $("#error").text(message);
    if (message) { e.preventDefault(); $(this).addClass("shake"); setTimeout(function () { $("#regForm").removeClass("shake"); }, 500); }
  });
});

// Extra animations
$(function () {
  // staggered card entrance
  $(".grid").each(function () {
    $(this).children().each(function (i) { $(this).css("transition-delay", (i * 80) + "ms"); });
  });
  // scroll progress bar + back-to-top
  $("body").append('<div id="progress"></div><button id="toTop" aria-label="Back to top">&uarr;</button>');
  $(window).on("scroll", function () {
    var h = $(document).height() - $(window).height();
    $("#progress").css("width", (h > 0 ? $(window).scrollTop() / h * 100 : 0) + "%");
    $("#toTop").toggleClass("on", $(window).scrollTop() > 300);
  });
  $("#toTop").on("click", function () { $("html, body").animate({ scrollTop: 0 }, 500); });
  // faculty filter
  $(".filters button").on("click", function () {
    var f = $(this).data("f");
    $(".filters button").removeClass("on"); $(this).addClass("on");
    $("#facGrid .profile").each(function () {
      var ok = f === "all" || $(this).data("type") === f;
      if (ok) $(this).stop(true).fadeIn(300); else $(this).stop(true).fadeOut(200);
    });
  });
});
