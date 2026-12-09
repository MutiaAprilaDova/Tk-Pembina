(function () {
  'use strict';

  function getElementTarget(target) {
    if (!target) return null;
    return target.nodeType === 1 ? target : target.parentElement;
  }

  function getProfilDropdown() {
    return (
      document.getElementById('profilDropdown') ||
      document.querySelector('.navdrop, [data-dropdown]')
    );
  }

  function getProfilButton(drop) {
    if (!drop) return null;
    return drop.querySelector('#profilDropdownBtn, .navdrop-toggle');
  }

  function setProfilOpen(openState) {
    var drop = getProfilDropdown();
    if (!drop) return;
    var btn = getProfilButton(drop);
    var isOpen = Boolean(openState);
    drop.classList.toggle('open', isOpen);
    if (btn) {
      btn.setAttribute('aria-expanded', String(isOpen));
    }
  }

  function toggleProfilDropdown(event) {
    if (event) {
      event.preventDefault();
      event.stopPropagation();
    }
    var drop = getProfilDropdown();
    if (!drop) return;
    var willOpen = !drop.classList.contains('open');
    setProfilOpen(willOpen);
  }

  function closeMainNav() {
    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNavLinks');
    if (mainNav) {
      mainNav.classList.remove('open');
    }
    if (navToggle) {
      navToggle.setAttribute('aria-expanded', 'false');
    }
  }

  function bindControls() {
    var drop = getProfilDropdown();
    var btn = getProfilButton(drop);
    if (btn && !btn.dataset.profilBound) {
      btn.dataset.profilBound = '1';
      btn.addEventListener('click', toggleProfilDropdown);
    }

    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNavLinks');
    if (navToggle && mainNav && !navToggle.dataset.navBound) {
      navToggle.dataset.navBound = '1';
      navToggle.addEventListener('click', function (event) {
        event.preventDefault();
        event.stopPropagation();
        var isOpen = mainNav.classList.toggle('open');
        navToggle.setAttribute('aria-expanded', String(isOpen));
      });
    }

    document.querySelectorAll('[data-modal-open]').forEach(function (trigger) {
      if (trigger.dataset.modalOpenBound) return;
      trigger.dataset.modalOpenBound = '1';
      trigger.addEventListener('click', function (event) {
        var targetId = trigger.getAttribute('data-modal-open');
        if (!targetId) return;
        var modal = document.getElementById(targetId);
        if (modal) {
          event.preventDefault();
          modal.classList.add('open');
          if (document.body) {
            document.body.classList.add('modal-open');
          }
        }
      });
    });

    document.querySelectorAll('.modal .x, [data-modal-close]').forEach(function (btnClose) {
      if (btnClose.dataset.modalCloseBound) return;
      btnClose.dataset.modalCloseBound = '1';
      btnClose.addEventListener('click', function () {
        var modal = btnClose.closest('.modal');
        if (modal) {
          modal.classList.remove('open');
          if (document.body && !document.querySelector('.modal.open')) {
            document.body.classList.remove('modal-open');
          }
        }
      });
    });

    document.querySelectorAll('.modal').forEach(function (modal) {
      if (modal.dataset.modalBackdropBound) return;
      modal.dataset.modalBackdropBound = '1';
      modal.addEventListener('click', function (event) {
        if (event.target === modal) {
          modal.classList.remove('open');
          if (document.body && !document.querySelector('.modal.open')) {
            document.body.classList.remove('modal-open');
          }
        }
      });
    });
  }

  document.addEventListener('click', function (event) {
    var targetEl = getElementTarget(event.target);
    if (!targetEl) return;

    var clickedInsideProfil = targetEl.closest('#profilDropdown, .navdrop, [data-dropdown]');
    if (!clickedInsideProfil) {
      setProfilOpen(false);
    }

    var navToggle = document.getElementById('navToggle');
    var mainNav = document.getElementById('mainNavLinks');
    if (
      mainNav &&
      mainNav.classList.contains('open') &&
      !targetEl.closest('#mainNavLinks') &&
      (!navToggle || !navToggle.contains(targetEl))
    ) {
      closeMainNav();
    }
  });

  document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape') {
      setProfilOpen(false);
      closeMainNav();
      document.querySelectorAll('.modal.open').forEach(function (modal) {
        modal.classList.remove('open');
      });
      if (document.body) {
        document.body.classList.remove('modal-open');
      }
    }
  });

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindControls);
  } else {
    bindControls();
  }
})();