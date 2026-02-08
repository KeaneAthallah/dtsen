import "./bootstrap";

import Alpine from "alpinejs";

window.Alpine = Alpine;

Alpine.start();

function gisLoader({ mapData }) {
    return {
        loading: true,
        data: [],

        loadData() {
            // Simulate small delay so loading screen appears
            setTimeout(() => {
                this.data = mapData; // assign Blade data
                this.loading = false; // hide loading overlay
            }, 10); // 200ms is enough to display the loader
        },
    };
}
