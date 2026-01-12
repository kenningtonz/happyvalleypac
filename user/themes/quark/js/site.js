var isTouch = window.DocumentTouch && document instanceof DocumentTouch;

function scrollHeader() {
	// Has scrolled class on header
	var zvalue = $(document).scrollTop();
	if (zvalue > 75) $("#header").addClass("scrolled");
	else $("#header").removeClass("scrolled");
}

function parallaxBackground() {
	$(".parallax").css(
		"background-positionY",
		$(window).scrollTop() * 0.3 + "px"
	);
}

jQuery(document).ready(function ($) {
	scrollHeader();

	// Scroll Events
	if (!isTouch) {
		$(document).scroll(function () {
			scrollHeader();
			parallaxBackground();
		});
	}

	// Touch scroll
	$(document).on({
		touchmove: function (e) {
			scrollHeader(); // Replace this with your code.
		},
	});

	//Smooth scroll to start
	$("#to-start").click(function () {
		var start_y = $("#start").position().top;
		var header_offset = 45;
		window.scroll({
			top: start_y - header_offset,
			left: 0,
			behavior: "smooth",
		});
		return false;
	});

	//Smooth scroll to top
	$("#to-top").click(function () {
		window.scroll({ top: 0, left: 0, behavior: "smooth" });
		return false;
	});

	// Responsive Menu - Modal
	$("#toggle").click(function () {
		$(this).toggleClass("active");

		// Toggle modal visibility based on button state
		if ($(this).hasClass("active")) {
			// Open modal
			$("#mobileModal").addClass("open");
			$("body").addClass("mobile-nav-open");
		} else {
			// Close modal
			$("#mobileModal").removeClass("open");
			$("body").removeClass("mobile-nav-open");
		}
	});

	// Close modal when clicking close button
	$("#modalClose").click(function () {
		$("#toggle").removeClass("active");
		$("#mobileModal").removeClass("open");
		$("body").removeClass("mobile-nav-open");
	});

	// Close modal when clicking overlay
	$("#modalOverlay").click(function () {
		$("#toggle").removeClass("active");
		$("#mobileModal").removeClass("open");
		$("body").removeClass("mobile-nav-open");
	});

	// Close modal with Escape key
	$(document).keyup(function (e) {
		if (e.key === "Escape") {
			$("#toggle").removeClass("active");
			$("#mobileModal").removeClass("open");
			$("body").removeClass("mobile-nav-open");
		}
	});

	// Tree Menu
	$(".tree").treemenu({ delay: 300 });

	// Image Modal Functionality
	$(".clickable-image").click(function () {
		console.log("click");
		var imageSrc = $(this).data("image-src");
		var imageAlt = $(this).data("image-alt");

		$("#modalImage").attr("src", imageSrc).attr("alt", imageAlt);
		$(".image-modal-caption").text(imageAlt);
		$("#imageModal").addClass("show");
		$("body").addClass("modal-open");
	});

	// Close modal when clicking close button
	$(".image-modal-close").click(function () {
		$("#imageModal").removeClass("show");
		$("body").removeClass("modal-open");
	});

	// Close modal when clicking overlay
	$("#imageModal").click(function (e) {
		if (e.target === this) {
			$("#imageModal").removeClass("show");
			$("body").removeClass("modal-open");
		}
	});

	// Close modal with Escape key
	$(document).keyup(function (e) {
		if (e.key === "Escape" && $("#imageModal").hasClass("show")) {
			$("#imageModal").removeClass("show");
			$("body").removeClass("modal-open");
		}
	});
});
