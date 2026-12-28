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
        Quando o browser acede ao subdomínio <code>receitas.fernandoliveira8968.me</code>,
        consulta o DNS (Namecheap), onde o registo do tipo <strong>A</strong> aponta para o
        IP público da VM (<code>158.158.20.56</code>).
    </p>

    <div class="fluxo-arquitetura">
        <div class="etapa"><strong>1. Browser</strong><span>Pedido HTTP (80) ou HTTPS (443)</span></div>
        <div class="etapa"><strong>2. DNS (Namecheap)</strong><span>Registo A → 158.158.20.56</span></div>
        <div class="etapa"><strong>3. Azure NSG</strong><span>Firewall da cloud: só 22, 80 e 443</span></div>
        <div class="etapa"><strong>4. UFW (VM)</strong><span>Firewall do sistema: entrada negada por omissão</span></div>
        <div class="etapa"><strong>5. Nginx (anfitrião)</strong><span>80 → 301 para 443; encaminha pelo <code>server_name</code></span></div>
        <div class="etapa"><strong>6. Contentores</strong><span>Acesso local via <code>127.0.0.1</code> e rede interna Docker</span></div>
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
        <strong>UFW</strong> protege o próprio sistema operativo. Publicar o contentor
        da aplicação apenas em <code>127.0.0.1</code> impede que alguém aceda diretamente pela
        Internet, obrigando o tráfego web a passar pelo Nginx com HTTPS.
    </p>

    <p>
        <a href="{{ route('receitas.index') }}">← Voltar às receitas</a>
    </p>
@endsection
