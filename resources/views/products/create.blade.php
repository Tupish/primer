<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    @vite([
        'resources/css/app.css',
        'resources/js/modules.js'
    ])
</head>
<body>
<div class="item">
    <a href="{{ route('web.products.index')}}">Назад</a>
    <form id="form" method="post">
        <label for="name">Название</label>
        <input type="text" name="name" id="name">
        <label for="description">Описание</label>
        <textarea type="text" name="description" id="description"></textarea>
        <label for="price">Цена</label>
        <input type="number" step="0.01" name="price" id="price">
        <button id="replace">Сохранить</button>
    </form>
</div>

</body>


<script>
    addEventListener("DOMContentLoaded", () => {
        const {id, create, add_event} = window.init;

        add_event(id("form"), "submit", async (e) => {
            e.preventDefault()

            await fetch("{{ route('api.products.store') }}", {
                headers: {
                    "Authorization": `Bearer ${localStorage.getItem("token")}`,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                method: "POST",
                body: JSON.stringify({
                    name: id("name").value,
                    description: id("description").value,
                    price: id("price").value,
                })
            })
                .then(r => r.json())
                .then(data => {
                    const base_url = "{{ route('web.products.show', ['product' => ':id']) }}";
                    const url = base_url.replace(':id', data["id"]);

                    window.location.href = url;
                })

        })
    });
</script>
</html>
