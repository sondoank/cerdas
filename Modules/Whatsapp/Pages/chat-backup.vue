<script setup>
import { ref, computed, onMounted, defineProps, reactive, nextTick } from "vue";
import { Inertia } from "@inertiajs/inertia";
import axios from "axios";
import Pusher from "pusher-js";
import { Link } from "@inertiajs/vue3";

// Reactive state
const isLoading = ref(false);
const selectedPhone = ref(null);
const phone = ref("");
const message = ref("");

// Props
const props = defineProps({
    chats: Array,
    messages: Object,
    devices: Array,
    labels: Object,
});

// console.log('props', props);
// Computed property for selected messages
const selectedMessages = computed(() => {
    return selectedPhone.value && state.messages[selectedPhone.value]
        ? state.messages[selectedPhone.value]
        : [];
});

// console.log('selectedMessages', selectedMessages);
// Method to select a chat
function selectChat(chat) {
    selectedPhone.value = chat.phone;
    phone.value = chat.phone;
    nextTick(() => {
        scrollToBottom();
    });
}

// Method to send a message
async function sendMessage() {
    if (!phone.value || !message.value) {
        alert("Pesan Tidak Boleh Kosong");
        return;
    }

    try {
        const response = await axios.post("/chat/store", {
            phone: phone.value,
            message: message.value,
        });

        if (response.data.status === "success") {
            message.value = ""; // Clear the message input
        }
    } catch (error) {
        console.error("Error sending message:", error);
        alert("Gagal mengirim pesan. Silakan coba lagi.");
    }
}

// Reactive state for chats and messages
const state = reactive({
    chats: [...props.chats], // Copy initial chats data
    messages: { ...props.messages }, // Copy initial messages data
});

// Pusher setup
const pusher = new Pusher("9da7f2c3d0954f045661", {
    cluster: "ap1",
    encrypted: true,
});

const channel = pusher.subscribe("chat");

function updateChats() {
    axios.get("/chat/chats").then((response) => {
        state.chats = [...response.data];
    });
}

// Listen for chat updates
channel.bind("App\\Events\\ChatUpdated", function (data) {
    //   props.devices.forEach((device) => {
    //     if (data && data.chats) {
    //       data.chats.forEach((chatData) => {
    //         if (device.id === chatData.token) {
    //           state.chats.forEach((stateChat) => {
    //             if (stateChat.token === chatData.token) {
    //               state.chats = [...data.chats];
    //             }
    //           });
    //         }
    //       });
    //     }
    //   });

    if (data && data.messages) {
        let number = data.messages.phone;
        const keys = Object.keys(state.messages);

        keys.forEach((key) => {
            if (key === number) {
                state.messages[key].push(data.messages);
            }
        });
    }

    nextTick(() => {
        scrollToBottom();
        updateChats();
    });
});

// Scroll to the bottom of the chat
function scrollToBottom() {
    const chatScroll = document.querySelector(".pesan-scroll");
    if (chatScroll) {
        chatScroll.scrollTop = chatScroll.scrollHeight;
    }
}

function labelChange(category, phone) {
    //   console.log("category", category + " " + phone);
    axios
        .post("/label/change", {
            phone: phone,
            category: category,
        })
        .then((response) => {
            if (response.data.status === 200) {
                alert("Label berhasil diubah");
                Inertia.reload();
            }
        })
        .catch((error) => {
            console.error("Error changing label:", error);
            alert("Gagal mengubah label. Silakan coba lagi.");
        });
}

function editContact(phone) {
    Inertia.visit(`/label/edit?phone=${phone}`);
}

function deleteChat(phone) {
    Swal.fire({
        title: "Hapus Chat",
        text: "Apakah Anda yakin ingin menghapus chat ini?",
        icon: "warning",
        showCancelButton: true,
        confirmButtonText: "Hapus",
        cancelButtonText: "Batal",
    }).then((result) =>
        axios
            .post("/chat/delete", {
                phone: phone,
            })
            .then((response) => {
                console.log(response);

                if (response.data.status === 200) {
                    alert("Data berhasil dihapus");
                    Inertia.reload();
                }
            })
            .catch((error) => {
                console.error("Error :", error);
                alert("Gagal menghapus chat. Silahkan coba lagi nanti");
            })
    );
}

