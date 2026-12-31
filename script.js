/**
 * Progressive enhancement for Bootstrap 6 Plugin interactive components
 * (<tabs>, <toast> triggers, and <carousel>).
 *
 * @license Apache-2.0
 */
;(function () {
  'use strict';

  function initTabs() {
    document.querySelectorAll('.bs6-tabs').forEach(function (container) {
      if (container.dataset.bs6TabsInit === '1') return;
      container.dataset.bs6TabsInit = '1';

      var panes = Array.from(container.children).filter(function (el) {
        return el.classList.contains('bs6-tab-pane');
      });
      if (panes.length === 0) return;

      var isPills = container.dataset.bs6TabsVariant === 'pills';
      var nav = document.createElement('ul');
      nav.className = isPills ? 'nav nav-pills bs6-tabs-nav' : 'nav bs6-tabs-nav';
      nav.setAttribute('role', 'tablist');

      var content = document.createElement('div');
      content.className = 'tab-content bs6-tabs-content';

      var activeIndex = panes.findIndex(function (p) {
        return p.dataset.bs6TabActive === '1';
      });
      if (activeIndex < 0) activeIndex = 0;

      var buttons = [];

      function activate(idx) {
        buttons.forEach(function (btn, i) {
          var isActive = i === idx;
          btn.classList.toggle('active', isActive);
          btn.setAttribute('aria-selected', isActive ? 'true' : 'false');
          btn.tabIndex = isActive ? 0 : -1;
        });
        panes.forEach(function (pane, i) {
          var isActive = i === idx;
          pane.classList.toggle('active', isActive);
          pane.classList.toggle('show', isActive);
          pane.hidden = !isActive;
        });
      }

      panes.forEach(function (pane, idx) {
        var title = pane.dataset.bs6TabTitle || ('Tab ' + (idx + 1));
        var paneId = pane.id || ('bs6-pane-' + Math.random().toString(36).slice(2, 8));
        pane.id = paneId;
        pane.classList.add('tab-pane');
        pane.setAttribute('role', 'tabpanel');

        var li = document.createElement('li');
        li.className = 'nav-item';
        li.setAttribute('role', 'presentation');

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.id = paneId + '-tab';
        btn.className = 'nav-link dw-unstyled-btn';
        btn.setAttribute('role', 'tab');
        btn.setAttribute('aria-controls', paneId);
        pane.setAttribute('aria-labelledby', btn.id);
        btn.textContent = title;
        btn.addEventListener('click', function () {
          activate(idx);
        });
        btn.addEventListener('keydown', function (event) {
          var nextIdx = -1;
          if (event.key === 'ArrowRight') {
            nextIdx = (idx + 1) % panes.length;
          } else if (event.key === 'ArrowLeft') {
            nextIdx = (idx - 1 + panes.length) % panes.length;
          } else if (event.key === 'Home') {
            nextIdx = 0;
          } else if (event.key === 'End') {
            nextIdx = panes.length - 1;
          }
          if (nextIdx !== -1) {
            event.preventDefault();
            activate(nextIdx);
            buttons[nextIdx].focus();
          }
        });

        li.appendChild(btn);
        nav.appendChild(li);
        content.appendChild(pane);
        buttons.push(btn);
      });

      container.innerHTML = '';
      container.appendChild(nav);
      container.appendChild(content);
      activate(activeIndex);
    });
  }

  function initToasts() {
    var floatingContainer = null;
    function getToastContainer() {
      if (!floatingContainer) {
        floatingContainer = document.createElement('div');
        floatingContainer.className = 'toast-container bs6-toast-container';
        document.body.appendChild(floatingContainer);
      }
      return floatingContainer;
    }

    document.querySelectorAll('[data-bs6-toast-target]').forEach(function (btn) {
      if (btn.dataset.bs6ToastBound === '1') return;
      btn.dataset.bs6ToastBound = '1';

      btn.addEventListener('click', function () {
        var sel = btn.getAttribute('data-bs6-toast-target');
        if (!sel) return;
        var toastEl = document.querySelector(sel);
        if (!toastEl) return;

        if (toastEl.dataset.bs6ToastFloating === '1' && toastEl.parentElement !== floatingContainer) {
          getToastContainer().appendChild(toastEl);
        }

        if (window.DWBootstrap6 && window.DWBootstrap6.Toast) {
          window.DWBootstrap6.Toast.getOrCreateInstance(toastEl).show();
        } else {
          toastEl.classList.add('show');
        }
      });
    });

    document.querySelectorAll('.bs6-toast [data-bs-dismiss="toast"]').forEach(function (closeBtn) {
      if (closeBtn.dataset.bs6ToastCloseBound === '1') return;
      closeBtn.dataset.bs6ToastCloseBound = '1';
      closeBtn.addEventListener('click', function () {
        var toastEl = closeBtn.closest('.bs6-toast');
        if (!toastEl) return;
        if (window.DWBootstrap6 && window.DWBootstrap6.Toast) {
          window.DWBootstrap6.Toast.getOrCreateInstance(toastEl).hide();
        } else {
          toastEl.classList.remove('show');
        }
      });
    });
  }

  function initCarousels() {
    function buildSlide(nodes, caption) {
      var slide = document.createElement('div');
      slide.className = 'bs6-slide';
      var content = document.createElement('div');
      content.className = 'bs6-slide-content';
      nodes.forEach(function (n) { content.appendChild(n); });
      slide.appendChild(content);
      if (caption) {
        var cap = document.createElement('div');
        cap.className = 'bs6-slide-caption';
        cap.textContent = caption;
        slide.appendChild(cap);
      }
      return slide;
    }

    document.querySelectorAll('.bs6-carousel').forEach(function (carousel) {
      if (carousel.dataset.bs6CarouselInit === '1') return;

      var slides = [];
      var children = Array.from(carousel.childNodes);
      var hasHr = children.some(function (n) { return n.nodeType === 1 && n.tagName === 'HR'; });

      if (hasHr) {
        var group = [];
        children.forEach(function (node) {
          if (node.nodeType === 1 && node.tagName === 'HR') {
            if (group.some(function (n) { return n.nodeType === 1 || (n.textContent && n.textContent.trim() !== ''); })) {
              slides.push(buildSlide(group, ''));
            }
            group = [];
            node.remove();
          } else {
            group.push(node);
          }
        });
        if (group.some(function (n) { return n.nodeType === 1 || (n.textContent && n.textContent.trim() !== ''); })) {
          slides.push(buildSlide(group, ''));
        }
      } else {
        var imgs = Array.from(carousel.querySelectorAll('img'));
        if (imgs.length > 1) {
          imgs.forEach(function (img) {
            var item = (img.parentElement && img.parentElement.tagName === 'A' && img.parentElement.childNodes.length === 1)
              ? img.parentElement
              : img;
            var caption = img.getAttribute('title') || img.getAttribute('alt') || '';
            slides.push(buildSlide([item], caption));
          });
          carousel.innerHTML = '';
        } else {
          Array.from(carousel.children).forEach(function (el) {
            slides.push(buildSlide([el], ''));
          });
        }
      }

      if (slides.length === 0) return;
      carousel.dataset.bs6CarouselInit = '1';

      var activeIndex = 0;

      var viewport = document.createElement('div');
      viewport.className = 'bs6-carousel-viewport';
      slides.forEach(function (s) { viewport.appendChild(s); });

      var dots = [];
      function show(idx) {
        activeIndex = (idx + slides.length) % slides.length;
        slides.forEach(function (s, i) {
          s.classList.toggle('active', i === activeIndex);
        });
        dots.forEach(function (d, i) {
          d.classList.toggle('active', i === activeIndex);
          d.setAttribute('aria-current', i === activeIndex ? 'true' : 'false');
        });
      }

      if (carousel.dataset.bs6Controls !== '0' && slides.length > 1) {
        var prev = document.createElement('button');
        prev.type = 'button';
        prev.className = 'bs6-carousel-btn bs6-carousel-prev dw-unstyled-btn';
        prev.setAttribute('aria-label', 'Previous slide');
        prev.innerHTML = '<svg viewBox="0 0 16 16" width="16" height="16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M11.354 1.646a.5.5 0 0 1 0 .708L5.707 8l5.647 5.646a.5.5 0 0 1-.708.708l-6-6a.5.5 0 0 1 0-.708l6-6a.5.5 0 0 1 .708 0"/></svg>';
        prev.addEventListener('click', function () { show(activeIndex - 1); });

        var next = document.createElement('button');
        next.type = 'button';
        next.className = 'bs6-carousel-btn bs6-carousel-next dw-unstyled-btn';
        next.setAttribute('aria-label', 'Next slide');
        next.innerHTML = '<svg viewBox="0 0 16 16" width="16" height="16" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.646 1.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1 0 .708l-6 6a.5.5 0 0 1-.708-.708L10.293 8 4.646 2.354a.5.5 0 0 1 0-.708"/></svg>';
        next.addEventListener('click', function () { show(activeIndex + 1); });

        viewport.appendChild(prev);
        viewport.appendChild(next);
      }

      carousel.appendChild(viewport);

      if (carousel.dataset.bs6Indicators === '1' && slides.length > 1) {
        var dotsWrap = document.createElement('div');
        dotsWrap.className = 'bs6-carousel-dots';
        slides.forEach(function (_, idx) {
          var dot = document.createElement('button');
          dot.type = 'button';
          dot.className = 'bs6-carousel-dot dw-unstyled-btn';
          dot.setAttribute('aria-label', 'Slide ' + (idx + 1));
          dot.addEventListener('click', function () { show(idx); });
          dotsWrap.appendChild(dot);
          dots.push(dot);
        });
        carousel.appendChild(dotsWrap);
      }

      show(activeIndex);
    });
  }

  function initPopoverDismiss() {
    if (document.documentElement.dataset.bs6PopoverDismissBound === '1') return;
    document.documentElement.dataset.bs6PopoverDismissBound = '1';

    function hideAllExcept(keepTrigger) {
      if (!window.DWBootstrap6 || !window.DWBootstrap6.Popover) return;
      document.querySelectorAll('.bs6-popover-trigger[data-bs-toggle="popover"]').forEach(function (trigger) {
        if (trigger === keepTrigger) return;
        var instance = window.DWBootstrap6.Popover.getInstance(trigger);
        if (instance) instance.hide();
      });
    }

    document.addEventListener('click', function (event) {
      var target = event.target instanceof Element ? event.target : null;
      if (!target) return;
      if (target.closest('.popover')) return;
      hideAllExcept(target.closest('.bs6-popover-trigger[data-bs-toggle="popover"]'));
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape') {
        hideAllExcept(null);
      }
    });
  }

  function initStickyClose() {
    document.querySelectorAll('.bs6-sticky-close').forEach(function (btn) {
      if (btn.dataset.bs6StickyCloseBound === '1') return;
      btn.dataset.bs6StickyCloseBound = '1';
      btn.addEventListener('click', function () {
        var panel = btn.closest('.bs6-sticky');
        if (panel) panel.hidden = true;
      });
    });

    // Avoid overlapping a visible right-side TOC rail on desktop when floating panels dock at the right edge
    var toc = document.getElementById('dw__toc');
    if (toc) {
      var syncTocAvoidance = function () {
        var tocHidden = document.documentElement.getAttribute('data-dw-toc-hidden') === '1';
        document.querySelectorAll('.bs6-sticky-floating').forEach(function (panel) {
          panel.classList.toggle('bs6-sticky-avoid-toc', !tocHidden);
        });
      };
      syncTocAvoidance();
      if (typeof MutationObserver !== 'undefined') {
        new MutationObserver(syncTocAvoidance).observe(document.documentElement, {
          attributes: true,
          attributeFilter: ['data-dw-toc-hidden'],
        });
      }
    }
  }

  function initPlainButtons() {
    document.querySelectorAll('.bs6-btn-wrap').forEach(function (el) {
      if (!el.querySelector('a')) {
        el.classList.add('bs6-btn-self');
      }
    });
  }

  function initAll() {
    initTabs();
    initToasts();
    initCarousels();
    initPopoverDismiss();
    initStickyClose();
    initPlainButtons();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }
})();
