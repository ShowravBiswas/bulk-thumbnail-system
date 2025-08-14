<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
import { ref, onMounted, nextTick, onUnmounted } from "vue";
import axios from "axios";
import { formatTime } from "@/helpers/formatTime.js";
import { debounce } from "lodash";

const props = defineProps({
    users: Array,
});

const selectedUser = ref(null);
const currentUser = ref(null);
const newMessage = ref("");
const messages = ref([]);
const messageContainer = ref(null);

const typingTimeout = ref(null);
const isTyping = ref(false);
const typingUser = ref(null);

const scrollToBottom = () => {
    nextTick(() => {
        if (messageContainer.value) {
            messageContainer.value.scrollTop =
                messageContainer.value.scrollHeight;
        }
    });
};

// Debounced typing event
const sendTypingEvent = debounce(() => {
    if (selectedUser.value && currentUser.value) {
        axios.post("/typing", {
            sender_id: currentUser.value.id,
            receiver_id: selectedUser.value.id,
            sender_name: currentUser.value.name,
        });
    }
}, 500);

// When typing in input
const handleTyping = () => {
    isTyping.value = true;
    sendTypingEvent();
};

const selectUser = async (user) => {
    selectedUser.value = user;
    const res = await axios.get(`/messages/${user.id}`);
    messages.value = res.data;
    scrollToBottom();
};

const sendMessage = async () => {
    if (!newMessage.value.trim() || !selectedUser.value) return;

    const res = await axios.post("/messages", {
        receiver_id: selectedUser.value.id,
        message: newMessage.value,
    });

    messages.value.push(res.data);
    newMessage.value = "";
    scrollToBottom();
};

let echoChannel = null;

onMounted(async () => {
    const auth = await axios.get("/user");
    currentUser.value = auth.data;

    echoChannel = window.Echo.private(`chat.${currentUser.value.id}`).listen(
        "MessageSent",
        (e) => {
            if (
                selectedUser.value &&
                Number(e.message.sender_id) === Number(selectedUser.value.id)
            ) {
                messages.value.push(e.message);
                scrollToBottom();
            }
        }
    );

    echoChannel = window.Echo.private(`chat.${currentUser.value.id}`).listen(
        ".user.typing",
        (e) => {
            if (
                selectedUser.value &&
                Number(e.senderId) === Number(selectedUser.value.id)
            ) {
                typingUser.value = e.senderName;

                // Hide typing indicator after 3 seconds
                setTimeout(() => {
                    typingUser.value = null;
                }, 3000);
            }
        }
    );

    scrollToBottom();
});

onUnmounted(() => {
    if (echoChannel && currentUser.value) {
        window.Echo.leave(`chat.${currentUser.value.id}`);
    }
});
</script>

<template>
    <Head title="Chat" />
    <AuthenticatedLayout>
        <div class="py-12 h-[calc(100vh-96px)]">
            <div class="h-full mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="h-full bg-white shadow-sm sm:rounded-lg">
                    <div class="flex h-full p-6 text-gray-900">
                        <!-- Left: Users -->

                        <div class="flex w-full h-full text-gray-500">
                                Select a user to start chatting
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