// Inertia loading events
onMounted(() => {
    Inertia.on("start", () => {
        isLoading.value = true;
    });
    Inertia.on("finish", () => {
        isLoading.value = false; // Set loading to false when Inertia finishes
    });

    const chatAppTarget = document.getElementsByClassName("chat-window")[0];

    const getWindowWidth = () => {
        return (
            window.innerWidth ||
            document.documentElement.clientWidth ||
            document.body.clientWidth
        );
    };

    const removeChatSlideClass = () => {
        if (getWindowWidth() > 992) {
            chatAppTarget.classList.remove("chat-slide");
        }
    };

    const addChatSlideClass = () => {
        if (getWindowWidth() <= 992) {
            chatAppTarget.classList.add("chat-slide");
        }
    };

    const removeChatSlideOnClick = () => {
        chatAppTarget.classList.remove("chat-slide");
    };

    const handleChatUsersListClick = (event) => {
        if (getWindowWidth() <= 992) {
            addChatSlideClass();
        }
        event.preventDefault();
        return false;
    };

    const handleBackUserListClick = (event) => {
        if (getWindowWidth() <= 992) {
            removeChatSlideOnClick();
        }
        event.preventDefault();
        return false;
    };

    // Initial check
    removeChatSlideClass();

    // Event listeners
    const chatUsersList = document.getElementsByClassName("chat-users-list")[0];
    if (chatUsersList) {
        const chatBlockElements =
            chatUsersList.getElementsByClassName("chat-block");
        for (let i = 0; i < chatBlockElements.length; i++) {
            chatBlockElements[i].addEventListener(
                "click",
                handleChatUsersListClick
            );
        }
    }

    const backUserList = document.getElementById("back_user_list");
    if (backUserList) {
        backUserList.addEventListener("click", handleBackUserListClick);
    }

    // Window resize event
    window.addEventListener("resize", () => {
        removeChatSlideClass();
    });
});
</script>

