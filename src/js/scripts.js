/*include /libs/jquery.core.js*/
/*include /libs/slick.js*/
/*include /libs/move.js*/


var Master = {
    onscroll : function(){
        cg_Move.scroll_slides();
    },
};


(function($) { 
	var Master = {
		onready : function(){

			/////////////////// Drawing path - cbo-blocs component ///////////////////
			document.querySelectorAll('#blocsPathAnim').forEach(function (path) {
				var trigger = path.closest('.cbo-blocs, .cbo-herotextpicture, .cbo-contact, .cbo-accordion, .expertslider');

				if (!trigger) {
					console.error("Trigger introuvable pour ce path :", path);
					return;
				}

				var length = path.getTotalLength();
				path.style.strokeDasharray = length;
				path.style.strokeDashoffset = length;

				var observer = new IntersectionObserver(function (entries) {
					entries.forEach(function (entry) {
						if (entry.isIntersecting) {
							path.style.strokeDashoffset = 0;
							observer.unobserve(trigger);
						}
					});
				}, { threshold: 0.2 });

				observer.observe(trigger);
			});


			/////////////////// SLIDER PARTNERS ///////////////////
			$('.cbo-partners .partners-list').each(function(){
				var $slider = $(this);
				$slider.append($slider.html());
				$slider.slick({
					arrows: false,
					dots: false,
					infinite: true,
					slidesToShow: 8,
					slidesToScroll: 1,
					speed: 40000,
					autoplay: true,
					autoplaySpeed: 0,
					cssEase: 'linear',
					variableWidth: false,
					responsive: [
						{ breakpoint: 991, settings: { slidesToShow: 5 } },
						{ breakpoint: 767, settings: { slidesToShow: 4 } },
						{ breakpoint: 500, settings: { slidesToShow: 2 } }
					]
				});
			});


			//////////////// ACCORDION ////////////////
			function initAccordion($container) {
				$container.find('.accordionpicture-list .el-title, .accordion-list .el-title').off('click').on('click', function(){
					var $btn = $(this);
					var $el = $btn.closest('.list-el');
					var $content = $('#' + $btn.attr('aria-controls'));
					var open = $btn.attr('aria-expanded') === 'true';

					// Fermer les autres
					$el.siblings('.list-el.el--open').each(function() {
						var $c = $(this).find('.el-content');
						$(this).removeClass('el--open').find('.el-title').attr('aria-expanded', 'false');
						$c.css('height', $c[0].scrollHeight + 'px');
						$c[0].offsetHeight;
						$c.css('height', '0');
						setTimeout(function(){ $c.attr('hidden', ''); }, 300);
					});

					// Toggle celui-ci
					if(open){
						$btn.attr('aria-expanded', 'false');
						$el.removeClass('el--open');
						$content.css('height', $content[0].scrollHeight + 'px');
						$content[0].offsetHeight;
						$content.css('height', '0');
						setTimeout(function(){ $content.attr('hidden', ''); }, 300);
					} else {
						$btn.attr('aria-expanded', 'true');
						$el.addClass('el--open');
						$content.removeAttr('hidden');
						var fullHeight = $content[0].scrollHeight + 'px';
						$content.css('height', '0');
						$content[0].offsetHeight;
						$content.css('height', fullHeight);
						setTimeout(function(){ $content.css('height', 'auto'); }, 300);
					}
				});
			}

			$(document).ready(function(){
				initAccordion($('.cbo-accordionpicture'));
				initAccordion($('.cbo-accordion'));
			});


			/////////////////// FOOTER TOGGLE ///////////////////
			$('footer .footer-nav .nav-title').on('click', function(){
				$(this).closest('.footer-nav').toggleClass('nav--open');
			});


			/////////////////// SLIDER ARTICLES ///////////////////
			$('.cbo-articles .relation-list, .cbo-casestudies .relation-list').slick({
				arrows: false,
				dots: true,
				slidesToShow: 4,
				slidesToScroll: 1,
				infinite: false,
				autoplay: false,
				autoplaySpeed: 3000,
				adaptiveHeight: true,
				responsive: [
					{
						breakpoint: 1500,
						settings: {
							slidesToShow: 3,
							slidesToScroll: 1
						}
					},
					{
						breakpoint: 1024,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 1
						}
					},
					{
						breakpoint: 767,
						settings: {
							slidesToShow: 1,
							slidesToScroll: 1
						}
					}
				]
			});


			/////////////////// SLIDER TESTIMONIALS ///////////////////
			$('.cbo-testimonialslist .testimonialslist--relation').slick({
				arrows: false,
				dots: true,
				slidesToShow: 2,
				slidesToScroll: 1,
				infinite: false,
				autoplay: false,
				autoplaySpeed: 3000,
				adaptiveHeight: true,
				responsive: [
					{
						breakpoint: 1283,
						settings: {
							slidesToShow: 1,
							slidesToScroll: 1
						}
					}
				]
			});


			/////////////////// ARTICLES FILTERS ///////////////////
			$('.cbo-filters .filters-menu').on('click', function(event){
				event.stopPropagation();
				$('.filters-list').toggleClass('list--open');
				$('.filters-menu').toggleClass('filters-menu-click');
			});

			$('.filters-inner a').filter(function(){
				return this.href === location.href;
			}).addClass('el--active');

			$(document).on('click', function(event) {
				if (!$(event.target).closest('.filters-inner').length) {
					$('.filters-list').removeClass('list--open');
					$('.filters-menu').removeClass('filters-menu-click');
				}
			});

			$('.filters-inner').on('click', function(event){
				event.stopPropagation();
			});


			//////////////// FILTERS URL ////////////////
			var secteursSelect = document.getElementById('secteurs-select');
			if (secteursSelect) {
				secteursSelect.addEventListener('change', function() {
					var url = this.value;
					if (url) {
						window.location.href = url;
					}
				});
			}
		
			var thematiqueSelect = document.getElementById('thematique-select');
			if (thematiqueSelect) {
				thematiqueSelect.addEventListener('change', function() {
					var url = this.value;
					if (url) {
						window.location.href = url;
					}
				});
			}


			//////////////// PICTURE HERO PARALLAX (Multi-sections) ////////////////
			(function() {
				var images = document.querySelectorAll('.parallax-image');
				if (!images.length) return;
			
				var speed = 0.1;
			
				Array.prototype.forEach.call(images, function(img) {
			
					var container = img.parentElement;
					var startScroll = null; // point de référence quand visible
			
					function update() {
						if (startScroll === null) return;
			
						var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
						var relativeY = scrollTop - startScroll;
						var translateY = relativeY * speed;
			
						img.style.transform = 'translateY(' + translateY + 'px)';
					}
			
					// Observer pour activer la parallaxe uniquement quand visible
					var observer = new IntersectionObserver(function(entries) {
						entries.forEach(function(entry) {
							if (entry.isIntersecting) {
								startScroll = window.pageYOffset || document.documentElement.scrollTop;
								window.addEventListener('scroll', onScroll, { passive: true });
								window.addEventListener('resize', onScroll);
							}
						});
					}, {
						threshold: 0.1
					});
			
					observer.observe(container);
			
					var ticking = false;
			
					function onScroll() {
						if (!ticking) {
							ticking = true;
							requestAnimationFrame(function() {
								update();
								ticking = false;
							});
						}
					}
			
				});
			})();


			/////////////////// ADD CHECK TO ACCEPTANCE ///////////////////
			var cbo_forms = {
				init: function () {
				this.bind_checked();
				this.check_checked();
				},
				
				bind_checked: function () {
				$(".cbo-form")
					.find('input[type="radio"], input[type="checkbox"]')
					.on("change", function () {
					cbo_forms.check_checked();
					});
				},
				
				check_checked: function () {
				$(".cbo-form")
					.find('input[type="radio"], input[type="checkbox"]')
					.each(function () {
					if ($(this).is(":checked")) {
						$(this).closest(".form-field").find(".field-inner").addClass("checked");
					} else {
						$(this).closest(".form-field").find(".field-inner").removeClass("checked");
					}
					});
				},
			};
			cbo_forms.init();


			//////////////////// VIDÉO ////////////////////
			$(".cbo-video .icon--player").on("click", function () {
				var container = $(this).closest('.video-player'); 
				var iframe = container.find("iframe");

				var url = iframe.data("src");
				url += url.includes('?') ? '&autoplay=1' : '?autoplay=1';
				iframe.attr("src", url);

				// Animations / classes
				container.find('.player-picture').addClass('remove');
				container.find('.icon--player').addClass('remove');
				container.addClass('player--remove');
			});


			//////////////// STICKY ////////////////
			$(window).scroll(function(){
				if($(window).scrollTop()>160){
					$("header").addClass('header-scroll');
				}else{
					$("header").removeClass('header-scroll');
				}
			})
			.scroll();


			/////////////////// SMARTPHONE NAVIGATION ///////////////////
			$('header .burger-menu').on('click', function(){
				$('.header-nav').toggleClass('nav--open');
				$('.burger-menu').toggleClass('burger-menu-cross');
				$('html').toggleClass('html--hidden');
			});


			///////////////////  SOUS-MENU ///////////////////
			$('header .menu-item-has-children').on('click', function (e) {
				e.stopPropagation();
				var parentLi = $(this);
				$('header .menu-item-has-children').not(parentLi).find('.sub-menu').removeClass('sub-menu_open');
				$('header .menu-item-has-children').not(parentLi).removeClass('active');
				parentLi.find('.sub-menu').toggleClass('sub-menu_open');
				parentLi.toggleClass('active');
			});


			/////////////////// Burger menu - Accessibilité ///////////////////
			var burger = document.querySelector('.burger-menu');
			var nav = document.querySelector('.header-nav');
			if (burger && nav) {
				burger.addEventListener('click', function () {
					var expanded = burger.getAttribute('aria-expanded') === 'true';
					burger.setAttribute('aria-expanded', !expanded);
					burger.classList.toggle('is-active');
					nav.classList.toggle('is-open');
				});
			}


			/////////////////// SLIDER GALLERY ///////////////////
			$('.cbo-gallery .gallery-list').slick({
				arrows : false,
				dots: false,
				speed: 40000,
				slidesToShow: 4,
				slidesToScroll: 4,
				infinite: true,
				adaptiveHeight: true,
				autoplay: true,
				autoplaySpeed: 0,
				cssEase: 'linear',
				responsive: [
					{
						breakpoint: 1283,
						settings: {
							slidesToShow: 3,
							slidesToScroll: 3
						}
					},
					{
						breakpoint: 1024,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 2
						}
					},
					{
						breakpoint: 767,
						settings: {
							slidesToShow: 2,
							slidesToScroll: 2,
						}
					},
				]
			});


			/////////////////// EXPERTS SLIDER ///////////////////
			(function($){
				var $selector = $('.cbo-expertslider .expertslider-list');
				function updateSliderClasses(slick){
					var $all = slick.$slider.find('.slick-slide');
					var slideCount = slick.slideCount || $all.filter('[data-slick-index]').length;
					$all.removeClass('is-prev-1 is-next-1 is-prev-2 is-next-2');

					var $center = $all.filter('.slick-center').first();
					if (!$center.length) {
						return;
					}

					var rawCenter = parseInt($center.attr('data-slick-index'), 10);
					var centerIndex = ((rawCenter % slideCount) + slideCount) % slideCount;
			
					var $prev1 = $center.prevAll('.slick-slide').first();
					var $next1 = $center.nextAll('.slick-slide').first();
					if ($prev1.length) $prev1.addClass('is-prev-1');
					if ($next1.length) $next1.addClass('is-next-1');
			
					var idxPrev2 = (centerIndex - 2 + slideCount) % slideCount;
					var idxNext2 = (centerIndex + 2) % slideCount;

					$all.each(function(){
						var $s = $(this);
						var raw = $s.attr('data-slick-index');
						if (typeof raw === 'undefined') return;
						var n = parseInt(raw, 10);
						if (isNaN(n)) return;
						var norm = ((n % slideCount) + slideCount) % slideCount;
						if (norm === idxPrev2) $s.addClass('is-prev-2');
						if (norm === idxNext2) $s.addClass('is-next-2');
					});
				}

				$selector.on('init reInit afterChange setPosition', function(event, slick){
					slick = slick || $(this).slick('getSlick');
					if (!slick) return;
					updateSliderClasses(slick);
				});

				$selector.on('click', '.slick-slide', function(e){
					e.preventDefault();
					var slick = $selector.slick('getSlick');
					var rawIndex = $(this).attr('data-slick-index');
			
					if (typeof rawIndex !== 'undefined') {
						slick.slickGoTo(parseInt(rawIndex, 10));
					}
				});

				$selector.slick({
					arrows : false,
					dots: true,
					slidesToShow: 4,
					slidesToScroll: 1,
					adaptiveHeight: true,
					infinite: true,
					centerMode: true,
					variableWidth: true,
					responsive: [
						{
							breakpoint: 1283,
							settings: {
								slidesToShow: 1,
								slidesToScroll: 1
							}
						},
					]
				});
			})(jQuery);


			//////////////// SCROLL ANIMATIONS ////////////////
			var scroll = window.requestAnimationFrame || function(callback){ window.setTimeout(callback, 1000/60)};
			var elementsToShow = document.querySelectorAll('.slide-up, .slide-up, .slide-right, .slide-left, .scale-up, .scale-down'); 
			function loop() {
				Array.prototype.forEach.call(elementsToShow, function(element){
					if (isElementInViewport(element)) {
						element.classList.add('anim-scroll');
					} else {
						element.classList.remove('anim-scroll');
					}
				});
				scroll(loop);
			}	
			loop();
			function isElementInViewport(el) {
				if (typeof jQuery === "function" && el instanceof jQuery) {
					el = el[0];
				}
				var rect = el.getBoundingClientRect();
				return (
					(rect.top <= 0&& rect.bottom >= 0)||(rect.bottom >= (window.innerHeight || document.documentElement.clientHeight) && rect.top <= (window.innerHeight || document.documentElement.clientHeight))||(rect.top >= 0 && rect.bottom <= (window.innerHeight || document.documentElement.clientHeight))
				);
			}
			
		},
			
		onload : function(){},
		onresize : function(){},
		onscroll : function(){},
	};
	$(document).ready( function(){
		Master.onready();
	});


	$(window).resize( function(){
		Master.onresize();
	});

	$(window).on('scroll', function(){
		Master.onscroll();
	});

})(jQuery);