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
    <h1 id="name"></h1>
    <p id="description"></p>
    <h2 id="price"></h2>
    <button id="replace">Изменить</button>
    <button id="destroy">Удалить</button>
</div>


<div class="dialog" id="dialog_destroy">
    <div class="box">
        <h2>Удалить выбранный товар?</h2>
        <br>
        <div>
            <button id="destroy_success">OK</button>
            <button id="destroy_cansel">Отмена</button>
        </div>
    </div>
</div>
</body>


<script>

    addEventListener("DOMContentLoaded", () => {
        const {id, create, add_event} = window.init;

        add_event(id('destroy'), 'click', () => {
            id('dialog_destroy').style.display = "unset"
        })

        add_event(id('destroy_cansel'), 'click', () => {
            id('dialog_destroy').style.display = "none"
        })

        async function load() {
            const path = window.location.pathname;
            const item = path.split('/').pop();
            const base_url = "{{ route('api.products.show', ['product' => ':id']) }}";
            const url = base_url.replace(':id', item);

            await fetch(url, {
                headers: {
                    "Authorization": `Bearer ${localStorage.getItem("token")}`
                }
            })
                .then(r => r.json())
                .then(data => print(data))


            function print(data) {
                id('name').innerHTML = data["name"]
                id('description').innerHTML = data["description"]
                id('price').innerHTML = data["price"] + " ₽"

                add_event(id('replace'), "click", () => {
                    const base_url = "{{ route('web.products.edit', ['product' => ':id']) }}";

                    window.location.href = base_url.replace(':id', item);
                })


                add_event(id('destroy_success'), 'click', () => {
                    const base_url = "{{ route('api.products.destroy', ['product' => ':id']) }}";

                    destroy(base_url.replace(':id', item));
                    id('dialog_destroy').style.display = "none"
                })

            }
        }

        async function destroy(url) {
            await fetch(url, {
                headers: {
                    "Authorization": `Bearer ${localStorage.getItem("token")}`
                },
                method: "delete"
            })
                .then(r => r.json())
                .then(() => {
                    window.location.href = "{{ route('web.products.index')}}"
                })
        }

        load();
    });
</script>
</html>
