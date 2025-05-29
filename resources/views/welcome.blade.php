<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>聊天室 Demo</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <!-- 使用 Socket.IO v2.4.0（與 Laravel Echo Server / soketi 相容） -->
    <script src="https://cdn.jsdelivr.net/npm/socket.io-client@2.4.0/dist/socket.io.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo/dist/echo.iife.js"></script>
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>

    <style>
        body { font-family: sans-serif; background: #f0f0f0; margin: 0; padding: 20px; }
        #messages { background: #fff; padding: 10px; height: 400px; overflow-y: scroll; border: 1px solid #ccc; }
        .message { margin: 5px 0; }
        .message img { max-width: 200px; }
    </style>
</head>
<body>
    <h1>Laravel Chatroom Demo</h1>

    <div id="messages"></div>

    <form id="sendForm" enctype="multipart/form-data">
        <input type="text" name="content" placeholder="輸入訊息..." />
        <input type="file" name="file" />
        <button type="submit">送出</button>
    </form>

    <script>
        const messagesDiv = document.getElementById('messages');
        const token = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpc3MiOiJodHRwOi8vbG9jYWxob3N0L2FwaS9sb2dpbiIsImlhdCI6MTc0ODUwMjI0OSwiZXhwIjoxNzQ4NTA1ODQ5LCJuYmYiOjE3NDg1MDIyNDksImp0aSI6IlZrTEJLd3RFT2Q1RW9KeE8iLCJzdWIiOiIxIiwicHJ2IjoiMjNiZDVjODk0OWY2MDBhZGIzOWU3MDFjNDAwODcyZGI3YTU5NzZmNyJ9.6ohGaDFydWF4KQEOojvJOa_SkirODEQU59YTX6C6sLk';

        // Laravel Echo 設定
        window.io = io;  // 確保 Echo 使用我們引入的 Socket.IO 2.4.0

        window.Echo = new window.Echo.default({
            broadcaster: 'pusher',
            key: 'mykey', // 可以是任意字串，只要 Laravel 和前端一致
            wsHost: '127.0.0.1', // 或你的 Soketi 伺服器 IP
            wsPort: 6001,
            wssPort: 6001,
            forceTLS: false,
            disableStats: true,
            authEndpoint: '/broadcasting/auth',  // Laravel 的認證路由
            auth: {
                headers: {
                    'Authorization': 'Bearer ' + token
                }
            },
            enabledTransports: ['ws', 'wss'], // 只用 ws
        });

        Echo.channel('global').listen('.GlobalEvent', (e) => {
           console.log('global事件:', e) ;
        });

        Echo.private('chat-room.1').listen('.ChatRoom', (e) => {
            console.log('收到事件:', e);
        });
    </script>
</body>
</html>
