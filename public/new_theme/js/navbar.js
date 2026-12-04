(function(){

	'use strict';

	var siteMenuClone = function() {
		var jsCloneNavs = document.querySelectorAll('.js-clone-nav');
		var siteMobileMenuBody = document.querySelector('.site-mobile-menu-body');
		var siteMobileMenu = document.querySelector('.site-mobile-menu');
		var menuToggle = document.querySelectorAll('.js-menu-toggle');

		if (!siteMobileMenuBody || !jsCloneNavs.length) {
			return;
		}

		jsCloneNavs.forEach(function(nav) {
			var navCloned = nav.cloneNode(true);
			navCloned.setAttribute('class', 'site-nav-wrap');
			siteMobileMenuBody.appendChild(navCloned);
		});

		setTimeout(function() {
			if (!siteMobileMenu) return;

			var hasChildrens = siteMobileMenu.querySelectorAll('.has-children');
			var counter = 0;
			hasChildrens.forEach(function(hasChild) {
				var refEl = hasChild.querySelector('a');
				if (!refEl) return;

				var newElSpan = document.createElement('span');
				newElSpan.setAttribute('class', 'arrow-collapse collapsed');
				hasChild.insertBefore(newElSpan, refEl);

				var arrowCollapse = hasChild.querySelector('.arrow-collapse');
				if (arrowCollapse) {
					arrowCollapse.setAttribute('data-bs-toggle', 'collapse');
					arrowCollapse.setAttribute('data-bs-target', '#collapseItem' + counter);
				}

				var dropdown = hasChild.querySelector('.dropdown');
				if (dropdown) {
					dropdown.setAttribute('class', 'collapse');
					dropdown.setAttribute('id', 'collapseItem' + counter);
				}

				counter++;
			});
		}, 1000);

		var mTog;
		menuToggle.forEach(function(mtoggle) {
			mTog = mtoggle;
			mtoggle.addEventListener('click', function() {
				if (document.body.classList.contains('offcanvas-menu')) {
					document.body.classList.remove('offcanvas-menu');
					mtoggle.classList.remove('active');
					mTog.classList.remove('active');
				} else {
					document.body.classList.add('offcanvas-menu');
					mtoggle.classList.add('active');
					mTog.classList.add('active');
				}
			});
		});

		if (!siteMobileMenu) return;

		var specifiedElement = siteMobileMenu;
		var mt, mtoggleTemp;
		document.addEventListener('click', function(event) {
			var isClickInside = specifiedElement.contains(event.target);
			menuToggle.forEach(function(mtoggle) {
				mtoggleTemp = mtoggle;
				mt = mtoggle.contains(event.target);
			});

			if (!isClickInside && !mt && document.body.classList.contains('offcanvas-menu')) {
				document.body.classList.remove('offcanvas-menu');
				if (mtoggleTemp) {
					mtoggleTemp.classList.remove('active');
				}
			}
		});
	};

	siteMenuClone();

})();
