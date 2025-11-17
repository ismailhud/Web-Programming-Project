/**
 * Campus Parking Management - Main JavaScript
 * Fixed for navigation and scroll behavior
 */

(function() {
  "use strict";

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
   * Easy event listener function
   */
  const on = (type, el, listener, all = false) => {
    let selectEl = select(el, all)
    if (selectEl) {
      if (all) {
        selectEl.forEach(e => e.addEventListener(type, listener))
      } else {
        selectEl.addEventListener(type, listener)
      }
    }
  }

  /**
   * Easy on scroll event listener 
   */
  const onscroll = (el, listener) => {
    el.addEventListener('scroll', listener)
  }

  /**
   * Navbar links active state on scroll
   * FIXED: Check for hash links in navmenu
   */
  let navbarlinks = select('#navmenu a[href^="#"]', true)
  const navbarlinksActive = () => {
    if (!navbarlinks || navbarlinks.length === 0) return;
    
    let position = window.scrollY + 200
    navbarlinks.forEach(navbarlink => {
      if (!navbarlink.hash) return
      let section = select(navbarlink.hash)
      if (!section) return
      if (position >= section.offsetTop && position <= (section.offsetTop + section.offsetHeight)) {
        navbarlink.classList.add('active')
      } else {
        navbarlink.classList.remove('active')
      }
    })
  }
  
  window.addEventListener('load', navbarlinksActive)
  onscroll(document, navbarlinksActive)

  /**
   * Scrolls to an element with header offset
   */
  const scrollto = (el) => {
    let header = select('#header')
    if (!header) return;
    
    let offset = header.offsetHeight
    let element = select(el)
    if (!element) return;

    let elementPos = element.offsetTop
    window.scrollTo({
      top: elementPos - offset,
      behavior: 'smooth'
    })
  }

  /**
   * Toggle .header-scrolled class to #header when page is scrolled
   */
  let selectHeader = select('#header')
  if (selectHeader) {
    const headerScrolled = () => {
      if (window.scrollY > 100) {
        selectHeader.classList.add('header-scrolled')
      } else {
        selectHeader.classList.remove('header-scrolled')
      }
    }
    window.addEventListener('load', headerScrolled)
    onscroll(document, headerScrolled)
  }

  /**
   * Back to top button
   */
  let backtotop = select('#scroll-top')
  if (backtotop) {
    const toggleBacktotop = () => {
      if (window.scrollY > 100) {
        backtotop.classList.add('active')
      } else {
        backtotop.classList.remove('active')
      }
    }
    backtotop.addEventListener('click', (e) => {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
    window.addEventListener('load', toggleBacktotop)
    onscroll(document, toggleBacktotop)
  }

  /**
   * Mobile nav toggle
   */
  const mobileNavToggle = select('.mobile-nav-toggle')
  if (mobileNavToggle) {
    on('click', '.mobile-nav-toggle', function(e) {
      let navmenu = select('#navmenu')
      if (navmenu) {
        navmenu.classList.toggle('navmenu-mobile')
        this.classList.toggle('bi-list')
        this.classList.toggle('bi-x')
      }
    })
  }

  /**
   * Mobile nav dropdowns activate
   */
  on('click', '.navmenu .dropdown > a', function(e) {
    let navmenu = select('#navmenu')
    if (navmenu && navmenu.classList.contains('navmenu-mobile')) {
      e.preventDefault()
      this.nextElementSibling.classList.toggle('dropdown-active')
    }
  }, true)

  /**
   * Smooth scroll for hash links
   * FIXED: Works with all # links, not just .scrollto class
   */
  on('click', 'a[href^="#"]', function(e) {
    // Skip if it's a dropdown toggle or empty hash
    if (this.classList.contains('toggle-dropdown') || this.hash === '' || this.hash === '#') {
      return;
    }

    let targetElement = select(this.hash)
    if (targetElement) {
      e.preventDefault()

      let navmenu = select('#navmenu')
      if (navmenu && navmenu.classList.contains('navmenu-mobile')) {
        navmenu.classList.remove('navmenu-mobile')
        let navbarToggle = select('.mobile-nav-toggle')
        if (navbarToggle) {
          navbarToggle.classList.toggle('bi-list')
          navbarToggle.classList.toggle('bi-x')
        }
      }
      scrollto(this.hash)
    }
  }, true)

  /**
   * Scroll with offset on page load with hash links in the url
   */
  window.addEventListener('load', () => {
    if (window.location.hash) {
      if (select(window.location.hash)) {
        setTimeout(() => {
          scrollto(window.location.hash)
        }, 100);
      }
    }
  });

  /**
   * Preloader
   */
  let preloader = select('#preloader');
  if (preloader) {
    window.addEventListener('load', () => {
      preloader.remove()
    });
  }

  // Log successful initialization
  console.log('Main.js initialized successfully');

})();