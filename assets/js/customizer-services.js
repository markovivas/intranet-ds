(function ($) {
  'use strict';

  var iconPickerModal = null;
  var currentIconInput = null;
  var searchTimeout = null;

  function escAttr(str) {
    if (str === null || str === undefined) return '';
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function initRepeater(control) {
    var $control = $(control.container);
    var $list    = $control.find('.services-repeater-list');
    var $value   = $control.find('.services-repeater-value');
    var $addBtn  = $control.find('.services-add-item');
    var $sortBtn = $control.find('.services-sort-alpha');

    function getData() {
      try {
        var val = $value.val();
        if (!val) {
          if (window.intranetServicesData && window.intranetServicesData.defaults) {
            return window.intranetServicesData.defaults;
          }
          return [];
        }
        var parsed = JSON.parse(val);
        if (Array.isArray(parsed) && parsed.length > 0) {
          return parsed;
        }
        if (window.intranetServicesData && window.intranetServicesData.defaults) {
          return window.intranetServicesData.defaults;
        }
        return [];
      } catch (e) {
        if (window.intranetServicesData && window.intranetServicesData.defaults) {
          return window.intranetServicesData.defaults;
        }
        return [];
      }
    }

    function setData(data) {
      $value.val(JSON.stringify(data));
      $value.trigger('change');
      if (wp.customize && wp.customize.instance) {
        var settingId = $value.attr('data-customize-setting-link');
        if (settingId) {
          var setting = wp.customize.instance(settingId);
          if (setting) {
            setting.set(JSON.stringify(data));
          }
        }
      }
    }

    function renderItem(item, index) {
      var icon     = item.icon || 'fas fa-th-large';
      var color    = item.color || '#006494';
      var label    = item.label || '';
      var desc     = item.description || '';
      var url      = item.url || '';
      var featured = item.featured !== false; // default true if not set to false

      return '' +
        '<li class="services-repeater-item" data-index="' + index + '">' +
          '<span class="services-repeater-handle" title="Arrastar para reordenar" style="background:' + escAttr(color) + ';">' +
            '<span class="dashicons dashicons-menu"></span>' +
          '</span>' +
          '<div class="services-repeater-fields">' +
            '<div class="services-repeater-field">' +
              '<label>Título do Serviço</label>' +
              '<input type="text" class="services-label" value="' + escAttr(label) + '" placeholder="Ex: Ramais, Contracheque..." />' +
            '</div>' +
            '<div class="services-repeater-field">' +
              '<label>Descrição Breve</label>' +
              '<textarea class="services-desc" rows="2" placeholder="Explique resumidamente a finalidade do serviço...">' + escAttr(desc) + '</textarea>' +
            '</div>' +
            '<div class="services-repeater-field">' +
              '<label>Link / URL de Destino</label>' +
              '<input type="text" class="services-url" value="' + escAttr(url) + '" placeholder="/slug/ ou https://..." />' +
            '</div>' +
            '<div class="services-repeater-field-row">' +
              '<div class="services-repeater-field services-icon-field">' +
                '<label>Ícone Font Awesome</label>' +
                '<div class="services-icon-input-wrap">' +
                  '<input type="text" class="services-icon" value="' + escAttr(icon) + '" placeholder="fas fa-th-large" readonly />' +
                  '<button type="button" class="button services-pick-icon" title="Escolher ícone"><span class="dashicons dashicons-art"></span></button>' +
                '</div>' +
              '</div>' +
              '<div class="services-repeater-field services-color-field">' +
                '<label>Cor</label>' +
                '<input type="color" class="services-color" value="' + escAttr(color) + '" />' +
              '</div>' +
            '</div>' +
            '<div class="services-featured-field">' +
              '<label>' +
                '<input type="checkbox" class="services-featured" ' + (featured ? 'checked="checked"' : '') + ' />' +
                '<span>Destacar na grade da página inicial</span>' +
              '</label>' +
            '</div>' +
          '</div>' +
          '<div class="services-repeater-actions">' +
            '<button type="button" class="button services-remove-item">' +
              '<span class="dashicons dashicons-trash"></span> Excluir serviço' +
            '</button>' +
          '</div>' +
        '</li>';
    }

    function render() {
      var data = getData();
      $list.empty();
      $.each(data, function (i, item) {
        $list.append(renderItem(item, i));
      });
      if (data.length === 0) {
        $list.append('<li class="services-repeater-empty">Nenhum serviço configurado. Clique em "+ Adicionar Serviço" para começar.</li>');
      }
      updateColors(data);
    }

    function updateColors(data) {
      $.each(data, function (i, item) {
        var color = item.color || '#006494';
        var $item = $list.find('.services-repeater-item').eq(i);
        $item.find('.services-repeater-handle').css('background', color);
      });
    }

    function addItem(data) {
      if (!data) {
        data = {
          label: '',
          description: '',
          url: '',
          icon: 'fas fa-th-large',
          color: '#006494',
          featured: true
        };
      }
      var items = getData();
      items.push(data);
      setData(items);
      render();
      $list.find('.services-repeater-item').last().find('.services-label').focus();
    }

    $addBtn.on('click', function (e) {
      e.preventDefault();
      addItem();
    });

    $sortBtn.on('click', function (e) {
      e.preventDefault();
      var items = getData().slice();
      if (items.length < 2) {
        return;
      }
      if (!confirm('Ordenar todos os serviços em ordem alfabética (A–Z) pelo título? A ordem manual atual será substituída.')) {
        return;
      }
      items.sort(function (a, b) {
        var la = (a && a.label ? String(a.label) : '').trim();
        var lb = (b && b.label ? String(b.label) : '').trim();
        return la.localeCompare(lb, 'pt-BR', { sensitivity: 'base', numeric: true });
      });
      setData(items);
      render();
    });

    $list.on('click', '.services-remove-item', function (e) {
      e.preventDefault();
      if (!confirm('Deseja realmente remover este serviço da Central de Serviços?')) {
        return;
      }
      var $item = $(this).closest('.services-repeater-item');
      var idx   = $item.index();
      var items = getData();
      items.splice(idx, 1);
      setData(items);
      render();
    });

    $list.on('input change', '.services-label, .services-desc, .services-url, .services-icon, .services-color, .services-featured', function () {
      var $item = $(this).closest('.services-repeater-item');
      var idx   = $item.index();
      var items = getData();
      if (items[idx]) {
        items[idx].label       = $item.find('.services-label').val();
        items[idx].description = $item.find('.services-desc').val();
        items[idx].url         = $item.find('.services-url').val();
        items[idx].icon        = $item.find('.services-icon').val();
        items[idx].color       = $item.find('.services-color').val();
        items[idx].featured    = $item.find('.services-featured').is(':checked');

        $item.find('.services-repeater-handle').css('background', items[idx].color);
        setData(items);
      }
    });

    if ($.fn.sortable) {
      $list.sortable({
        handle: '.services-repeater-handle',
        axis: 'y',
        update: function () {
          var reordered = [];
          var items = getData();
          $list.find('.services-repeater-item').each(function () {
            var oldIdx = parseInt($(this).attr('data-index'), 10);
            if (items[oldIdx]) {
              reordered.push(items[oldIdx]);
            }
          });
          setData(reordered);
          render();
        }
      });
    }

    render();
  }

  function buildIconPicker(icons) {
    if (iconPickerModal) return iconPickerModal;

    var modal = $('' +
      '<div class="services-icon-modal">' +
        '<div class="services-icon-modal-backdrop"></div>' +
        '<div class="services-icon-modal-content">' +
          '<div class="services-icon-modal-header">' +
            '<h3>Selecionar Ícone do Serviço</h3>' +
            '<input type="text" class="services-icon-search" placeholder="Buscar ícones (ex: phone, folder, money, users)..." />' +
            '<button type="button" class="button media-modal-close services-icon-close"><span class="media-modal-icon"></span></button>' +
          '</div>' +
          '<div class="services-icon-modal-body">' +
            '<div class="services-icon-grid"></div>' +
          '</div>' +
        '</div>' +
      '</div>');

    var $grid   = modal.find('.services-icon-grid');
    var $search = modal.find('.services-icon-search');

    function renderIcons(filter) {
      $grid.empty();
      var filtered = icons;
      if (filter) {
        var f = filter.toLowerCase();
        filtered = icons.filter(function (icon) {
          return icon.indexOf(f) !== -1;
        });
      }
      if (!filtered || filtered.length === 0) {
        $grid.append('<p style="grid-column: 1/-1; text-align: center; color: #64748b; padding: 20px;">Nenhum ícone encontrado.</p>');
        return;
      }
      $.each(filtered, function (i, icon) {
        var iconShort = icon.replace(/^fa-?[srb]?\s+/i, '').replace(/^fa-solid\s+/i, '').replace(/^fa-regular\s+/i, '');
        $grid.append('' +
          '<div class="services-icon-item" data-icon="' + escAttr(icon) + '" title="' + escAttr(icon) + '">' +
            '<i class="' + escAttr(icon) + '"></i>' +
            '<span>' + escAttr(iconShort) + '</span>' +
          '</div>');
      });
    }

    $search.on('input', function () {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(function () {
        renderIcons($search.val());
      }, 180);
    });

    $grid.on('click', '.services-icon-item', function () {
      var icon = $(this).data('icon');
      if (currentIconInput) {
        currentIconInput.val(icon);
        currentIconInput.trigger('change');
      }
      closeIconPicker();
    });

    modal.on('click', '.services-icon-close, .services-icon-modal-backdrop', function () {
      closeIconPicker();
    });

    iconPickerModal = modal;
    return modal;
  }

  function openIconPicker(input) {
    currentIconInput = input;
    var icons = (window.intranetServicesData && window.intranetServicesData.icons) ? window.intranetServicesData.icons : [];
    var modal = buildIconPicker(icons);
    modal.find('.services-icon-search').val('');
    modal.find('.services-icon-grid').empty();

    var $grid = modal.find('.services-icon-grid');
    $.each(icons, function (i, icon) {
      var iconShort = icon.replace(/^fa-?[srb]?\s+/i, '').replace(/^fa-solid\s+/i, '').replace(/^fa-regular\s+/i, '');
      $grid.append('' +
        '<div class="services-icon-item" data-icon="' + escAttr(icon) + '" title="' + escAttr(icon) + '">' +
          '<i class="' + escAttr(icon) + '"></i>' +
          '<span>' + escAttr(iconShort) + '</span>' +
        '</div>');
    });

    $('body').append(modal);
    modal.fadeIn(150);
  }

  function closeIconPicker() {
    if (iconPickerModal) {
      iconPickerModal.fadeOut(150, function () {
        iconPickerModal.remove();
        iconPickerModal = null;
      });
    }
    currentIconInput = null;
  }

  $(document).on('click', '.services-pick-icon', function (e) {
    e.preventDefault();
    var $input = $(this).closest('.services-icon-input-wrap').find('.services-icon');
    openIconPicker($input);
  });

  wp.customize.controlConstructor['services_repeater'] = wp.customize.Control.extend({
    ready: function () {
      initRepeater(this);
    }
  });

})(jQuery);
