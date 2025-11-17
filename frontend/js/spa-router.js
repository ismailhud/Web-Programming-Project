/**
 * Campus Parking Management System - SPA Router
 * Handles client-side navigation without page reloads
 * Ensures common CSS/JS loads only once per Milestone 1 requirements
 */

class SPARouter {
    constructor(containerId, viewsPath = 'frontend/views/') {
        this.routes = {
            '': 'index.html',
            'home': 'index.html', 
            'dashboard': 'dashboard.html',
            'login': 'login.html',
            'register': 'register.html',
            'reservations': 'reservations.html'
        };
        
        this.containerId = containerId;
        this.viewsPath = viewsPath;
        this.currentPage = '';
        this.contentContainer = null;
        this.loadingIndicator = null;
    }
    
    init() {
        // Wait for DOM to be ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', () => this.setup());
        } else {
            this.setup();
        }
    }
    
    setup() {
        // Get content container
        this.contentContainer = document.getElementById(this.containerId);
        if (!this.contentContainer) {
            console.error(`SPA container '${this.containerId}' not found`);
            return;
        }
        
        // Handle browser navigation (back/forward buttons)
        window.addEventListener('popstate', (e) => {
            const route = e.state?.route || this.getRouteFromURL();
            this.navigateTo(route, false);
        });
        
        // Intercept all navigation links
        this.interceptNavigationLinks();
        
        // Load initial page based on current URL
        const initialRoute = this.getRouteFromURL();
        this.navigateTo(initialRoute || 'home', false);
    }
    
    getRouteFromURL() {
        const path = window.location.pathname;
        const filename = path.split('/').pop();
        
        if (filename.endsWith('.html')) {
            const route = filename.replace('.html', '');
            return route === 'index' ? 'home' : route;
        }
        
        const hash = window.location.hash.slice(1);
        return hash || 'home';
    }
    
    interceptNavigationLinks() {
        document.addEventListener('click', (e) => {
            const link = e.target.closest('a');
            if (!link) return;
            
            const href = link.getAttribute('href');
            if (!href) return;
            
            // Check if it's an internal navigation link
            if (this.isInternalRoute(href)) {
                e.preventDefault();
                const route = this.extractRoute(href);
                this.navigateTo(route);
            }
        });
    }
    
    isInternalRoute(href) {
        // Check if it's a route we handle
        return href.includes('.html') || href.startsWith('#') || 
               Object.keys(this.routes).some(route => href.includes(route));
    }
    
    extractRoute(href) {
        if (href.startsWith('#')) {
            return href.slice(1) || 'home';
        }
        
        const filename = href.split('/').pop().split('?')[0];
        if (filename.endsWith('.html')) {
            const route = filename.replace('.html', '');
            return route === 'index' ? 'home' : route;
        }
        
        return href || 'home';
    }
    
    async navigateTo(route, pushState = true) {
        if (route === this.currentPage) return;
        
        const targetFile = this.routes[route];
        if (!targetFile) {
            console.warn(`Route '${route}' not found`);
            return;
        }
        
        try {
            this.showLoading();
            
            // Load the page content
            const content = await this.loadPageContent(targetFile);
            
            // Update the content
            this.contentContainer.innerHTML = content;
            
            // Update browser history using path URLs (keep slashes as requested)
            if (pushState) {
                const url = route === 'home' ? '/' : `/${route}`;
                history.pushState({ route }, '', url);
            }
            
            // Update current page
            this.currentPage = route;
            
            // Re-intercept new navigation links
            this.interceptNavigationLinks();
            
            // Update active navigation states
            this.updateActiveNavigation(route);
            
            // Re-initialize any page-specific scripts
            this.initializePageScripts();
            
            // Scroll to top
            window.scrollTo(0, 0);
            
            console.log(`SPA: Navigated to ${route}`);
            
        } catch (error) {
            console.error('Navigation error:', error);
            // Fallback to regular navigation
            window.location.href = this.viewsPath + targetFile;
        } finally {
            this.hideLoading();
        }
    }
    
    async loadPageContent(filename) {
        const response = await fetch(this.viewsPath + filename);
        if (!response.ok) {
            throw new Error(`Failed to load ${filename}: ${response.status}`);
        }
        
        const html = await response.text();
        
        // Parse HTML and clean it of duplicate resources
        const cleanedContent = this.cleanHTML(html);
        return cleanedContent;
    }
    
    cleanHTML(html) {
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        
        // Remove duplicate CSS and JS that's already loaded in main shell
        const duplicateSelectors = [
            'link[href*="bootstrap"]',
            'link[href*="font-awesome"]', 
            'link[href*="bootstrap-icons"]',
            'link[href*="aos"]',
            'link[href*="glightbox"]',
            'link[href*="swiper"]',
            'script[src*="bootstrap"]',
            'script[src*="aos"]',
            'script[src*="glightbox"]',
            'script[src*="swiper"]',
            'script[src*="isotope"]',
            'script[src*="purecounter"]'
        ];
        
        duplicateSelectors.forEach(selector => {
            doc.querySelectorAll(selector).forEach(element => {
                element.remove();
            });
        });
        
        // Remove entire head section
        const head = doc.querySelector('head');
        if (head) head.remove();
        
        // Remove html and body tags, keep only content
        const body = doc.body;
        if (body) {
            // Rewrite relative asset URLs (images, links, scripts) so they resolve correctly
            // when the browser URL path changes (we keep slash-based routes).
            try {
                const baseForViews = this.viewsPath.replace(/\/?views\/?$/, ''); // e.g. 'frontend/'

                const ATTRS = ['src', 'href'];
                const elements = body.querySelectorAll('*');
                elements.forEach(el => {
                    ATTRS.forEach(attr => {
                        if (!el.hasAttribute(attr)) return;
                        const val = el.getAttribute(attr);
                        if (!val) return;

                        // Leave absolute URLs, hashes, mailto, and javascript: alone
                        if (/^https?:\/\//i.test(val) || val.startsWith('/') || val.startsWith('#') || /^[a-z]+:/i.test(val)) return;

                        // If value starts with '../' or './', normalize by prefixing with baseForViews
                        if (val.startsWith('../')) {
                            el.setAttribute(attr, baseForViews + val.replace(/^\.\.\//, ''));
                        } else if (val.startsWith('./')) {
                            el.setAttribute(attr, baseForViews + val.replace(/^\.\//, ''));
                        } else {
                            // Relative to views folder (no leading dot)
                            el.setAttribute(attr, baseForViews + val);
                        }
                    });
                });
            } catch (err) {
                // If rewriting fails, silently continue and return raw body
                console.warn('Asset URL rewrite failed:', err);
            }

            return body.innerHTML;
        }
        
        return html;
    }
    
    updateActiveNavigation(currentRoute) {
        // Remove all active classes
        document.querySelectorAll('.nav-link, .dropdown-item').forEach(link => {
            link.classList.remove('active');
        });
        
        // Add active class to current route
        const targetFile = this.routes[currentRoute];
        const selectors = [
            `a[href="${targetFile}"]`,
            `a[href="${this.viewsPath}${targetFile}"]`,
            `a[href="#${currentRoute}"]`,
            `a[href="${currentRoute}.html"]`,
            `a[href="/${currentRoute}"]`,
            `a[href="/${currentRoute}.html"]`
        ];
        
        selectors.forEach(selector => {
            document.querySelectorAll(selector).forEach(link => {
                link.classList.add('active');
            });
        });
    }
    
    initializePageScripts() {
        // Re-initialize AOS animations
        if (typeof AOS !== 'undefined') {
            AOS.refresh();
        }
        
        // Re-initialize other components as needed
        if (typeof GLightbox !== 'undefined') {
            GLightbox().init();
        }
        
        // Dispatch custom event for page-specific initialization
        document.dispatchEvent(new CustomEvent('spa:pageLoaded', {
            detail: { page: this.currentPage }
        }));
    }
    
    showLoading() {
        const loading = this.contentContainer.querySelector('.page-loading');
        if (loading) {
            loading.style.display = 'flex';
        } else {
            this.contentContainer.innerHTML = `
                <div class="page-loading">
                    <div class="loading-spinner"></div>
                    Loading...
                </div>
            `;
        }
    }
    
    hideLoading() {
        const loading = this.contentContainer.querySelector('.page-loading');
        if (loading) {
            loading.style.display = 'none';
        }
    }
}

// Export for use in main index.html
window.SPARouter = SPARouter;