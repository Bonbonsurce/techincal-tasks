BX.namespace('BX.TestEquipment');

BX.TestEquipment.Grid = BX.TestEquipment.Grid || {
    urls: {},
    listening: false,

    bind: function (gridId, ajaxUrl) {
        this.urls[gridId] = ajaxUrl;
        this.listen();
        this.patch(gridId);
        setTimeout(this.patch.bind(this, gridId), 0);
    },

    listen: function () {
        if (this.listening) {
            return;
        }

        this.listening = true;
        var urls = this.urls;
        BX.addCustomEvent(window, 'Grid::beforeRequest', function (grid, eventArgs) {
            var gridId = grid && grid.getId ? grid.getId() : '';
            if (!urls[gridId] || !eventArgs || typeof eventArgs.url !== 'string') {
                return;
            }
            eventArgs.url = urls[gridId];
        });
    },

    patch: function (gridId) {
        if (!BX.Main || !BX.Main.gridManager) {
            return;
        }

        var grid = BX.Main.gridManager.getInstanceById(gridId);
        var ajaxUrl = this.urls[gridId];
        if (!grid || !ajaxUrl) {
            return;
        }

        grid.getAjaxUrl = function () {
            return ajaxUrl;
        };
    }
};
