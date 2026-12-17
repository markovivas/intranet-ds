/**
 * Comportamentos de referência do Design System da Prefeitura de Três Corações.
 *
 * Portado de design-system/ui-kit.html para o tema. Não depende de jQuery.
 * Escopo: modais nativos (<dialog>), abas e grupos alternáveis.
 * Paginação, busca e ordenação de tabelas continuam a cargo dos plugins/shortcodes.
 *
 * @package Intranet3C
 */
(function () {
  'use strict';

  function openModal(id, trigger) {
    var modal = document.getElementById(id);
    if (!modal || typeof modal.showModal !== 'function' || modal.open) {
      return;
    }

    modal._dsTrigger = trigger || document.activeElement;
    modal.showModal();

    var initial = modal.querySelector('[autofocus]');
    if (initial) {
      initial.focus();
    }
  }

  document.addEventListener('click', function (event) {
    var opener = event.target.closest('[data-modal-open]');
    if (opener) {
      openModal(opener.getAttribute('data-modal-open'), opener);
      return;
    }

    var closer = event.target.closest('[data-modal-close]');
    if (closer) {
      var modal = closer.closest('dialog');
      if (modal && modal.open) {
        modal.close();
      }
    }
  });

  Array.prototype.forEach.call(
    document.querySelectorAll('dialog.ds-modal'),
    function (modal) {
      modal.addEventListener('click', function (event) {
        if (event.target !== modal) {
          return;
        }

        var rect = modal.getBoundingClientRect();
        var clickedOutside =
          event.clientX < rect.left ||
          event.clientX > rect.right ||
          event.clientY < rect.top ||
          event.clientY > rect.bottom;

        if (clickedOutside) {
          modal.close();
        }
      });

      modal.addEventListener('close', function () {
        var trigger = modal._dsTrigger;
        modal._dsTrigger = null;

        if (
          trigger &&
          document.contains(trigger) &&
          typeof trigger.focus === 'function'
        ) {
          trigger.focus();
        }
      });
    }
  );

  Array.prototype.forEach.call(
    document.querySelectorAll('[data-tabs]'),
    function (root) {
      var tabs = Array.prototype.slice.call(root.querySelectorAll('[role="tab"]'));
      if (!tabs.length) {
        return;
      }

      function selectTab(tab, moveFocus) {
        tabs.forEach(function (item) {
          var selected = item === tab;
          item.setAttribute('aria-selected', selected ? 'true' : 'false');
          item.tabIndex = selected ? 0 : -1;

          var panel = document.getElementById(item.getAttribute('aria-controls'));
          if (panel) {
            panel.hidden = !selected;
          }
        });

        if (moveFocus) {
          tab.focus();
        }
      }

      root.addEventListener('click', function (event) {
        var tab = event.target.closest('[role="tab"]');
        if (tab && root.contains(tab)) {
          selectTab(tab, false);
        }
      });

      root.addEventListener('keydown', function (event) {
        var tab = event.target.closest('[role="tab"]');
        if (!tab || !root.contains(tab)) {
          return;
        }

        var index = tabs.indexOf(tab);
        var next = null;

        if (event.key === 'ArrowRight') {
          next = tabs[(index + 1) % tabs.length];
        } else if (event.key === 'ArrowLeft') {
          next = tabs[(index - 1 + tabs.length) % tabs.length];
        } else if (event.key === 'Home') {
          next = tabs[0];
        } else if (event.key === 'End') {
          next = tabs[tabs.length - 1];
        }

        if (!next) {
          return;
        }

        event.preventDefault();
        selectTab(next, true);
      });
    }
  );

  Array.prototype.forEach.call(
    document.querySelectorAll('[data-toggle-group]'),
    function (group) {
      group.addEventListener('click', function (event) {
        var button = event.target.closest('button[aria-pressed]');
        if (!button || !group.contains(button)) {
          return;
        }

        Array.prototype.forEach.call(
          group.querySelectorAll('button[aria-pressed]'),
          function (item) {
            item.setAttribute('aria-pressed', item === button ? 'true' : 'false');
          }
        );
      });
    }
  );
})();
