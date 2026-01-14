<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://unpkg.com/vue@3/dist/vue.global.prod.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>聊天室 Demo</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- 使用 Socket.IO v2.4.0（與 Laravel Echo Server / soketi 相容） -->
    <script src="https://cdn.jsdelivr.net/npm/socket.io-client@2.4.0/dist/socket.io.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <!-- 引入樣式 -->
    <link rel="stylesheet" href="https://unpkg.com/element-plus/dist/index.css" />

    <!-- 引入 Element Plus -->
    <script src="https://unpkg.com/element-plus"></script>


    <style>
        body {
            font-family: sans-serif;
            background: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        #messages {
            background: #fff;
            padding: 10px;
            height: 400px;
            overflow-y: scroll;
            border: 1px solid #ccc;
        }

        .message {
            margin: 5px 0;
        }

        .message img {
            max-width: 200px;
        }
    </style>
</head>

<body>
    <div id="app">
        <h1>Hello, @{{ name }}</h1>

        <hr>
        <input v-model="auth.account" type="text" placeholder="account"><br>
        <input v-model="auth.password" type="text" placeholder="Password"><br>
        <input v-model="auth.token" type="text" placeholder="token"><br>
        <button @click="login">登入</button>

        <div v-if="auth.token">
            <el-tabs v-model="websocket.current_channel" class="demo-tabs" @tab-click="handleChangeTab">
                <el-tab-pane v-for="(chat, index) in websocket.chats" :key="chat.uuid || index" :label="chat.uuid"
                    :name="chat.uuid">
                    <div>聊天室內容：@{{ chat.name }}</div>
                    <div class="chat-messages" style="height: 400px;">
                        <div v-for="(message, key) in chat.messages" :key="key" class="message-wrapper"
                            :style="{
                                display: 'flex',
                                justifyContent: message.sender.uuid === auth.user.uuid ? 'flex-end' : 'flex-start'
                            }">
                            <div v-if="message.type === 'image'">
                                <img :src="message.file.url" style="width: 60px; height: 60px;"
                                    @click="openFull(message.file.url)" />
                            </div>
                            <div v-else-if="message.type === 'file'" @click="handleDownload(message.file.download_url)">
                                (點擊下載檔案 @{{ message.file.name }})
                            </div>
                            <div v-else>
                                @{{ message.message.content }}
                            </div>
                        </div>
                    </div>

                    <input v-model="websocket.content" type="text" placeholder="content"><br>

                    <el-upload v-model:file-list="fileList" class="upload-demo" :limit="1"
                        :auto-upload="false">
                        <el-button type="primary">Click to upload</el-button>
                    </el-upload>
                    <el-button type="success" @click="send">發送訊息</el-button>
                </el-tab-pane>
            </el-tabs>
        </div>
    </div>

    <script>
        const {
            createApp
        } = Vue

        createApp({
            mounted() {
                // this.initEcho();
            },
            data() {
                return {
                    name: 'Chat',
                    auth: {
                        account: 'admin',
                        password: 'password',
                        token: '',
                        user: null
                    },
                    websocket: {
                        echo: null,
                        chats: [],
                        current_channel: '',
                        content: ''
                    },
                    fileList: []
                }
            },
            methods: {
                async login() {
                    try {
                        const response = await fetch('/api/login', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(this.auth)
                        });

                        const data = await response.json();

                        this.auth.token = data.access_token;
                        this.auth.user = data.user;
                        this.initEcho();

                        this.getChats();
                    } catch (e) {
                        this.error = e.message || '登入發生錯誤';
                    }
                },
                async getChats() {
                    const response = await fetch('/api/chat-room', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${this.auth.token}`
                        },
                    });

                    const data = await response.json();

                    this.websocket.chats = data.data;

                    data.data.forEach((chat) => this.subscriptPrivateChannel(chat.uuid));
                },
                async initEcho() {
                    window.io = io;
                    window.Echo = new window.Echo.default({
                        broadcaster: 'pusher',
                        key: 'mykey', // 跟 Laravel 中一致就行
                        wsHost: '127.0.0.1', // 改為你的 Soketi 伺服器
                        wsPort: 6001,
                        wssPort: 6001,
                        forceTLS: false,
                        disableStats: true,
                        authEndpoint: '/broadcasting/auth',
                        auth: {
                            headers: {
                                Authorization: 'Bearer ' + this.auth.token
                            }
                        },
                        enabledTransports: ['ws', 'wss'],
                    });

                    this.websocket.echo = window.Echo;
                },
                async send() {
                    const formData = new FormData();
                    if (this.websocket.content) {
                        formData.append('content', this.websocket.content);
                    }

                    // 有上傳檔案的話加進去
                    if (this.fileList.length > 0) {
                        formData.append('file', this.fileList[0].raw);
                    }

                    try {
                        await fetch('/api/chat-room/' + this.websocket.current_channel + '/message', {
                            method: 'POST',
                            headers: {
                                Authorization: `Bearer ${this.auth.token}`
                            },
                            body: formData
                        });

                        // 成功後清空
                        this.websocket.content = '';
                        this.fileList = [];

                    } catch (error) {
                        console.error('發送失敗', error);
                    }
                },
                async subscriptPrivateChannel(channel_uuid) {
                    this.websocket.echo.private('chat.' + channel_uuid).listen('.ChatEvent', (e) => {
                        console.log('收到事件:', e);

                        const chat = this.websocket.chats.find(c => c.uuid === e.chat.uuid);
                        if (chat) {
                            chat.messages = chat.messages || []; // 如果還沒初始化 messages
                            chat.messages.push(e);
                        }
                    });
                },
                async handleChangeTab({
                    props
                }) {
                    const chat_uuid = props.name;

                    const chat = this.websocket.chats.find(c => c.uuid === chat_uuid);

                    if (chat.isGettedHistory) {
                        return;
                    }

                    const response = await fetch('/api/chat-room/' + chat_uuid + '/message', {
                        method: 'GET',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'Authorization': `Bearer ${this.auth.token}`
                        },
                    });

                    const data = await response.json();

                    const rawMessages = chat.messages || [];

                    data.data.data.forEach((message) => rawMessages.push(message));

                    // 1. 用 Map 排除重複 message.id（保留最先出現的）
                    const uniqueMessagesMap = new Map();

                    rawMessages.forEach(item => {
                        const uuid = item.message.uuid;
                        if (!uniqueMessagesMap.has(uuid)) {
                            uniqueMessagesMap.set(uuid, item);
                        }
                    });

                    // 2. 把去重後的值轉成陣列並依 created_at 排序（遞增）
                    const sortedMessages = Array.from(uniqueMessagesMap.values()).sort((a, b) => {
                        return new Date(a.message.created_at) - new Date(b.message.created_at);
                    });

                    chat.messages = sortedMessages;

                    chat.isGettedHistory = true;
                },
                async handleDownload(url) {
                    const response = await fetch(url, {
                        headers: {
                            Authorization: `Bearer ${this.auth.token}`
                        }
                    });

                    const blob = await response.blob();

                    const contentDisposition = response.headers.get('Content-Disposition');
                    let filename = 'downloaded_file';

                    if (contentDisposition && contentDisposition.includes('filename=')) {
                        filename = contentDisposition
                            .split('filename=')[1]
                            .replace(/"/g, '')
                            .trim();
                    }

                    const blobUrl = window.URL.createObjectURL(blob);
                    const link = document.createElement('a');
                    link.href = blobUrl;
                    link.download = filename;
                    document.body.appendChild(link);
                    link.click();
                    link.remove();
                    window.URL.revokeObjectURL(blobUrl);
                },
                openFull(src) {
                    const win = window.open(
                        "",
                        "ImagePopup",
                        "width=600,height=400,top=100,left=100,resizable=yes,scrollbars=no"
                    );
                    win.document.write(`<img src="${src}" style="width: 100%">`);
                }
            }
        }).use(ElementPlus).mount('#app')
    </script>
</body>

</html>
<style>
    .demo-tabs>.el-tabs__content {
        padding: 32px;
        color: #6b778c;
        font-size: 32px;
        font-weight: 600;
    }

    .chat-messages {
        max-height: 400px;
        overflow-y: auto;
        padding: 10px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
</style>
