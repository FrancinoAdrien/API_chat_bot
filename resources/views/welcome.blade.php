<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fb">
    <title>NovaCorp — Console API</title>
    <style>
        :root {
            color-scheme: light;
            --ink: #17243b;
            --muted: #78859a;
            --line: #e8edf4;
            --paper: #fff;
            --canvas: #f5f7fb;
            --blue: #3767e8;
            --navy: #101d35;
            --green: #178b68;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; min-height: 100vh; color: var(--ink); background: var(--canvas); }
        button, input { font: inherit; }
        button { cursor: pointer; }
        .hidden { display: none !important; }
        .login-shell { display: grid; min-height: 100vh; grid-template-columns: minmax(320px, .92fr) 1.08fr; }
        .brand-panel { position: relative; display: flex; flex-direction: column; justify-content: space-between; overflow: hidden; padding: 48px clamp(32px, 7vw, 100px); color: #fff; background: var(--navy); }
        .brand-panel::before, .brand-panel::after { position: absolute; width: 440px; height: 440px; border: 1px solid rgb(255 255 255 / 9%); border-radius: 50%; content: ""; }
        .brand-panel::before { right: -210px; bottom: -120px; }
        .brand-panel::after { right: -135px; bottom: -45px; }
        .brand, .brand-mark { display: flex; align-items: center; gap: 12px; }
        .brand { position: relative; z-index: 1; font-size: 17px; font-weight: 750; letter-spacing: -.4px; }
        .brand-mark { justify-content: center; width: 38px; height: 38px; border-radius: 12px; color: #fff; background: var(--blue); font-size: 15px; font-weight: 800; }
        .brand-copy { position: relative; z-index: 1; max-width: 530px; margin: auto 0; padding: 64px 0; }
        .eyebrow { color: #9db5ff; font-size: 11px; font-weight: 800; letter-spacing: 1.8px; text-transform: uppercase; }
        .brand-copy h1 { max-width: 470px; margin: 18px 0; font-size: clamp(36px, 5vw, 62px); line-height: 1.08; letter-spacing: -2.6px; }
        .brand-copy p { max-width: 400px; margin: 0; color: #b6c1d5; font-size: 16px; line-height: 1.8; }
        .brand-footer { position: relative; z-index: 1; color: #8998b2; font-size: 12px; }
        .login-side { display: grid; place-items: center; padding: 38px 24px; }
        .login-card { width: min(100%, 430px); padding: 42px; border: 1px solid var(--line); border-radius: 20px; background: var(--paper); box-shadow: 0 24px 70px rgb(23 36 59 / 7%); }
        .login-card .brand-mark { margin-bottom: 30px; }
        .login-card h2 { margin: 0; font-size: 28px; letter-spacing: -.9px; }
        .subheading { margin: 9px 0 28px; color: var(--muted); font-size: 14px; line-height: 1.6; }
        .field { display: grid; gap: 8px; margin-top: 18px; }
        .field label { color: #34425a; font-size: 12px; font-weight: 700; }
        .field input { width: 100%; padding: 13px 14px; border: 1px solid #dfe5ee; border-radius: 9px; outline: none; color: var(--ink); background: #fff; transition: border-color .2s, box-shadow .2s; }
        .field input:focus { border-color: var(--blue); box-shadow: 0 0 0 3px rgb(55 103 232 / 12%); }
        .primary-button { display: flex; width: 100%; min-height: 46px; align-items: center; justify-content: center; gap: 9px; margin-top: 24px; border: 0; border-radius: 9px; color: #fff; background: var(--blue); font-size: 13px; font-weight: 750; transition: background .2s, transform .2s; }
        .primary-button:hover:not(:disabled) { transform: translateY(-1px); background: #2857d5; }
        .primary-button:disabled { cursor: wait; opacity: .7; }
        .demo-note { margin-top: 22px; padding: 14px; border: 1px solid #e8edf4; border-radius: 9px; color: #68758a; background: #f8faff; font-size: 11px; line-height: 1.8; }
        .demo-note strong { color: #34425a; }
        .alert { margin-top: 16px; padding: 12px 14px; border: 1px solid #f3c7c5; border-radius: 8px; color: #a33d39; background: #fff6f5; font-size: 12px; line-height: 1.6; }
        .dashboard { display: grid; min-height: 100vh; grid-template-columns: 248px minmax(0, 1fr); }
        .sidebar { display: flex; flex-direction: column; padding: 24px 18px; border-right: 1px solid var(--line); background: var(--paper); }
        .sidebar .brand { padding: 4px 8px 32px; }
        .nav-label { padding: 8px 10px 12px; color: #98a2b3; font-size: 10px; font-weight: 800; letter-spacing: 1.2px; text-transform: uppercase; }
        .nav-item { display: flex; align-items: center; gap: 12px; padding: 12px 11px; border-radius: 8px; color: #5e6b80; font-size: 13px; font-weight: 650; }
        .nav-item.active { color: #2d5bd3; background: #eef3ff; }
        .nav-icon { display: grid; width: 20px; place-items: center; font-size: 15px; }
        .sidebar-bottom { margin-top: auto; padding: 16px 10px 4px; border-top: 1px solid var(--line); }
        .connection-label { display: flex; align-items: center; gap: 8px; color: #68758a; font-size: 11px; }
        .dot { width: 8px; height: 8px; border-radius: 50%; background: #e2a53a; box-shadow: 0 0 0 3px rgb(226 165 58 / 12%); }
        .dot.online { background: #21a67a; box-shadow: 0 0 0 3px rgb(33 166 122 / 12%); }
        .dashboard-main { min-width: 0; padding: 28px clamp(20px, 4vw, 54px) 48px; }
        .topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; padding-bottom: 24px; border-bottom: 1px solid var(--line); }
        .breadcrumb { color: #8a96a8; font-size: 12px; }
        .user-menu { display: flex; align-items: center; gap: 11px; }
        .avatar { display: grid; width: 36px; height: 36px; place-items: center; border-radius: 50%; color: #3459b4; background: #eaf0ff; font-size: 12px; font-weight: 800; }
        .user-name { font-size: 12px; font-weight: 750; }
        .user-email { margin-top: 3px; color: var(--muted); font-size: 10px; }
        .quiet-button { padding: 9px 12px; border: 1px solid var(--line); border-radius: 8px; color: #59677d; background: #fff; font-size: 11px; font-weight: 700; }
        .page-heading { display: flex; align-items: end; justify-content: space-between; gap: 16px; margin: 30px 0 22px; }
        .page-heading h1 { margin: 0; font-size: clamp(24px, 3vw, 32px); letter-spacing: -1px; }
        .page-heading p { margin: 7px 0 0; color: var(--muted); font-size: 12px; }
        .refresh-button { padding: 10px 14px; border: 1px solid var(--line); border-radius: 8px; color: #495971; background: #fff; font-size: 11px; font-weight: 700; }
        .stats-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; }
        .stat-card, .panel { border: 1px solid var(--line); border-radius: 12px; background: var(--paper); box-shadow: 0 4px 14px rgb(23 36 59 / 2%); }
        .stat-card { padding: 18px; }
        .stat-label { color: #7e899b; font-size: 11px; font-weight: 650; }
        .stat-value { margin-top: 13px; font-size: 27px; font-weight: 780; letter-spacing: -1px; }
        .stat-caption { margin-top: 6px; color: #8994a5; font-size: 10px; }
        .content-grid { display: grid; grid-template-columns: minmax(0, 1.25fr) minmax(300px, .85fr); gap: 16px; margin-top: 18px; }
        .panel { min-width: 0; overflow: hidden; }
        .panel-heading { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 17px 18px; border-bottom: 1px solid var(--line); }
        .panel-heading h2 { margin: 0; font-size: 13px; }
        .panel-heading span { color: #8a95a5; font-size: 10px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th { padding: 11px 16px; color: #929cad; background: #fbfcfe; font-size: 9px; font-weight: 800; letter-spacing: .7px; text-transform: uppercase; white-space: nowrap; }
        td { padding: 13px 16px; border-top: 1px solid #f0f2f6; color: #56647a; font-size: 11px; white-space: nowrap; }
        .product-name { color: #263650; font-weight: 700; }
        .sku { display: block; margin-top: 3px; color: #9aa4b2; font-size: 9px; }
        .stock-pill, .status-pill { display: inline-flex; align-items: center; padding: 5px 8px; border-radius: 20px; color: #168260; background: #eaf8f2; font-size: 9px; font-weight: 750; }
        .status-pill.shipped { color: #315dc2; background: #edf2ff; }
        .status-pill.processing { color: #a56a11; background: #fff5e3; }
        .order-list { padding: 0 18px; }
        .order-row { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 15px 0; border-bottom: 1px solid #f0f2f6; }
        .order-row:last-child { border-bottom: 0; }
        .order-number { color: #293951; font-size: 11px; font-weight: 750; }
        .order-customer { margin-top: 4px; color: #8792a3; font-size: 10px; }
        .order-right { text-align: right; }
        .order-total { color: #293951; font-size: 11px; font-weight: 750; }
        .empty-state { padding: 26px 18px; color: var(--muted); font-size: 12px; text-align: center; }
        .api-footer { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 18px; color: #8994a5; font-size: 10px; }
        .api-check { display: flex; align-items: center; gap: 7px; }
        .loading { display: inline-block; width: 15px; height: 15px; border: 2px solid rgb(255 255 255 / 45%); border-top-color: #fff; border-radius: 50%; animation: spin .7s linear infinite; }
        @keyframes spin { to { transform: rotate(360deg); } }
        @media (max-width: 900px) {
            .dashboard { grid-template-columns: 190px minmax(0, 1fr); }
            .stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .content-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .login-shell { grid-template-columns: 1fr; }
            .brand-panel { min-height: 220px; padding: 24px; }
            .brand-copy { padding: 35px 0 18px; }
            .brand-copy h1 { margin: 10px 0; font-size: 35px; letter-spacing: -1.5px; }
            .brand-copy p, .brand-footer { display: none; }
            .login-side { padding: 24px 16px; }
            .login-card { padding: 28px 22px; }
            .dashboard { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .dashboard-main { padding: 18px 15px 32px; }
            .topbar { padding-bottom: 16px; }
            .user-email { display: none; }
            .page-heading { align-items: start; }
            .api-footer { align-items: start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <main id="loginScreen" class="login-shell">
        <section class="brand-panel">
            <div class="brand">
                <span class="brand-mark">N</span>
                <span>NovaCorp</span>
            </div>
            <div class="brand-copy">
                <div class="eyebrow">Console développeur</div>
                <h1>Vos données.<br>En temps réel.</h1>
                <p>Connectez-vous pour vérifier l’authentification et consulter les données servies par l’API NovaCorp.</p>
            </div>
            <div class="brand-footer">API de démonstration · Laravel + Sanctum</div>
        </section>

        <section class="login-side">
            <form id="loginForm" class="login-card">
                <span class="brand-mark">N</span>
                <h2>Bon retour</h2>
                <p class="subheading">Connectez-vous avec votre compte de démonstration pour ouvrir le tableau de bord.</p>
                <div class="field">
                    <label for="email">Adresse e-mail</label>
                    <input id="email" name="email" type="email" autocomplete="username" value="admin@novacorp.test" required>
                </div>
                <div class="field">
                    <label for="password">Mot de passe</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" value="DemoPass123!" required>
                </div>
                <div id="loginError" class="alert hidden" role="alert"></div>
                <button id="loginButton" class="primary-button" type="submit">
                    <span>Se connecter</span>
                    <span aria-hidden="true">→</span>
                </button>
                <div class="demo-note">
                    <strong>Compte démo</strong><br>
                    admin@novacorp.test<br>
                    DemoPass123!
                </div>
            </form>
        </section>
    </main>

    <main id="dashboardScreen" class="dashboard hidden">
        <aside class="sidebar">
            <div class="brand">
                <span class="brand-mark">N</span>
                <span>NovaCorp</span>
            </div>
            <div class="nav-label">Espace entreprise</div>
            <div class="nav-item active"><span class="nav-icon">▦</span>Vue d’ensemble</div>
            <div class="nav-item"><span class="nav-icon">◈</span>Produits</div>
            <div class="nav-item"><span class="nav-icon">♙</span>Clients</div>
            <div class="nav-item"><span class="nav-icon">▤</span>Commandes</div>
            <div class="sidebar-bottom">
                <div class="connection-label"><span id="connectionDot" class="dot"></span><span id="connectionText">Connexion à l’API…</span></div>
            </div>
        </aside>

        <section class="dashboard-main">
            <header class="topbar">
                <div class="breadcrumb">NovaCorp <span aria-hidden="true">/</span> Vue d’ensemble</div>
                <div class="user-menu">
                    <div class="avatar" id="userAvatar">A</div>
                    <div><div class="user-name" id="userName">Admin NovaCorp</div><div class="user-email" id="userEmail">admin@novacorp.test</div></div>
                    <button id="logoutButton" class="quiet-button" type="button">Déconnexion</button>
                </div>
            </header>

            <div class="page-heading">
                <div><h1>Vue d’ensemble</h1><p>Les données ci-dessous sont chargées depuis l’API authentifiée.</p></div>
                <button id="refreshButton" class="refresh-button" type="button">↻ &nbsp;Actualiser</button>
            </div>

            <div id="dashboardError" class="alert hidden" role="alert"></div>

            <section class="stats-grid" aria-label="Résumé des données">
                <article class="stat-card"><div class="stat-label">Produits</div><div id="productCount" class="stat-value">—</div><div class="stat-caption">Articles au catalogue</div></article>
                <article class="stat-card"><div class="stat-label">Clients</div><div id="customerCount" class="stat-value">—</div><div class="stat-caption">Entreprises clientes</div></article>
                <article class="stat-card"><div class="stat-label">Commandes</div><div id="orderCount" class="stat-value">—</div><div class="stat-caption">Commandes enregistrées</div></article>
                <article class="stat-card"><div class="stat-label">Départements</div><div id="departmentCount" class="stat-value">—</div><div class="stat-caption">Services NovaCorp</div></article>
            </section>

            <section class="content-grid">
                <article class="panel">
                    <div class="panel-heading"><h2>Catalogue produits</h2><span id="productCaption">Chargement…</span></div>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th></tr></thead>
                            <tbody id="productRows"><tr><td colspan="4" class="empty-state">Chargement des produits…</td></tr></tbody>
                        </table>
                    </div>
                </article>
                <article class="panel">
                    <div class="panel-heading"><h2>Commandes récentes</h2><span id="orderCaption">Chargement…</span></div>
                    <div id="orderRows" class="order-list"><div class="empty-state">Chargement des commandes…</div></div>
                </article>
            </section>

            <footer class="api-footer">
                <div class="api-check"><span id="footerConnectionDot" class="dot"></span><span id="footerConnectionText">Vérification de la connexion API…</span></div>
                <span id="lastUpdated">En attente des réponses de l’API</span>
            </footer>
        </section>
    </main>

    <script>
        const loginScreen = document.getElementById('loginScreen');
        const dashboardScreen = document.getElementById('dashboardScreen');
        const loginForm = document.getElementById('loginForm');
        const loginButton = document.getElementById('loginButton');
        const loginError = document.getElementById('loginError');
        const dashboardError = document.getElementById('dashboardError');
        const connectionDot = document.getElementById('connectionDot');
        const connectionText = document.getElementById('connectionText');
        const footerConnectionDot = document.getElementById('footerConnectionDot');
        const footerConnectionText = document.getElementById('footerConnectionText');
        let accessToken = null;

        async function readJson(response) {
            const data = await response.json();

            if (!response.ok) {
                const validationErrors = data.errors
                    ? Object.values(data.errors).flat().join(' ')
                    : '';
                throw new Error(validationErrors || data.message || `Erreur HTTP ${response.status}`);
            }

            return data;
        }

        async function apiGet(path) {
            return readJson(await fetch(path, {
                headers: {
                    Accept: 'application/json',
                    Authorization: `Bearer ${accessToken}`,
                },
            }));
        }

        function setLoginError(message) {
            loginError.textContent = message;
            loginError.classList.remove('hidden');
        }

        function addCell(row, text, className = '') {
            const cell = document.createElement('td');
            cell.textContent = text;
            if (className) cell.className = className;
            row.appendChild(cell);
            return cell;
        }

        function formatPrice(value) {
            return new Intl.NumberFormat('fr-FR', { style: 'currency', currency: 'EUR' }).format(Number(value));
        }

        function renderProducts(products) {
            const rows = document.getElementById('productRows');
            rows.replaceChildren();

            if (!products.length) {
                rows.innerHTML = '<tr><td colspan="4" class="empty-state">Aucun produit trouvé.</td></tr>';
                return;
            }

            products.forEach((product) => {
                const row = document.createElement('tr');
                const nameCell = addCell(row, product.name, 'product-name');
                const sku = document.createElement('span');
                sku.className = 'sku';
                sku.textContent = product.sku;
                nameCell.appendChild(sku);
                addCell(row, product.category);
                addCell(row, formatPrice(product.price));
                const stockCell = addCell(row, '');
                const stock = document.createElement('span');
                stock.className = 'stock-pill';
                stock.textContent = `${product.stock} en stock`;
                stockCell.appendChild(stock);
                rows.appendChild(row);
            });
        }

        function renderOrders(orders) {
            const list = document.getElementById('orderRows');
            list.replaceChildren();

            if (!orders.length) {
                const empty = document.createElement('div');
                empty.className = 'empty-state';
                empty.textContent = 'Aucune commande trouvée.';
                list.appendChild(empty);
                return;
            }

            orders.forEach((order) => {
                const row = document.createElement('div');
                row.className = 'order-row';
                const details = document.createElement('div');
                const number = document.createElement('div');
                number.className = 'order-number';
                number.textContent = order.order_number;
                const customer = document.createElement('div');
                customer.className = 'order-customer';
                customer.textContent = order.customer?.company_name ?? 'Client inconnu';
                details.append(number, customer);

                const amount = document.createElement('div');
                amount.className = 'order-right';
                const total = document.createElement('div');
                total.className = 'order-total';
                total.textContent = formatPrice(order.total);
                const status = document.createElement('span');
                status.className = `status-pill ${['shipped', 'processing'].includes(order.status) ? order.status : ''}`;
                status.textContent = {
                    paid: 'Payée',
                    shipped: 'Expédiée',
                    processing: 'En préparation',
                }[order.status] ?? order.status;
                amount.append(total, status);
                row.append(details, amount);
                list.appendChild(row);
            });
        }

        async function loadDashboard() {
            const refreshButton = document.getElementById('refreshButton');
            const dashboardError = document.getElementById('dashboardError');
            refreshButton.disabled = true;
            dashboardError.classList.add('hidden');
            connectionText.textContent = 'Vérification des routes API…';
            connectionDot.classList.remove('online');
            footerConnectionText.textContent = 'Vérification de la connexion API…';
            footerConnectionDot.classList.remove('online');

            try {
                const [user, departments, products, customers, orders] = await Promise.all([
                    apiGet('/api/v1/me'),
                    apiGet('/api/v1/departments?per_page=100'),
                    apiGet('/api/v1/products?per_page=100'),
                    apiGet('/api/v1/customers?per_page=100'),
                    apiGet('/api/v1/orders?per_page=5'),
                ]);

                document.getElementById('userName').textContent = user.name;
                document.getElementById('userEmail').textContent = user.email;
                document.getElementById('userAvatar').textContent = user.name.slice(0, 1).toUpperCase();
                document.getElementById('productCount').textContent = products.total;
                document.getElementById('customerCount').textContent = customers.total;
                document.getElementById('orderCount').textContent = orders.total;
                document.getElementById('departmentCount').textContent = departments.total;
                document.getElementById('productCaption').textContent = `${products.total} article${products.total > 1 ? 's' : ''}`;
                document.getElementById('orderCaption').textContent = `${orders.data.length} affichée${orders.data.length > 1 ? 's' : ''}`;
                document.getElementById('lastUpdated').textContent = `Données vérifiées à ${new Date().toLocaleTimeString('fr-FR')}`;
                renderProducts(products.data);
                renderOrders(orders.data);
                connectionDot.classList.add('online');
                connectionText.textContent = 'API connectée';
                footerConnectionDot.classList.add('online');
                footerConnectionText.textContent = 'Connecté à l’API NovaCorp avec un jeton Bearer';
            } catch (error) {
                if (error.message.includes('Unauthenticated')) {
                    accessToken = null;
                    dashboardScreen.classList.add('hidden');
                    loginScreen.classList.remove('hidden');
                    setLoginError('Votre session API a expiré. Connectez-vous de nouveau.');
                    return;
                }

                dashboardError.textContent = `Impossible de charger toutes les données de l’API : ${error.message}`;
                dashboardError.classList.remove('hidden');
                connectionText.textContent = 'Erreur de connexion API';
                footerConnectionText.textContent = 'Erreur lors de la vérification de l’API';
            } finally {
                refreshButton.disabled = false;
            }
        }

        loginForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            loginError.classList.add('hidden');
            loginButton.disabled = true;
            loginButton.innerHTML = '<span class="loading" aria-hidden="true"></span><span>Vérification…</span>';

            try {
                const response = await fetch('/api/v1/login', {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value,
                    }),
                });
                const result = await readJson(response);
                accessToken = result.token;
                loginScreen.classList.add('hidden');
                dashboardScreen.classList.remove('hidden');
                await loadDashboard();
            } catch (error) {
                setLoginError(error.message === 'Failed to fetch'
                    ? 'Le serveur API ne répond pas. Vérifiez que Laravel et MySQL sont démarrés.'
                    : error.message);
            } finally {
                loginButton.disabled = false;
                loginButton.innerHTML = '<span>Se connecter</span><span aria-hidden="true">→</span>';
            }
        });

        document.getElementById('refreshButton').addEventListener('click', loadDashboard);

        document.getElementById('logoutButton').addEventListener('click', async (event) => {
            const button = event.currentTarget;
            button.disabled = true;

            try {
                await readJson(await fetch('/api/v1/logout', {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        Authorization: `Bearer ${accessToken}`,
                    },
                }));
                accessToken = null;
                dashboardScreen.classList.add('hidden');
                loginScreen.classList.remove('hidden');
                loginForm.reset();
                document.getElementById('email').value = 'admin@novacorp.test';
                document.getElementById('password').value = 'DemoPass123!';
            } catch (error) {
                dashboardError.textContent = `La déconnexion API a échoué : ${error.message}`;
                dashboardError.classList.remove('hidden');
            } finally {
                button.disabled = false;
            }
        });
    </script>
</body>
</html>
