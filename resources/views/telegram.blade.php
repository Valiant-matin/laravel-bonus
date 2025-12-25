<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Telegram Mini App</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <h1>Загрузка...</h1>

    <script src="https://telegram.org/js/telegram-web-app.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const tg = window.Telegram.WebApp;
        tg.expand();

        fetch("{{ url('/telegram/auth') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                initData: tg.initData
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                window.location.href = '/';
            } else {
                document.body.innerHTML = `<h1>Ошибка: ${data.error}</h1>`;
            }
        })
        .catch(err => {
            document.body.innerHTML = `<h1>Ошибка запроса</h1>`;
            console.error(err);
        });
    });
    </script>
</body>
</html>
