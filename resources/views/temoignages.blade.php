<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Témoignages - A MA SANTÉ</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background: #F9F9F9; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

        /* Copie ici ton HEADER CLASSIQUE et ton FOOTER que je t'ai donné */

        /* Section Témoignages */
        .testimonials-section { padding: 80px 0; }
        .section-header { text-align: center; margin-bottom: 50px; }
        .section-header h2 { font-size: 40px; color: #2E7D32; margin-bottom: 15px; }
        .section-header p { font-size: 18px; color: #666; max-width: 600px; margin: 0 auto; }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border-top: 4px solid #FFA000;
            position: relative;
        }
        .testimonial-card::before {
            content: '“';
            font-size: 80px;
            color: #2E7D32;
            opacity: 0.1;
            position: absolute;
            top: 10px; left: 20px;
        }

        .stars { color: #FFA000; font-size: 20px; margin-bottom: 15px; }
        .testimonial-text { font-size: 15px; line-height: 1.8; color: #444; margin-bottom: 20px; font-style: italic; }
        
        .client-info { display: flex; align-items: center; gap: 15px; }
        .client-photo { width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 2px solid #2E7D32; }
        .client-name { font-weight: 700; color: #2E7D32; }
        .client-problem { font-size: 13px; color: #888; }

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
        .btn-whatsapp { background: #25D366; color: white; padding: 12px 18px; border-radius: 50px; text-decoration: none; font-weight: 700; transition: 0.3s; }
        .btn-whatsapp:hover { background: #1ebe57; transform: translateY(-2px); }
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

        .cta-testimonial {
            background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
            color: white;
            text-align: center;
            padding: 50px 30px;
            border-radius: 20px;
            margin-top: 60px;
        }
        .cta-testimonial h3 {
            font-size: 28px;
            margin-bottom: 15px;
        }
        .cta-testimonial p {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.9;
            max-width: 500px;
            margin-left: auto;
            margin-right: auto;
        }
        .btn-cta {
            background: #FFA000;
            color: #1B5E20;
            padding: 16px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 800;
            font-size: 16px;
            display: inline-block;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(255,160,0,0.3);
        }
        .btn-cta:hover {
            background: #FFB300;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,160,0,0.4);
        }
        
        /* FOOTER SIMPLE */
        footer { background: #1B5E20; color: #E0E0E0; padding-top: 50px; margin-top: 60px; }
        .footer-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 40px; }
        .footer-col h4 { color: white; font-size: 18px; margin-bottom: 20px; border-bottom: 2px solid #FFA000; padding-bottom: 10px; }
        .footer-col p, .footer-col li { font-size: 14px; line-height: 1.8; color: #BDBD; }
        .footer-col ul { list-style: none; padding: 0; }
        .footer-col a { color: #BDBDBD; text-decoration: none; transition: 0.3s; }
        .footer-col a:hover { color: #FFA000; padding-left: 5px; }
        .contact-list li { margin-bottom: 10px; }
        .social-icons a { font-size: 22px; margin-right: 15px; display: inline-block; }

        .newsletter-form input { width: 100%; padding: 10px; border: none; border-radius: 5px; margin-bottom: 10px; }
        .newsletter-form button { width: 100%; background: #FFA000; color: #1B5E20; border: none; padding: 10px; border-radius: 5px; font-weight: 700; cursor: pointer; }

        .footer-bottom { background: #0D3B13; padding: 20px 0; margin-top: 40px; text-align: center; font-size: 13px; }
        .footer-bottom .container { display: flex; justify-content: space-between; align-items: center; }   
    </style>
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

    <section class="testimonials-section">
        <div class="container">
            <div class="section-header">
                <h2>Ils nous font Confiance</h2>
                <p>Des histoires vraies de personnes qui ont retrouvé leur santé et leur joie de vivre grâce à nos solutions naturelles</p>
            </div>

            <div class="testimonials-grid">
                <!-- Temoignage 1 -->
                <div class="testimonial-card">
                    <div class="stars">★★★</div>
                    <p class="testimonial-text">Après 3 ans d'essais, j'avais perdu espoir. Grâce au traitement fertilité femme d'A MA SANTÉ et aux conseils, je suis tombée enceinte au bout de 4 mois. Merci infiniment !</p>
                    <div class="client-info">
                        <img src="/images/client.webp" alt="Client" class="client-photo">
                        <div>
                            <div class="client-name">Marie D. - Cotonou</div>
                            <div class="client-problem">Problème : Fertilité Féminine</div>
                        </div>
                    </div>
                </div>

                <!-- Temoignage 2 -->
                <div class="testimonial-card">
                    <div class="stars">★★★</div>
                    <p class="testimonial-text">Je souffrais de fatigue chronique et de stress. Les tisanes et l'accompagnement m'ont vraiment reboosté. Je me sens comme à 20 ans. Équipe très professionnelle.</p>
                    <div class="client-info">
                        <img src="/images/client4.webp" alt="Client" class="client-photo">
                        <div>
                            <div class="client-name">Paul K. - Abomey-Calavi</div>
                            <div class="client-problem">Problème : Fatigue & Stress</div>
                        </div>
                    </div>
                </div>

                <!-- Temoignage 3 -->
                <div class="testimonial-card">
                    <div class="stars">★★★</div>
                    <p class="testimonial-text">Mon mari et moi suivons le programme couple depuis 6 mois. La communication et les conseils nous ont aidés. Nous attendons un heureux événement. Dieu merci !</p>
                    <div class="client-info">
                        <img src="/images/client2.webp" alt="Client" class="client-photo">
                        <div>
                            <div class="client-name">Aïcha & Moussa - Porto-Novo</div>
                            <div class="client-problem">Problème : Conseils de Couple</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-testimonial">
            <h3>Vous avez aussi une histoire à partager ?</h3>
            <p>Votre témoignage peut donner de l'espoir à quelqu'un d'autre. Parlez-nous de votre expérience.</p>
            <a href="https://wa.me/229XXXXXXXX?text=Bonjour, je souhaite donner mon témoignage" class="btn-cta" target="_blank">
                💬 Donner mon Témoignage sur WhatsApp
            </a>
        </div>
        </div>
    </section>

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