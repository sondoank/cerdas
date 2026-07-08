<template>
    <div 
        v-if="tutorialState.isOpen"
        class="floating-tutorial-container"
        :style="{ left: position.x + 'px', top: position.y + 'px' }"
        ref="floatingBox"
    >
        <!-- Header (Drag Handle) -->
        <div class="floating-header" @mousedown="startDrag" @touchstart.passive="startDrag">
            <div class="header-title">
                <i class="fas fa-video me-2"></i> Tutorial
            </div>
            <div class="header-actions">
                <button @click="toggleFullscreen" class="action-btn" title="Fullscreen">
                    <i :class="isFullscreen ? 'fas fa-compress' : 'fas fa-expand'"></i>
                </button>
                <button @click="tutorialState.close()" class="action-btn close-btn" title="Tutup">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        <!-- Video Content -->
        <div class="floating-content" :class="{ 'fullscreen-content': isFullscreen }">
            <div v-if="isLoading" class="d-flex justify-content-center align-items-center h-100">
                <div class="spinner-border text-primary" role="status"></div>
            </div>
            <div v-else-if="currentVideoLink" class="video-wrapper">
                <iframe 
                    :src="'https://www.youtube.com/embed/' + currentVideoLink + '?autoplay=1&controls=0&modestbranding=1&rel=0&iv_load_policy=3'"
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                    allowfullscreen
                ></iframe>
            </div>
            <div v-else class="empty-state">
                <i class="fas fa-info-circle mb-2" style="font-size: 24px; color: #64748b;"></i>
                <p class="mb-0 text-muted">Video tutorial untuk halaman ini belum tersedia.</p>
                <div v-if="tutorials.length > 0" class="mt-3 w-100 px-3">
                    <label class="form-label fs-12 mb-1">Pilih Video Lain:</label>
                    <select class="form-select form-select-sm" v-model="currentVideoLink">
                        <option v-for="t in tutorials" :key="t.id" :value="t.link">{{ t.judul }}</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, nextTick } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { tutorialState } from '@/Store/tutorial';
import axios from 'axios';

const position = ref({ x: window.innerWidth - 450, y: window.innerHeight - 300 });
const isDragging = ref(false);
const dragOffset = ref({ x: 0, y: 0 });
const floatingBox = ref(null);
const isFullscreen = ref(false);

const tutorials = ref([]);
const currentVideoLink = ref(null);
const isLoading = ref(true);

const page = usePage();

// Fetch tutorials
const fetchTutorials = async () => {
    try {
        const response = await axios.get('/api/tutorials/all');
        tutorials.value = response.data;
        findMatchingTutorial();
    } catch (error) {
        console.error('Error fetching tutorials:', error);
    } finally {
        isLoading.value = false;
    }
};

// Simple matching logic
const findMatchingTutorial = () => {
    const url = page.url.toLowerCase();
    
    // 1. Prioritize explicit page_path match
    let match = tutorials.value.find(t => {
        if (!t.page_path) return false;
        let target = t.page_path.toLowerCase().trim();
        // Extract just the path if Admin pasted a full URL (e.g. https://aiwhat.in/device)
        try {
            if (target.startsWith('http')) {
                target = new URL(target).pathname;
            }
        } catch (e) {}
        return target === url || target === url + '/';
    });
    
    // 2. Partial match if not exactly the same (e.g. /device/1 vs /device)
    if (!match) {
        match = tutorials.value.find(t => {
            if (!t.page_path) return false;
            let target = t.page_path.toLowerCase().trim();
            try {
                if (target.startsWith('http')) {
                    target = new URL(target).pathname;
                }
            } catch (e) {}
            return url.startsWith(target);
        });
    }
    
    if (!match) {
        // Fallback keyword matching based on common URLs
        let keyword = '';
        if (url.includes('device') || url.includes('perangkat')) keyword = 'perangkat';
        else if (url.includes('crm')) keyword = 'crm';
        else if (url.includes('pos')) keyword = 'kasir';
        else if (url.includes('order')) keyword = 'order';
        
        if (keyword) {
            match = tutorials.value.find(t => t.judul.toLowerCase().includes(keyword));
        }
    }

    if (match) {
        currentVideoLink.value = match.link;
    } else {
        currentVideoLink.value = null;
    }
};

