<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Vue Test</title>
</head>
<body>
    <div id="app">
        <div v-for="book in bookList">
            @{{ book.book_id }}
        </div>
    </div>
    <script src="{{ asset('static1/js/vue.js') }}"></script>
    <script>

        let app = new Vue({
            el: '#app',
            data:{
                bookList: JSON.parse('{!! $bookList  !!}')
            }
        });
    </script>
</body>
</html>
