(function () {
  // Simple debounce to prevent rapid successive saves
  function debounce(fn, ms) {
    let t;
    return function (...a) {
      clearTimeout(t);
      t = setTimeout(() => fn.apply(this, a), ms);
    };
  }

  document.addEventListener('DOMContentLoaded', function () {
    var gridEl = document.getElementById('pb-grid');
    if (!gridEl) return;

    // Initialize GridStack
    var grid = GridStack.init({
      float: true,
      cellHeight: 80,
      margin: 8,
      resizable: { handles: 'e, se, s, sw, w' }
    }, gridEl);

    // Helper to generate widget content
    function widgetContent(block) {
      var wrap = document.createElement('div');
      wrap.className = 'grid-stack-item-content';
      wrap.innerHTML = `
        <div class="pb-block-toolbar">
          <strong>${block.type.toUpperCase()}</strong>
          <button class="btn btn-xs btn-danger pull-right" data-action="remove">Remove</button>
        </div>
        <div class="pb-block-body">
          ${placeholderFor(block.type)}
        </div>
      `;
      wrap.addEventListener('click', function (e) {
        if (e.target && e.target.dataset.action === 'remove') {
          var item = e.target.closest('.grid-stack-item');
          grid.removeWidget(item);
        }
      });
      return wrap;
    }

    // Placeholder HTML for block types
    function placeholderFor(type) {
      if (type === 'hero') return '<em>Hero block (title, subtitle, button)</em>';
      if (type === 'text') return '<em>Text block (rich text)</em>';
      if (type === 'image') return '<em>Image block (url)</em>';
      return '<em>Block</em>';
    }

    // Add block handlers
    document.querySelectorAll('[data-control="add-block"]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var type = btn.getAttribute('data-block-type');
        var w = type === 'hero' ? 12 : 6;
        var h = type === 'hero' ? 3 : 2;
        var el = document.createElement('div');
        el.className = 'grid-stack-item';
        el.setAttribute('gs-w', w);
        el.setAttribute('gs-h', h);
        el.setAttribute('data-block-type', type);
        var content = widgetContent({ type });
        el.appendChild(content);
        grid.addWidget(el);
      });
    });

    // Serialize the grid into JSON
    function serialize() {
      var items = [];
      grid.engine.nodes.forEach(function (n) {
        var type = n.el.getAttribute('data-block-type');
        // Extend this section to collect per‑block configuration from inputs
        items.push({
          type: type,
          x: n.x,
          y: n.y,
          w: n.w,
          h: n.h,
          props: {}
        });
      });
      return items;
    }

    // Manual Save button
    var saveBtn = document.getElementById('pb-save');
    if (saveBtn) {
      saveBtn.addEventListener('click', function () {
        var payload = JSON.stringify(serialize());
        var pageId = gridEl.getAttribute('data-page-id');
        $.request('onSaveLayout', {
          data: { id: pageId, layout_json: payload },
          success: function () {
            $.oc.flashMsg({ text: 'Saved', class: 'success', interval: 2 });
          }
        });
      });
    }
  });
})();