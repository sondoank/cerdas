<template>
  <div class="header header-one" style="background-color: #dbecff">
    <router-link
      to="/dashboard/"
      class="d-inline-flex d-sm-inline-flex align-items-center d-md-inline-flex d-lg-none align-items-center device-logo"
    >
      <img
        src="@assets/logo/logo-preview.png"
        class="img-fluid logo2"
        alt="Logo"
        style="max-width: 20%"
      />
    </router-link>
    <div
      class="main-logo d-inline float-start d-lg-flex align-items-center d-none d-sm-none d-md-none"
      style="background-color: #dbecff"
    >
      <div class="logo-white">
        <router-link to="/dashboard/">
          <img
            src="@assets/logo/logo-preview.png"
            class="img-fluid logo-blue"
            alt="Logo"
          />
        </router-link>
        <router-link to="/dashboard/">
          <img
            src="@assets/logo/logo-preview.png"
            class="img-fluid logo-small"
            alt="Logo"
          />
        </router-link>
      </div>
      <div class="logo-color">
        <router-link to="/dashboard/">
          <img
            src="@assets/logo/logo-preview.png"
            class="img-fluid logo-blue mt-1"
            alt="Logo"
            style="max-width: 60%"
          />
        </router-link>
        <router-link to="/dashboard/">
          <img
            src="@assets/logo/logo-preview.png"
            class="img-fluid logo-small"
            alt="Logo"
          />
        </router-link>
      </div>
    </div>

    <!-- Sidebar Toggle -->
    <a href="javascript:void(0);" id="toggle_btn" @click="toggleSidebar">
      <span class="toggle-bars">
        <span class="bar-icons"></span>
        <span class="bar-icons"></span>
        <span class="bar-icons"></span>
        <span class="bar-icons"></span>
      </span>
    </a>
    <!-- /Sidebar Toggle -->

    <!-- Search -->
    <!-- <div class="top-nav-search">
            <form>
                <input
                    type="text"
                    class="form-control"
                    placeholder="Search here"
                />
                <button class="btn" type="submit">
                    <img src="@assets/img/icons/search.svg" alt="img" />
                </button>
            </form>
        </div> -->
    <!-- /Search -->

    <!-- Mobile Menu Toggle -->
    <a class="mobile_btn" id="mobile_btn" @click="toggleSidebar1">
      <i class="fas fa-bars"></i>
    </a>
    <!-- /Mobile Menu Toggle -->

    <!-- Header Menu -->
    <ul class="nav nav-tabs user-menu">
      <!-- Flag -->
      <li class="nav-item dropdown has-arrow flag-nav">
        <a
          class="nav-link dropdown-toggle"
          data-bs-toggle="dropdown"
          href="javascript:;"
          role="button"
          id="_lang"
        >
          <span>Indonesia</span>
        </a>
        <div class="dropdown-menu dropdown-menu-end">
          <a href="javascript:void(0)" class="dropdown-item" @click="changeLang('id')">
            <img src="@assets/img/flags/id.png" alt="flag" /><span>Indonesia</span>
          </a>
          <a href="javascript:void(0)" class="dropdown-item" @click="changeLang('en')">
            <img src="@assets/img/flags/us.png" alt="flag" /><span>English</span>
          </a>
        </div>
      </li>
      <!-- /Flag -->

      <!-- <li class="nav-item has-arrow dropdown-heads">
        <a href="javascript:void(0);" class="toggle-switch">
          <i class="feather feather-moon"></i>
        </a>
      </li> -->
      <!-- <li class="nav-item dropdown flag-nav dropdown-heads">
                <a
                    class="nav-link"
                    data-bs-toggle="dropdown"
                    href="javascript:;"
                    role="button"
                >
                    <i
                        class="feather feather-bell d-flex align-items-center justify-content-center"
                    ></i>
                    <span class="badge rounded-pill"></span>
                </a>
                <div class="dropdown-menu notifications">
                    <div class="topnav-dropdown-header">
                        <div class="notification-title">
                            Notifications
                            <router-link to="/notifications"
                                >View all</router-link
                            >
                        </div>
                        <a
                            href="javascript:void(0)"
                            class="clear-noti d-flex align-items-center"
                            >Mark all as read
                            <i class="feather feather-check-circle"></i
                        ></a>
                    </div>
                    <div class="noti-content">
                        <ul class="notification-list">
                            <li class="notification-message">
                                <router-link to="/profile">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md active">
                                            <img
                                                class="avatar-img rounded-circle"
                                                alt="avatar-img"
                                                src="@assets/img/profiles/avatar-02.jpg"
                                            />
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details">
                                                <span class="noti-title"
                                                    >Lex Murphy</span
                                                >
                                                requested access to
                                                <span class="noti-title"
                                                    >UNIX directory tree
                                                    hierarchy</span
                                                >
                                            </p>
                                            <div class="notification-btn">
                                                <span class="btn btn-primary"
                                                    >Accept</span
                                                >
                                                <span
                                                    class="btn btn-outline-primary"
                                                    >Reject</span
                                                >
                                            </div>
                                            <p class="noti-time">
                                                <span class="notification-time"
                                                    >Today at 9:42 AM</span
                                                >
                                            </p>
                                        </div>
                                    </div>
                                </router-link>
                            </li>
                            <li class="notification-message">
                                <router-link to="/profile">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md active">
                                            <img
                                                class="avatar-img rounded-circle"
                                                alt="avatar-img"
                                                src="@assets/img/profiles/avatar-10.jpg"
                                            />
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details">
                                                <span class="noti-title"
                                                    >Ray Arnold</span
                                                >
                                                left 6 comments
                                                <span class="noti-title"
                                                    >on Isla Nublar SOC2
                                                    compliance report</span
                                                >
                                            </p>
                                            <p class="noti-time">
                                                <span class="notification-time"
                                                    >Yesterday at 11:42 PM</span
                                                >
                                            </p>
                                        </div>
                                    </div>
                                </router-link>
                            </li>
                            <li class="notification-message">
                                <router-link to="/profile">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md">
                                            <img
                                                class="avatar-img rounded-circle"
                                                alt="avatar-img"
                                                src="@assets/img/profiles/avatar-13.jpg"
                                            />
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details">
                                                <span class="noti-title"
                                                    >Dennis Nedry</span
                                                >
                                                commented on
                                                <span class="noti-title">
                                                    Isla Nublar SOC2 compliance
                                                    report</span
                                                >
                                            </p>
                                            <blockquote>
                                                “Oh, I finished de-bugging the
                                                phones, but the system's
                                                compiling for eighteen minutes,
                                                or twenty. So, some minor
                                                systems may go on and off for a
                                                while.”
                                            </blockquote>
                                            <p class="noti-time">
                                                <span class="notification-time"
                                                    >Yesterday at 5:42 PM</span
                                                >
                                            </p>
                                        </div>
                                    </div>
                                </router-link>
                            </li>
                            <li class="notification-message">
                                <router-link to="/profile">
                                    <div class="d-flex">
                                        <span class="avatar avatar-md">
                                            <img
                                                class="avatar-img rounded-circle"
                                                alt="avatar-img"
                                                src="@assets/img/profiles/avatar-05.jpg"
                                            />
                                        </span>
                                        <div class="media-body">
                                            <p class="noti-details">
                                                <span class="noti-title"
                                                    >John Hammond</span
                                                >
                                                created
                                                <span class="noti-title"
                                                    >Isla Nublar SOC2 compliance
                                                    report</span
                                                >
                                            </p>
                                            <p class="noti-time">
                                                <span class="notification-time"
                                                    >Last Wednesday at 11:15
                                                    AM</span
                                                >
                                            </p>
                                        </div>
                                    </div>
                                </router-link>
                            </li>
                        </ul>
                    </div>
                    <div class="topnav-dropdown-footer">
                        <a href="javascript:;">Clear All</a>
                    </div>
                </div>
            </li> -->
      <li class="nav-item has-arrow dropdown-heads">
        <a href="javascript:void(0);" class="win-maximize" @click="initFullScreen">
          <i
            class="feather feather-maximize d-flex align-items-center justify-content-center"
          ></i>
        </a>
      </li>

      <!-- User Menu -->
      <li class="nav-item dropdown">
        <a href="javascript:void(0)" class="user-link nav-link" data-bs-toggle="dropdown">
          <span class="user-img">
            <img :src="userAvatar" alt="img" class="profilesidebar" />
            <!-- <img src="@assets/logo/av.jpg" alt="img" class="profilesidebar" /> -->
            <span class="animate-circle"></span>
          </span>
          <span class="user-content">
            <span class="user-details">{{ $page.props?.auth?.name ?? "" }}</span>
            <span class="user-name">{{
              $page.props?.auth?.role_id == 1 ? "Admin" : "User"
            }}</span>
          </span>
        </a>
        <div class="dropdown-menu menu-drop-user">
          <div class="profilemenu">
            <div class="subscription-menu">
              <ul>
                <li>
                  <router-link class="dropdown-item" to="/profile">Profile</router-link>
                </li>
                <!-- <li>
                  <router-link class="dropdown-item" to="/settings/">Settings</router-link>
                </li> -->
              </ul>
            </div>
            <div class="subscription-logout">
              <ul>
                <li class="pb-0">
                  <router-link class="dropdown-item" to="/logout" @click="logout"
                    >Logout</router-link
                  >
                  <!-- <a href="javascript:void(0)" class="dropdown-item" @click="logout">Logout</a> -->
                </li>
              </ul>
            </div>
          </div>
        </div>
      </li>
      <!-- /User Menu -->
    </ul>

    <!-- /Header Menu -->
  </div>
