let $body,
	windowHeight,
	windowWidth,
	degree = 0.0174532925,
	mediaPoint1 = 1024,
	mediaPoint2 = 768,
	mediaPoint3 = 480,
	mediaPoint4 = 320,
	devStatus = window.productionStatus === "development";
const win = document.body;

$(document).ready(function ($) {
	$body = $("body");
});

$(window).on("load", function () {
	updateSizes();
	loadFunc();
	// allDefautAnim();
	// burgerMobile();
	scrollNav();
	if (windowWidth > mediaPoint1) {
		// popup("14px", ".send_form", ".popup_send");
		// popup("14px", ".call_form", ".popup_call");
	} else {
		// popup("0", ".send_form", ".popup_send");
		// popup("0", ".call_form", ".popup_call");
		burgerMobile();
	}
});

$(window).on("resize", function () {
	resizeFunc();
});

$(window).on("scroll", function () {
	scrollFunc();
});

function loadFunc() {
	calcViewportHeight();
}

function resizeFunc() {
	updateSizes();

	calcViewportHeight();
}

function scrollFunc() {}

function calcViewportHeight() {
	if (isMobile.apple.phone || isMobile.android.phone || isMobile.seven_inch) {
		var vh = window.innerHeight * 0.01;
		document.documentElement.style.setProperty("--vh", vh + "px");
	}
}

function updateSizes() {
	windowWidth = window.innerWidth;
	windowHeight = window.innerHeight;
}

if ("objectFit" in document.documentElement.style === false) {
	document.addEventListener("DOMContentLoaded", function () {
		Array.prototype.forEach.call(
			document.querySelectorAll("img[data-object-fit]"),
			function (image) {
				(image.runtimeStyle || image.style).background =
					'url("' +
					image.src +
					'") no-repeat 50%/' +
					(image.currentStyle
						? image.currentStyle["object-fit"]
						: image.getAttribute("data-object-fit"));

				image.src =
					"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='" +
					image.width +
					"' height='" +
					image.height +
					"'%3E%3C/svg%3E";
			}
		);
	});
}

function succes(success) {
	$(success).toggleClass("active");
	setTimeout(function () {
		$(success).removeClass("active");
	}, 3000);
}

function close(closes) {
	$(closes).toggleClass("active");
	setTimeout(function () {
		$(closes).removeClass("active");
	}, 3000);
}

function getRandomInt(min, max) {
	return Math.floor(Math.random() * (max - min)) + min;
}

function getRandom(min, max) {
	return Math.random() * (max - min) + min;
}

var styles = ["color: red", "background: transparent"].join(";");
var message =
	"Developed by KotoFeelGood https://api.whatsapp.com/send?phone=79615311386&text=%D0%94%D0%BE%D0%B1%D1%80%D1%8B%D0%B9%20%D0%B4%D0%B5%D0%BD%D1%8C%2C%20%D1%8F%20%D0%BF%D0%BE%20%D0%BF%D0%BE%D0%B2%D0%BE%D0%B4%D1%83%20%D1%81%D0%BE%D0%B7%D0%B4%D0%B0%D0%BD%D0%B8%D1%8F%20%D1%81%D0%B0%D0%B9%D1%82%D0%B0";
console.info("%c%s", styles, message);

const singlePostSlider = new Swiper(".sliderPosts", {
	loop: true,
	grabCursor: true,
	pagination: {
		el: ".sliderPosts_pagination",
	},
});

$(document).ready(function () {
	const btns = document.querySelectorAll(".btn");

	btns.forEach((el) => {
		el.addEventListener("click", function (e) {
			let size = Math.max(this.offsetWidth, this.offsetHeight),
				x = e.offsetX - size / 2,
				y = e.offsetY - size / 2,
				wave = this.querySelector(".wave");

			// Create an element if it doesn't exist
			if (!wave) {
				wave = document.createElement("span");
				wave.className = "wave";
			}
			wave.style.cssText = `width:${size}px;height:${size}px;top:${y}px;left:${x}px`;
			this.appendChild(wave);
		});
	});
});

const btnSubmit = document.querySelectorAll('input[type="submit"]');
Array.from(btnSubmit).map((item) => {
	item.addEventListener("click", (e) => {
		e.preventDefault();
		close(".close");
	});
});

