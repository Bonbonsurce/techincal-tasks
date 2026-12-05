BX.namespace('BX.TestEquipment');

BX.TestEquipment.DealField = {
    options: null,
    timer: null,
    rendering: false,

    boot: function (options) {
        this.options = options;
        if (this.bound) {
            this.render();
            return;
        }

        this.bound = true;
        var render = this.render.bind(this);
        BX.addCustomEvent(window, 'BX.Crm.EntityEditor:onLayout', render);
        BX.addCustomEvent(window, 'BX.Crm.EntityEditor:onRefreshLayout', render);
        BX.addCustomEvent(window, 'BX.UI.EntityEditor:onInit', render);
        this.observe();
        render();
    },

    observe: function () {
        if (!window.MutationObserver || !document.body) {
            return;
        }

        var self = this;
        new MutationObserver(function () {
            self.schedule();
        }).observe(document.body, {childList: true, subtree: true});
    },

    schedule: function () {
        if (this.timer) {
            return;
        }

        var self = this;
        this.timer = setTimeout(function () {
            self.timer = null;
            self.render();
        }, 50);
    },

    clientNode: function () {
        var nodes = document.querySelectorAll('[data-cid="CLIENT"]');
        for (var i = 0; i < nodes.length; i++) {
            if (nodes[i].offsetParent !== null) {
                return nodes[i];
            }
        }

        return nodes[0] || null;
    },

    render: function () {
        if (this.rendering || !this.options) {
            return;
        }

        this.rendering = true;
        try {
            var client = this.clientNode();
            if (!client || (client.nextElementSibling && client.nextElementSibling.classList.contains('test-equipment-count'))) {
                return;
            }

            var stale = document.querySelector('.test-equipment-count');
            if (stale) {
                stale.remove();
            }

            client.insertAdjacentElement('afterend', this.createRow());
        } finally {
            this.rendering = false;
        }
    },

    createRow: function () {
        var row = document.createElement('div');
        row.className = 'ui-entity-editor-content-block test-equipment-count';
        row.setAttribute('aria-readonly', 'true');
        if (this.options.highlight) {
            row.classList.add('test-equipment-count--highlight');
        }
        row.innerHTML = [
            '<div class="ui-entity-editor-block-title">',
            '<label class="ui-entity-editor-block-title-text">Количество оборудования</label>',
            '</div>',
            '<div class="ui-entity-editor-content-block-text">',
            '<span class="test-equipment-count__value">…</span>',
            '</div>',
        ].join('');

        var stop = function (event) {
            event.preventDefault();
            event.stopPropagation();
        };
        row.addEventListener('mousedown', stop);
        row.addEventListener('click', stop);
        this.load(row);

        return row;
    },

    load: function (row) {
        var valueNode = row.querySelector('.test-equipment-count__value');
        BX.ajax.runAction('test:equipment.Equipment.count', {
            data: {dealId: this.options.dealId}
        }).then(function (response) {
            var payload = response && response.data ? response.data : {};
            valueNode.textContent = String(payload.count != null ? payload.count : 0);
        }).catch(function () {
            valueNode.textContent = '—';
        });
    }
};
