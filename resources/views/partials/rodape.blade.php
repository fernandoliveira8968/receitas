<footer class="rodape">
    <p>Receitas · TP01 · ISLA</p>
    <p>Fernando Oliveira · 22501873 · {{ config('app.version') }}</p>
    <p>Caminho do pedido: browser → DNS → NSG → UFW → Nginx (443) → contentor (127.0.0.1:8080)</p>
    <p>Contentor: {{ gethostname() }}</p>
</footer>