// function allDefautAnim(bottom = false, start = '-=30% center', end = 'bottom') {
// 	const paralaxWrapper = Array.from(document.querySelectorAll('.sec_anim')).map(function(el) {
// 		const arr = Array.from(el.querySelectorAll('.el_anim')).map(function (item, index) {
// 			const tl = gsap.timeline();
// 			ScrollTrigger.create({
// 				animation: tl,
// 				trigger: el,
// 				start: start,
// 				end: end,
// 				ease: 'none',
// 			})
// 			tl.fromTo(item, {
// 				y: 100,
// 				duration: .4,
// 				autoAlpha: 0,
// 			}, {
// 				y: 0,
// 				autoAlpha: 1,
// 				delay: 0.1 + (0.1 * index),
// 			});
// 		});
// 	});
// }

// function popup(pr) {

// 	let popupForms = document.querySelector('.popup')
// 	let popupFormsTrigger = document.querySelectorAll('.send_form')
// 	let popupFormsClose = document.querySelectorAll('.popupFormsClose')
// 	let popupFormsSubmit = popupForms.querySelector('button[type="submit"]')
// 	const burgerPopup = document.querySelector('.burger')

// 	Array.from(popupFormsTrigger).map((item) => {
// 		item.addEventListener('click', () => {
// 			popupForms.classList.add('active');
// 			win.style.overflow = "hidden";
// 			win.style.paddingRight = pr;
// 			burgerPopup.classList.remove('active')
// 		})
// 	})

// 	Array.from(popupFormsClose).map((item) => {
// 		item.addEventListener('click', () => {
// 			popupForms.classList.remove('active')
// 			win.style.overflow = "";
// 			win.style.paddingRight = "";
// 		})
// 	})

// 	popupFormsSubmit.addEventListener('click', () => {
// 		popupForms.classList.remove('active')
// 		win.style.overflow = "";
// 		win.style.paddingRight = "";
// 	})
// }

// function burgerMobile() {
// 	const triggerBurger = document.querySelector('.burger_trigger')
// 	const burgerPopup = document.querySelector('.burger')
// 	const burgerFail = document.querySelectorAll('.burger_closer')

// 	triggerBurger.addEventListener('click', () => {
// 		burgerPopup.classList.add('active')
// 		win.style.overflow = "";
// 	})

// 	triggerBurger.addEventListener('click', () => {
// 		burgerPopup.classList.add('active')
// 		win.style.overflow = "";
// 	})

// 	Array.from(burgerFail).map((item) => {
// 		item.addEventListener('click', () => {
// 			burgerPopup.classList.remove('active')
// 			win.style.overflow = "";
// 		})
// 	})

// }

// $(document).ready(function() {

// 	$(".forms_action input").on("blur input focus", function() {
// 		var $field = $(this).closest("li");
// 		if (this.value) {
// 			$field.addClass("filled");
// 		} else {
// 			$field.removeClass("filled");
// 		}
// 	});

// 	$(".forms_action input").on("focus", function() {
// 		var $field = $(this).closest("li");
// 		if (this) {
// 			$field.addClass("filled");
// 		} else {
// 			$field.removeClass("filled");
// 		}
// 	});
// })

// function accordion(title, content) {
// 	// hide all content
// 	let accordionTitle = $(title),
// 		accordionContent = $(content);
// 	$(accordionContent).not(":nth-child(1)")

// 	$(accordionTitle).on('click', function () {
// 		let $this = $(this);
// 		$this.parent().toggleClass('active_mod').siblings().removeClass('active_mod');
// 		$(accordionContent).slideUp();

// 		if (!$this.next().is(":visible")) {
// 			$this.next().slideDown();
// 		}
// 	});
// };

// accordion('.faq_item_head', '.faq_item_content');

// function popup(style, btn, popups) {
// 	let trigger = document.querySelectorAll(btn);
// 	let pop = document.querySelector(popups);

// 	let remove = pop.querySelectorAll(".remove_popup");

// 	trigger.forEach((item) => {
// 		item.addEventListener("click", () => {
// 			pop.classList.add("active");
// 			win.style.overflow = "hidden";
// 			win.style.paddingRight = style;
// 		});
// 	});

// 	remove.forEach((item) => {
// 		item.addEventListener("click", () => {
// 			pop.classList.remove("active");
// 			win.style.overflow = "";
// 			win.style.paddingRight = "";
// 		});
// 	});
// }
$(document).ready(function () {
	var inputsTel = document.querySelectorAll('input[type="tel"]');
	Inputmask({
		mask: "+7 (999) 999-99-99",
		showMaskOnHover: false,
	}).mask(inputsTel);
});

// https://twitter.com/uixmat

