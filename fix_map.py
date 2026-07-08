import re

filepath = '/www/wwwroot/aiwhat.in/aiweb/Modules/Attendance/Pages/Absensi.vue'
with open(filepath, 'r') as f:
    content = f.read()

old_code = """        settingsSubTab(newSubTab) {
            if (newSubTab === 'geofence') {
                this.$nextTick(() => {
                    this.initLeafletMap();
                });
            }
        },"""

new_code = """        settingsSubTab(newSubTab) {
            if (newSubTab === 'geofence') {
                this.$nextTick(() => {
                    setTimeout(() => {
                        this.initLeafletMap();
                        if (this.leafletMap) {
                            this.leafletMap.invalidateSize();
                        }
                    }, 200);
                });
            }
        },"""

content = content.replace(old_code, new_code)

old_code_2 = """        activeTab(newTab) {
            if (newTab === 'kpi') {
                this.loadKpis();
            }
            if (newTab === 'settings') {
                this.$nextTick(() => {
                    this.initLeafletMap();
                });
            }"""

new_code_2 = """        activeTab(newTab) {
            if (newTab === 'kpi') {
                this.loadKpis();
            }
            if (newTab === 'settings') {
                this.$nextTick(() => {
                    setTimeout(() => {
                        if (this.settingsSubTab === 'geofence') {
                            this.initLeafletMap();
                            if (this.leafletMap) {
                                this.leafletMap.invalidateSize();
                            }
                        }
                    }, 200);
                });
            }"""

content = content.replace(old_code_2, new_code_2)

# Also let's double check initLeafletMap
old_init = """        initLeafletMap() {
            if (this.leafletMap) {
                this.leafletMap.invalidateSize();
                return;
            }
            const mapContainer = document.getElementById('leaflet-map');
            if (!mapContainer) return;"""

new_init = """        initLeafletMap() {
            const mapContainer = document.getElementById('leaflet-map');
            if (!mapContainer) return;
            
            if (this.leafletMap) {
                this.leafletMap.invalidateSize();
                return;
            }"""

content = content.replace(old_init, new_init)

with open(filepath, 'w') as f:
    f.write(content)

print("Map logic fixed")
