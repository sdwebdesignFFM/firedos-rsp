import { ref, onMounted, onUnmounted } from 'vue';

export function useOnlineUsers() {
    const onlineUsers = ref<number[]>([]);
    let channel: any = null;

    const joinChannel = () => {
        channel = window.Echo.join('presence.online')
            .here((users: any[]) => {
                // Store only user IDs
                onlineUsers.value = users.map((u) => u.id);
            })
            .joining((user: any) => {
                // Add user ID if not already present
                if (!onlineUsers.value.includes(user.id)) {
                    onlineUsers.value.push(user.id);
                }
            })
            .leaving((user: any) => {
                // Remove user ID
                onlineUsers.value = onlineUsers.value.filter((id) => id !== user.id);
                // Update activity timestamp when user leaves
                updateActivity();
            });
    };

    const updateActivity = async () => {
        try {
            await window.axios.post(route('users.activity'));
        } catch (error) {
            console.error('Failed to update activity', error);
        }
    };

    const isUserOnline = (userId: number): boolean => {
        return onlineUsers.value.includes(userId);
    };

    // Optionally: Send periodic heartbeat to update activity
    let activityInterval: any = null;

    onMounted(() => {
        joinChannel();
    });

    onUnmounted(() => {
        if (channel) {
            window.Echo.leave('presence.online');
            updateActivity(); // Update when leaving
        }
    });

    return {
        onlineUsers,
        isUserOnline,
    };
}
