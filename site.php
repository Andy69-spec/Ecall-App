<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Call Premium | Expert Outsourcing Madagascar</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root {
            --marine: #001f3f;
            --argent: #C0C0C0;
            --teal: #008080;
            --teal-clair: #00a8a8;
            --blanc: #ffffff;
            --gris-fond: #f4f7f6;
            --texte-sombre: #2c3e50;
            --danger: #e74c3c;
            --succes: #2ecc71;
            --ombre-douce: 0 10px 30px rgba(0,0,0,0.05);
            --ombre-forte: 0 15px 45px rgba(0,0,0,0.1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Open Sans', sans-serif; 
            color: var(--texte-sombre); 
            line-height: 1.6; 
            background-color: var(--blanc);
            overflow-x: hidden;
            scroll-behavior: smooth;
        }

        h1, h2, h3, h4, .logo { font-family: 'Montserrat', sans-serif; }

        /* --- BARRE DE NAVIGATION --- */
        header {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(15px);
            padding: 0 8%;
            height: 90px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 2000;
            box-shadow: 0 2px 25px rgba(0,0,0,0.08);
        }

        .logo { font-size: 32px; font-weight: 800; color: var(--marine); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .logo i { color: var(--teal); }
        .logo span { color: var(--teal); }

        nav ul { display: flex; list-style: none; gap: 30px; align-items: center; }
        nav ul li a { 
            text-decoration: none; 
            color: var(--marine); 
            font-weight: 700; 
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: 0.3s;
            position: relative;
        }
        nav ul li a::after {
            content: ''; width: 0; height: 2px; background: var(--teal);
            position: absolute; bottom: -5px; left: 0; transition: 0.3s;
        }
        nav ul li a:hover::after { width: 100%; }
        nav ul li a:hover { color: var(--teal); }

        .nav-btns { display: flex; gap: 15px; align-items: center; }
        .btn-connexion {
            padding: 12px 28px;
            background: var(--marine);
            color: white;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 800;
            font-size: 13px;
            transition: 0.4s;
            border: 2px solid var(--marine);
            display: flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 5px 15px rgba(0,31,63,0.2);
        }
        .btn-connexion:hover { background: transparent; color: var(--marine); transform: translateY(-3px); }

        /* --- HERO SECTION --- */
        .hero {
            height: 100vh;
            background: linear-gradient(135deg, rgba(0,31,63,0.92) 0%, rgba(0,128,128,0.5) 100%), 
                        url('https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding: 0 5%;
        }

        .hero-content { max-width: 1000px; }
        .hero h1 { font-size: 65px; font-weight: 800; line-height: 1.1; margin-bottom: 25px; text-shadow: 0 5px 15px rgba(0,0,0,0.3); }
        .hero p { font-size: 24px; color: var(--argent); margin-bottom: 45px; font-weight: 300; }

        .btn-primary {
            padding: 22px 50px; background: var(--teal); color: white; 
            border: none; border-radius: 50px; font-size: 16px; font-weight: 800;
            cursor: pointer; transition: 0.4s; box-shadow: 0 15px 30px rgba(0,128,128,0.4);
            display: inline-flex; align-items: center; gap: 15px; text-decoration: none;
            text-transform: uppercase;
        }
        .btn-primary:hover { transform: translateY(-5px); background: var(--blanc); color: var(--teal); }

        .btn-secondary {
            padding: 22px 50px; background: transparent; border: 2px solid white; color: white; 
            border-radius: 50px; font-size: 16px; font-weight: 800;
            cursor: pointer; transition: 0.4s;
            display: inline-flex; align-items: center; gap: 15px; text-decoration: none;
            text-transform: uppercase;
        }
        .btn-secondary:hover { background: white; color: var(--marine); transform: translateY(-5px); }

        /* --- SECTION STATS --- */
        .stats-bar {
            background: var(--marine);
            padding: 80px 10%;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 40px;
            text-align: center;
            color: white;
            position: relative;
            margin-top: -50px;
            z-index: 100;
            border-radius: 20px 20px 0 0;
        }
        .stat-item h2 { font-size: 52px; color: var(--teal); margin-bottom: 10px; font-weight: 800; }
        .stat-item p { font-size: 12px; text-transform: uppercase; letter-spacing: 3px; color: var(--argent); font-weight: 700; }

        /* --- TITRES DE SECTION --- */
        .section { padding: 120px 10%; text-align: center; }
        .centered-title h2 { font-size: 45px; color: var(--marine); margin-bottom: 20px; font-weight: 800; }
        .divider { width: 100px; height: 6px; background: var(--teal); margin: 0 auto 70px; border-radius: 3px; }

        /* --- SECTION SOLUTIONS --- */
        .grid-solutions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }
        .solution-card {
            background: white; padding: 50px 30px; border-radius: 20px; box-shadow: var(--ombre-douce);
            transition: 0.4s; text-align: left; border-top: 5px solid var(--teal);
        }
        .solution-card:hover { transform: translateY(-10px); box-shadow: var(--ombre-forte); }
        .solution-card i { font-size: 40px; color: var(--teal); margin-bottom: 20px; }
        .solution-card h3 { color: var(--marine); margin-bottom: 15px; }

        /* --- SECTION PRICING --- */
        .pricing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }
        .price-card {
            background: white;
            padding: 60px 40px;
            border-radius: 25px;
            box-shadow: var(--ombre-douce);
            transition: 0.5s;
            position: relative;
            border: 1px solid #eee;
        }
        .price-card.popular { border: 3px solid var(--teal); transform: scale(1.05); z-index: 5; }
        .badge-popular {
            position: absolute; top: -15px; left: 50%; transform: translateX(-50%);
            background: var(--teal); color: white; padding: 5px 20px; border-radius: 20px;
            font-weight: bold; font-size: 12px; text-transform: uppercase;
        }
        .price-card h3 { font-size: 24px; color: var(--marine); margin-bottom: 20px; }
        .price-val { font-size: 48px; font-weight: 800; color: var(--teal); margin-bottom: 30px; }
        .price-val span { font-size: 18px; color: #999; }
        .price-features { list-style: none; text-align: left; margin-bottom: 40px; }
        .price-features li { margin-bottom: 15px; color: #555; display: flex; align-items: center; gap: 10px; }
        .price-features li i { color: var(--succes); }

        /* --- ENGAGEMENTS --- */
        .commitments { background: var(--gris-fond); }
        .grid-commit {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }
        .commit-item { padding: 30px; text-align: center; }
        .commit-item i { font-size: 40px; color: var(--marine); margin-bottom: 20px; }
        .commit-item h4 { margin-bottom: 15px; font-size: 18px; }

        /* --- BLOG --- */
        .blog-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px; }
        .blog-card { background: white; border-radius: 15px; overflow: hidden; box-shadow: var(--ombre-douce); text-align: left; }
        .blog-img { height: 200px; background-size: cover; background-position: center; }
        .blog-content { padding: 25px; }
        .blog-date { font-size: 12px; color: var(--teal); font-weight: bold; text-transform: uppercase; }
        .blog-content h4 { margin: 10px 0; font-size: 20px; color: var(--marine); }
        .btn-read { text-decoration: none; color: var(--teal); font-weight: 800; font-size: 14px; }

        /* --- FOOTER --- */
        footer { background: #0a1118; color: white; padding: 100px 8% 40px; }
        .footer-grid {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 60px; margin-bottom: 60px; text-align: left;
        }
        .footer-col h4 { font-size: 20px; color: var(--teal); margin-bottom: 30px; position: relative; }
        .footer-col h4::after { content: ''; width: 40px; height: 3px; background: var(--teal); position: absolute; bottom: -10px; left: 0; }
        .footer-col p { color: #8892b0; margin-bottom: 20px; }
        .footer-links { list-style: none; }
        .footer-links li { margin-bottom: 15px; }
        .footer-links a { color: #8892b0; text-decoration: none; transition: 0.3s; }
        .footer-links a:hover { color: white; padding-left: 8px; }
        
        .newsletter-form { display: flex; gap: 10px; margin-top: 20px; }
        .newsletter-form input { 
            flex: 1; padding: 12px; border-radius: 5px; border: none; background: rgba(255,255,255,0.05); color: white; outline: none;
        }
        .newsletter-form button { padding: 12px 20px; background: var(--teal); color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }

        .socials { display: flex; gap: 15px; margin-top: 30px; }
        .socials a { 
            width: 45px; height: 45px; background: rgba(255,255,255,0.05); border-radius: 50%;
            display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: 0.3s;
        }
        .socials a:hover { background: var(--teal); transform: translateY(-5px); }

    </style>
</head>
<body>

    <header>
        <a href="site.php" class="logo"><i class="fas fa-headset"></i> E-<span>CALL</span></a>
        <nav>
            <ul>
                <li><a href="#accueil">Accueil</a></li>
                <li><a href="#solutions">Solutions</a></li>
                <li><a href="#offres">Tarifs</a></li>
                <li><a href="#blog">Blog</a></li>
            </ul>
        </nav>
        <div class="nav-btns">
            <a href="login_client.php" class="btn-connexion">
                <i class="fas fa-user-shield"></i> PORTAIL AGENT
            </a>
        </div>
    </header>

    <section class="hero" id="accueil">
        <div class="hero-content animate__animated animate__fadeIn">
            <h1>Expertise Outsourcing à Madagascar</h1>
            <p>Optimisez votre relation client avec nos solutions multicanales sur mesure et nos agents hautement qualifiés.</p>
            <div style="display:flex; justify-content:center; gap:25px; flex-wrap:wrap;">
                <a href="#solutions" class="btn-primary">
                    <i class="fas fa-rocket"></i> DÉCOUVRIR NOS SOLUTIONS
                </a>
                <a href="#offres" class="btn-secondary">
                    <i class="fas fa-tags"></i> VOIR LES TARIFS
                </a>
            </div>
        </div>
    </section>

    <div class="stats-bar">
        <div class="stat-item"><h2 class="counter" data-target="1200">0</h2><p>Experts Dédiés</p></div>
        <div class="stat-item"><h2 class="counter" data-target="350">0</h2><p>Clients Mondiaux</p></div>
        <div class="stat-item"><h2 class="counter" data-target="15">0</h2><p>Langues Maîtrisées</p></div>
        <div class="stat-item"><h2 class="counter" data-target="99">0</h2><p>% Uptime Réseau</p></div>
    </div>

    <section class="section" id="solutions">
        <div class="centered-title">
            <h2>Solutions Métiers Clés en Main</h2>
            <div class="divider"></div>
        </div>
        <div class="grid-solutions">
            <div class="solution-card">
                <i class="fas fa-headphones"></i>
                <h3>Relation Client</h3>
                <p>Support multicanal (Voix, Email, Chat) disponible 24/7 pour une satisfaction client maximale.</p>
            </div>
            <div class="solution-card">
                <i class="fas fa-chart-pie"></i>
                <h3>Télémarketing</h3>
                <p>Campagnes de prospection, prise de rendez-vous et détection de leads qualifiés.</p>
            </div>
            <div class="solution-card">
                <i class="fas fa-file-invoice"></i>
                <h3>Back-Office</h3>
                <p>Saisie de données, modération de contenu et gestion administrative externalisée.</p>
            </div>
        </div>
    </section>

    <section class="section commitments">
        <div class="centered-title">
            <h2>Pourquoi nous faire confiance ?</h2>
            <div class="divider"></div>
        </div>
        <div class="grid-commit">
            <div class="commit-item">
                <i class="fas fa-user-check"></i>
                <h4>Qualité Certifiée</h4>
                <p>Processus de recrutement rigoureux et formations continues aux standards européens.</p>
            </div>
            <div class="commit-item">
                <i class="fas fa-lock"></i>
                <h4>Sécurité Totale</h4>
                <p>Infrastructures sécurisées et conformité totale avec le règlement RGPD.</p>
            </div>
            <div class="commit-item">
                <i class="fas fa-microchip"></i>
                <h4>Technologie de Pointe</h4>
                <p>Outils de téléphonie IP et CRM de dernière génération pour un suivi en temps réel.</p>
            </div>
        </div>
    </section>

    <section class="section" id="offres">
        <div class="centered-title">
            <h2>Nos Formules Outsourcing</h2>
            <div class="divider"></div>
        </div>
        <div class="pricing-grid">
            <div class="price-card">
                <h3>Starter</h3>
                <div class="price-val">4.50€<span> /heure</span></div>
                <ul class="price-features">
                    <li><i class="fas fa-check"></i> Support Email & Chat</li>
                    <li><i class="fas fa-check"></i> 1 Langue (Français)</li>
                    <li><i class="fas fa-check"></i> Dashboard Basique</li>
                    <li><i class="fas fa-times" style="color:var(--danger)"></i> Gestion Téléphonique</li>
                </ul>
                <a href="#" class="btn-connexion" style="justify-content:center;">CHOISIR STARTER</a>
            </div>
            <div class="price-card popular">
                <div class="badge-popular">Recommandé</div>
                <h3>Business Pro</h3>
                <div class="price-val">7.00€<span> /heure</span></div>
                <ul class="price-features">
                    <li><i class="fas fa-check"></i> Omnicanal (Appel/Email/Chat)</li>
                    <li><i class="fas fa-check"></i> Bilingue (FR/EN)</li>
                    <li><i class="fas fa-check"></i> Rapports Temps Réel</li>
                    <li><i class="fas fa-check"></i> Manager Dédié</li>
                </ul>
                <a href="#" class="btn-primary" style="width:100%; justify-content:center; padding:15px; font-size:14px;">CHOISIR BUSINESS PRO</a>
            </div>
            <div class="price-card">
                <h3>Enterprise</h3>
                <div class="price-val">Sur Devis</div>
                <ul class="price-features">
                    <li><i class="fas fa-check"></i> Support L3 & Experts IT</li>
                    <li><i class="fas fa-check"></i> Intégration API CRM</li>
                    <li><i class="fas fa-check"></i> Déploiement 24/7</li>
                    <li><i class="fas fa-check"></i> Clause de Confidentialité</li>
                </ul>
                <a href="#" class="btn-connexion" style="justify-content:center;">DEMANDER UN DEVIS</a>
            </div>
        </div>
    </section>

    <section class="section" id="blog" style="background:var(--gris-fond);">
        <div class="centered-title">
            <h2>Actualités & Insights</h2>
            <div class="divider"></div>
        </div>
        <div class="blog-grid">
            <div class="blog-card">
                <div class="blog-img" style="background-image: url('https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=800&q=80')"></div>
                <div class="blog-content">
                    <span class="blog-date">28 AVRIL 2026</span>
                    <h4>L'IA dans les centres de contacts</h4>
                    <p>Comment l'intelligence artificielle révolutionne l'assistance agent chez E-Call.</p>
                    <a href="#" class="btn-read">Lire la suite →</a>
                </div>
            </div>
            <div class="blog-card">
                <div class="blog-img" style="background-image: url('https://images.unsplash.com/photo-1521791136064-7986c2959210?auto=format&fit=crop&w=800&q=80')"></div>
                <div class="blog-content">
                    <span class="blog-date">15 MARS 2026</span>
                    <h4>Le Hub BPO de Madagascar</h4>
                    <p>Pourquoi la Grande Île est devenue la destination préférée des entreprises européennes.</p>
                    <a href="#" class="btn-read">Lire la suite →</a>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div class="footer-col">
                <a href="#" class="logo" style="color:white; margin-bottom:20px;"><i class="fas fa-headset"></i> E-<span>CALL</span></a>
                <p>E-Call Madagascar : Votre partenaire stratégique pour une externalisation réussie et rentable.</p>
                <div class="socials">
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Solutions</h4>
                <ul class="footer-links">
                    <li><a href="#solutions">Support Client</a></li>
                    <li><a href="#solutions">Saisie de données</a></li>
                    <li><a href="#solutions">Vente à distance</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Société</h4>
                <ul class="footer-links">
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">Recrutement</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Newsletter</h4>
                <p>Suivez l'évolution de l'outsourcing.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Votre email...">
                    <button type="submit">OK</button>
                </form>
            </div>
        </div>
        <p style="text-align:center; padding-top:40px; border-top:1px solid rgba(255,255,255,0.05); font-size:12px; color:#555;">
            &copy; 2026 E-Call Madagascar S.A. | Développé par Andy Heriniavo
        </p>
    </footer>

    <script>
       
        const counters = document.querySelectorAll('.counter');
        const runCounters = () => {
            counters.forEach(c => {
                const target = +c.getAttribute('data-target');
                const speed = target / 50;
                const update = () => {
                    const count = +c.innerText;
                    if(count < target) {
                        c.innerText = Math.ceil(count + speed);
                        setTimeout(update, 30);
                    } else { c.innerText = target; }
                };
                update();
            });
        };

        const observer = new IntersectionObserver((entries) => {
            if(entries[0].isIntersecting) runCounters();
        }, { threshold: 0.5 });
        observer.observe(document.querySelector('.stats-bar'));
    </script>
</body>
</html>