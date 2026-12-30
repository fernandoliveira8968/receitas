@extends('layouts.app')

@section('titulo', 'Arquitetura · Receitas')

@section('conteudo')
    <h1>Arquitetura da solução</h1>
    <p>
        Esta aplicação corre na VM <strong>vm-proj-fernando</strong> (Azure, Spain Central,
        Ubuntu 24.04.5 LTS), com IPv4 público <code>158.158.20.56</code>.
        Versão atual da aplicação: <strong>{{ config('app.version') }}</strong>.
    </p>

    <h2>1. Caminho de um pedido</h2>
    <p>
        Quando o browser acede a <code>receitas.fernandoliveira8968.me</code> ou a
        <code>docs.fernandoliveira8968.me</code>, consulta o DNS (Namecheap), onde ambos
        os subdomínios têm um registo do tipo <strong>A</strong> a apontar para o IP público
        da VM (<code>158.158.20.56</code>).
    </p>

    <div class="fluxo-arquitetura">
        <div class="etapa"><strong>1. Browser</strong><span>Pedido HTTP (80) ou HTTPS (443)</span></div>
        <div class="etapa"><strong>2. DNS (Namecheap)</strong><span>Registos A → 158.158.20.56</span></div>
        <div class="etapa"><strong>3. Azure NSG</strong><span>Firewall da cloud: só 22, 80 e 443</span></div>
        <div class="etapa"><strong>4. UFW (VM)</strong><span>Firewall do sistema: entrada negada por omissão</span></div>
        <div class="etapa"><strong>5. Nginx (anfitrião)</strong><span>80 → 301 para 443; encaminha pelo <code>server_name</code></span></div>
        <div class="etapa"><strong>6. Contentores</strong><span><code>app</code> (<code>127.0.0.1:8080</code>), <code>docs</code> (<code>127.0.0.1:8081</code>) e <code>db</code> na rede interna</span></div>
    </div>

    <h2>2. Portas públicas vs portas locais</h2>
    <div class="tabela-wrapper">
        <table class="tabela-arquitetura">
            <thead>
                <tr>
                    <th>Camada / Serviço</th>
                    <th>Tipo</th>
                    <th>Endereço / Porta</th>
                    <th>Função</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>SSH</td>
                    <td>Pública</td>
                    <td><code>0.0.0.0:22/tcp</code></td>
                    <td>Administração só por chave (utilizador <code>projeto</code>, sem root, fail2ban)</td>
                </tr>
                <tr>
                    <td>HTTP (Nginx)</td>
                    <td>Pública</td>
                    <td><code>0.0.0.0:80/tcp</code></td>
                    <td>Redirecionamento 301 para HTTPS e validação HTTP-01 do Let's Encrypt</td>
                </tr>
                <tr>
                    <td>HTTPS (Nginx)</td>
                    <td>Pública</td>
                    <td><code>0.0.0.0:443/tcp</code></td>
                    <td>Terminação TLS (Let's Encrypt) e proxy inverso</td>
                </tr>
                <tr>
                    <td><code>receitas.fernandoliveira8968.me</code></td>
                    <td>Local</td>
                    <td><code>127.0.0.1:8080 → 80</code></td>
                    <td>Aplicação principal (Laravel / PHP 8.4 + Apache)</td>
                </tr>
                <tr>
                    <td><code>docs.fernandoliveira8968.me</code></td>
                    <td>Local</td>
                    <td><code>127.0.0.1:8081 → 80</code></td>
                    <td>Portal de documentação estático (<code>nginx:alpine</code>, <code>docs-receitas:1.0</code>)</td>
                </tr>
                <tr>
                    <td>Base de dados MySQL 8.4</td>
                    <td>Interna</td>
                    <td><code>3306/tcp</code> (rede Docker)</td>
                    <td>Sem porta publicada no anfitrião; volume persistente <code>dbdata</code></td>
                </tr>
            </tbody>
        </table>
    </div>

    <h2>3. Porque existem duas firewalls e portas locais</h2>
    <p>
        O <strong>NSG do Azure</strong> filtra o tráfego na cloud antes de chegar à VM e a
        <strong>UFW</strong> protege o próprio sistema operativo. Os dois serviços web são
        publicados apenas em <code>127.0.0.1</code> para impedir acesso direto pela rede e
        obrigar todo o tráfego externo a passar pelo Nginx com HTTPS.
    </p>

    <div class="alerta alerta-aviso">
        <strong>Atenção ao Docker com a UFW:</strong> o Docker cria regras de firewall que são
        avaliadas <strong>antes</strong> da UFW. Publicar uma porta sem <code>127.0.0.1</code>
        (por exemplo, <code>8080:80</code> ou <code>8081:80</code>) contorna a UFW na própria VM.
        Vincular explicitamente a <code>127.0.0.1</code> garante que apenas o Nginx do anfitrião
        acede aos contentores <code>app</code> e <code>docs</code>.
    </div>

    <p>
        <a href="{{ route('receitas.index') }}">← Voltar às receitas</a>
    </p>
@endsection
