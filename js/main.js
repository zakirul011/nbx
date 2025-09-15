(function ($) {
	"use strict";

	/*=========================
	PRELOADER JS
	===========================*/
	$(window).on('load', function (event) {
		$('.preloader').delay(500).fadeOut(500);
	});

	// One Page Nav
	var top_offset = $(".header").height() - -80;
	$(".mainmenu ul, .attend-link").onePageNav({
		currentClass: "active",
		scrollOffset: top_offset,
	});

	// reponsive menu
	const triggerOffertBtn = document.querySelectorAll('.header-area .humberger-bar, .mainmenu a')

	triggerOffertBtn.forEach(btn => {
		btn.addEventListener('click', (e)=>{
			e.preventDefault();
			for (let i = 0; i < triggerOffertBtn.length; i++) {
				triggerOffertBtn[i].classList.toggle('active')
			}
			document.querySelector('.offset-menu').classList.toggle('active')
		})
		window.addEventListener('click', (e)=>{
			let t = e.target
			if (!t.closest('.offset-menu') && !t.closest('.humberger-bar')) {
				for (let i = 0; i < triggerOffertBtn.length; i++) {
					triggerOffertBtn[i].classList.remove('active')
				}
				document.querySelector('.offset-menu').classList.remove('active')
			}
		})
	});


  // sticky
  var wind = $(window);
  var sticky = $('.header-area');
  var holder = $('.header-holder')

  holder.css('height', sticky.height())
  wind.on('resize', function () {
    holder.css('height', sticky.height())
  });
  wind.on('scroll', function () {
    var scroll = wind.scrollTop();
    if (scroll < 150) {
      sticky.removeClass('sticky');
    } else {
      sticky.addClass('sticky');
    }
  });

  	/*=========================
	magnificPopup image JS
	===========================*/
	$('.video-btn').magnificPopup({
		type: 'iframe'
	});

	$('.pop-img-btn').magnificPopup({
		type: 'image'
	});
	// $('.gallery-item a').magnificPopup({
	// 	type: 'image',
	// 	gallery: {
	// 		enabled: true,
	// 	}
	// });

	// applyLergestheight
	window.addEventListener('load',()=>{
		applyLergestheight(document.querySelectorAll('.feature-img'))
		applyLergestheight(document.querySelectorAll('.feature-item'))
		applyLergestheight(document.querySelectorAll('.feature-item h5'))
	})
	window.addEventListener('resize',()=>{
		applyLergestheight(document.querySelectorAll('.feature-img'))
		applyLergestheight(document.querySelectorAll('.feature-item'))
		applyLergestheight(document.querySelectorAll('.feature-item h5'))
	})
	function applyLergestheight(items) {
		const itemheight = []
		items.forEach(item => {
			itemheight.push(item.getBoundingClientRect().height)
		});
		items.forEach(item => {
			item.style.height = Math.max.apply(null, itemheight) + 'px'
		});
	}

	
   // niceSelect
   $("select").niceSelect();

	// SCROLL-UP JS
	$.scrollUp({
		scrollName: 'scrollUp', // Element ID
		topDistance: '300', // Distance from top before showing element (px)
		topSpeed: 300, // Speed back to top (ms)
		animation: 'fade', // Fade, slide, none
		animationInSpeed: 200, // Animation in speed (ms)
		animationOutSpeed: 200, // Animation out speed (ms)
		scrollText: '<i class="fal fa-angle-up"></i>', // Text for element
		activeOverlay: false, // Set CSS color to display scrollUp active point, e.g '#00FFFF'
	});

	// MODAL
	const modalWrap = document.querySelectorAll('.modal-wrap')
	modalWrap.forEach((modal, index) => {
		let btns = document.querySelectorAll('.modal-pop-1, .modal-pop-2')
		let close = modal.querySelector('.modal-wrap .humberger-bar')
		btns.forEach(btn => {
			btn.addEventListener('click', (e)=>{
				if (btn.classList.contains('modal-pop-' + (index + 1))) {
					e.preventDefault();
					modalWrap[index].classList.add('active')
				}
			})
		});
		close.addEventListener('click', ()=>{
			modal.classList.remove('active')
		})
	});

	// counterUp
	$('.counting').counterUp({
		delay: 10,
		time: 1500
	});

	// skrollr activation
	var skrollrSetting = {
	forceHeight: false,
	smoothScrollingDuration: 500,
	};
	var s = skrollr.init(skrollrSetting);
	function doubleAction() {
	if (window.matchMedia("(max-width: 991px)").matches) {
		s.destroy();
	} else {
		s = skrollr.init(skrollrSetting)
	}
	};
	
	window.addEventListener('load', () => { doubleAction() });
	window.addEventListener('resize', () => { doubleAction() });


	
  //========== HERO SLIDER ==========>
  $('.hero-slider').slick({
	slidesToShow: 1,
	slidesToScroll: 1,
	dots: true,
	arrows: true,
	fade: true,
	prevArrow: '<button type="button" class="slick-prev"><i class="fal fa-angle-left"></i></button>',
	nextArrow: '<button type="button" class="slick-next"><i class="fal fa-angle-right"></i></button>',
});
//========== HERO SLIDER// ==========>

})(jQuery);