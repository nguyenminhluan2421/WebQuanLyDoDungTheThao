<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart API Test</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; padding: 24px; background:#f6f8fa }
        .card { background:#fff; padding:16px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.06); max-width:600px }
        label { display:block; margin-top:8px }
        input[type="text"], input[type="number"] { width:100%; padding:8px; margin-top:4px }
        button { margin-top:12px; padding:8px 12px }
        pre { background:#222; color:#eee; padding:12px; border-radius:6px; overflow:auto }
    </style>
</head>
<body>
<div class="card">
    <h2>Cart API Test</h2>
    <p>Use this small form to test <code>/cart/add</code>. Make sure your app is running and you have a product id to test with.</p>

    <form id="loginForm" style="margin-bottom:24px; background:#f3f3f3; padding:12px; border-radius:8px">
        <h3>Login</h3>
        <label>Email
            <input id="login_email" type="email" required />
        </label>
        <label>Password
            <input id="login_password" type="password" required />
        </label>
        <button type="submit">Login</button>
    </form>

    <label>Product ID
        <input id="product_id" type="number" value="1" />
    </label>
    <label>Quantity
        <input id="quantity" type="number" value="1" min="1" />
    </label>

    <label>User ID (for create-from-cart)
        <input id="user_id" type="number" value="1" />
    </label>

    <div>
        <button id="csrfBtn">Get CSRF Cookie</button>
        <button id="addBtn">Add to Cart (POST)</button>
        <button id="viewBtn">View Cart (GET)</button>
        <button id="clearBtn">Clear Cart (DELETE)</button>
        <button id="orderBtn">Create Order from Cart (POST)</button>
    </div>

    <h3>Result</h3>
    <pre id="result">(no action yet)</pre>
</div>

<script>
    document.getElementById('loginForm').addEventListener('submit', async function(e){
        e.preventDefault();
        show('Logging in...');
        if(!getCookie('XSRF-TOKEN')) await getCsrf();
        const xsrf = getCookie('XSRF-TOKEN');
        const email = document.getElementById('login_email').value;
        const password = document.getElementById('login_password').value;
        try{
            const res = await fetch(base + '/login', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-XSRF-TOKEN': xsrf ? xsrf : '',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email, password })
            });
            const contentType = res.headers.get('content-type');
            if (contentType && contentType.includes('application/json')) {
                const json = await res.json();
                show(json);
            } else {
                const text = await res.text();
                show('Non-JSON response:\n' + text);
            }
        }catch(e){ show('Fetch error: '+e); }
    });
    const base = window.location.origin; // same origin

    function show(obj){
        const el = document.getElementById('result');
        el.textContent = typeof obj === 'string' ? obj : JSON.stringify(obj, null, 2);
    }

    async function getCsrf(){
        show('Calling /sanctum/csrf-cookie ...');
        try{
            const res = await fetch(base + '/sanctum/csrf-cookie', {
                credentials: 'same-origin'
            });
            show('CSRF cookie request finished. Cookies set (check Application > Cookies).');
        }catch(e){
            show('Error fetching csrf cookie: ' + e);
        }
    }

    // helper to read cookie by name
    function getCookie(name){
        const v = document.cookie.match('(^|;)\\s*' + name + '\\s*=\\s*([^;]+)');
        return v ? decodeURIComponent(v.pop()) : null;
    }

    async function addToCart(){
        const product_id = document.getElementById('product_id').value;
        const quantity = document.getElementById('quantity').value;

        // try to ensure csrf cookie exists; if not, call /sanctum/csrf-cookie first
        if(!getCookie('XSRF-TOKEN')){
            await getCsrf();
        }

        const xsrf = getCookie('XSRF-TOKEN');

        try{
            const res = await fetch(base + '/cart/add', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Content-Type': 'application/json',
                    'X-XSRF-TOKEN': xsrf ? xsrf : ''
                },
                body: JSON.stringify({ product_id: product_id, quantity: quantity })
            });

            const json = await res.json();
            show(json);
        }catch(e){
            show('Fetch error: ' + e);
        }
    }

    async function viewCart(){
        try{
            const res = await fetch(base + '/cart', {
                credentials: 'same-origin'
            });
            const json = await res.json();
            show(json);
        }catch(e){
            show('Fetch error: ' + e);
        }
    }

    async function clearCart(){
        // delete clear
        if(!getCookie('XSRF-TOKEN')){
            await getCsrf();
        }
        const xsrf = getCookie('XSRF-TOKEN');
        try{
            const res = await fetch(base + '/cart/clear', {
                method: 'DELETE',
                credentials: 'same-origin',
                headers: { 'X-XSRF-TOKEN': xsrf ? xsrf : '' }
            });
            const json = await res.json();
            show(json);
        }catch(e){ show('Fetch error: '+e); }
    }

    // async function createOrderFromCart(){
    //     const user_id = document.getElementById('user_id').value;
    //     if(!getCookie('XSRF-TOKEN')){
    //         await getCsrf();
    //     }
    //     const xsrf = getCookie('XSRF-TOKEN');
    //     try{
    //         const res = await fetch(base + '/orders/create-from-cart/', {
    //             method: 'POST',
    //             credentials: 'same-origin',
    //             headers: { 'X-XSRF-TOKEN': xsrf ? xsrf : '', 'Content-Type': 'application/json' }
    //         });
    //         const contentType = res.headers.get('content-type');
    //         if (contentType && contentType.includes('application/json')) {
    //             const json = await res.json();
    //             show(json);
    //         } else {
    //             const text = await res.text();
    //             show('Non-JSON response:\n' + text);
    //         }
    //     }catch(e){ show('Fetch error: '+e); }
    // }

    async function createOrderFromCart() {
    const user_id = document.getElementById('user_id')?.value;

    // 1️⃣ Đảm bảo đã có CSRF token
    if (!getCookie('XSRF-TOKEN')) {
        await getCsrf(); // Gọi /sanctum/csrf-cookie hoặc route tương tự
    }

    const xsrf = getCookie('XSRF-TOKEN');

    try {
        const res = await fetch(`${base}/orders/create-from-cart`, {
            method: 'POST',
            credentials: 'include', // ⚠️ gửi cookie session + XSRF
            headers: {
                'X-XSRF-TOKEN': xsrf ? decodeURIComponent(xsrf) : '',
                'Content-Type': 'application/json',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ user_id }) // gửi user_id nếu cần
        });

        const contentType = res.headers.get('content-type');
        if (contentType && contentType.includes('application/json')) {
            const json = await res.json();
            show(json);
        } else {
            const text = await res.text();
            show('Non-JSON response:\n' + text);
        }
    } catch (e) {
        show('Fetch error: ' + e);
    }
}


    document.getElementById('csrfBtn').addEventListener('click', getCsrf);
    document.getElementById('addBtn').addEventListener('click', addToCart);
    document.getElementById('viewBtn').addEventListener('click', viewCart);
    document.getElementById('clearBtn').addEventListener('click', clearCart);
    document.getElementById('orderBtn').addEventListener('click', createOrderFromCart);

    // auto-get csrf on load to make testing smoother
    (async ()=>{ if(!getCookie('XSRF-TOKEN')) await getCsrf(); })();
</script>
</body>
</html>