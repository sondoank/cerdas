<script setup>
import Navbar from '@/Layouts/navbar.vue'
import SidebarItems from '@/Layouts/sidebar-items.vue'
import { Link } from '@inertiajs/vue3'
</script>
<template>
  <div class="sidebar modern-sidebar shadow-lg" id="sidebar">
    <!-- Mobile Top Area: Logo + Indent Toggle -->
    <div class="d-lg-none d-flex align-items-center justify-content-between px-3 py-3 border-bottom modern-sidebar-mobile-header">
        <Link href="/dashboard/" class="logo-sidebar-mobile">
            <img src="@assets/logo/logo-preview.png" alt="Logo" style="height: 28px;" />
        </Link>
        <div class="modern-sidebar-close" @click="closeSidebarForMobile">
            <i class="fas fa-indent"></i>
        </div>
    </div>
    <div class="sidebar-inner slimscroll">
      <perfect-scrollbar class="scroll-area" :settings="settings" @ps-scroll-y="scrollHanle">
        <div id="sidebar-menu" class="sidebar-menu">
          <SidebarItems></SidebarItems>
        </div>
      </perfect-scrollbar>
    </div>
  </div>
</template>

<script>
import { PerfectScrollbar } from "vue3-perfect-scrollbar";
import "vue3-perfect-scrollbar/dist/vue3-perfect-scrollbar.css";
export default {
  components: {
    PerfectScrollbar,
  },
  data() {
    return {
      settings: {
        suppressScrollX: true,
      },
    };
  },
  methods: {
    scrollHanle(evt) {
        if (evt && evt.target) {
            sessionStorage.setItem('sidebar_scroll_top', evt.target.scrollTop);
        } else {
            const scrollArea = document.querySelector('.scroll-area');
            if (scrollArea) {
                sessionStorage.setItem('sidebar_scroll_top', scrollArea.scrollTop);
            }
        }
    },
    closeSidebarForMobile() {
        window.dispatchEvent(new Event('mobile-sidebar-close'));
    },
  },
  mounted() {
      const restoreScroll = () => {
          const scrollTop = sessionStorage.getItem('sidebar_scroll_top');
          if (scrollTop) {
              const scrollArea = document.querySelector('.scroll-area');
              if (scrollArea) {
                  scrollArea.scrollTop = parseInt(scrollTop, 10);
              }
          }
      };
      this.$nextTick(restoreScroll);
      setTimeout(restoreScroll, 50);
      setTimeout(restoreScroll, 150);
  },
};
</script>

<style scoped>
.modern-sidebar {
    background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%) !important;
    border-right: 1px solid rgba(255, 255, 255, 0.05);
    transition: all 0.3s ease;
    overflow-x: hidden !important;
}

#sidebar {
    top: 0 !important;
}

#sidebar .sidebar-inner,
#sidebar .sidebar-menu,
#sidebar .sidebar-vertical {
    padding-top: 0 !important;
    margin-top: 0 !important;
}

.scroll-area {
    height: calc(100vh - 60px);
    margin-top: 60px !important;
    padding-top: 10px !important;
}
@media (max-width: 991.98px) {
    .modern-sidebar {
        z-index: 1006 !important;
    }
    .modern-sidebar-close {
        position: absolute;
        top: 15px;
        right: 15px; /* Inside the sidebar */
        width: 38px;
        height: 38px;
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ffffff;
        cursor: pointer;
        z-index: 1007;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        transition: all 0.3s ease;
    }
    .modern-sidebar-close:hover {
        background: rgba(255, 255, 255, 0.1);
        color: white;
        transform: scale(1.05);
    }
    .modern-sidebar-close i {
        font-size: 18px;
    }

    .scroll-area {
        margin-top: 0 !important;
        height: calc(100vh - 50px) !important;
    }
}
</style>