<template>
    <layout-header></layout-header>
    <layout-sidebar></layout-sidebar>

    <div v-if="isLoading" class="lazy-loading" style="height: 100vh">
        <div class="spinner"></div>
    </div>

    <div v-else class="page-wrapper">
        <div class="content container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="chat-window">
                        <div class="chat-cont-left" style="max-width: 400px">
                            <div class="chat-header">
                                <span>Chats</span>
                                <Link
                                    href="/crm/blast/create"
                                    class="chat-compose"
                                >
                                    <span
                                        ><i
                                            class="feather feather-plus-circle"
                                        ></i
                                    ></span>
                                </Link>
                            </div>
                            <form class="chat-search">
                                <div class="input-group">
                                    <!-- <p>Klik 2x untuk melihat pesan terbaru</p> -->
                                    <div class="input-group">
                                        <h1>AIWHAT</h1>
                                    </div>
                                </div>
                            </form>
                            <div class="chat-users-list">
                                <div class="chat-scroll">
                                    <a
                                        v-for="chat in state.chats"
                                        :key="chat.id"
                                        href="javascript:void(0);"
                                        @click="selectChat(chat)"
                                        :class="{
                                            active:
                                                selectedPhone === chat.phone,
                                        }"
                                        class="chat-block d-flex"
                                    >
                                        <div class="media-img-wrap">
                                            <div class="avatar">
                                                <img
                                                    src="@assets/logo/pic.png"
                                                    alt="User  Image"
                                                    class="avatar-img rounded-circle"
                                                />
                                            </div>
                                        </div>
                                        <div class="media-body">
                                            <div>
                                                <div class="user-name">
                                                    {{
                                                        chat.contact_name ||
                                                        chat.phone
                                                    }}
                                                    <span
                                                        class="bg-primary badge"
                                                        >{{
                                                            chat.category
                                                        }}</span
                                                    >
                                                </div>
                                                <div class="user-last-chat">
                                                    {{ chat.message }}
                                                </div>
                                            </div>
                                            <div>
                                                <div
                                                    class="last-chat-time block"
                                                >
                                                    {{ chat.formatted_date }}
                                                </div>
                                            </div>
                                            <div>
                                                <button
                                                    @click="
                                                        deleteChat(chat.phone)
                                                    "
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div
                            class="chat-cont-right"
                            v-if="selectedPhone"
                            style="flex: 0 0 76.3% !important; max-width: 100%"
                        >
                            <div
                                class="chat-header"
                                style="padding: 10px 20px 10px 15px"
                            >
                                <a
                                    id="back_user_list"
                                    href="javascript:void(0)"
                                    class="back-user-list"
                                    @click="selectedPhone = null"
                                >
                                    <i class="fa fa-chevron-left"></i>
                                </a>
                                <div class="chat-block d-flex">
                                    <div class="media-img-wrap">
                                        <div class="avatar">
                                            <img
                                                src="@assets/logo/pic.png"
                                                alt="User  Image"
                                                class="avatar-img rounded-circle"
                                            />
                                        </div>
                                    </div>
                                    <div class="media-body">
                                        <div class="user-name">
                                            {{
                                                state.chats.find(
                                                    (chat) =>
                                                        chat.phone ===
                                                        selectedPhone
                                                )?.name || selectedPhone
                                            }}
                                        </div>
                                    </div>
                                    <div class="dropdown ms-1">
                                        <button
                                            class="btn btn-primary dropdown-toggle"
                                            type="button"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false"
                                        >
                                            Ubah Kategori
                                        </button>
                                        <ul
                                            class="dropdown-menu"
                                            style="
                                                max-height: 200px;
                                                overflow-y: auto;
                                            "
                                        >
                                            <li
                                                v-for="(label, index) in labels"
                                                :key="index"
                                            >
                                                <a
                                                    class="dropdown-item"
                                                    @click="
                                                        labelChange(
                                                            label.category,
                                                            selectedPhone
                                                        )
                                                    "
                                                    >{{ label.category }}</a
                                                >
                                            </li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    @click="
                                                        editContact(
                                                            selectedPhone
                                                        )
                                                    "
                                                    >Kategori Baru</a
                                                >
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div
                                class="chat-body mobile-body"
                                style="
                                    padding: 25px 0px 25px 2px;
                                    overflow-y: auto;
                                    height: 70vh;
                                "
                            >
                                <div
                                    class="chat-scroll pesan-scroll"
                                    ref="chatScroll"
                                >
                                    <ul
                                        class="list-unstyled pad-chat"
                                        style="padding: 10px 80px 10px 20px"
                                    >
                                        <li
                                            v-for="(
                                                msg, index
                                            ) in selectedMessages"
                                            :key="index"
                                            :class="[
                                                {
                                                    sent: msg.from_me === 'Y',
                                                    received:
                                                        msg.from_me === 'N',
                                                },
                                                msg.from_me === 'N'
                                                    ? 'd-flex'
                                                    : '',
                                            ]"
                                            class="chat-block"
                                        >
                                            <div class="media-body">
                                                <div class="msg-box">
                                                    <div>
                                                        <p>{{ msg.message }}</p>
                                                        <ul
                                                            class="chat-msg-info"
                                                        >
                                                            <li>
                                                                <div
                                                                    class="chat-time"
                                                                >
                                                                    <span>{{
                                                                        msg.formatted_date
                                                                    }}</span>
                                                                </div>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                    <button
                                        class="btn btn-sm btn-rounded"
                                        @click="scrollToBottom"
                                        style="
                                            position: fixed;
                                            bottom: 200px;
                                            right: 40px;
                                            z-index: 1000;
                                            background-color: #007bff;
                                            color: white;
                                        "
                                    >
                                        <i class="fas fa-arrow-down"></i>
                                    </button>
                                </div>
                            </div>
                            <div
                                class="chat-footer pad-footer"
                                style="padding: 10px 175px 10px 70px"
                            >
                                <form @submit.prevent="sendMessage">
                                    <div class="input-group">
                                        <input type="hidden" v-model="phone" />
                                        <input
                                            type="text"
                                            v-model="message"
                                            class="input-msg-send form-control"
                                            placeholder="Type something"
                                        />
                                        <div class="input-group-addon">
                                            <button
                                                type="submit"
                                                class="btn msg-send-btn"
                                            >
                                                <i
                                                    class="fas fa-paper-plane"
                                                ></i>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Row -->
        </div>
    </div>
    <!-- /Page Wrapper -->
</template>
<style>
/* jika mode mobile hilangkan padding */
@media (max-width: 768px) {
    .pad-chat {
        padding: 0px !important;
    }

    .pad-footer {
        padding: 10px 10px 120px 20px !important;
    }

    .mobile-body {
        height: 64vh !important;
    }
}
</style>
