<!DOCTYPE html>
<html>
<head>
    <title>Laravel Axios Demo - Animated Dashboard</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: #f0f2f5;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        button {
            background-color: #87CEEB; 
            color: white;
            padding: 12px 20px;
            margin: 10px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            transition: 0.3s;
        }
        button:hover,
        button:active {
            background-color: #1E3A8A; 
        }
        #output {
            margin-top: 30px;
            font-size: 20px;
            font-weight: bold;
            color: #555;
            width: 300px;
            margin-left: auto;
            margin-right: auto;
            padding: 15px 20px;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            opacity: 0; /* Start invisible */
            transition: opacity 0.5s ease;
        }

        .greet { background-color: #DFF6FF; color: #0B3D91; }
        .status { background-color: #FFF3BF; color: #856404; }
        .random { background-color: #E6FFE6; color: #006400; }
        .hello { background-color: #FFD6E0; color: #8B0000; }
        .submit { background-color: #F0E6FF; color: #4B0082; }
    </style>
</head>
<body>
    <h1>Click a button to see your message</h1>

    <button id="btnGreet">GET /greet</button>
    <button id="btnStatus">POST /status</button>
    <button id="btnRandom">GET /random</button>
    <button id="getHello">GET /hello</button>
    <button id="postSubmit">POST /submit</button>

    <div id="output" class="greet">Waiting for response...</div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        axios.defaults.headers.common['X-CSRF-TOKEN'] =
            document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const output = document.getElementById('output');

        function showMessage(message, className) {
            output.textContent = message;

            output.classList.remove('greet','status','random','hello','submit');

            output.classList.add(className);

            output.style.opacity = 0;
            setTimeout(() => {
                output.style.opacity = 1;
            }, 10);
        }

        document.getElementById('btnGreet').addEventListener('click', () => {
            axios.get('/greet')
                .then(res => showMessage(res.data.message, 'greet'))
                .catch(err => showMessage('Error loading /greet', 'greet'));
        });

        document.getElementById('btnStatus').addEventListener('click', () => {
            axios.post('/status')
                .then(res => showMessage(`${res.data.status}: ${res.data.note}`, 'status'))
                .catch(err => showMessage('Error loading /status', 'status'));
        });

        document.getElementById('btnRandom').addEventListener('click', () => {
            axios.get('/random')
                .then(res => showMessage(`Random: ${res.data.random}`, 'random'))
                .catch(err => showMessage('Error loading /random', 'random'));
        });

        document.getElementById('getHello').addEventListener('click', () => {
            axios.get('/hello')
                .then(res => showMessage(res.data.message, 'hello'))
                .catch(err => showMessage('Error loading /hello', 'hello'));
        });

        document.getElementById('postSubmit').addEventListener('click', () => {
            axios.post('/submit')
                .then(res => showMessage(res.data.message, 'submit'))
                .catch(err => showMessage('Error loading /submit', 'submit'));
        });
    </script>
</body>
</html>