</template>

<script>
export default {
  data() {
    return {};
  },

  mounted() {
    // cek local storage untuk bahasa
    if (localStorage.getItem("lang") === null) {
      localStorage.setItem("lang", "id");
    } else {
      this.$i18n.locale = localStorage.getItem("lang");
      document.getElementById("_lang").innerHTML =
        localStorage.getItem("lang") === "id" ? "Indonesia" : "English";
    }
    // Add click event listener
    this.$nextTick(() => {
      document.addEventListener("click", this.handleToggleClick);
    });

    // Add mouseover event listener
    document.addEventListener("mouseover", (event) => {
      event.stopPropagation();

      var body = document.body;
      var toggleBtn = document.getElementById("toggle_btn");
      // var sidebar = document.getElementsByClassName("sidebar")[0];
      var subdropUL = document.getElementsByClassName("subdrop");

      if (body.classList.contains("mini-sidebar") && toggleBtn.style.display !== "none") {
        var target = event.target.closest(".sidebar");

        if (target) {
          body.classList.add("expand-menu");
          for (var i = 0; i < subdropUL.length; i++) {
            var ul = subdropUL[i].nextElementSibling;
            if (ul) {
              ul.style.display = "block";
            }
          }
        } else {
          body.classList.remove("expand-menu");
          for (var i = 0; i < subdropUL.length; i++) {
            var ul = subdropUL[i].nextElementSibling;
            if (ul) {
              ul.style.display = "none";
            }
          }
        }

        event.preventDefault();
      }
    });
  },

  beforeUnmount() {
    document.removeEventListener("click", this.handleToggleClick);
  },

  methods: {
    toggleSidebar1() {
      const body = document.body;
      body.classList.toggle("slide-nav");
    },
    toggleSidebar() {
      const body = document.body;
      body.classList.toggle("mini-sidebar");
    },
    initFullScreen() {
      document.body.classList.toggle("fullscreen-enable");
      if (
        !document.fullscreenElement &&
        /* alternative standard method */
        !document.mozFullScreenElement &&
        !document.webkitFullscreenElement
      ) {
        // current working methods
        if (document.documentElement.requestFullscreen) {
          document.documentElement.requestFullscreen();
        } else if (document.documentElement.mozRequestFullScreen) {
          document.documentElement.mozRequestFullScreen();
        } else if (document.documentElement.webkitRequestFullscreen) {
          document.documentElement.webkitRequestFullscreen(Element.ALLOW_KEYBOARD_INPUT);
        }
      } else {
        if (document.cancelFullScreen) {
          document.cancelFullScreen();
        } else if (document.mozCancelFullScreen) {
          document.mozCancelFullScreen();
        } else if (document.webkitCancelFullScreen) {
          document.webkitCancelFullScreen();
        }
      }
    },
    logout() {
      localStorage.removeItem("user");
      // kirim perintah logout dan redirect ke halaman login, diluar scope vue
      window.location.href = "/logout";
    },
    // ketika bahasa di klik/ganti maka ubah bahasa i18n id=lang diubah
    changeLang(lang) {
      // save to local storage
      localStorage.setItem("lang", lang);
      this.$i18n.locale = lang;
      document.getElementById("_lang").innerHTML =
        lang === "id" ? "Indonesia" : "English";
    },
  },

  computed: {
    userAvatar() {
      // Cek apakah avatar ada dan valid, jika tidak gunakan gambar default
      return this.$page.props.auth.avatar
        ? `/storage/${this.$page.props.auth.avatar}`
        : "/assets/img/av.jpg"; // Gambar default
    },
  },
};
</script>
