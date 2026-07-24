
INSERT INTO category (id, label) VALUES
(1, 'Pentest & Ethical Hacking'),
(2, 'Cyberdéfense & SOC'),
(3, 'Gouvernance, Risques & Conformité');

-- mdp = "password"
INSERT INTO user (id, email, password,is_verified, roles, firstname, lastname, created_at) VALUES
(1, 'admin@securevent.fr', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy',0, '["ROLE_ADMIN"]', 'Alice', 'Dupont', '2026-01-10 09:00:00'),
(2, 'jean.martin@securevent.fr', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy',0, '["ROLE_ORGANIZER"]', 'Jean', 'Martin', '2026-02-15 14:30:00'),
(3, 'sophie.bernard@securevent.fr', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy',0, '["ROLE_USER"]', 'Sophie', 'Bernard', '2026-03-01 11:15:00');

INSERT INTO event (id, title, description, begin_date, place, is_published, max_capacity, category_id, slug) VALUES
(1, 'Introduction au Pentest Web', 'Découvrez les bases des tests d''intrusion sur les applications web : OWASP Top 10, failles courantes et outils.', '2026-09-10', 'Paris - Palais des Congrès', 1, 80, 1, 'introduction-au-pentest-web'),
(2, 'Atelier OSINT : Enquêter comme un pro', 'Techniques de renseignement en sources ouvertes pour cartographier une cible et anticiper les risques.', '2026-09-24', 'Lyon - Cité Internationale', 1, 50, 1, 'atelier-osint-enqueter-comme-un-pro'),
(3, 'Red Team vs Blue Team : Simulation grandeur nature', 'Exercice immersif opposant attaquants et défenseurs sur une infrastructure reconstituée.', '2026-10-05', 'Toulouse - Centre des Congrès Pierre Baudis', 0, 60, 1, 'red-team-vs-blue-team-simulation-grandeur-nature'),
(4, 'Mise en place d''un SOC efficace', 'Panorama des bonnes pratiques pour bâtir et faire évoluer un Security Operations Center.', '2026-10-15', 'Lille - Grand Palais', 1, 120, 2, 'mise-en-place-dun-soc-efficace'),
(5, 'Détection d''intrusion avec Suricata & Wazuh', 'Atelier pratique de déploiement et de réglage d''un IDS/IDR open source.', '2026-10-22', 'Nantes - Cité des Congrès', 1, 45, 2, 'detection-dintrusion-avec-suricata-wazuh'),
(6, 'Threat Hunting : Traquer l''invisible', 'Méthodologies proactives de chasse aux menaces avancées (APT) dans le système d''information.', '2026-11-04', 'Bordeaux - Hangar 14', 0, 40, 2, 'threat-hunting-traquer-linvisible'),
(7, 'RGPD et Cybersécurité : Obligations légales', 'Comprendre les obligations réglementaires liées à la protection des données et à la sécurité des SI.', '2026-11-12', 'En ligne (Webinar)', 1, 200, 3, 'rgpd-et-cybersecurite-obligations-legales'),
(8, 'ISO 27001 : Construire son SMSI', 'Étapes clés pour concevoir et certifier un système de management de la sécurité de l''information.', '2026-11-20', 'Marseille - Parc Chanot', 1, 70, 3, 'iso-27001-construire-son-smsi'),
(9, 'Gestion des risques cyber en entreprise', 'Panorama des méthodes d''analyse et de traitement du risque cyber (EBIOS RM, ISO 27005).', '2026-12-03', 'Strasbourg - Palais de la Musique et des Congrès', 1, 90, 3, 'gestion-des-risques-cyber-en-entreprise'),
(10, 'Conférence annuelle SecurEvent : Panorama des menaces 2026', 'Grand rendez-vous annuel réunissant experts et décideurs autour des tendances cyber de l''année.', '2026-12-15', 'Paris - La Défense Arena', 1, 500, NULL, 'conference-annuelle-securevent-panorama-des-menaces-2026');
