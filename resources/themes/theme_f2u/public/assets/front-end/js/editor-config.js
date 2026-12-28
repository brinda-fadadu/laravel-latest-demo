window.editorConfig = window.editorConfig || {};

Object.defineProperty(window, 'grapesjs', {
    value: {
        plugins: {
            plugins: [],

            /**
             * Add new plugin. Plugins could not be overwritten
             * @param {string} id Plugin ID
             * @param {Function} plugin Function which contains all plugin logic
             * @return {Function} The plugin function
             */
            add(id, plugin) {
                if (this.plugins[id]) {
                    return this.plugins[id];
                }

                this.plugins[id] = plugin;

                return plugin;
            },

            /**
             * Returns plugin by ID
             * @param  {string} id Plugin ID
             * @return {Function|undefined} Plugin
             */
            get(id) {
                return this.plugins[id];
            },

            /**
             * Returns object with all plugins
             * @return {Object}
             */
            getAll() {
                return this.plugins;
            },
        }
    }
});
