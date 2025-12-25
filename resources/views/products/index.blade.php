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

<h1>Список товаров</h1>
<a href="{{ route('web.products.create') }}">Добавить новый товар</a>
<br>
<br>

<div id="items" @class("items")></div>
<div id="links" @class('links')></div>

<script>
    addEventListener("DOMContentLoaded", () => {
        const { id, create, add_event } = window.init;

        async function load($url) {
            await fetch($url === null || $url === undefined ? "/api/products" : $url, {
                headers: {
                    "Authorization": `Bearer ${localStorage.getItem("token")}`
                }
            })
                .then(r => r.json())
                .then(data => print(data))

        }

        function print(data) {
            const links = data.links;
            const items = data.data;

            id("items").innerHTML = '';
            const base_url = "{{ route('web.products.show', ['product' => ':id']) }}";

            [...items].forEach(e => {
                const url = base_url.replace(':id', e["id"]);

                id("items").innerHTML +=
                    `<div>` +
                    `<h3>${e["name"]}</h3>` +
                    `<p>${e["description"]}</p>` +
                    `<h4>${e["price"]} ₽</h4>` +
                    `<a href="${url}">Посмотреть</a>` +
                    `</div>`
            })

            id("links").innerHTML = '';

            [...links].forEach(e => {
                const node = create("button");

                add_event(node, "click", () => {
                    load(e.url).then(r => r);
                })

                node.innerHTML = e.label;
                id("links").appendChild(node);
            })
        }

        load().then(r => r);
    })

</script>

</body>
</html>
