<<<<<<< HEAD
/**
 * Template Name: Arsha
 * Main Template JavaScript File  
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
   */
  let navbarlinks = select('#navmenu .scrollto', true)
  const navbarlinksActive = () => {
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
    let offset = header.offsetHeight

    let elementPos = select(el).offsetTop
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
    window.addEventListener('load', toggleBacktotop)
    onscroll(document, toggleBacktotop)
  }

  /**
   * Mobile nav toggle
   */
  on('click', '.mobile-nav-toggle', function(e) {
    select('#navmenu').classList.toggle('navmenu-mobile')
    this.classList.toggle('bi-list')
    this.classList.toggle('bi-x')
  })

  /**
   * Mobile nav dropdowns activate
   */
  on('click', '.navmenu .dropdown > a', function(e) {
    if (select('#navmenu').classList.contains('navmenu-mobile')) {
      e.preventDefault()
      this.nextElementSibling.classList.toggle('dropdown-active')
    }
  }, true)

  /**
   * Scroll with offset on links with a class name .scrollto
   */
  on('click', '.scrollto', function(e) {
    if (select(this.hash)) {
      e.preventDefault()

      let navmenu = select('#navmenu')
      if (navmenu.classList.contains('navmenu-mobile')) {
        navmenu.classList.remove('navmenu-mobile')
        let navbarToggle = select('.mobile-nav-toggle')
        navbarToggle.classList.toggle('bi-list')
        navbarToggle.classList.toggle('bi-x')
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
        scrollto(window.location.hash)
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

})();
=======
// Hybrid Router: in-page sections (Home) + SPA views (app pages)
const appRoot = document.getElementById("app");

// Sections that live INSIDE index.html (scroll targets)
const sectionIds = [
  "home",          // hero / top
  "about",         // about section on landing
  "home-services", // services preview on landing
  "contact"        // contact section on landing
];

// SPA views injected into #app
const viewRoutes = {
  dashboard: "dashboard",
  zones: "zones",
  spots: "spots",
  reservations: "reservations",
  vehicles: "vehicles",
  users: "users",
  login: "login",
  register: "register",
  services: "services",
  gallery: "portfolio"
};

const DEFAULT_VIEW = "dashboard";

// Smooth scrolling for in-page sections
function scrollToSection(id) {
  const el = document.getElementById(id);
  if (!el) return;
  // account for fixed header
  const header = document.getElementById("header");
  const headerH = header ? header.offsetHeight : 0;
  const top = el.getBoundingClientRect().top + window.pageYOffset - headerH;
  window.scrollTo({ top, behavior: "smooth" });
  // Re-init animations when the section comes into view
  if (window.AOS && typeof AOS.init === "function") AOS.init();
}

// Inject an SPA view
async function loadView(name) {
  try {
    const res = await fetch(`./${name}.html`, { cache: "no-store" });
    if (!res.ok) throw new Error(`View not found: ${name}`);
    const html = await res.text();
    appRoot.innerHTML = html;
    runViewBootstraps(name);
    // scroll page so injected view header is visible
    const header = document.getElementById("header");
    const headerH = header ? header.offsetHeight : 0;
    const top = appRoot.getBoundingClientRect().top + window.pageYOffset - headerH;
    window.scrollTo({ top, behavior: "smooth" });
  } catch (err) {
    appRoot.innerHTML = `<div class="alert alert-danger m-3"><strong>Error:</strong> ${err.message}</div>`;
  }
}

// Re-init template/vendor scripts after each route
function runViewBootstraps(name) {
  if (window.AOS && typeof AOS.init === "function") AOS.init();

  if (window.GLightbox && typeof GLightbox === "function") {
    try { window._gl && window._gl.destroy(); } catch (e) { }
    window._gl = GLightbox({ selector: ".glightbox" });
  }

  if (window.Swiper) {
    document.querySelectorAll(".swiper").forEach(el => {
      if (!el.dataset.swiperBound) {
        // basic example config; adjust if your theme provides options
        new Swiper(el, { loop: true, slidesPerView: 1, spaceBetween: 24 });
        el.dataset.swiperBound = "1";
      }
    });
  }

  if (window.PureCounter) { new PureCounter(); }

  // Optional per-view hook like window.init_dashboard()
  const hook = window[`init_${name}`];
  if (typeof hook === "function") hook();
}

// Main router: decide if hash is a section or a view
function routeFromHash() {
  const hash = (location.hash || "").replace("#", "").trim();

  // 1) In-page section (Home / landing)
  if (sectionIds.includes(hash)) {
    // ensure #app is empty when we're on the landing page
    if (appRoot && appRoot.innerHTML.trim() === "") {
      // nothing to do, just scroll
    }
    scrollToSection(hash);
    return;
  }

  // 2) SPA view
  const view = viewRoutes[hash] ? hash : DEFAULT_VIEW;
  loadView(viewRoutes[view]);
}

window.addEventListener("hashchange", routeFromHash);
window.addEventListener("load", routeFromHash);

>>>>>>> da8b1dfc7533fb12a3017dcb61d327edeb690e56
