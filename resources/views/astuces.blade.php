<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Astuces Naturelles - Amansante</title>
    <style> 
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #F8F9F5; color: #333; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
        
        /* HEADER PRO */
        header { background: white; padding: 18px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100; }
        .header-flex { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 28px; font-weight: 800; color: #2E7D32; letter-spacing: -1px; }
        .logo { 
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .logo img { 
            height: 45px; /* tu peux mettre 40px à 60px selon la taille de ton logo */
            width: auto;
        }
        .logo span { 
            font-size: 24px; 
            font-weight: 800; 
            color: #2E7D32; 
        }
        nav a { margin: 0 15px; text-decoration: none; color: #444; font-weight: 600; font-size: 15px; transition: 0.3s; }
        nav a:hover { color: #2E7D32; }
        nav a.active { color: #2E7D32; border-bottom: 3px solid #2E7D32; padding-bottom: 5px; }
        .btn-whatsapp { background: #25D366; color: white; padding: 12px 20px; border-radius: 50px; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .btn-whatsapp:hover { background: #1ebe57; transform: translateY(-2px); }
        
        /* TITRE PAGE */
        .page-hero { text-align: center; padding: 80px 0 50px; }
        .page-hero h1 { font-size: 48px; color: #2E7D32; margin-bottom: 15px; font-weight: 800; }
        .page-hero p { font-size: 18px; color: #666; max-width: 600px; margin: 0 auto; }
        
        /* CARTES ASTUCES */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; padding-bottom: 80px; }
        .card { 
            background: white; 
            border-radius: 20px; 
            padding: 0; /* on enlève le padding pour que l'image prenne toute la largeur */
            overflow: hidden; /* important pour arrondir l'image */
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.08); 
            transition: 0.3s; 
            border-top: 4px solid #2E7D32; 
        }
        .card:hover { transform: translateY(-8px); box-shadow: 0 15px 40px rgba(46, 125, 50, 0.15); }

        .card-img {
            width: 100%;
            height: 200px; /* hauteur fixe pour toutes les images */
            object-fit: cover; /* pour que l'image ne soit pas déformée */
        }

        .card-icon { font-size: 35px; margin: 20px 0 10px 30px; }
        .card h3 { color: #2E7D32; font-size: 22px; margin: 0 30px 15px 30px; font-weight: 700; }
        .card p { color: #555; line-height: 1.7; font-size: 15px; margin: 0 30px 30px 30px; }

        .section-title {
            text-align: center;
            font-size: 36px;
            color: #2E7D32;
            margin: 60px 0 30px 0;
            font-weight: 800;
        }

        .header-actions { display: flex; align-items: center; gap: 15px; }

        .btn-search { 
            background: none; border: 2px solid #2E7D32; color: #2E7D32; 
            width: 45px; height: 45px; border-radius: 50%; font-size: 18px;
            cursor: pointer; transition: 0.3s;
        }
        .btn-search:hover { background: #2E7D32; color: white; }

        /* Overlay de recherche */
        .search-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.8); display: none; justify-content: center;
            align-items: center; z-index: 9999;
        }
        .search-box { 
            background: white; padding: 40px; border-radius: 15px; width: 90%; max-width: 600px;
            position: relative;
        }
        .search-box input { 
            width: 100%; padding: 15px 20px; font-size: 16px; border: 2px solid #ddd;
            border-radius: 50px; outline: none;
        }
        .search-box button {
            position: absolute; right: 50px; top: 50px; padding: 15px 25px;
            background: #2E7D32; color: white; border: none; border-radius: 50px;
            font-weight: 700; cursor: pointer;
        }
        .close-search {
            position: absolute; top: 15px; right: 20px; font-size: 30px;
            color: #999; cursor: pointer;
        }

        .header-classic { box-shadow: 0 2px 10px rgba(0,0,0,0.1); position: sticky; top: 0; background: white; z-index: 1000; }

        /* Ligne du haut */
        .header-top { background: #2E7D32; color: white; font-size: 13px; padding: 8px 0; }
        .header-top .container { display: flex; justify-content: space-between; }
        .top-left span { margin-right: 25px; }
        .top-right a { color: white; margin-left: 15px; font-size: 16px; text-decoration: none; }

        /* Ligne principale */
        .header-main { padding: 15px 0; }
        .header-main .container { display: flex; justify-content: space-between; align-items: center; }

        .logo-area { display: flex; align-items: center; gap: 12px; }
        .logo-area img { 
            height: 85px; /* Au lieu de 60px */
            width: auto; /* Garde les proportions */
        }        .logo-area h1 { font-size: 26px; color: #2E7D32; margin: 0; line-height: 1; }
        .logo-area h1 span { color: #FFA000; }
        .logo-area p { font-size: 11px; color: #666; margin: 0; letter-spacing: 1px; }

        nav ul { display: flex; list-style: none; gap: 35px; }
        nav a { text-decoration: none; color: #333; font-weight: 600; font-size: 15px; padding: 10px 0; position: relative; }
        nav a:hover, nav a.active { color: #2E7D32; }
        nav a.active::after { 
            content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 3px;
            background: #FFA000; border-radius: 2px;
        }

.header-buttons { display: flex; gap: 12px; align-items: center; }
.btn-search { background: #F5F5F5; border: none; width: 45px; height: 45px; border-radius: 50%; font-size: 18px; cursor: pointer; }
.btn-whatsapp { background: #25D366; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 700; }
        
        /* FOOTER SIMPLE */
        footer { background: #1B5E20; color: #E0E0E0; padding-top: 50px; margin-top: 60px; }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; }
        .footer-col h4 { color: white; font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #FFA000; padding-bottom: 10px; }
        .footer-col p, .footer-col li { font-size: 14px; line-height: 1.8; color: #BDBDBD; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col a { color: #BDBDBD; text-decoration: none; transition: 0.3s; }
        .footer-col a:hover { color: #FFA000; padding-left: 5px; }
        .contact-list li { margin-bottom: 10px; }
        .social-icons a { font-size: 22px; margin-right: 15px; display: inline-block; }

        .newsletter-form input { width: 100%; padding: 10px; border: none; border-radius: 5px; margin-bottom: 10px; }
        .newsletter-form button { width: 100%; background: #FFA000; color: #1B5E20; border: none; padding: 10px; border-radius: 5px; font-weight: 700; cursor: pointer; }

        .footer-bottom { background: #0D3B13; padding: 20px 0; margin-top: 40px; text-align: center; font-size: 13px; }
        .footer-bottom .container { display: flex; justify-content: space-between; align-items: center; }    </style>
</head>
<body>

    <header class="header-classic">
        <!-- Ligne 1 : Top Info -->
        <div class="header-top">
            <div class="container">
                <div class="top-left">
                    <span>📞 +229 XX</span>
                    <span>📧 contact@amansante.com</span>
                    <span>🕒 Lun - Sam: 8h - 18h</span>
                </div>
                <div class="top-right">
                    <a href="#">📘</a> <a href="#">💬</a> <a href="#">▶️</a>
                </div>
            </div>
        </div>

        <!-- Ligne 2 : Logo + Menu + Actions -->
        <div class="header-main">
            <div class="container">
                <div class="logo-area">
                    <img src="/images/logo.jpg" alt="Logo">
                    <div>
                        <h1>A MA <span>SANTÉ</span></h1>
                        <p>Solutions Naturelles & Traitements</p>
                    </div>
                </div>

                <nav>
                    <ul>
                        <li><a href="/">Accueil</a></li>
                        <li><a href="/boutique">Boutique</a></li>
                        <li><a href="/astuces" class="active">Astuces Naturelles</a></li>
                        <li><a href="/temoignages">Témoignages</a></li>
                        <li><a href="/contact">Contact</a></li>
                    </ul>
                </nav>

                <div class="header-buttons">
                    <button class="btn-search" id="openSearch">🔍</button>
                    <a href="https://wa.me/229XXXXXXXX" class="btn-whatsapp">💬 WhatsApp</a>
                </div>
            </div>
        </div>
    </header>
    <div class="search-overlay" id="searchOverlay">
        <div class="search-box">
            <form action="/recherche" method="GET">
                <input type="text" name="q" placeholder="Rechercher un produit, une astuce...">
                <button type="submit">Rechercher</button>
            </form>
            <span class="close-search" id="closeSearch">✕</span>
        </div>
    </div>

    <section class="page-hero">
        <div class="container">
            <h1>Astuces Naturelles</h1>
            <p>Des conseils simples et efficaces pour améliorer votre bien-être et votre fertilité au quotidien</p>
        </div>
    </section>

    <div class="container">
        <div class="grid">
            <div class="card">
                <img src="/images/fertilite3.jpg" alt="Tisane fertilité" class="card-img">
                <div class="card-icon">🌿</div>
                <h3>Tisane pour la fertilité</h3>
                <p>Buvez une infusion de feuilles de moringa + gingembre + citron chaque matin à jeun pendant 21 jours. Ça purifie et booste.</p>
            </div>
            <div class="card">
                <img src="images/astuce1.webp" alt="Tisane fertilité" class="card-img">
                <div class="card-icon">💧</div>
                <h3>Hydratation Optimale</h3>
                <p>Boire 2L à 2.5L d'eau par jour aide à nettoyer l'organisme, améliorer la qualité des ovules et réguler le cycle.</p>
            </div>
            <div class="card">
                <img src="/images/aliment1.webp" alt="Tisane fertilité" class="card-img">
                <div class="card-icon">🥗</div>
                <h3>Alimentation Anti-oxydante</h3>
                <p>Mangez des fruits rouges, des noix, des légumes verts et des graines. Ils protègent vos cellules et équilibrent vos hormones.</p>
            </div>
            <div class="card">
                <img src="/images/dormi.webp" alt="Tisane fertilité" class="card-img">
                <div class="card-icon">🚶</div>
                <h3>Marche & Sommeil</h3>
                <p>30 min de marche 3x/semaine + 8h de sommeil. Le stress est l'ennemi n°1 de la fertilité. Détendez-vous.</p>
            </div>
            <div class="card">
                <img src="/images/stress4.webp" alt="Tisane fertilité" class="card-img">
                <div class="card-icon">🧘</div>
                <h3>Gérer le Stress</h3>
                <p>La méditation, le yoga ou juste 10min de respiration profonde par jour réduit le cortisol qui bloque l'ovulation.</p>
            </div>
            <div class="card">
                <img src="/images/toxic5.webp" alt="Tisane fertilité" class="card-img">
                <div class="card-icon">🚫</div>
                <h3>Éviter les Toxiques</h3>
                <p>Limitez le sucre, l'alcool, la cigarette et les produits transformés. Ils dérèglent vos hormones.</p>
            </div>
        </div>
    </div>

    <h2 class="section-title">Conseils de Couple</h2>
    <div class="grid">
        <div class="card">
            <img src="/images/communication2.webp" alt="Communication" class="card-img">
            <div class="card-icon">💬</div>
            <h3>Communiquer sans Tabou</h3>
            <p>Parlez ouvertement de vos envies, vos peurs et vos cycles. La compréhension mutuelle enlève 50% du stress lié à la conception.</p>
        </div>
        
        <div class="card">
            <img src="/images/image-3-300x250.jpeg" alt="Intimité" class="card-img">
            <div class="card-icon">❤️</div>
            <h3>Entretenir l'Intimité</h3>
            <p>Ne faites pas l’amour "par obligation". Créez des moments de complicité : dîner, balade, massage. Le désir doit rester naturel.</p>
        </div>
        
        <div class="card">
            <img src="/images/soutien.webp" alt="Soutien" class="card-img">
            <div class="card-icon">🤝</div>
            <h3>Se Soutenir Mutuellement</h3>
            <p>Les 2 partenaires suivent le traitement. Mangez sain ensemble, faites du sport ensemble. C’est une équipe, pas un combat solo.</p>
        </div>

        <div class="card">
            <img src="/images/patience2.webp" alt="Patience" class="card-img">
            <div class="card-icon">🙏</div>
            <h3>La Patience et la Foi</h3>
            <p>Évitez de compter les jours avec angoisse. Priez, méditez, occupez-vous. Le stress bloque. Faites confiance au timing de Dieu/la nature.</p>
        </div>
    </div>
    <footer>
        <div class="container footer-grid">
            <!-- Colonne 1 : Logo + Description -->
            <div class="footer-col">
                <div class="logo"><img src="/images/logo.jpg"></div>
                <p>Votre partenaire santé naturelle au Bénin. Des solutions 100% naturelles pour retrouver équilibre, fertilité et bien-être.</p>
                <div class="social-icons">
                    <a href="#" title="Facebook">📘</a>
                    <a href="#" title="WhatsApp">💬</a>
                    <a href="#" title="YouTube">▶️</a>
                    <a href="#" title="TikTok">🎵</a>
                </div>
            </div>

            <!-- Colonne 2 : Liens Rapides -->
            <div class="footer-col">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="/">Accueil</a></li>
                    <li><a href="#">Boutique</a></li>
                    <li><a href="/astuces" class="active">Astuces Naturelles</a></li>
                    <li><a href="/temoignages">Témoignages</a></li>
                    <li><a href="#">A propos</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>

            <!-- Colonne 3 : Contact -->
            <div class="footer-col">
                <h4>Nous Contacter</h4>
                <ul class="contact-list">
                    <li>📞 <a href="tel:+229XXXXXXXX">+229 XXXXXXXX</a></li>
                    <li>📧 <a href="mailto:contact@amansante.com">contact@amansante.com</a></li>
                    <li>💬 <a href="https://wa.me/229XXXXXXXX" target="_blank">WhatsApp Direct</a></li>
                </ul>
            </div>

            <!-- Colonne 4 : Localisation + Newsletter -->
            <div class="footer-col">
                <h4>Notre Adresse</h4>
                <p>📍 Cotonou, Agblangandan<br>
                Immeuble derrière l'Église Catholique Ste Anne</p>

                <h4 style="margin-top: 20px;">Newsletter</h4>
                <form class="newsletter-form">
                    <input type="email" placeholder="Votre E-mail">
                    <button type="submit">S'abonner</button>
                </form>
            </div>
        </div>

        <!-- Bande du bas -->
        <div class="footer-bottom">
            <div class="container">
                <p>Copyright © 2026 A MA SANTÉ. Tous droits réservés.</p>
                <div>
                    <a href="/politique">Politique de Confidentialité</a> | 
                    <a href="/conditions">Conditions d'utilisation</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const openBtn = document.getElementById('openSearch');
        const closeBtn = document.getElementById('closeSearch');
        const overlay = document.getElementById('searchOverlay');

        openBtn.onclick = () => overlay.style.display = 'flex';
        closeBtn.onclick = () => overlay.style.display = 'none';
        overlay.onclick = (e) => { if(e.target == overlay) overlay.style.display = 'none' };
    </script>

</body>
</html>