function scrollNav() {
	$(".smooth_scroll").click(function () {
		$(".active").removeClass("active");
		$(this).addClass("active");

		$("html, body")
			.stop()
			.animate(
				{
					scrollTop: $($(this).attr("href")).offset().top - 160,
				},
				600
			);
		return false;
	});
}

$(window).on("scroll", function () {
	var scrolled = $(this).scrollTop();
	if (scrolled > 50) {
		$(".header").addClass("fixed");
	}
	if (scrolled <= 50) {
		$(".header").removeClass("fixed");
	}
});

function burgerMobile() {
	const burger = document.querySelector(".burger");
	const burgerTrigger = document.querySelector(".header_burger");
	const header = document.querySelector(".header");
	const burgerRemove = document.querySelectorAll("burger_nav li");
	const removeAdd = document.querySelectorAll('.remove_burger')

	burgerRemove.forEach((item) => {
		item.addEventListener("click", function () {
			burgerTrigger.classList.remove("active");
			burger.classList.remove("active");
			header.classList.remove("active");
		});
	});

	removeAdd.forEach((item) => {
		item.addEventListener("click", function () {
			burgerTrigger.classList.remove("active");
			burger.classList.remove("active");
			header.classList.remove("active");
		});
	});



	burgerTrigger.addEventListener("click", () => {
		burgerTrigger.classList.toggle("active");
		burger.classList.toggle("active");
		header.classList.toggle("active");
	});
}

const singleGallery = new Swiper(".gallery_slider", {
	loop: true,
	grabCursor: true,
	spaceBetween: 20,
	watchOverflow: true,
	pagination: {
		el: ".gallery-pagination",
		clickable: true, // Добавляет возможность переключать слайды по клику
	},
	breakpoints: {
		320: {
			slidesPerView: 1,
			spaceBetween: 10,
		},
		480: {
			slidesPerView: 2,
			spaceBetween: 15,
		},
		768: {
			slidesPerView: 3,
			spaceBetween: 20,
		},
		1024: {
			slidesPerView: 4,
			spaceBetween: 30,
		},
	}
});

const reviewsSlider = new Swiper(".reviews_slider", {
	loop: true,
	grabCursor: true,
	spaceBetween: 20,
	watchOverflow: true,
	autoplay: true,
	breakpoints: {
		320: {
			slidesPerView: 1,
			spaceBetween: 10,
		},
		480: {
			slidesPerView: 2,
			spaceBetween: 15,
		},
		768: {
			slidesPerView: 3,
			spaceBetween: 20,
		},
		1024: {
			slidesPerView: 4,
			spaceBetween: 30,
		},
	}
});


// Миниатюры (если есть)
if (document.querySelector(".single_gallery_thumb .swiper-slide")) {
	const singleGalleryThumb = new Swiper(".single_gallery_thumb", {
		spaceBetween: 10,
		slidesPerView: 4,
		freeMode: true,
		watchSlidesProgress: true,
		clickable: true
	});

	// Подключаем thumb только если их больше 1
	singleGallery.thumbs.swiper = singleGalleryThumb;
}

document.addEventListener("DOMContentLoaded", function () {
	const burgerNav = document.querySelector(".burger_nav");

	if (!burgerNav) return;

	const menuItems = burgerNav.querySelectorAll(".menu-item-has-children > a");

	menuItems.forEach(item => {
		item.addEventListener("click", function (event) {
			event.preventDefault(); // Предотвращаем переход по пустой ссылке #

			const parent = this.parentElement;
			const submenu = parent.querySelector(".sub-menu");

			if (submenu) {
				// Закрываем все остальные подменю внутри .burger_nav
				burgerNav.querySelectorAll(".menu-item-has-children").forEach(el => {
					if (el !== parent) {
						el.classList.remove("active");
						el.querySelector(".sub-menu").style.maxHeight = null;
					}
				});

				// Переключаем активный класс
				parent.classList.toggle("active");

				if (parent.classList.contains("active")) {
					submenu.style.maxHeight = submenu.scrollHeight + "px";
				} else {
					submenu.style.maxHeight = null;
				}
			}
		});
	});

	// Открываем активное меню по умолчанию
	burgerNav.querySelectorAll(".menu-item-has-children.current-menu-arent, .menu-item-has-children.active").forEach(item => {
		const submenu = item.querySelector(".sub-menu");
		if (submenu) {
			item.classList.add("active");
			submenu.style.maxHeight = submenu.scrollHeight + "px";
		}
	});
});


Fancybox.bind(".single_slide__img a", {
	groupAll: true,
	thumbs: {
		autoStart: true,
	},
});



