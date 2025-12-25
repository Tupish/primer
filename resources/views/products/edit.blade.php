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

        async function load() {
            const path = window.location.pathname;
            const item = path.split('/');

            const base_url = "{{ route('api.products.show', ['product' => ':id']) }}";
            const url = base_url.replace(':id', item[2]);

            await fetch(url, {
                headers: {
                    "Authorization": `Bearer ${localStorage.getItem("token")}`
                }
            })
                .then(r => r.json())
                .then(data => print(data))


            function print(data) {
                id('name').value = data["name"]
                id('description').value = data["description"]
                id('price').value = data["price"]
            }
        }

        add_event(id("form"), "submit", async (e) => {
            e.preventDefault()

            const path = window.location.pathname;
            const item = path.split('/');

            const base_url = "{{ route('api.products.update', ['product' => ':id']) }}";
            const url = base_url.replace(':id', item[2]);

            await fetch(url, {
                headers: {
                    "Authorization": `Bearer ${localStorage.getItem("token")}`,
                    "Content-Type": "application/json",
                    "Accept": "application/json"
                },
                method: "PUT",
                body: JSON.stringify({
                    name: id("name").value,
                    description: id("description").value,
                    price: id("price").value,
                })
            })
                .then(r => r.json())
                .then(data => console.log(data))

        })

        load();
    });
</script>
</html>