watch(() => page.url, () => {
    if (tutorials.value.length > 0) {
        findMatchingTutorial();
    }
});

// Fetch on mount
onMounted(() => {
    fetchTutorials();
    // Center it somewhat on load
    position.value = {
        x: Math.max(20, window.innerWidth - 420),
        y: Math.max(20, window.innerHeight - 350)
    };
});

// Dragging Logic
const startDrag = (event) => {
    if (isFullscreen.value) return; // Don't drag if fullscreen
    
    isDragging.value = true;
    
    const clientX = event.type.includes('touch') ? event.touches[0].clientX : event.clientX;
    const clientY = event.type.includes('touch') ? event.touches[0].clientY : event.clientY;
    
    dragOffset.value = {
        x: clientX - position.value.x,
        y: clientY - position.value.y
    };
    
    if (event.type.includes('touch')) {
        document.addEventListener('touchmove', drag, { passive: false });
        document.addEventListener('touchend', stopDrag);
    } else {
        document.addEventListener('mousemove', drag);
        document.addEventListener('mouseup', stopDrag);
    }
};

const drag = (event) => {
    if (isDragging.value) {
        if (event.type.includes('touch') && event.cancelable) {
            event.preventDefault(); // Prevent page scrolling while dragging video
        }
        const clientX = event.type.includes('touch') ? event.touches[0].clientX : event.clientX;
        const clientY = event.type.includes('touch') ? event.touches[0].clientY : event.clientY;
        
        let newX = clientX - dragOffset.value.x;
        let newY = clientY - dragOffset.value.y;
        
        // Boundaries
        const boxWidth = floatingBox.value ? floatingBox.value.offsetWidth : 400;
        newX = Math.max(0, Math.min(newX, window.innerWidth - boxWidth));
        newY = Math.max(0, Math.min(newY, window.innerHeight - 50));
        
        position.value = { x: newX, y: newY };
    }
};

const stopDrag = () => {
    isDragging.value = false;
    document.removeEventListener('mousemove', drag);
    document.removeEventListener('mouseup', stopDrag);
    document.removeEventListener('touchmove', drag);
    document.removeEventListener('touchend', stopDrag);
};

const toggleFullscreen = () => {
    isFullscreen.value = !isFullscreen.value;
    if (isFullscreen.value) {
        position.value = { x: 0, y: 0 };
    } else {
        // Restore position
        position.value = {
            x: Math.max(20, window.innerWidth - 420),
            y: Math.max(20, window.innerHeight - 350)
        };
    }
};
</script>

<style scoped>
.floating-tutorial-container {
    position: fixed;
    width: 400px;
    height: 267px;
    background: #0f172a;
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 12px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.5);
    z-index: 99999;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    resize: both;
    min-width: 300px;
    min-height: 220px;
    max-width: 95vw;
    max-height: 95vh;
}

/* Fullscreen Mode overrides */
.floating-tutorial-container[style*="left: 0px"][style*="top: 0px"] {
    width: 100vw !important;
    height: 100vh !important;
    border-radius: 0;
}

.floating-header {
    background: #1e293b;
    padding: 10px 15px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    cursor: grab;
    user-select: none;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.floating-header:active {
    cursor: grabbing;
}

.header-title {
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}

.header-actions {
    display: flex;
    gap: 8px;
}

.action-btn {
    background: transparent;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px;
    border-radius: 4px;
    transition: all 0.2s;
}

.action-btn:hover {
    color: #fff;
    background: rgba(255,255,255,0.1);
}

.close-btn:hover {
    color: #ef4444;
    background: rgba(239, 68, 68, 0.1);
}

.floating-content {
    background: #000;
    width: 100%;
    flex: 1;
}

.fullscreen-content {
    height: calc(100vh - 42px) !important;
}

.video-wrapper {
    width: 100%;
    height: 100%;
}

.video-wrapper iframe {
    width: 100%;
    height: 100%;
}

.empty-state {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    height: 100%;
    background: #1e293b;
    color: #fff;
    text-align: center;
    padding: 20px;
}
</style>
