<!DOCTYPE html>
<html>
<head>
    <title>Testar OrderConsumer</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</head>
<body>
    <h1>Testar OrderConsumer</h1>
    
    <h2>1. Criar Pedido</h2>
    <input type="text" id="product" placeholder="Produto" value="smartphone">
    <input type="number" id="quantity" placeholder="Quantidade" value="1">
    <button onclick="createOrder()">Criar Pedido</button>
    
    <h2>2. Buscar Pedido</h2>
    <input type="number" id="orderId" placeholder="ID do Pedido">
    <button onclick="getOrder()">Buscar Pedido</button>
    
    <h3>Resposta:</h3>
    <pre id="response"></pre>

    <script>
        function createOrder() {
            const data = {
                product: document.getElementById('product').value,
                quantity: document.getElementById('quantity').value
            };

            axios.post('/api/consumer/orders', data)
                .then(response => {
                    document.getElementById('response').innerHTML = 
                        JSON.stringify(response.data, null, 2);
                })
                .catch(error => {
                    document.getElementById('response').innerHTML = 
                        JSON.stringify(error.response.data, null, 2);
                });
        }

        function getOrder() {
            const orderId = document.getElementById('orderId').value;
            
            axios.get(`/api/consumer/orders/${orderId}`)
                .then(response => {
                    document.getElementById('response').innerHTML = 
                        JSON.stringify(response.data, null, 2);
                })
                .catch(error => {
                    document.getElementById('response').innerHTML = 
                        JSON.stringify(error.response.data, null, 2);
                });
        }
    </script>
</body>
</html>